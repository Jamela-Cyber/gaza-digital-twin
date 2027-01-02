<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Scenario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ScenarioController extends Controller
{

     //1. الصفحة الرئيسية: جلب أعلى 3 سيناريوهات تصويتاً

    public function home()
    {
        $topScenarios = Scenario::with('user')
            ->withCount('votes')
            ->orderByDesc('votes_count')
            ->take(3)
            ->get();

        return view('welcome', compact('topScenarios'));
    }

    
     // 2. فتح صفحة التصميم مع المرافق من قاعدة البيانات
     
    public function create()
    {
        $facilities = Facility::all();

        return view('scenarios.create', compact('facilities'));
    }

    
     // 3. حفظ السيناريو الجديد ومصفوفة المربعات
     
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'               => ['required', 'string', 'max:255'],
            'description'         => ['nullable', 'string'],
            'total_cost'          => ['required', 'numeric', 'min:0', 'max:5000000'],
            'total_duration'      => ['required', 'integer', 'min:0'],
            'total_beneficiaries' => ['required', 'integer', 'min:0'],
            'green_percentage'    => ['required', 'numeric', 'min:0', 'max:100'],
            'cells_data'          => ['required', 'string'],
        ]);

        $cells = json_decode($validated['cells_data'], true);

        if (!is_array($cells) || count($cells) === 0) {
            return back()
                ->withInput()
                ->withErrors(['cells_data' => 'يجب إضافة مرفق واحد على الأقل إلى الشبكة قبل الحفظ.']);
        }

        $scenario = DB::transaction(function () use ($validated, $cells) {
            $scenario = Scenario::create([
                'user_id'             => Auth::id(),
                'title'               => $validated['title'],
                'description'         => $validated['description'] ?? null,
                'total_cost'          => $validated['total_cost'],
                'total_duration'      => $validated['total_duration'],
                'total_beneficiaries' => $validated['total_beneficiaries'],
                'green_percentage'    => $validated['green_percentage'],
            ]);

            foreach ($cells as $cell) {
                $scenario->scenarioCells()->create([
                    'facility_id' => $cell['id'],
                    'row_index'   => $cell['row'],
                    'col_index'   => $cell['col'],
                ]);
            }

            return $scenario;
        });

        return redirect()
            ->route('scenarios.show', $scenario->id)
            ->with('success', 'تم حفظ ونشر السيناريو بنجاح!');
    }

    
     // 4. عرض تفاصيل سيناريو محدد مع جدول ملخص المرافق
     
    public function show(Scenario $scenario)
    {
        $scenario->load(['user', 'scenarioCells.facility'])->loadCount('votes');
        $scenario->setRelation('cells', $scenario->scenarioCells);

        $summary = $scenario->scenarioCells
            ->groupBy('facility_id')
            ->map(function ($group) {
                $facility = $group->first()->facility;
                $count = $group->count();

                return [
                    'icon'     => $facility->icon ?? '🏢',
                    'name'     => $facility->name,
                    'count'    => $count,
                    'subtotal' => $count * $facility->cost,
                ];
            })
            ->values()
            ->toArray();

        return view('scenarios.show', compact('scenario', 'summary'));
    }
}
