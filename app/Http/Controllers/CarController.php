<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarImage;
use App\Services\ImageService;
use App\Services\RdwService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class CarController extends Controller
{
    public function __construct(
        protected RdwService $rdw,
        protected ImageService $images,
    ) {}

    public function index()
    {
        try {
            $cars = Auth::user()
                ->cars()
                ->with('images')
                ->latest()
                ->paginate(15);

            return view('cars.index', compact('cars'));
        } catch (\Exception $e) {
            logger()->error('Failed to load cars index', ['error' => $e->getMessage()]);
            return redirect()->route('listings.index')
                ->with('error', 'Kon auto\'s niet laden. Probeer opnieuw.');
        }
    }

    public function create()
    {
        return view('cars.create');
    }

    public function lookup(Request $request)
    {
        try {
            $validated = $request->validate([
                'license_plate' => ['required', 'string', 'max:10', 'regex:/^[a-zA-Z0-9\-]+$/'],
            ]);

            $plate = strtoupper(str_replace('-', '', $validated['license_plate']));

            if (empty($plate)) {
                throw ValidationException::withMessages([
                    'license_plate' => 'Ongeldig kenteken formaat.',
                ]);
            }

            $rdwData = $this->rdw->lookup($plate);

            if (!$rdwData) {
                return back()
                    ->withInput()
                    ->withErrors(['license_plate' => 'Kenteken niet gevonden. Controleer het kenteken en probeer opnieuw.']);
            }

            return view('cars.details', ['rdw' => $rdwData]);

        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            logger()->error('RDW lookup failed', [
                'plate' => $request->license_plate ?? 'unknown',
                'error' => $e->getMessage(),
            ]);
            return back()
                ->withInput()
                ->withErrors(['license_plate' => 'Er is een fout opgetreden bij het ophalen van voertuiggegevens.']);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'license_plate'   => ['required', 'string', 'max:10'],
                'make'            => ['required', 'string', 'max:255'],
                'model'           => ['required', 'string', 'max:255'],
                'price'           => ['required', 'numeric', 'min:1', 'max:999999'],
                'mileage'         => ['required', 'integer', 'min:0', 'max:9999999'],
                'seats'           => ['nullable', 'integer', 'min:1', 'max:99'],
                'doors'           => ['nullable', 'integer', 'min:1', 'max:10'],
                'production_year' => ['nullable', 'integer', 'min:1886', 'max:' . date('Y')],
                'weight'          => ['nullable', 'integer', 'min:0', 'max:99999'],
                'color'           => ['nullable', 'string', 'max:100'],
            ]);

            $car = Auth::user()->cars()->create($validated);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $i => $file) {
                    $filename = $this->images->upload($file->path(), $file->getClientOriginalName());
                    if ($filename) {
                        $car->images()->create([
                            'file_path'      => $filename,
                            'original_name'  => $file->getClientOriginalName(),
                            'sort_order'     => $i,
                        ]);
                    }
                }
            }

            return redirect()->route('cars.show', $car)
                ->with('success', 'Auto succesvol aangeboden!');

        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            logger()->error('Failed to store car', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);
            return back()
                ->withInput()
                ->with('error', 'Kon auto niet opslaan. Probeer opnieuw.');
        }
    }

    public function show(Car $car)
    {
        try {
            abort_if($car->user_id !== Auth::id(), 403);
            $car->load('images');
            return view('cars.car.show', compact('car'));
        } catch (\Exception $e) {
            logger()->error('Failed to show car', ['car_id' => $car->id ?? 'unknown', 'error' => $e->getMessage()]);
            return redirect()->route('cars.index')
                ->with('error', 'Auto niet gevonden.');
        }
    }

    public function uploadImages(Request $request, Car $car)
    {
        try {
            abort_if($car->user_id !== Auth::id(), 403);

            $request->validate([
                'images'   => ['required', 'array', 'max:10'],
                'images.*' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240'],
            ]);

            $lastOrder = $car->images()->max('sort_order') ?? 0;
            $uploaded  = 0;

            foreach ($request->file('images') as $i => $file) {
                $filename = $this->images->upload($file->path(), $file->getClientOriginalName());
                if ($filename) {
                    $car->images()->create([
                        'file_path'      => $filename,
                        'original_name'  => $file->getClientOriginalName(),
                        'sort_order'     => $lastOrder + $i + 1,
                    ]);
                    $uploaded++;
                }
            }

            if ($uploaded === 0) {
                return back()->with('error', 'Kon geen afbeeldingen uploaden. Image service mogelijk niet beschikbaar.');
            }

            return back()->with('success', "{$uploaded} afbeeldingen geüpload.");

        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            logger()->error('Failed to upload images', ['car_id' => $car->id ?? 'unknown', 'error' => $e->getMessage()]);
            return back()->with('error', 'Kon afbeeldingen niet uploaden.');
        }
    }

    public function destroyImage(CarImage $image)
    {
        try {
            $car = $image->car;
            abort_if($car->user_id !== Auth::id(), 403);

            $this->images->delete($image->file_path);
            $image->delete();

            return back()->with('success', 'Afbeelding verwijderd.');
        } catch (\Exception $e) {
            logger()->error('Failed to delete image', ['image_id' => $image->id ?? 'unknown', 'error' => $e->getMessage()]);
            return back()->with('error', 'Kon afbeelding niet verwijderen.');
        }
    }

    public function destroy(Car $car)
    {
        try {
            abort_if($car->user_id !== Auth::id(), 403);

            foreach ($car->images as $image) {
                $this->images->delete($image->file_path);
            }

            $car->delete();

            return redirect()->route('cars.index')
                ->with('success', 'Auto verwijderd.');
        } catch (\Exception $e) {
            logger()->error('Failed to delete car', ['car_id' => $car->id ?? 'unknown', 'error' => $e->getMessage()]);
            return redirect()->route('cars.index')
                ->with('error', 'Kon auto niet verwijderen.');
        }
    }

    public function pdf(Car $car)
    {
        try {
            abort_if($car->user_id !== Auth::id(), 403);

            $pdf = Pdf::loadView('cars.car.pdf', compact('car'))
                ->setPaper('a4', 'portrait');

            return $pdf->download("auto-{$car->license_plate}.pdf");

        } catch (\Exception $e) {
            logger()->error('Failed to generate PDF', [
                'car_id' => $car->id ?? 'unknown',
                'error' => $e->getMessage(),
            ]);
            return redirect()->route('cars.index')
                ->with('error', 'Kon PDF niet genereren.');
        }
    }
}
