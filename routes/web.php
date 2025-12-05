<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\MasterItemController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RequestTypeController;
use App\Http\Controllers\ApprovalPathController;




Route::get('/', function () {
    return redirect('/login'); 
});


Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::get('/dashboard/export', [DashboardController::class, 'export'])
    ->middleware(['auth'])
    ->name('dashboard.export');



Route::middleware(['auth'])->group(function () {

    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');



    Route::get('/request', [RequestController::class, 'index'])->name('request.index');
    Route::get('/request/create', [RequestController::class, 'create'])->name('request.create');
    Route::post('/request', [RequestController::class, 'store'])->name('request.store');
    Route::get('/request/{id}', [RequestController::class, 'show'])->name('request.show');



    Route::post('request/{id}/approve', [RequestController::class, 'approve'])->name('request.approve');
    Route::post('request/{id}/reject', [RequestController::class, 'reject'])->name('request.reject');



    Route::get('/master-item', [MasterItemController::class, 'index'])->name('masteritem.index');
    Route::get('/master-item/create', [MasterItemController::class, 'create'])->name('masteritem.create');
    Route::post('/master-item/store', [MasterItemController::class, 'store'])->name('masteritem.store');
    Route::get('/master-item/{id}/edit', [MasterItemController::class, 'edit'])->name('masteritem.edit');
    Route::put('/master-item/{id}/update', [MasterItemController::class, 'update'])->name('masteritem.update');
    Route::delete('/master-item/{id}/delete', [MasterItemController::class, 'destroy'])->name('masteritem.delete');
    Route::post('/master-item/import', [MasterItemController::class, 'import'])->name('masteritem.import');
    Route::get('/master-item/template', [MasterItemController::class, 'downloadTemplate'])->name('masteritem.template');


    // Request Types\
    Route::get('request-types/next-code', [RequestTypeController::class, 'nextCode'])->name('request-types.nextCode');
    Route::get('/request-types', [RequestTypeController::class, 'index'])->name('request-types.index');
    Route::get('/request-types/create', [RequestTypeController::class, 'create'])->name('request-types.create');
    Route::post('/request-types', [RequestTypeController::class, 'store'])->name('request-types.store');
    Route::get('/request-types/{requestType}/edit', [RequestTypeController::class, 'edit'])->name('request-types.edit');
    Route::put('/request-types/{requestType}', [RequestTypeController::class, 'update'])->name('request-types.update');
    Route::delete('/request-types/{requestType}', [RequestTypeController::class, 'destroy'])->name('request-types.destroy');


    // Approval Paths
    Route::get('/approval-paths', [ApprovalPathController::class, 'index'])->name('approval-paths.index');
    Route::get('/approval-paths/create', [ApprovalPathController::class, 'create'])->name('approval-paths.create');
    Route::post('/approval-paths', [ApprovalPathController::class, 'store'])->name('approval-paths.store');
    Route::get('/approval-paths/{approvalPath}/edit', [ApprovalPathController::class, 'edit'])->name('approval-paths.edit');
    Route::put('/approval-paths/{approvalPath}', [ApprovalPathController::class, 'update'])->name('approval-paths.update');
    Route::delete('/approval-paths/{approvalPath}', [ApprovalPathController::class, 'destroy'])->name('approval-paths.destroy');



    Route::post('/logout', function () { Auth::logout(); return redirect('/login');})->name('logout');

});

require __DIR__.'/auth.php';
