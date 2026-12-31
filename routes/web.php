<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});
// --- مسارات المشروع المؤقتة للتجربة ---
Route::get('/scenarios/create', function () {
    $facilities = collect([
        (object)['id'=>1, 'name'=>'وحدات سكنية', 'type'=>'residential', 'icon'=>'🏢',
                 'cost'=>450000, 'duration_months'=>6, 'capacity'=>250],
        (object)['id'=>2, 'name'=>'مدرسة نموذجية', 'type'=>'education', 'icon'=>'🏫',
                 'cost'=>600000, 'duration_months'=>8, 'capacity'=>600],
        (object)['id'=>3, 'name'=>'عيادة طبية', 'type'=>'health', 'icon'=>'🏥',
                 'cost'=>500000, 'duration_months'=>5, 'capacity'=>1000],
        (object)['id'=>4, 'name'=>'مساحة خضراء', 'type'=>'green', 'icon'=>'🌳',
                 'cost'=>120000, 'duration_months'=>2, 'capacity'=>400],
        (object)['id'=>5, 'name'=>'سوق تجاري', 'type'=>'commercial', 'icon'=>'🏪',
                 'cost'=>350000, 'duration_months'=>4, 'capacity'=>800],
        (object)['id'=>6, 'name'=>'مكب نفايات', 'type'=>'waste', 'icon'=>'🗑️',
                 'cost'=>80000, 'duration_months'=>1, 'capacity'=>0],
    ]);
    return view('scenarios.create', compact('facilities'));
})->name('scenarios.create');


Route::post('/scenarios', function () {
    return back()->with('success', 'تم استلام البيانات بنجاح!');
})->name('scenarios.store');
Route::get('/scenarios', function () {
    $scenarios = collect([
        (object)['id'=>1, 'title'=>'مخطط حي الشجاعية الأخضر', 'description'=>'توزيع متوازن يركز على المدارس والحدائق العامة.', 'total_cost'=>3200000, 'total_duration'=>18, 'total_beneficiaries'=>2400, 'green_percentage'=>16.5, 'votes_count'=>24, 'user'=>(object)['name'=>'م. سارة']],
        (object)['id'=>2, 'title'=>'إعمار حي الرمال السريع', 'description'=>'أولوية للوحدات السكنية والعيادات الطبية العاجلة.', 'total_cost'=>4100000, 'total_duration'=>14, 'total_beneficiaries'=>3500, 'green_percentage'=>11.0, 'votes_count'=>19, 'user'=>(object)['name'=>'م. أحمد']],
    ]);
    return view('scenarios.index', compact('scenarios'));
})->name('scenarios.index');

Route::get('/scenarios/{id}', function ($id) {
    $scenario = (object)[
        'id' => $id,
        'title' => 'مخطط حي الشجاعية الأخضر',
        'description' => 'توزيع متوازن يركز على المدارس والحدائق العامة والعيادات.',
        'total_cost' => 3200000,
        'total_duration' => 18,
        'total_beneficiaries' => 2400,
        'green_percentage' => 16.5,
        'votes_count' => 24,
        'user' => (object)['name' => 'م. سارة'],
        'cells' => collect([
            (object)['row_index'=>0, 'col_index'=>0, 'facility'=>(object)['name'=>'مدرسة', 'icon'=>'🏫']],
            (object)['row_index'=>1, 'col_index'=>2, 'facility'=>(object)['name'=>'عيادة', 'icon'=>'🏥']],
            (object)['row_index'=>2, 'col_index'=>3, 'facility'=>(object)['name'=>'حديقة', 'icon'=>'🌳']],
            (object)['row_index'=>3, 'col_index'=>1, 'facility'=>(object)['name'=>'سكن', 'icon'=>'🏢']],
        ])
    ];
    $summary = [
        ['icon'=>'🏫', 'name'=>'مدرسة نموذجية', 'count'=>1, 'subtotal'=>600000],
        ['icon'=>'🏥', 'name'=>'عيادة طبية', 'count'=>1, 'subtotal'=>500000],
        ['icon'=>'🌳', 'name'=>'مساحة خضراء', 'count'=>1, 'subtotal'=>120000],
        ['icon'=>'🏢', 'name'=>'وحدات سكنية', 'count'=>1, 'subtotal'=>450000],
    ];
    return view('scenarios.show', compact('scenario', 'summary'));
})->name('scenarios.show');

Route::get('/scenarios/{id}/pdf', function ($id) {
    return "جاري تجهيز ملف PDF للسيناريو رقم: " . $id;
})->name('scenarios.pdf');

Route::post('/scenarios/{id}/vote', function ($id) {
    return back()->with('success', 'تم تسجيل صوتك بنجاح!');
})->name('scenarios.vote');

Route::get('/login', function () {
    return view('auth.login');
})->middleware('guest')->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware(['guest', 'throttle:5,1']);

Route::get('/register', function () {
    return view('auth.register');
})->middleware('guest')->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->middleware(['guest', 'throttle:5,1']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');
    
Route::get('/admin/dashboard', function () {
    return "لوحة تحكم المشرف";
})->middleware(['auth', 'admin'])->name('admin.dashboard');  require __DIR__.'/admin.php';
