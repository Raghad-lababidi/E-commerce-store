<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HR\HRController;
use App\Http\Controllers\HR\EmployeeController;
use App\Http\Controllers\HR\StructureController;
use App\Http\Controllers\CRM\CustomerController;
use App\Http\Controllers\CRM\MarketingController;



Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('hr')->middleware('auth.check')->group(function () {
    Route::get('/dashboard', [HRController::class, 'dashboard'])->name('hr.dashboard');

    Route::get('/employees', [EmployeeController::class, 'index'])->name('hr.employees');
    Route::get('/employees/search/ajax', [EmployeeController::class, 'searchAjax'])->name('hr.employees.search.ajax');
    Route::get('/employees/{id}', [EmployeeController::class, 'show'])->name('hr.employees.show');
    Route::post('/employees/store', [EmployeeController::class, 'store'])->middleware('role:موظف')->name('hr.employees.store');
    Route::post('/employees/search', [EmployeeController::class, 'search'])->name('hr.employees.search');
    Route::get('/employees/{id}/edit', [EmployeeController::class, 'edit'])->middleware('role:موظف')->name('hr.employees.edit');
    Route::post('/employees/{id}/update', [EmployeeController::class, 'update'])->name('hr.employees.update');
    Route::delete('/employees/{id}/delete', [EmployeeController::class, 'delete'])->name('hr.employees.delete');
    Route::post('/employees/{id}/status', [EmployeeController::class, 'changeStatus'])->middleware('role:مدير')->name('hr.employees.status');

    Route::get('/structure', [StructureController::class, 'index'])->name('hr.structure');
    Route::post('/structure/department/store', [StructureController::class, 'storeDepartment'])->name('hr.department.store');
    Route::post('/structure/department/delete', [StructureController::class, 'deleteDepartment'])->name('hr.department.delete');
    Route::post('/structure/role/store', [StructureController::class, 'storeRole'])->name('hr.role.store');
    Route::post('/structure/role/delete', [StructureController::class, 'deleteRole'])->name('hr.role.delete');
    Route::post('/structure/assign', [StructureController::class, 'assignEmployee'])->name('hr.assign');
});


Route::prefix('crm')->middleware('auth.check')->group(function () {
    Route::get('/dashboard',              [CustomerController::class, 'dashboard'])->name('crm.dashboard');
    Route::get('/customers',              [CustomerController::class, 'index']) ->name('crm.customers');
    Route::get('/customers/search/ajax', [CustomerController::class, 'searchAjax'])->name('crm.customers.search.ajax');
    Route::get('/customers/{id}',         [CustomerController::class, 'show']) ->name('crm.customers.show');
     Route::get('/customers/{id}/edit',         [CustomerController::class,  'edit'])->middleware('role:موظف')->name('crm.customers.edit');
    Route::post('/customers/store',       [CustomerController::class, 'store'])->middleware('role:موظف') ->name('crm.customers.store');
    Route::post('/customers/search',      [CustomerController::class, 'search']) ->name('crm.customers.search');
    Route::post('/customers/{id}/update',      [CustomerController::class, 'update']) ->name('crm.customers.update');
    Route::post('/customers/{id}/status',      [CustomerController::class,'changeStatus'])->middleware('role:مدير')->name('crm.customers.status');
    Route::post('/customers/{id}/delete',      [CustomerController::class, 'delete']) ->name('crm.customers.delete');
    Route::get('/marketing',              [MarketingController::class, 'index']) ->name('crm.marketing');
    Route::post('/marketing/assign',      [MarketingController::class, 'assign']) ->name('crm.marketing.assign');
   Route::post('/marketing/offer/store',      [MarketingController::class, 'storeOffer']) ->name('crm.marketing.offer.store');
    Route::post('/marketing/offer/{id}/delete',[MarketingController::class, 'deleteOffer'])->name('crm.marketing.offer.delete');
});
