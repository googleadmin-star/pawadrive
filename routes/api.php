<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\FolderApiController;
use App\Http\Controllers\API\FileApiController;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/departments/{department}/folders', [FolderApiController::class, 'index']);
    Route::get('/departments/{department}/folder-tree', [FolderApiController::class, 'tree']);
    Route::get('/folders/{folder}', [FolderApiController::class, 'show']);
    Route::post('/departments/{department}/folders', [FolderApiController::class, 'store']);
    Route::put('/folders/{folder}', [FolderApiController::class, 'update']);
    Route::delete('/folders/{folder}', [FolderApiController::class, 'destroy']);

    Route::get('/files', [FileApiController::class, 'index']);
    Route::get('/files/{file}', [FileApiController::class, 'show']);
    Route::post('/departments/{department}/files', [FileApiController::class, 'upload']);
    Route::delete('/files/{file}', [FileApiController::class, 'destroy']);
    Route::post('/files/{file}/star', [FileApiController::class, 'toggleStar']);
});
