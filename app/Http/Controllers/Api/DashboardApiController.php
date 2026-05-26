<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dashboard;

class DashboardApiController extends Controller
{
    public function index()
    {
        $dashboards = Dashboard::query()
            ->where('ativo', true)
            ->orderBy('id')
            ->get(['link', 'tempo'])
            ->map(fn (Dashboard $dashboard) => [
                'url' => $dashboard->link,
                'duration_seconds' => $dashboard->tempo,
            ])
            ->values();

        return response()->json($dashboards);
    }
}
