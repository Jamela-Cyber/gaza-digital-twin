<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scenario;

class AdminScenarioController extends Controller
{
    public function index()
    {
        return view('admin.scenarios.index', [
            'scenarios' => Scenario::with('user')->withCount('votes')->latest()->simplePaginate(10),
        ]);
    }

    public function destroy(Scenario $scenario)
    {
        $scenario->delete();

        return redirect()->route('admin.scenarios.index')->with('success', 'تم حذف السيناريو المخالف.');
    }
}
