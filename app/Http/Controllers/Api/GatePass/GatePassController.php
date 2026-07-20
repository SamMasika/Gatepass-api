<?php

namespace App\Http\Controllers\Api\GatePass;

use App\Http\Controllers\Controller;
use App\Http\Resources\GatePassResource;
use App\Models\GatePass;
use App\Models\GatePassTransaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
// use PhpOffice\PhpSpreadsheet\Writer\Pdf;
// use SimpleSoftwareIO\QrCode\Facades\QrCode;

class GatePassController extends Controller
{
    public function index(Request $request)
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
        | ROLE-BASED ACCESS CONTROL
        |--------------------------------------------------------------------------
        | Admin sees ALL
        | Others see ONLY their own
        |--------------------------------------------------------------------------
        */

            if ($user->hasRole(['Admin', 'Security Officer'])) {
                // Admin sees everything
            }
            //  elseif ($user->hasRole('Security Officer')) {

            //     $gate = $user->current_gate;

            //     $query->where(function ($q) use ($gate) {

            //         // 1. Directly at this gate
            //         $q->where('current_gate', $gate)

            //             // 2. INSIDE ONLY if linked to THIS gate
            //             ->orWhere(function ($inside) use ($gate) {
            //                 $inside->where('current_gate', 'INSIDE')
            //                     ->whereHas('transactions', function ($t) use ($gate) {
            //                         $t->where('current_gate', $gate);
            //                     });
            //             })

            //             // 3. Movement at this gate
            //             ->orWhereHas('transactions', function ($t) use ($gate) {
            //                 $t->where('current_gate', $gate);
            //             });
            //     });
            // }
            else {
                // Others see only their own records
                $query->where('created_by', $user->id);
            }
            /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

