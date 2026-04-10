<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Services\RdwService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarController extends Controller
{
    public function __construct(protected RdwService $rdw) {}
    public function index()
    {
        $cars = Auth::user()
            ->cars()
            ->latest()
            ->paginate(15);

        return view('cars.index', compact('cars'));
    }

    public function create()
    {
        return view('cars.create');
    }

    public function lookup(Request $request)
    {
        $request->validate([
            'license_plate' => ['required', 'string', 'max:10'],
        ]);

        $plate = strtoupper(str_replace('-', '', $request->license_plate));
        $rdwData = $this->rdw->lookup($plate);

        if (!$rdwData) {
            return back()
                ->withInput()
                ->withErrors(['license_plate' => 'Kenteken niet gevonden. Controleer het kenteken en probeer opnieuw.']);
        }

        return view('cars.details', ['rdw' => $rdwData]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'license_plate'   => ['required', 'string', 'max:10'],
            'make'            => ['required', 'string', 'max:255'],
            'model'           => ['required', 'string', 'max:255'],
            'price'           => ['required', 'numeric', 'min:1'],
            'mileage'         => ['required', 'integer', 'min:0'],
            'seats'           => ['nullable', 'integer', 'min:1', 'max:99'],
            'doors'           => ['nullable', 'integer', 'min:1', 'max:10'],
            'production_year' => ['nullable', 'integer', 'min:1886', 'max:' . date('Y')],
            'weight'          => ['nullable', 'integer', 'min:0'],
            'color'           => ['nullable', 'string', 'max:100'],
        ]);

        Auth::user()->cars()->create($validated);

        return redirect()->route('cars.index')
            ->with('success', 'Auto succesvol aangeboden!');
    }
    public function destroy(Car $car)
    {
        abort_if($car->user_id !== Auth::id(), 403);

        $car->delete();

        return redirect()->route('cars.index')
            ->with('success', 'Auto verwijderd.');
    }
    public function show(Car $car)
    {
        abort_if($car->user_id !== Auth::id(), 403);
        return view('cars.car.show', compact('car'));
    }
    public function pdf(Car $car)
    {
        abort_if($car->user_id !== Auth::id(), 403);

        $pdf = Pdf::loadView('cars.car.pdf', compact('car'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("auto-{$car->license_plate}.pdf");
    }
}
