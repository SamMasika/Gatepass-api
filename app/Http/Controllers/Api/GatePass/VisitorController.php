<?php

namespace App\Http\Controllers\Api\GatePass;

use App\Http\Controllers\Controller;
use App\Http\Resources\VisitorResource;
use App\Models\GatePass;
use App\Models\GatePassVisitor;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class VisitorController extends Controller
{
    /**
     * List all visitors
     */
    public function index(Request $request)
    {
        abort_if(!auth('api')->check(), Response::HTTP_UNAUTHORIZED, 'Not Authenticated');
        abort_if(Gate::denies('VISITOR_ACCESS'), Response::HTTP_FORBIDDEN, 'Unauthorized');

        try {
            $query = Visitor::with('company', 'gatePasses');

            if ($request->filled('search')) {
                $query->where(function ($q) use ($request) {
                    $q->where('first_name', 'like', '%' . trim($request->search) . '%')
                        ->orWhere('last_name', 'like', '%' . trim($request->search) . '%')
                        ->orWhere('email', 'like', '%' . trim($request->search) . '%')
                        ->orWhere('phone', 'like', '%' . trim($request->search) . '%');
                });
            }

            if ($request->filled('company_id')) {
                $query->where('company_id', $request->company_id);
            }

            $visitors = $query->orderByDesc('id')
                ->paginate($request->input('size', 10));

            return $this->sendResponse(
                VisitorResource::collection($visitors)->response()->getData(true),
                $visitors->isEmpty() ? 'No visitors found' : 'Visitors retrieved',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            Log::error('Visitor index failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth('api')->id(),
                'request' => $request->all()
            ]);

            return $this->sendError('Failed to retrieve visitors', [], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function updateVisitorCompany(Request $request, $visitorId)
    {
        $request->validate([
            'company_id' => 'nullable|exists:companies,id',
        ]);

        $visitor = GatePassVisitor::findOrFail($visitorId);

        $visitor->update([
            'company_id' => $request->company_id, // can be null or selected company
        ]);

        return response()->json([
            'message' => 'Visitor company updated successfully',
            'data' => $visitor->load('company')
        ]);
    }

    public function addVisitorToGatePass(Request $request, $gatePassId)
    {
        $validated = $request->validate([
            'first_name'  => 'required|string',
            'middle_name' => 'nullable|string',
            'last_name'   => 'nullable|string',
            'phone'       => 'nullable|string',
            'id_number'   => 'nullable|string',
            'company_id'  => 'nullable|exists:companies,id',
        ]);

        $gatePass = GatePass::findOrFail($gatePassId);

        $visitor = $gatePass->visitors()->create([
            'first_name'  => $validated['first_name'],
            'middle_name' => $validated['middle_name'] ?? null,
            'last_name'   => $validated['last_name'] ?? null,
            'phone'       => $validated['phone'] ?? null,
            'id_number'   => $validated['id_number'] ?? null,

            // SAFE COMPANY ASSIGNMENT
            'company_id'  => $validated['company_id'] ?? $gatePass->company_id,
        ]);

        return response()->json([
            'message' => 'Visitor added successfully',
            'data'    => $visitor
        ]);
    }


}
