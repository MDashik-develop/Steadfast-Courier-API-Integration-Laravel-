<?php



    Route::post('bulk-courier/{slug}', [OrderController::class,'bulk_courier'])->name('admin.bulk_courier');