<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\UploadController;
use App\Http\Controllers\NewPasswordController;
use App\Http\Controllers\PasswordResetLinkController;
use App\Http\Controllers\Api\ClientController;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\FreelancerController;
use App\Http\Controllers\Api\ProfileController;
use App\Models\Project;
use App\Http\Controllers\Api\InvoicePaymentController;
use App\Http\Controllers\Api\StripeWebhookController;
use App\Http\Controllers\Api\AttachmentController;

// Protected routes (token-based auth)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/logout', [AuthController::class, 'logout']);

     // Project routes
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::post('/projects', [ProjectController::class, 'store']);
    Route::get('/projects/{project}', [ProjectController::class, 'show']);
    Route::put('/projects/{project}', [ProjectController::class, 'update']);
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy']);
    Route::get('/projects/client/{client}', [ProjectController::class, 'projectsByClient']);
    Route::get('/projects/freelancer/{freelancer}', [ProjectController::class, 'projectsByFreelancer']);

    // Invoice routes
    // Route::get('/invoices', [InvoiceController::class, 'index']);
    // Route::post('/invoices', [InvoiceController::class, 'store']);
    // Route::get('/invoices/{invoice}', [InvoiceController::class, 'show']);
    // Route::put('/invoices/{invoice}', [InvoiceController::class, 'update']);
    // Route::delete('/invoices/{invoice}', [InvoiceController::class, 'destroy']);

    // Message routes
    // Route::get('/messages', [MessageController::class, 'index']);
    // Route::post('/messages', [MessageController::class, 'store']);
    Route::get('/projects/{project}/messages', [MessageController::class, 'index']);
    Route::post('/projects/{project}/messages', [MessageController::class, 'store']);
    Route::get('/attachments/{attachment}', [AttachmentController::class, 'download'])->name('attachments.download');
    Route::get('/attachments/{attachment}/signed', [AttachmentController::class, 'signedUrl'])->name('attachments.signed');

    // Upload routes
    Route::post('/uploads', [UploadController::class, 'store']);

    // Client routes
    Route::get('/clients', [ClientController::class, 'index']);

    // Freelancer routes
    Route::get('/freelancers', [FreelancerController::class, 'index']);

     Route::get('/freelancers/{freelancer}/projects', function ($freelancerId) {
        return Project::where('freelancer_id', $freelancerId)->get(['id', 'name']);
    });

    // Profile routes
    Route::put('/profile', [ProfileController::class, 'update']);

    // Invoice routes
    Route::apiResource('invoices', InvoiceController::class);

    // Payment Routes
    Route::post('/invoices/{invoice}/pay', [InvoicePaymentController::class, 'pay']);
    Route::post('/invoices/{invoice}/mark-paid', [InvoicePaymentController::class, 'markPaid']);

    // Onboarding
    Route::post('/onboarding/complete', [AuthController::class, 'completeOnboarding']);
    Route::put('/users/{id}', [AuthController::class, 'update']);
});

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/invite', [AuthController::class, 'invite']);
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store']);
Route::post('/reset-password', [NewPasswordController::class, 'store']);
Route::get('/test', function () {
    return response()->json([
        'message' => 'Hello from Laravel API!',
    ]);
});

Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle']);