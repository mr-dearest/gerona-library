<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\BookCopy;
use App\Models\Patron;
use App\Models\VisitorLog;
use App\Models\BorrowTransaction;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Carbon\Carbon;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class DashboardController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('role:Librarian'),
        ];
    }

    public function index()
    {
        $metrics = [
            'totalCopies' => BookCopy::count(),
            'activePatrons' => Patron::where('status', 'Active')->count(),

            'todaysVisitors' => VisitorLog::whereDate('time_in', today())->count(),
            'overdueBooks' => BorrowTransaction::where('status', 'Overdue')
                ->orWhere(function ($query) {
                    $query->where('status', 'Borrowed')
                        ->where('due_at', '<', now());
                })->count(),
        ];

        $last7Days = collect(range(6, 0))->mapWithKeys(function ($daysAgo) {
            return [now()->subDays($daysAgo)->format('M d') => 0];
        });

        $visitorData = VisitorLog::select(DB::raw('DATE(time_in) as date'), DB::raw('count(*) as count'))
            ->where('time_in', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->get()
            ->pluck('count', 'date');

        foreach ($visitorData as $date => $count) {
            $formattedDate = Carbon::parse($date)->format('M d');
            if (isset($last7Days[$formattedDate])) {
                $last7Days[$formattedDate] = $count;
            }
        }

        $visitorChartData = $last7Days->map(fn($count, $date) => [
            'name' => $date,
            'visitors' => $count
        ])->values();

        $borrowData = BorrowTransaction::select(DB::raw('DATE(borrowed_at) as date'), DB::raw('count(*) as count'))
            ->where('borrowed_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->pluck('count', 'date');

        $returnData = BorrowTransaction::select(DB::raw('DATE(returned_at) as date'), DB::raw('count(*) as count'))
            ->whereNotNull('returned_at')
            ->where('returned_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->pluck('count', 'date');

        $circulationChartData = collect(range(6, 0))->map(function ($daysAgo) use ($borrowData, $returnData) {
            $date = now()->subDays($daysAgo);
            $formattedDate = $date->format('Y-m-d');
            return [
                'name' => $date->format('M d'),
                'borrowed' => $borrowData[$formattedDate] ?? 0,
                'returned' => $returnData[$formattedDate] ?? 0,
            ];
        });

        $localIp = getHostByName(getHostName());

        return Inertia::render('Admin/Dashboard/Index', [
            'metrics' => $metrics,
            'charts' => [
                'visitors' => $visitorChartData,
                'circulation' => $circulationChartData,
            ],
            'localIp' => $localIp,
        ]);
    }
}