            if ($request->filled('search')) {

                $search = trim($request->search);

                $query->where(function ($q) use ($search) {

                    $q->where('pass_number', 'like', "%{$search}%")
                        ->orWhere('workflow_status', 'like', "%{$search}%")
                        ->orWhere('operation_status', 'like', "%{$search}%")
                        ->orWhere('flow', 'like', "%{$search}%")
                        ->orWhereHas('visitors', function ($v) use ($search) {
                            $v->where('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%")
                                ->orWhere('id_number', 'like', "%{$search}%");
                        });
                });
            }

            /*
        |--------------------------------------------------------------------------
        | FILTERS
        |--------------------------------------------------------------------------
        */

            if ($request->filled('workflow_status')) {
                $query->where('workflow_status', $request->workflow_status);
            }

            if ($request->filled('operation_status')) {
                $query->where('operation_status', $request->operation_status);
            }

            if ($request->filled('flow')) {
                $query->where('flow', $request->flow);
            }

            /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */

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
                    ? 'Gate passes retrieved successfully'
                    : 'No gate passes found'
            );
        } catch (\Throwable $e) {

            Log::error('GatePass index failed', [
                'message' => $e->getMessage()
            ]);

            return $this->sendError(
                'Failed to retrieve gate passes',
                [],
                500
            );
        }
    }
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
                        // Currently at GATE_2 or INSIDE
                        $q->where('current_gate', $gate)
                            ->orWhere('current_gate', 'INSIDE');

                        // Has **recent/active** transactions at GATE_2 or INSIDE
                        // Adjust the sub-query as needed (e.g., latest transaction, status, timestamp)
                        $q->orWhereHas('transactions', function ($transaction) use ($gate) {
                            $transaction->whereIn('current_gate', [$gate, 'INSIDE'])
                                // Add these to make it tighter:
                                ->where('created_at', '>=', now()->subHours(8)) // or subDay()
                                // ->where('status', 'active') // if you have status
                                ->latest('id'); // or order by created_at desc if needed
                        });
                    });
                } else {
                    // For other gates - keep simple
                    $query->where('current_gate', $gate);
                }
            }
            else {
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
    /* =========================================================
     | STORE NEW GATE PASS
    ========================================================= */
    public function store(Request $request)
    {
        abort_if(!auth('api')->check(), 401, 'Unauthenticated');
        abort_if(Gate::denies('GATEPASS_CREATE'), 403, 'Unauthorized');

        $validated = $request->validate([
            'type' => 'required|in:SINGLE,GROUP',

            'company_id'       => 'required|exists:companies,id',
            'visit_purpose_id' => 'nullable|exists:visit_purposes,id',

            'valid_from' => 'required|date',
            'valid_to'   => 'nullable|date|after_or_equal:valid_from',

            'is_multi_day' => 'required|boolean',

            'time_in'    => 'nullable|date_format:H:i',
            'time_out'   => 'nullable|date_format:H:i',

            'flow'       => 'required|in:ENTRY,EXIT',

            // SINGLE
            'first_name'    => 'required_if:type,SINGLE|string|max:100',
            'middle_name'   => 'nullable|string|max:100',
            'last_name'     => 'required_if:type,SINGLE|string|max:100',
            'visitor_phone' => 'nullable|string|max:20',
            'visitor_email' => 'nullable|email|max:255',
            'id_number'     => 'nullable|string|max:100',

            // GROUP
            'visitors'   => 'required_if:type,GROUP|array',
            'visitors.*.first_name' => 'required_with:visitors|string|max:100',
            'visitors.*.last_name'  => 'nullable|string|max:100',
            'visitors.*.phone'      => 'nullable|string|max:20',
            'visitors.*.id_number'  => 'nullable|string|max:100',

            'contact_person'  => 'nullable|string|max:255',
            'contact_mobile'   => 'nullable|string|max:20',

            'authorized_areas'   => 'nullable|array',
            'authorized_areas.*' => 'exists:access_areas,id',
        ]);

        DB::beginTransaction();

        try {

            /*
        |----------------------------------------------------
        | NORMALIZE DATE LOGIC
        |----------------------------------------------------
        */
            $validFrom = $validated['valid_from'];

            $isMultiDay = filter_var($validated['is_multi_day'], FILTER_VALIDATE_BOOLEAN);

            $validTo = $isMultiDay
                ? ($validated['valid_to'] ?? $validFrom)
                : $validFrom;
            /*
        |----------------------------------------------------
        | CREATE GATE PASS
        |----------------------------------------------------
        */
            $gatePass = GatePass::create([
                'type' => $validated['type'],
                'company_id'       => $validated['company_id'],
                'visit_purpose_id' => $validated['visit_purpose_id'] ?? null,

                'valid_from' => $validFrom,
                'valid_to'   => $validTo,

                'time_in'  => $validated['time_in'] ?? null,
                'time_out' => $validated['time_out'] ?? null,

                'flow' => $validated['flow'],

                'pass_number' => GatePass::generatePassNumber(),
                'created_by'  => auth('api')->id(),

                'workflow_status'  => 'PENDING_SUBMISSION',
                'operation_status'  => 'PENDING',
                'is_multi_day' => $isMultiDay,

                'expiry_at' => Carbon::parse($validTo . ' ' . ($validated['time_out'] ?: '23:59:59')),

                'contact_person' => $validated['contact_person'] ?? null,
                'contact_mobile' => $validated['contact_mobile'] ?? null,
            ]);

            /*
        |----------------------------------------------------
        | ATTACH VISITORS
        |----------------------------------------------------
        */
            if ($validated['type'] === 'SINGLE') {

                $gatePass->visitors()->create([
                    'first_name'  => $validated['first_name'],
                    'middle_name' => $validated['middle_name'] ?? null,
                    'last_name'   => $validated['last_name'],
                    'phone'       => $validated['visitor_phone'] ?? null,
                    'email'       => $validated['visitor_email'] ?? null,
                    'id_number'   => $validated['id_number'] ?? null,
                    'company_id'       => $validated['company_id'],
                ]);
            }

            if ($validated['type'] === 'GROUP') {

                if (empty($validated['visitors'])) {
                    return $this->sendError(
                        'Visitors list cannot be empty for GROUP type',
                        [],
                        422
                    );
                }

                foreach ($validated['visitors'] as $visitor) {

                    $gatePass->visitors()->create([
                        'first_name' => $visitor['first_name'],
                        'middle_name' => $visitor['middle_name'] ?? null,
                        'last_name'  => $visitor['last_name'] ?? null,
                        'phone'      => $visitor['phone'] ?? null,
                        'id_number'  => $visitor['id_number'] ?? null,
                        'company_id'       => $validated['company_id'],
                    ]);
                }
            }

            if (!empty($validated['authorized_areas'])) {
                $gatePass->accessAreas()->sync($validated['authorized_areas']);
            }

            /*
        |----------------------------------------------------
        | LOG ACTION
        |----------------------------------------------------
        */
            $this->logAction(
                $gatePass,
                'CREATED',
                null,
                'PENDING_SUBMISSION',
                null,
                'Gate pass created (' . $validated['type'] . ')'
            );

            DB::commit();

            return $this->sendResponse(
                new GatePassResource($gatePass->load('visitors')),
                'Gate pass created successfully',
                201
            );
        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Gate Pass Creation Failed', [
                'message' => $e->getMessage(),
            ]);

            return $this->sendError(
                'Failed to create gate pass',
                $e->getMessage(),
                500
            );
        }
    }


    /* =========================================================
     | SHOW SINGLE GATE PASS
    ========================================================= */
    public function show(GatePass $gatePass)
    {
        abort_if(Gate::denies('GATEPASS_ACCESS'), 403);   // Use SHOW permission

        // Load all related data
        $gatePass->load([
            'company',
            'staff',
            'createdBy',
            'submittedBy',
            'approvedBy',
            'visitors',
            'accessAreas',
            'visitPurpose',
            'transactions.visitor',           // All transactions with visitor details
            'transactions.approver',
            'transactions.checkinUser',
            'transactions.checkoutUser',
        ]);

        // Group transactions by date (Perfect for multi-day passes)
        $dailyTransactions = $gatePass->transactions()
            ->with(['visitor', 'approver', 'checkinUser', 'checkoutUser'])
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get()
            ->groupBy('transaction_date')
            ->map(function ($transactions, $date) {
                return [
                    'date'           => $date,
                    'formatted_date' => Carbon::parse($date)->format('d M Y'),
                    'day_of_week'    => Carbon::parse($date)->format('l'),
                    'total_visitors' => $transactions->count(),
                    'transactions'   => $transactions->map(function ($t) {
                        return [
                            'id'              => $t->id,
                            'visitor_id'      => $t->visitor_id,
                            'visitor'         => $t->visitor,
                            'checkin_status'  => $t->checkin_status,
                            'checkout_status' => $t->checkout_status,
                            'current_gate'    => $t->current_gate,

                            'checkin_at'      => $t->checkin_at?->format('H:i:s'),
                            'checkout_at'     => $t->checkout_at?->format('H:i:s'),

                            'approved_by'     => $t->approver?->name ?? null,
                            'checkin_by'      => $t->checkinUser?->name ?? null,
                            'checkout_by'     => $t->checkoutUser?->name ?? null,

                            'created_at'      => $t->created_at?->format('Y-m-d H:i'),
                        ];
                    })
                ];
            })
            ->values();


        return $this->sendResponse([
            'gate_pass'         => new GatePassResource($gatePass),
            'daily_transactions' => $dailyTransactions,
            'total_days'        => $dailyTransactions->count(),
            'is_multi_day'      => $gatePass->is_multi_day,
            'valid_from'        => $gatePass->valid_from,
            'valid_to'          => $gatePass->valid_to,
        ], 'Gate pass details retrieved successfully');
    }
    /**
     * Generate PDF Gate Pass for a specific day (especially useful for multi-day passes)
     */
    public function downloadGatePassForDate(Request $request, $id)
    {
        try {

            $gatePass = GatePass::with([
                'visitors',
                'accessAreas',
                'company',
                'visitPurpose',
                'transactions.visitor'
            ])->find($id);

            if (!$gatePass) {
                return response()->json([
                    'message' => 'The selected gate pass could not be found.'
                ], 404);
            }

            $request->validate([
                'date' => [
                    'required',
                    'date',
                    'after_or_equal:' . $gatePass->valid_from,
                    'before_or_equal:' . $gatePass->valid_to,
                ]
            ], [
                'date.required' => 'Please select the transaction date.',
                'date.date' => 'The selected date is invalid.',
                'date.after_or_equal' => 'The selected date is before the gate pass validity period.',
                'date.before_or_equal' => 'The selected date is after the gate pass expiry date.',
            ]);

            $targetDate = Carbon::parse($request->date)->toDateString();

            $dayTransactions = $gatePass->transactions()
                ->whereDate('transaction_date', $targetDate)
                ->with('visitor')
                ->get();

            if ($dayTransactions->isEmpty()) {
                return response()->json([
                    'message' => 'No visitor transactions were found for ' .
                        Carbon::parse($targetDate)->format('d M Y') . '.'
                ], 404);
            }

            $qrGenerator = new \SimpleSoftwareIO\QrCode\Generator();

            $qrData = json_encode([
                'gate_pass_id' => $gatePass->id,
                'date' => $targetDate,
                'pass_number' => $gatePass->pass_number,
            ]);

            $qr = base64_encode(
                $qrGenerator->format('png')
                    ->size(160)
                    ->generate($qrData)
            );

            $fileName = str_replace(
                ['/', '\\'],
                '-',
                $gatePass->pass_number
            ) . "-{$targetDate}";

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.gatepass-daily', [
                'gatePass' => $gatePass,
                'date' => Carbon::parse($targetDate),
                'transactions' => $dayTransactions,
                'qr' => $qr,
                'isDaily' => true,
            ]);

            return $pdf->stream("gatepass-{$fileName}.pdf");
        } catch (\Illuminate\Validation\ValidationException $e) {

            return response()->json([
                'message' => collect($e->errors())->flatten()->first()
            ], 422);
        } catch (\Exception $e) {

            \Log::error('Daily Gate Pass Download Error', [
                'gate_pass_id' => $id,
                'date' => $request->date,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'message' => 'An unexpected error occurred while generating the daily gate pass PDF. Please try again later.'
            ], 500);
        }
    }
    /* =========================================================
     | APPROVE GATE PASS
    ========================================================= */
    public function sendToGate1ForFinalReview(GatePass $gatePass)
    {
        abort_if(
            $gatePass->workflow_status !== 'PENDING_SUBMISSION' ||
                $gatePass->operation_status === 'EXPIRED',
            403,
            'Only gate passes under review and not expired can be approved'
        );

        DB::beginTransaction();

        try {

            $oldWorkflowStatus = $gatePass->workflow_status;
            $oldOperationStatus = $gatePass->operation_status;

            $gatePass->update([
                'workflow_status' => 'FINAL_REVIEW',
                'operation_status' => 'ACTIVE',
                'approved_by'  => auth('api')->id(),
                'approved_at'  => now(),
                'current_gate' => 'GATE_1',
                'flow' => 'ENTRY',
            ]);

            $this->logAction(
                $gatePass,
                'FINAL_REVIEW',
                $oldWorkflowStatus,
                'FINAL_REVIEW',
                'GATE_1',
                'Gate pass approved'
            );

            DB::commit();

            return $this->sendResponse(
                new GatePassResource($gatePass),
                'Gate pass  approved successfully'
            );
        } catch (\Exception $e) {

            DB::rollBack();

            return $this->sendError(
                'Approval failed',
                $e->getMessage(),
                500
            );
        }
    }

    public function approveVisitorAtGate1(GatePass $gatePass, $visitorId)
    {
        abort_if(
            $gatePass->current_gate !== 'GATE_1' ||
                $gatePass->operation_status === 'EXPIRED',
            403,
            'Not in Gate 1 stage or gate pass expired'
        );

        $visitor = $gatePass->visitors()->where('id', $visitorId)->first();

        if (!$visitor) {
            abort(404, 'Visitor not found for this gate pass');
        }

        DB::beginTransaction();

        try {

            $transaction = GatePassTransaction::firstOrCreate(
                [
                    'gate_pass_id' => $gatePass->id,
                    'visitor_id' => $visitorId,
                    'transaction_date' => now()->toDateString(),
                ]
            );

            $transaction->update([
                'approved_by' => auth('api')->id(),
                'approved_at' => now(),
                'checkin_status' => 'APPROVED',
                'current_gate' => 'GATE_2',
                    'flow' => 'ENTRY',
            ]);
            $this->syncGate1Status($gatePass);

            DB::commit();

            return $this->sendResponse(
                new GatePassResource($gatePass->load('visitors')),
                'Visitor approved at Gate 1'
            );
        } catch (\Exception $e) {

            DB::rollBack();

            return $this->sendError('Approval failed', $e->getMessage(), 500);
        }
    }
    public function syncGate1Status(GatePass $gatePass)
    {
        $today = now()->toDateString();

        $transactions = GatePassTransaction::where('gate_pass_id', $gatePass->id)
            ->where('transaction_date', $today)
            ->get();

        $total = $gatePass->visitors()->count();
        $activeStatuses = [
            'APPROVED',
            'CHECKED_IN',
            'EXITING',
            'CHECKED_OUT'
        ];
        $approved = $transactions->whereIn('checkin_status', $activeStatuses)->count();
        $rejected = $transactions->where('checkin_status', 'REJECTED')->count();

        if ($approved === 0 && $rejected === 0) {
            $status = 'IN_REVIEW';
        } elseif ($approved < $total) {
            $status = 'PARTIALLY_APPROVED';
        } else {
            $status = 'APPROVED';
        }

        $gatePass->update([
            'workflow_status' => $status,
            'current_gate' => $status === 'APPROVED' ? 'GATE_2' : 'GATE_1',
        ]);
    }


    public function checkInVisitorAtGate2(GatePass $gatePass, $visitorId)
    {
        abort_if(
            $gatePass->operation_status === 'EXPIRED',
            403,
            'Not in Gate 2 stage or gate pass expired'
        );

        $visitor = $gatePass->visitors()->where('id', $visitorId)->first();

        if (!$visitor) {
            abort(404, 'Visitor not found for this gate pass');
        }

        DB::beginTransaction();

        try {

            $transaction = GatePassTransaction::where([
                'gate_pass_id' => $gatePass->id,
                'visitor_id' => $visitorId,
                'transaction_date' => now()->toDateString(),
            ])->first();

            abort_if(!$transaction, 403, 'No transaction found for today');

            abort_if(
                $transaction->checkin_status !== 'APPROVED',
                403,
                'Visitor not approved for Gate 2 entry'
            );

            $transaction->update([
                'checkin_status' => 'CHECKED_IN',
                'current_gate' => 'INSIDE',
                'checkin_by' => auth('api')->id(),
                'checkin_at' => now(),
            ]);

            // CORRECT FIX HERE
            $this->syncGate2Status($gatePass);

            DB::commit();

            return $this->sendResponse(
                new GatePassResource($gatePass->load('visitors')),
                'Visitor successfully checked in at Gate 2'
            );
        } catch (\Exception $e) {

            DB::rollBack();

            return $this->sendError('Check-in failed', $e->getMessage(), 500);
        }
    }
    public function syncGate2Status(GatePass $gatePass)
    {
        $today = now()->toDateString();

        $transactions = GatePassTransaction::where('gate_pass_id', $gatePass->id)
            ->where('transaction_date', $today)
            ->get();

        $total = $gatePass->visitors()->count();

        if ($total === 0) {
            return;
        }

        $approvedCount = $transactions->whereIn('checkin_status', [
            'APPROVED',
            'CHECKED_IN',
            'EXITING',
            'CHECKED_OUT',
        ])->count();

        $insideCount = $transactions->whereIn('checkin_status', [
            'CHECKED_IN',
            'EXITING',
            'CHECKED_OUT',
        ])->count();

        if ($insideCount === $total) {

            // Everyone has already entered
            $status = 'CHECKED_IN';
        } elseif ($approvedCount === $total) {

            // Everyone approved but some haven't entered
            $status = 'PARTIALLY_CHECKED_IN';
        } elseif ($approvedCount > 0) {

            // Some approved, some not approved
            $status = 'PARTIALLY_APPROVED';
        } else {

            $status = 'IN_REVIEW';
        }

        $updateData = [
            'workflow_status' => $status,
        ];

        if ($insideCount === $total) {
            $updateData['current_gate'] = 'INSIDE';
        }

        $gatePass->update($updateData);
    }
    public function startExitAtGate2(GatePass $gatePass, $visitorId)
    {
        abort_if(
            $gatePass->operation_status === 'EXPIRED',
            403,
            'Not in exit stage or gate pass expired'
        );

        $transaction = GatePassTransaction::where([
            'gate_pass_id' => $gatePass->id,
            'visitor_id' => $visitorId,
            'transaction_date' => now()->toDateString(),
        ])->first();

        abort_if(!$transaction, 404, 'Transaction not found');

        abort_if($transaction->checkin_status !== 'CHECKED_IN', 403, 'Visitor not inside');

        DB::beginTransaction();

        try {

            // ONLY update visitor state
            $transaction->update([
                'checkin_status' => 'EXITING',
                'current_gate' => 'GATE_1',
            ]);

            // IMPORTANT: recalc full gate state
            $this->syncExitStatus($gatePass);

            DB::commit();

            return $this->sendResponse(
                $transaction,
                'Exit started successfully'
            );
        } catch (\Exception $e) {

            DB::rollBack();

            return $this->sendError('Exit start failed', $e->getMessage(), 500);
        }
    }
    private function syncExitStatus(GatePass $gatePass)
    {
        $today = today()->toDateString();

        $transactions = GatePassTransaction::where('gate_pass_id', $gatePass->id)
            ->where('transaction_date', $today)
            ->get();

        $total = $gatePass->visitors()->count();

        $checkedIn  = $transactions->where('checkin_status', 'CHECKED_IN')->count();
        $exiting    = $transactions->where('checkin_status', 'EXITING')->count();
        $checkedOut = $transactions->where('checkin_status', 'CHECKED_OUT')->count();

        // Visitors that have reached inside status at least
        $insideOrBeyond = $checkedIn + $exiting + $checkedOut;
        $exitingorBeyond = $exiting  + $checkedOut;

        /*
    |--------------------------------------------------------------------------
    | ALL VISITORS CHECKED OUT
    |--------------------------------------------------------------------------
    */
        if ($exitingorBeyond === $total) {

            $gatePass->update([
                'workflow_status' => 'CHECKED_OUT',
                'current_gate'    => 'GATE_1',
            ]);

            return;
        }

        /*
    |--------------------------------------------------------------------------
    | PARTIAL CHECK OUT
    | Everyone has reached inside stage,
    | but some are exiting/checked out while others remain inside.
    |--------------------------------------------------------------------------
    */
        if (
            $insideOrBeyond === $total &&
            ($exiting > 0 || $checkedOut > 0)
        ) {

            $gatePass->update([
                'workflow_status' => 'PARTIALLY_CHECKED_OUT',
            ]);

            return;
        }

        /*
    |--------------------------------------------------------------------------
    | NOT EVERYONE IS INSIDE YET
    |--------------------------------------------------------------------------
    */
        $gatePass->update([
            'workflow_status' => 'PARTIALLY_APPROVED',
        ]);
    }

    public function completeExitAtGate1(GatePass $gatePass, $visitorId)
    {
        DB::beginTransaction();

        try {

            $transaction = GatePassTransaction::where([
                'gate_pass_id' => $gatePass->id,
                'visitor_id' => $visitorId,
                'transaction_date' => now()->toDateString(),
            ])->first();

            if (!$transaction) {
                return $this->sendError('Transaction not found', [], 404);
            }

            if ($transaction->checkout_status === 'CHECKED_OUT') {
                return $this->sendError('Visitor already checked out', [], 400);
            }

            // FINAL EXIT UPDATE
            $transaction->update([
                'checkout_status' => 'CHECKED_OUT',
                'checkout_by' => auth('api')->id(),
                'checkout_at' => now(),

                // IMPORTANT: visitor is no longer inside
                'current_gate' => null,
            ]);

            DB::commit();

            // refresh before sync
            $gatePass->refresh();

            $this->autoCompleteGatePass($gatePass);

            return $this->sendResponse($transaction, 'Visitor fully exited');
        } catch (\Exception $e) {

            DB::rollBack();

            return $this->sendError('Exit failed', $e->getMessage(), 500);
        }
    }
    public function autoCompleteGatePass(GatePass $gatePass)
    {
        $today = now()->toDateString();

        $transactions = GatePassTransaction::where('gate_pass_id', $gatePass->id)
            ->where('transaction_date', $today)
            ->get();

        $total = $gatePass->visitors()->count();

        if ($total === 0) {
            return;
        }

        $approved   = $transactions->where('checkin_status', 'APPROVED')->count();
        $checkedIn  = $transactions->where('checkin_status', 'CHECKED_IN')->count();
        $exiting    = $transactions->where('checkin_status', 'EXITING')->count();
        $checkedOut = $transactions->where('checkout_status', 'CHECKED_OUT')->count();

        /*
    |--------------------------------------------------------------------------
    | COMPLETED (EVERYONE OUT)
    |--------------------------------------------------------------------------
    */
        if ($checkedOut === $total) {

            $status = 'COMPLETED';
        }

        /*
    |--------------------------------------------------------------------------
    | PARTIALLY EXITED
    |--------------------------------------------------------------------------
    */ elseif (
            $checkedOut !== $total &&   //  critical fix
            $exiting === $total
        ) {

            $status = 'PARTIALLY_EXITED';
        }
        /*
    |--------------------------------------------------------------------------
    | CHECKED IN (ALL INSIDE)
    |--------------------------------------------------------------------------
    */ elseif ($checkedIn === $total) {

            $status = 'CHECKED_IN';
        }

        /*
    |--------------------------------------------------------------------------
    | PARTIALLY APPROVED
    |--------------------------------------------------------------------------
    */ elseif (
            $approved > 0 &&
            $approved < $total &&
            $checkedIn === 0 &&
            $exiting === 0 &&
            $checkedOut === 0
        ) {
            $status = 'PARTIALLY_APPROVED';
        }
        /*
    |--------------------------------------------------------------------------
    | NO VALID STATE MATCH
    |--------------------------------------------------------------------------
    | Do nothing instead of forcing IN_REVIEW
    */ else {
            return;
        }

        $gatePass->update([
            'workflow_status' => $status,
            'current_gate' => $checkedOut === $total ? null : 'GATE_1',
        ]);
    }
    public function rejectVisitor(GatePass $gatePass, $visitorId)
    {
        $currentGate = $gatePass->current_gate;

        // Allow rejection only at valid stages
        abort_if(
            !in_array($currentGate, ['GATE_1', 'GATE_2']),
            403,
            'Visitor cannot be rejected at this stage'
        );

        DB::beginTransaction();

        try {

            $transaction = GatePassTransaction::firstOrCreate([
                'gate_pass_id' => $gatePass->id,
                'visitor_id' => $visitorId,
                'transaction_date' => now()->toDateString(),
            ]);

            if ($currentGate === 'GATE_1') {

                $transaction->update([
                    'checkin_status'   => 'REJECTED',
                    'rejection_stage'  => 'GATE_1',
                    'current_gate'     => null,
                ]);
            } elseif ($currentGate === 'GATE_2') {

                $transaction->update([
                    'checkout_status'  => 'REJECTED',
                    'rejection_stage'  => 'GATE_2',
                    'current_gate'     => null,
                ]);
            }

            DB::commit();

            return $this->sendResponse(
                $transaction,
                'Visitor rejected successfully at ' . $currentGate
            );
        } catch (\Exception $e) {

            DB::rollBack();

            return $this->sendError(
                'Rejection failed',
                $e->getMessage(),
                500
            );
        }
    }



    public function destroy(GatePass $gatePass)
    {
        abort_if(Gate::denies('GATEPASS_DELETE'), 403);

        DB::beginTransaction();

        try {

            $this->logAction(
                $gatePass,
                'DELETED',
                $gatePass->workflow_status,
                $gatePass->operation_status,
                null,
                'Gate pass deleted'
            );

            $gatePass->delete();

            DB::commit();

            return $this->sendResponse(
                null,
                'Gate pass deleted successfully'
            );
        } catch (\Exception $e) {

            DB::rollBack();

            return $this->sendError(
                'Delete failed',
                $e->getMessage(),
                500
            );
        }
    }



    /* =========================================================
     | LOG ACTIONS
    ========================================================= */
    private function logAction(
        GatePass $gatePass,
        $action,
        $from = null,
        $to = null,
        $gate = null,
        $remarks = null
    ) {

        if (!$gatePass->logs()) {
            return;
        }

        $gatePass->logs()->create([
            'user_id'     => auth('api')->id(),
            'action'      => $action,
            'from_status' => $from,
            'to_status'   => $to,
            'gate'        => $gate,
            'remarks'     => $remarks,
        ]);
    }


    public function downloadGatePass($id)
    {
        $gatePass = GatePass::with([
            'visitors',
            'accessAreas',
            'company',
            'visitPurpose'
        ])->findOrFail($id);

        // Generate QR
        /** @var \SimpleSoftwareIO\QrCode\Generator $qrGenerator */
        $qrGenerator = new \SimpleSoftwareIO\QrCode\Generator();
        $qr = base64_encode(
            $qrGenerator->format('png')
                ->size(120)
                ->generate($gatePass->id)
        );

        //  SAFE FILENAME (REMOVE / \)
        $fileName = str_replace(['/', '\\'], '-', $gatePass->pass_number);

        $pdf = Pdf::loadView('pdf.gatepass', [
            'gatePass' => $gatePass,
            'qr' => $qr
        ]);

        return $pdf->stream('gatepass-' . $fileName . '.pdf');
    }

    public function setCurrentGate(Request $request)
    {
        $request->validate([
            'gate' => 'required|in:GATE_1,GATE_2,INSIDE'
        ]);
        /** @var \App\Models\User $user */
        $user = auth('api')->user();

        try {

            // Prevent switching before 4 hours
            if ($user->gate_changed_at) {

                $hoursPassed = now()->diffInHours($user->gate_changed_at);

                if ($hoursPassed < 4) {

                    $remainingHours = 4 - $hoursPassed;

                    return response()->json([
                        'status'  => false,
                        'message' => "You can switch gates after {$remainingHours} more hour(s)."
                    ], 422);
                }
            }

            $user->update([
                'current_gate'    => $request->gate,
                'gate_changed_at' => now(),
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Current gate updated successfully.',
                'data'    => [
                    'current_gate'    => $user->current_gate,
                    'gate_changed_at' => $user->gate_changed_at,
                ]
            ]);
        } catch (\Throwable $e) {

            return response()->json([
                'status'  => false,
                'message' => 'Failed to update current gate.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
    /**
     * Reactivate or Extend an EXPIRED or COMPLETED Gate Pass
     * Returns it to PENDING_SUBMISSION stage (initial state)
     */
    public function reactivateOrExtendGatePass(Request $request, GatePass $gatePass)
    {
        abort_if(!auth('api')->check(), 401, 'Unauthenticated');
        abort_if(Gate::denies('GATEPASS_ACCESS'), 403, 'Unauthorized');

        // Only EXPIRED or COMPLETED passes can be reactivated
        abort_if(
            !in_array($gatePass->operation_status, ['EXPIRED', 'COMPLETED']),
            403,
            'Only EXPIRED or COMPLETED gate passes can be reactivated or extended.'
        );

        $validated = $request->validate([
            'valid_from'   => 'required|date|after_or_equal:today',
            'valid_to'     => 'required|date|after_or_equal:valid_from',
            'time_in'      => 'nullable|date_format:H:i',
            'time_out'     => 'nullable|date_format:H:i',
            'is_multi_day' => 'boolean',
            'remarks'      => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();

        try {
            $oldOperationStatus = $gatePass->operation_status;
            $oldValidTo         = $gatePass->valid_to;

            $isMultiDay = $validated['is_multi_day'] ?? $gatePass->is_multi_day;

            // Reset Gate Pass to initial state
            $gatePass->update([
                'valid_from'       => $validated['valid_from'],
                'valid_to'         => $validated['valid_to'],
                'time_in'          => $validated['time_in'] ?? $gatePass->time_in,
                'time_out'         => $validated['time_out'] ?? $gatePass->time_out,
                'is_multi_day'     => $isMultiDay,

                'expiry_at'        => Carbon::parse($validated['valid_to']
                    . ' ' . ($validated['time_out'] ?? '23:59:59')),

                // Reset to initial stage
                'workflow_status'  => 'PENDING_SUBMISSION',
                'operation_status' => 'PENDING',
                'current_gate'     => null,           // No gate yet

                'approved_by'      => null,
                'approved_at'      => null,
            ]);

            // Reset all previous transactions (recommended for clean reactivation)
            GatePassTransaction::where('gate_pass_id', $gatePass->id)
                ->update([
                    'checkin_status'   => null,
                    'checkout_status'  => null,
                    'current_gate'     => null,
                    'approved_by'      => null,
                    'approved_at'      => null,
                    'checkin_by'       => null,
                    'checkin_at'       => null,
                    'checkout_by'      => null,
                    'checkout_at'      => null,
                ]);

            // Log the action
            $this->logAction(
                $gatePass,
                'REACTIVATED',
                $oldOperationStatus,
                'PENDING_SUBMISSION',
                null,
                $validated['remarks'] ?? "Gate pass reactivated and extended from {$oldValidTo} to {$validated['valid_to']}"
            );

            DB::commit();

            // Return fresh data with relationships
            $gatePass->load([
                'company',
                'visitors',
                'visitPurpose',
                'transactions.visitor',
                'todayTransactions'
            ]);

            return $this->sendResponse(
                new GatePassResource($gatePass),
                'Gate pass successfully reactivated and moved back to PENDING_SUBMISSION.',
                200
            );
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Gate Pass Reactivation Failed', [
                'gate_pass_id' => $gatePass->id,
                'message'      => $e->getMessage(),
            ]);

            return $this->sendError(
                'Failed to reactivate gate pass',
                $e->getMessage(),
                500
            );
        }
    }
}
