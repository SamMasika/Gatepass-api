<?php

namespace App\Http\Controllers\Api\Report;

use App\Http\Controllers\Controller;
use App\Http\Resources\GatePassResource;
use App\Models\GatePass;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class ReportController extends Controller
{

    public function activeGatePasses(Request $request)
    {
        abort_if(!auth('api')->check(), 401, 'Unauthenticated');
        abort_if(Gate::denies('GATEPASS_ACCESS'), 403, 'Unauthorized');

        try {
            /** @var \App\Models\User $user */
            $user = auth('api')->user();

            $query = GatePass::with([
                'company',
                'visitors',
                'visitPurpose',
                'createdBy',
                'submittedBy',
                'approvedBy',
                'transactions.visitor',
                'todayTransactions'
            ]);

            /*
        |--------------------------------------------------------------------------
        | ROLE-BASED ACCESS
        |--------------------------------------------------------------------------
        */

            if ($user->hasRole('Admin')) {

                // Admin sees everything

            } elseif ($user->hasRole('Security Officer')) {

                $gate = $user->current_gate;

                if ($gate === 'GATE_2') {

                    $query->where(function ($q) use ($gate) {
                        $q->where('current_gate', $gate)
                            ->orWhere('current_gate', 'INSIDE');
                    });
                } else {

                    $query->where('current_gate', $gate);
                }
            } else {

                $query->where('created_by', $user->id);
            }

            /*
        |--------------------------------------------------------------------------
        | ACTIVE GATE PASSES
        |--------------------------------------------------------------------------
        */

            $query->whereNotIn('operation_status', [
                'COMPLETED',
                'EXPIRED'
            ])
                ->where('valid_to', '>=', now());

            /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

            if ($request->filled('search')) {

                $search = trim($request->search);

                $query->where(function ($q) use ($search) {

                    $q->where('pass_number', 'like', "%{$search}%")
                        ->orWhereHas('visitors', function ($visitor) use ($search) {

                            $visitor->where('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%")
                                ->orWhere('id_number', 'like', "%{$search}%");
                        });
                });
            }

            $data = $query->latest()
                ->paginate($request->input('size', 10));

            return $this->sendResponse(
                [
                    'data' => GatePassResource::collection($data->items()),

                    'current_page' => $data->currentPage(),
                    'from' => $data->firstItem(),
                    'to' => $data->lastItem(),
                    'per_page' => $data->perPage(),
                    'total' => $data->total(),
                    'last_page' => $data->lastPage(),

                    'links' => [
                        'first' => $data->url(1),
                        'last' => $data->url($data->lastPage()),
                        'prev' => $data->previousPageUrl(),
                        'next' => $data->nextPageUrl(),
                    ],
                ],
                $data->total() > 0
                    ? 'Active gate passes retrieved successfully.'
                    : 'No active gate passes found.'
            );
        } catch (\Throwable $e) {

            Log::error('Active gate passes retrieval failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return $this->sendError(
                'Failed to retrieve active gate passes.',
                [],
                500
            );
        }
    }
    public function dashboardCounts(Request $request)
    {
        abort_if(!auth('api')->check(), 401, 'Unauthenticated');
        abort_if(Gate::denies('GATEPASS_ACCESS'), 403, 'Unauthorized');

        try {
            /** @var \App\Models\User $user */
            $user = auth('api')->user();

            $query = GatePass::query();

            /*
        |--------------------------------------------------------------------------
        | ROLE BASED ACCESS
        |--------------------------------------------------------------------------
        */

            if ($user->hasRole('Admin')) {

                // Admin sees everything

            } elseif ($user->hasRole('Security Officer')) {

                $gate = $user->current_gate;

                $query->where(function ($q) use ($gate) {

                    // Passes currently at this gate
                    $q->where('current_gate', $gate)

                        // Passes currently INSIDE (no gate restriction needed)
                        ->orWhere('current_gate', 'INSIDE');
                });
            } else {

                $query->where('created_by', $user->id);
            }

            /*
        |--------------------------------------------------------------------------
        | DATE RANGE
        |--------------------------------------------------------------------------
        | Default = Today
        |--------------------------------------------------------------------------
        */

            $start = $request->filled('start_date')
                ? Carbon::parse($request->start_date)->startOfDay()
                : Carbon::today()->startOfDay();

            $end = $request->filled('end_date')
                ? Carbon::parse($request->end_date)->endOfDay()
                : Carbon::today()->endOfDay();

            $query->whereBetween('created_at', [$start, $end]);

            /*
        |--------------------------------------------------------------------------
        | RETURN COUNTS
        |--------------------------------------------------------------------------
        */

            return response()->json([

                'totalGatePasses' => (clone $query)->count(),

                'pending' => (clone $query)
                    ->where('workflow_status', 'PENDING_SUBMISSION')
                    ->count(),

                'approved' => (clone $query)
                    ->where('workflow_status', 'APPROVED')
                    ->count(),

                'rejected' => (clone $query)
                    ->where('workflow_status', 'REJECTED')
                    ->count(),

                'inside' => (clone $query)
                    ->where('current_gate', 'INSIDE')
                    ->count(),

                'expired' => (clone $query)
                    ->where('operation_status', 'EXPIRED')
                    ->count(),

                'entry' => (clone $query)
                    ->where('flow', 'ENTRY')
                    ->count(),

                'expiringToday' => (clone $query)
                    ->whereBetween('valid_to', [
                        Carbon::now(),
                        Carbon::now()->endOfDay()
                    ])
                    ->count(),
                'activeToday' => (clone $query)
                    ->whereNotIn('operation_status', [
                        'COMPLETED',
                        'EXPIRED'
                    ])
                    ->where('valid_to', '>=', now())->count(),

                'completed' => (clone $query)
                    ->where('operation_status', 'COMPLETED')
                    ->count(),

            ]);
        } catch (\Throwable $e) {

            Log::error('Dashboard counts failed', [
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'message' => 'Failed to retrieve dashboard counts.'
            ], 500);
        }
    }


    

}
