<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContainerSystem\ContainerController;
use App\Http\Controllers\ContainerSystem\ContainerContentController;
use App\Http\Controllers\ContainerSystem\ContainerTransferController;
use App\Http\Controllers\ContainerSystem\ContainerLocationController;
use App\Http\Controllers\ContainerSystem\ContainerReportController;

/*
|--------------------------------------------------------------------------
| منظومة إدارة الحاويات/الكرفانات
|--------------------------------------------------------------------------
|
| جميع روابط إدارة الحاويات منفصلة عن الروابط الرئيسية
|
*/

Route::middleware(['web', 'auth'])->group(function () {
    
    Route::prefix('containers')->name('containers.')->group(function () {
        
        Route::get('/generate-barcode-preview', [ContainerController::class, 'generateBarcodePreview'])->name('generate-barcode-preview');
        
        // ========== إدارة الحاويات الأساسية ==========
        Route::get('/', [ContainerController::class, 'index'])->name('index');
        Route::get('/totals', [ContainerController::class, 'totals'])->name('totals');
        Route::get('/reports/transfers', [ContainerReportController::class, 'transfers'])->name('reports.transfers');
        Route::get('/create', [ContainerController::class, 'create'])->name('create');
        Route::post('/', [ContainerController::class, 'store'])->name('store');
        Route::get('/{container}', [ContainerController::class, 'show'])->name('show');
        Route::get('/{container}/edit', [ContainerController::class, 'edit'])->name('edit');
        Route::put('/{container}', [ContainerController::class, 'update'])->name('update');
        Route::delete('/{container}', [ContainerController::class, 'destroy'])->name('destroy');
        Route::post('/{container}/toggle-status', [ContainerController::class, 'toggleStatus'])->name('toggleStatus');
        Route::post('/{container}/move', [ContainerController::class, 'move'])->name('move');
        Route::post('/{container}/assign-location', [ContainerController::class, 'assignLocation'])->name('assign-location');
        Route::get('/{container}/location-transfers/{location}/print', [ContainerController::class, 'printLocationTransfer'])->name('location-print');
        Route::get('/{container}/print-barcode', [ContainerController::class, 'printBarcode'])->name('print-barcode');
        Route::get('/{container}/qrcode', [ContainerController::class, 'qrcode'])->name('qrcode');
        Route::get('/{container}/setup', [ContainerController::class, 'showSetupForm'])->name('setup');
        Route::post('/{container}/setup', [ContainerController::class, 'saveSetupDetails'])->name('setup.save');
        
        // ========== إدارة صور الحاوية ==========
        Route::prefix('{container}/images')->name('images.')->group(function () {
            Route::get('/', [ContainerController::class, 'manageImages'])->name('index');
            Route::post('/upload', [ContainerController::class, 'uploadImage'])->name('upload');
            Route::post('/reorder', [ContainerController::class, 'reorderImages'])->name('reorder');
            Route::post('/{image}/set-primary', [ContainerController::class, 'setPrimaryImage'])->name('set-primary');
            Route::put('/{image}', [ContainerController::class, 'updateImage'])->name('update');
            Route::delete('/{image}', [ContainerController::class, 'deleteImage'])->name('delete');
        });
        
        // ========== إدارة مواصفات الحاوية ==========
        Route::prefix('{container}/specifications')->name('specifications.')->group(function () {
            Route::get('/', [ContainerController::class, 'specifications'])->name('index');
            Route::post('/', [ContainerController::class, 'storeSpecification'])->name('store');
            Route::delete('/{specification}', [ContainerController::class, 'destroySpecification'])->name('destroy');
        });
        
        // ========== إدارة محتويات الحاوية ==========
// ========== إدارة محتويات الحاوية ==========
Route::prefix('{container}/contents')->name('contents.')->group(function () {
    
    // ✅ Routes الثابتة أولاً
    Route::get('/', [ContainerContentController::class, 'index'])->name('index');
    Route::get('/create', [ContainerContentController::class, 'create'])->name('create');
    Route::post('/', [ContainerContentController::class, 'store'])->name('store');
    Route::post('/duplicate', [ContainerContentController::class, 'setDuplicateSession'])->name('duplicate');
    
    // ✅ Routes المتغيرة (الأكثر تحديداً أولاً)
    Route::get('/{content}/data', [ContainerContentController::class, 'getContentData'])->name('data');
    Route::get('/{content}/history', [ContainerContentController::class, 'history'])->name('history'); // ✅ history قبل edit
    Route::get('/{content}/edit', [ContainerContentController::class, 'edit'])->name('edit');
    Route::put('/{content}', [ContainerContentController::class, 'update'])->name('update');
    Route::delete('/{content}', [ContainerContentController::class, 'destroy'])->name('destroy');
    Route::post('/{content}/toggle-status', [ContainerContentController::class, 'toggleStatus'])->name('toggleStatus');
    Route::get('/{content}/barcode', [ContainerContentController::class, 'generateBarcode'])->name('barcode');
    Route::get('/{content}/pdf', [ContainerContentController::class, 'downloadPdf'])->name('pdf');
    Route::post('/{content}/update-value', [ContainerContentController::class, 'updateValue'])->name('updateValue');
    Route::post('/{content}/transfer', [ContainerContentController::class, 'transfer'])->name('transfer');
    Route::post('/{content}/inventory', [ContainerContentController::class, 'inventoryCheck'])->name('inventory');
});        
Route::get('/contents/search', [ContainerContentController::class, 'search'])
    ->name('contents.search');
        // ✅ Route لعرض الصور
        Route::get('/content-image/{contentId}/{filename}', [ContainerContentController::class, 'showImage'])
            ->name('contents.image')
            ->middleware('auth');
        
        // ✅ ========== نقل المحتويات بين الحاويات ==========
        Route::prefix('transfers')->name('transfers.')->group(function () {
    Route::get('/transfer-container', [ContainerTransferController::class, 'transferContainerForm'])->name('transferContainerForm');
    Route::post('/transfer-container', [ContainerTransferController::class, 'transferContainer'])->name('transferContainer');
    Route::get('/get-contents/{containerId}', [ContainerTransferController::class, 'getContainerContents'])->name('getContainerContents');
    Route::post('/transfer-selected', [ContainerTransferController::class, 'transferSelectedItems'])->name('transferSelected');
});
        
        // ========== إدارة مواقع الحاويات ==========
        Route::prefix('locations')->name('locations.')->group(function () {
            Route::get('/', [ContainerLocationController::class, 'index'])->name('index');
            Route::get('/create', [ContainerLocationController::class, 'create'])->name('create');
            Route::post('/', [ContainerLocationController::class, 'store'])->name('store');
            Route::get('/history/{container}', [ContainerLocationController::class, 'history'])->name('history');
            Route::post('/move', [ContainerLocationController::class, 'move'])->name('move');
            Route::get('/current', [ContainerLocationController::class, 'currentLocations'])->name('current');
            Route::get('/by-project/{project}', [ContainerLocationController::class, 'byProject'])->name('byProject');
        });
        
      
        
        // ========== APIs للاستخدام الداخلي ==========
        Route::prefix('api')->name('api.')->group(function () {
            Route::get('/get-containers', [ContainerController::class, 'getContainers'])->name('getContainers');
            Route::get('/get-container/{container}', [ContainerController::class, 'getContainer'])->name('getContainer');
            Route::get('/get-contents/{container}', [ContainerContentController::class, 'getContents'])->name('getContents');
            Route::get('/get-default-items', [ContainerContentController::class, 'getDefaultItems'])->name('getDefaultItems');
        });
    });
    
    // ========== الروابط المستقلة (بدون prefix) ==========
    Route::prefix('container-system')->name('container-system.')->group(function () {
        Route::get('/dashboard', [ContainerController::class, 'dashboard'])->name('dashboard');
        Route::get('/search', [ContainerController::class, 'search'])->name('search');
        Route::get('/advanced-search', [ContainerController::class, 'advancedSearch'])->name('advancedSearch');
        Route::get('/maintenance-checklist', [ContainerController::class, 'maintenanceChecklist'])->name('maintenanceChecklist');
        Route::post('/perform-maintenance', [ContainerController::class, 'performMaintenance'])->name('performMaintenance');
    });
    
});