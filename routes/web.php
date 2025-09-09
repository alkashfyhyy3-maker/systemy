<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RetailFlow\CustomerRetailFlowController;
use App\Http\Controllers\RetailFlow\InvoiceRetailFlowController;
use App\Http\Controllers\RetailFlow\ProductRetailFlowController;
use App\Http\Controllers\RetailFlow\UserManagementController;
use App\Http\Controllers\WhatsAppController;
use App\Models\CustomerRetailFlow;
use App\Models\Notification;
use App\Models\WhatsappMessage;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Index');
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/retailFlow', function () {
    return Inertia::render('RetailFlow/index');
})->middleware('auth');
Route::get('/retailFlow/products', function () {
    return Inertia::render('RetailFlow/Products');
});
Route::get('/retailFlow/customers', function () {
    return Inertia::render('RetailFlow/Customers');
});
Route::get('/retailFlow/invoices', function () {
    return Inertia::render('RetailFlow/Invoices');
});
Route::get('/retailFlow/api_access', function () {
    return Inertia::render('RetailFlow/API_Access');
});

Route::get('/retailFlow/settings', function (Request $request) {
    return Inertia::render('RetailFlow/Settings', [
        'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
        'status' => session('status'),
    ]);
});

Route::get('/clubs', function () {
    return Inertia::render('clubs/index');
});
Route::get('/clubs/products', function () {
    return Inertia::render('clubs/Products');
});
Route::get('/clubs/customers', function () {
    return Inertia::render('clubs/Customers');
});
Route::get('/clubs/invoices', function () {
    return Inertia::render('clubs/Invoices');
});
Route::get('/clubs/api_access', function () {
    return Inertia::render('clubs/API_Access');
});

Route::get('/clubs/settings', function (Request $request) {
    return Inertia::render('clubs/Settings', [
        'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
        'status' => session('status'),
    ]);
});

Route::get('/admin', function () {
    return Inertia::render('admin/index');
});
Route::get('/admin/products', function () {
    return Inertia::render('admin/Products');
});
Route::get('/admin/customers', function () {
    return Inertia::render('admin/Customers');
});
Route::get('/admin/users', function () {
    return Inertia::render('admin/users');
});
Route::get('/admin/api_access', function () {
    return Inertia::render('admin/API_Access');
});


Route::get('/admin/settings', function (Request $request) {
    return Inertia::render('admin/Settings', [
        'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
        'status' => session('status'),
    ]);
});

Route::get('/whatsapp', function () {
    return Inertia::render('RetailFlow/Whatsapp');
});
Route::get('/admin/whatsapp', function () {
    return Inertia::render('admin/Whatsapp');
});

Route::get('/users',[AdminUserController::class, 'users']);
Route::get('/customers',[AdminUserController::class, 'customers']);
Route::post('/users', [AdminUserController::class, 'store'])->name("addUser");
Route::post('/users/{id}', [AdminUserController::class, 'update'])->name("users.update");
Route::delete('/users/{id}', [AdminUserController::class, 'destroy']);
Route::post('/addSubscription/{id}', [AdminUserController::class, 'addSubscription'])->name('addSubscription');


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
    Route::get('/notifications', function () {
        return  Notification::latest()->where("company_id", Auth::user()->company_id)->get();
    });

    Route::post('/notifications/read', function () {
        Notification::where('read', false)->update(['read' => true]);
        return response()->json(['message' => 'تمت قراءة الإشعار']);
    });

    //Export data pdf && Execl
    Route::get('/retailflow/export/products/pdf', [ProductRetailFlowController::class, 'exportPDF'])->name('export.products.pdf');
    Route::get('/retailflow/export/products/excel', [ProductRetailFlowController::class, 'exportExcel'])->name('export.products.excel');
    Route::get('/retailflow/export/customers/pdf', [CustomerRetailFlowController::class, 'exportPDF'])->name('export.customers.pdf');
    Route::get('/retailflow/export/customers/excel', [CustomerRetailFlowController::class, 'exportExcel'])->name('export.customers.excel');
    Route::get('/retailflow/export/invoices/pdf', [InvoiceRetailFlowController::class, 'exportInvoicesPDF'])->name('export.invoices.pdf');
    Route::get('/retailflow/export/invoices/excel', [InvoiceRetailFlowController::class, 'exportInvoicesExcel'])->name('export.invoices.excel');
    Route::get('/retailflow/export/invoice/{id}/pdf', [InvoiceRetailFlowController::class, 'exportInvoicePDF'])->name('export.invoice.pdf');

    Route::post('whatsapp/settings', [WhatsAppController::class, 'saveSettings'])->name('company.whatsapp.settings.save');
    Route::post('whatsapp/send', [WhatsAppController::class, 'sendMessage'])->name('company.whatsapp.send');
    Route::post('whatsapp/test', [WhatsAppController::class, 'testConnection'])->name('company.whatsapp.test');
});


Route::get('/api-tokens', function () {
    return Inertia::render('ApiTokens');
})->middleware('auth');





require __DIR__ . '/auth.php';
