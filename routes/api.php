<?php


use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Auth\RoleController;
use App\Http\Controllers\Api\Auth\UserController;
use App\Http\Controllers\Api\Company\CompanyController;
use App\Http\Controllers\Api\GatePass\AccessAreaController;
use App\Http\Controllers\Api\GatePass\GatePassController;
use App\Http\Controllers\Api\GatePass\VisitorController;
use App\Http\Controllers\Api\GatePass\VisitPurposeController;
use App\Http\Controllers\Api\Staff\SectionController;
use App\Http\Controllers\Api\Staff\StaffController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Authentication
Route::post('/login', [AuthController::class, 'login']);


/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:api', 'throttle:60,1'])->group(function () {

    // ---------------------------
    // Authentication
    // ---------------------------
    Route::get('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/update-password', [AuthController::class, 'updatePassword']);

    // ---------------------------
    // Users
    // ---------------------------
    Route::apiResource('users', UserController::class);
    Route::prefix('users')->group(function () {
        Route::post('/{id}/assign-role', [UserController::class, 'assignRole']);
        Route::post('/{id}/revoke-role', [UserController::class, 'revokeRole']);
        Route::patch('/{id}/toggle-status', [UserController::class, 'toggleStatus']);
    });


    // ---------------------------
    // Roles Management
    // ---------------------------
    Route::prefix('roles')->group(function () {
        Route::get('/', [RoleController::class, 'index']);                // List Roles
        Route::post('/', [RoleController::class, 'store']);               // Create Role
        Route::put('/', [RoleController::class, 'update']);               // Update Role
        Route::get('/{id}', [RoleController::class, 'view']);             // View Single Role
        Route::delete('/{id}', [RoleController::class, 'destroy']);       // Delete Role

        // Role Permissions
        Route::post('/assign-permissions', [RoleController::class, 'assignPerm']);
        Route::get('/{id}/permissions', [RoleController::class, 'rolePermissions']);
        Route::get('/{id}/permissions-not-in-role', [RoleController::class, 'permissionsNotInRole']);
        Route::delete('/{roleId}/permissions/{permissionId}', [RoleController::class, 'deleteRolePermission']);
    });

    // Get all permissions
    Route::get('/permissions', [RoleController::class, 'getPermissions']);

    // ---------------------------
    // Gate Pass Management (short prefix: gp)
    // ---------------------------
    Route::prefix('gate-passes')->group(function () {
        // Approvals
        Route::post('/{id}/approve', [GatePassController::class, 'approve']);
        Route::post('/{id}/deny', [GatePassController::class, 'deny']);
        // Gate Verification
        Route::post('/{id}/check-in', [GatePassController::class, 'checkIn']);
        Route::post('/{id}/check-out', [GatePassController::class, 'checkOut']);



        // Reports & Status
        Route::get('/status/today', [GatePassController::class, 'todayStatus']);
        Route::post('/{gatePass}/gate1/final-review', [GatePassController::class, 'sendToGate1ForFinalReview']);
        Route::post('/{gatePass}/gate1/visitors/{visitor}/approve',[GatePassController::class, 'approveVisitorAtGate1']);
        Route::post('/{gatePass}/visitors/{visitor}/check-in',[GatePassController::class, 'checkInVisitorAtGate2']);
        Route::post('/{gatePass}/visitors/{visitor}/exit',[GatePassController::class, 'startExitAtGate2']);
        Route::post('/{gatePass}/visitors/{visitor}/check-out',[GatePassController::class, 'completeExitAtGate1']);
        Route::post('/{gatePass}/visitors/{visitor}/reject',[GatePassController::class, 'rejectVisitor']);
        Route::post('/set-current-gate', [GatePassController::class, 'setCurrentGate']);
        Route::get('/active', [GatePassController::class, 'activeGatePasses']);
        Route::get('/{gatePass}', [GatePassController::class, 'show']);
        Route::get('/{id}/download-daily', [GatePassController::class, 'downloadGatePassForDate']);
        Route::post('gate-passes/{gate_pass}/reactivate', [GatePassController::class, 'reactivateOrExtendGatePass']);


        // Logs
        Route::get('/{gatePass}/tracker', [GatePassController::class, 'tracker']);
    });

    Route::apiResource('companies', CompanyController::class);
    Route::apiResource('sections', SectionController::class);
    Route::apiResource('staff', StaffController::class);
    Route::apiResource('visit-purposes', VisitPurposeController::class);
    Route::apiResource('access-areas', AccessAreaController::class);
    // Gate Pass API Resource
    Route::apiResource('gate-passes', GatePassController::class);
    Route::post('/import', [GatePassController::class, 'import']);

    Route::get('/gatepass/{id}/pdf', [GatePassController::class, 'downloadGatePass']);

    Route::patch('/visitors/{id}/company', [VisitorController::class, 'updateVisitorCompany']);
    Route::post('/gatepasses/{gatePass}/visitors', [VisitorController::class, 'addVisitorToGatePass']);

//REPORTS
Route::get('/dashboard-counts', [GatePassController::class, 'dashboardCounts']);

});
