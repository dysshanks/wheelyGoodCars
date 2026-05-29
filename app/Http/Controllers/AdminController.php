<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Tag;
use App\Models\User;
use DB;

class AdminController extends Controller
{
    public function tags()
    {
        $tags = Tag::withCount([
            'cars',
            'cars as sold_count'   => fn ($q) => $q->whereNotNull('sold_at'),
            'cars as active_count' => fn ($q) => $q->whereNull('sold_at'),
        ])->orderByDesc('cars_count')->get();

        return view('admin.tags', compact('tags'));
    }

    public function sellers()
    {
        $users = User::with(['cars.tags'])
            ->where('is_admin', false)
            ->get()
            ->map(function ($user) {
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
        $stats = Car::selectRaw('
                COUNT(*) as total_cars,
                SUM(CASE WHEN sold_at IS NOT NULL THEN 1 ELSE 0 END) as sold_cars,
                SUM(CASE WHEN DATE(created_at) = CURDATE() THEN 1 ELSE 0 END) as today_cars,
                SUM(views) as views_today
            ')->first();

        $totalCars     = (int) $stats->total_cars;
        $soldCars      = (int) $stats->sold_cars;
        $activeCars    = $totalCars - $soldCars;
        $todayCars     = (int) $stats->today_cars;
        $viewsToday    = (int) $stats->views_today;
        $totalSellers  = User::where('is_admin', false)->count();
        $avgCarsPerSeller = $totalSellers > 0 ? round($totalCars / $totalSellers, 1) : 0;
        $soldRatio     = $totalCars > 0 ? round(($soldCars / $totalCars) * 100, 1) : 0;

        $topMakes = Car::select('make', DB::raw('count(*) as count'))
            ->groupBy('make')
            ->orderByDesc('count')
            ->limit(6)
            ->get();

        $last7Days = Car::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupByRaw('DATE(created_at)')
            ->orderBy('date')
            ->get()
            ->keyBy(fn ($d) => \Carbon\Carbon::parse($d->date)->format('d/m'));

        $last7DaysRange = collect(range(6, 0))->map(function ($daysAgo) use ($last7Days) {
            $date = now()->subDays($daysAgo);
            $key  = $date->format('d/m');
            return [
                'date'  => $key,
                'count' => $last7Days->get($key)->count ?? 0,
            ];
        });

        $priceRanges = Car::selectRaw('
                SUM(CASE WHEN price >= 5000 AND price <= 15000 THEN 1 ELSE 0 END) as range_5k_15k,
                SUM(CASE WHEN price >= 15000 AND price <= 30000 THEN 1 ELSE 0 END) as range_15k_30k,
                SUM(CASE WHEN price < 5000 THEN 1 ELSE 0 END) as range_under_5k,
                SUM(CASE WHEN price > 30000 THEN 1 ELSE 0 END) as range_over_30k
            ')->first();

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
            'last_7_days'        => $last7DaysRange,
            'price_ranges'       => [
                '< €5k'       => (int) $priceRanges->range_under_5k,
                '€5k–€15k'    => (int) $priceRanges->range_5k_15k,
                '€15k–€30k'   => (int) $priceRanges->range_15k_30k,
                '> €30k'      => (int) $priceRanges->range_over_30k,
            ],
            'updated_at'         => now()->format('H:i:s'),
        ]);
    }
}
