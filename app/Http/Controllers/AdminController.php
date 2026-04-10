<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Tag;
use App\Models\User;

class AdminController extends Controller
{
    public function tags()
    {
        $tags = Tag::withCount([
            'cars',
            'cars as sold_count'   => fn ($q) => $q->whereNotNull('sold_at'),
            'cars as active_count' => fn ($q) => $q->whereNull('sold_at'),
        ])
            ->orderByDesc('cars_count')
            ->get();

        return view('admin.tags', compact('tags'));
    }
    public function sellers()
    {
        $users = User::with('cars')->get()->map(function ($user) {
            $cars  = $user->cars;
            $flags = [];

            if (empty($user->phone_number)) {
                $flags[] = 'Geen telefoonnummer';
            }

            $suspiciousMileage = $cars->filter(function ($car) {
                $age = $car->production_year
                    ? (now()->year - $car->production_year)
                    : 0;
                return $age > 10 && $car->mileage < 50000;
            });
            if ($suspiciousMileage->count() > 0) {
                $flags[] = 'Hoge leeftijd, lage km-stand (' . $suspiciousMileage->count() . ' auto\'s)';
            }

            $sameDaySold = $cars->filter(function ($car) {
                return $car->sold_at !== null
                    && $car->price > 10000
                    && $car->created_at->toDateString() === $car->sold_at->toDateString();
            });
            if ($sameDaySold->count() >= 3) {
                $flags[] = 'Meer dan 3 auto\'s zelfde dag verkocht >€10k (' . $sameDaySold->count() . ' auto\'s)';
            }

            if ($cars->count() > 0 && $cars->where('price', '<', 1000)->count() === $cars->count()) {
                $flags[] = 'Alle auto\'s onder €1.000';
            }

            $carsWithTags = $cars->filter(fn ($car) => $car->tags->count() > 0);
            if ($cars->count() > 0 && $carsWithTags->count() === 0) {
                $flags[] = 'Geen tags gebruikt';
            }

            $latestCar = $cars->sortByDesc('created_at')->first();
            if ($latestCar && $latestCar->created_at->lt(now()->subYear())) {
                $flags[] = 'Geen nieuwe auto\'s in >1 jaar';
            }

            return [
                'user'       => $user,
                'flags'      => $flags,
                'flag_count' => count($flags),
                'car_count'  => $cars->count(),
            ];
        })
            ->filter(fn ($row) => $row['flag_count'] > 0)
            ->sortByDesc('flag_count')
            ->values();

        return view('admin.sellers', compact('users'));
    }
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function dashboardData()
    {
        $totalCars     = \App\Models\Car::count();
        $soldCars      = \App\Models\Car::whereNotNull('sold_at')->count();
        $activeCars    = $totalCars - $soldCars;
        $todayCars     = \App\Models\Car::whereDate('created_at', today())->count();
        $totalSellers  = \App\Models\User::where('is_admin', false)->count();
        $viewsToday    = \App\Models\Car::whereDate('updated_at', today())->sum('views');
        $avgCarsPerSeller = $totalSellers > 0 ? round($totalCars / $totalSellers, 1) : 0;

        $topMakes = \App\Models\Car::select('make', \DB::raw('count(*) as count'))
            ->groupBy('make')
            ->orderByDesc('count')
            ->limit(6)
            ->get();

        $soldRatio     = $totalCars > 0 ? round(($soldCars / $totalCars) * 100, 1) : 0;

        $last7Days = collect(range(6, 0))->map(function ($daysAgo) {
            $date = now()->subDays($daysAgo);
            return [
                'date'  => $date->format('d/m'),
                'count' => \App\Models\Car::whereDate('created_at', $date)->count(),
            ];
        });

        $priceRanges = [
            '< €5k'       => Car::where('price', '<', 5000)->count(),
            '€5k–€15k'    => Car::whereBetween('price', [5000, 15000])->count(),
            '€15k–€30k'   => Car::whereBetween('price', [15000, 30000])->count(),
            '> €30k'      => Car::where('price', '>', 30000)->count(),
        ];

        return response()->json([
            'total_cars'         => $totalCars,
            'sold_cars'          => $soldCars,
            'active_cars'        => $activeCars,
            'today_cars'         => $todayCars,
            'total_sellers'      => $totalSellers,
            'views_today'        => $viewsToday,
            'avg_cars_per_seller'=> $avgCarsPerSeller,
            'sold_ratio'         => $soldRatio,
            'top_makes'          => $topMakes,
            'last_7_days'        => $last7Days,
            'price_ranges'       => $priceRanges,
            'updated_at'         => now()->format('H:i:s'),
        ]);
    }
}
