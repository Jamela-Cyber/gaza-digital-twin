<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Scenario;
use App\Models\User;
use App\Models\Vote;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                'المستخدمون' => User::where('role', 'user')->count(),
                'المرافق' => Facility::count(),
                'السيناريوهات' => Scenario::count(),
                // أصوات السيناريوهات غير المحذوفة فقط
                'الأصوات' => Vote::whereIn('scenario_id', Scenario::select('id'))->count(),
            ],
            'topScenarios' => Scenario::withCount('votes')->orderByDesc('votes_count')->take(5)->get(),
        ]);
    }
}
