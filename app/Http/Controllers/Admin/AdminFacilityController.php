<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminFacilityController extends Controller
{
    private const TYPES = [
        'residential' => 'سكني',
        'education'   => 'تعليمي',
        'health'      => 'صحي',
        'green'       => 'مساحة خضراء',
        'commercial'  => 'تجاري',
        'waste'       => 'مكب نفايات',
    ];

    public function index()
    {
        return view('admin.facilities.index', [
            'facilities' => Facility::latest()->simplePaginate(10),
            'types'      => self::TYPES,
        ]);
    }

    public function create()
    {
        return view('admin.facilities.form', [
            'facility' => new Facility(),
            'types'    => self::TYPES,
        ]);
    }

    public function store(Request $request)
    {
        Facility::create($this->validated($request));

        return redirect()->route('admin.facilities.index')->with('success', 'تمت إضافة المرفق.');
    }

    public function edit(Facility $facility)
    {
        return view('admin.facilities.form', [
            'facility' => $facility,
            'types'    => self::TYPES,
        ]);
    }

    // التكلفة المحفوظة في السيناريوهات القديمة تبقى كما هي (Snapshot)
    public function update(Request $request, Facility $facility)
    {
        $facility->update($this->validated($request));

        return redirect()->route('admin.facilities.index')->with('success', 'تم تعديل المرفق.');
    }

    // لا نحذف مرفقاً مستخدماً في سيناريو محفوظ
    public function destroy(Facility $facility)
    {
        if ($facility->scenarioCells()->exists()) {
            return back()->with('error', 'لا يمكن حذف المرفق لأنه مستخدم في سيناريو محفوظ.');
        }

        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('success', 'تم حذف المرفق.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name'            => ['required', 'string', 'max:255'],
            'type'            => ['required', Rule::in(array_keys(self::TYPES))],
            'icon'            => ['required', 'string', 'max:255'],
            'cost'            => ['required', 'numeric', 'min:0', 'max:99999999'],
            'duration_months' => ['required', 'integer', 'min:0', 'max:600'],
            'capacity'        => ['required', 'integer', 'min:0', 'max:1000000'],
        ], [], [
            'name' => 'الاسم', 'type' => 'النوع', 'icon' => 'الأيقونة',
            'cost' => 'التكلفة', 'duration_months' => 'المدة', 'capacity' => 'السعة',
        ]);
    }
}
