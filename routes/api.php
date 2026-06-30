<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan; 
use Illuminate\Support\Facades\File; 
use App\Http\Controllers\Auth\AuthUserController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\HubController;
use App\Http\Controllers\WorkingTimeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ContactRequestController;
use App\Http\Controllers\DeskController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\MeetingRoomController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\RentController;
use App\Http\Controllers\RentServicesController;
use App\Http\Controllers\WorkSpaceCategoryController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::get('/clear-everything', function() {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    return response()->json([
        'status' => true, 
        'message' => 'All cache has been cleared successfully!'
    ]);
});

Route::get('/remove-storage-link', function () {
    $link = public_path('storage');
    if (file_exists($link)) {
        is_link($link) ? unlink($link) : File::deleteDirectory($link);
        return "Old storage link removed. Now try /fix-storage again.";
    }
    return "No storage link found.";
});

// مسار إنشاء الرابط الجديد
Route::get('/fix-storage', function () {
    try {
        Artisan::call('storage:link');
        return response()->json(['status' => 'success', 'message' => 'Storage link created!']);
    } catch (\Exception $e) {
        return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
    }
});


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthUserController::class, 'register']);
    Route::post('login', [AuthUserController::class, 'login']);
    Route::post('forgot-password', [AuthUserController::class, 'forgotPassword']);
    Route::post('reset-password', [AuthUserController::class, 'resetPassword']);
    Route::get('delete_account', [AuthUserController::class, 'deleteAccount']);
});

Route::prefix('auth')->middleware('auth:sanctum')->group(function () {
    Route::get('logout', [AuthUserController::class, 'logout']);
    Route::post('change-password', [AuthUserController::class, 'changePassword']);
    Route::post('completeProfile', [AuthUserController::class, 'completeProfile']);
    
    Route::get('rent/myRent', [RentController::class, 'myRent']);
    Route::get('order/myOrders', [OrderItemController::class, 'myOrders']);
    
    Route::apiResource('orders', OrderController::class);
});

Route::get('all', [HubController::class, 'allIndex']);
Route::get('allForHub/{id}', [HubController::class, 'allForHub']);
Route::apiResource('hubs', HubController::class);
Route::get('roomsBelongsToHub', [HubController::class, 'roomsBelongsToHub']);
Route::get('deskBelongsToHub/{id}', [HubController::class, 'deskBelongsToHub']);

Route::get('workSpaceCategory', [WorkSpaceCategoryController::class, 'index']);
Route::get('city', [CityController::class, 'index']);
Route::apiResource('cities', CityController::class);

Route::get('workingTime', [WorkingTimeController::class, 'index']);
Route::get('workingTimesForTheHub', [HubController::class, 'workingTimesForTheHub']);

Route::apiResource('faq', FaqController::class);
Route::apiResource('contact-request', ContactRequestController::class);
Route::apiResource('rent_services', RentServicesController::class);