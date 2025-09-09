<?php

use App\Http\Controllers\RetailFlow\CustomerRetailFlowController;
use App\Http\Controllers\RetailFlow\InvoiceRetailFlowController;
use App\Http\Controllers\RetailFlow\ProductRetailFlowController;
use App\Http\Controllers\RetailFlow\UserManagementController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::post('/login-token', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (!auth()->attempt($request->only('email', 'password'))) {
        return response()->json(['message' => 'Invalid login details'], 401);
    }

    $user = User::where('email', $request->email)->first();

    $token = $user->createToken('api-token')->plainTextToken;

    return response()->json([
        'token' => $token,
        'user' => $user,
    ]);
});


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/productretailFlow', [ProductRetailFlowController::class, 'index']);
    Route::post('/productretailFlow', [ProductRetailFlowController::class, 'store']);
    Route::post('/productretailFlow/{id}', [ProductRetailFlowController::class, 'update']);
    Route::delete('/productretailFlow/{id}', [ProductRetailFlowController::class, 'destroy']);

    Route::get('/customerretailFlow', [CustomerRetailFlowController::class, 'index']);
    Route::post('/customerretailFlow', [CustomerRetailFlowController::class, 'store']);
    Route::post('/customerretailFlow/{id}', [CustomerRetailFlowController::class, 'update']);
    Route::delete('/customerretailFlow/{id}', [CustomerRetailFlowController::class, 'destroy']);

    Route::get('/invoiceretailFlow', [InvoiceRetailFlowController::class, 'index']);
    Route::post('/invoiceretailFlow', [InvoiceRetailFlowController::class, 'store']);
    Route::post('/invoiceretailFlow/{id}', [InvoiceRetailFlowController::class, 'update']);
    Route::delete('/invoiceretailFlow/{id}', [InvoiceRetailFlowController::class, 'destroy']);
        Route::middleware('SuperAdmin')->group(function () {
            Route::get('retailflow/users', [UserManagementController::class, 'index']);
            Route::post('retailflow/users', [UserManagementController::class, 'store']);
            Route::delete('retailflow/users/{user}', [UserManagementController::class, 'destroy']);
            });
});


Route::post('/logout-token', function (Request $request) {
    $request->user()->currentAccessToken()->delete();
    return response()->json(['message' => 'Token revoked']);
});




