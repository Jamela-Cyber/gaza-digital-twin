<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ScenarioController;



Route::get('/', [ScenarioController::class, 'home'])->name('home');


Route::middleware('auth')->group(function () {
    Route::get('/scenarios/create', [ScenarioController::class, 'create'])->name('scenarios.create');
    Route::post('/scenarios', [ScenarioController::class, 'store'])->name('scenarios.store');
});


Route::get('/scenarios', function () {
    $scenarios = collect([
        (object)['id'=>1, 'title'=>'مخطط حي الشجاعية الأخضر', 'description'=>'توزيع متوازن يركز على المدارس والحدائق العامة.', 'total_cost'=>3200000, 'total_duration'=>18, 'total_beneficiaries'=>2400, 'green_percentage'=>16.5, 'votes_count'=>24, 'user'=>(object)['name'=>'م. سارة']],
        (object)['id'=>2, 'title'=>'إعمار حي الرمال السريع', 'description'=>'أولوية للوحدات السكنية والعيادات الطبية العاجلة.', 'total_cost'=>4100000, 'total_duration'=>14, 'total_beneficiaries'=>3500, 'green_percentage'=>11.0, 'votes_count'=>19, 'user'=>(object)['name'=>'م. أحمد']],
    ]);
    return view('scenarios.index', compact('scenarios'));
})->name('scenarios.index');

Route::get('/scenarios/{scenario}', [ScenarioController::class, 'show'])->name('scenarios.show');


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
