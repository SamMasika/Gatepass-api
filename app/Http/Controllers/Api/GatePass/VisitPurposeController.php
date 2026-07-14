<?php

namespace App\Http\Controllers\Api\GatePass;

use App\Http\Controllers\Controller;
use App\Http\Resources\VisitPurposeResource;
use App\Models\VisitPurpose;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class VisitPurposeController extends Controller
{
    /**
     * LIST VISIT PURPOSES
     */
    public function index(Request $request)
    {
        $this->authorizeRequest('VISIT_PURPOSE_ACCESS');

        try {
            $query = VisitPurpose::query();

            // SEARCH
            if ($request->filled('search')) {
                $search = trim($request->search);

                $query->where('name', 'like', "%{$search}%");
            }

            $data = $query
                ->latest()
                ->paginate($request->input('size', 10));

            return $this->sendResponse(
                [
                    // Resource transformation
                    'data' => VisitPurposeResource::collection($data->items()),

                    // pagination meta
                    'current_page' => $data->currentPage(),
                    'from' => $data->firstItem(),
                    'to' => $data->lastItem(),
                    'per_page' => $data->perPage(),
                    'total' => $data->total(),
                    'last_page' => $data->lastPage(),

                    // pagination links
                    'links' => [
                        'first' => $data->url(1),
                        'last' => $data->url($data->lastPage()),
                        'prev' => $data->previousPageUrl(),
                        'next' => $data->nextPageUrl(),
                    ],
                ],
                $data->total() > 0
                    ? 'Visit purposes retrieved successfully'
                    : 'No visit purposes found',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {

            $this->logError('VisitPurpose index failed', $e, $request);

            return $this->sendError(
                'Failed to retrieve visit purposes',
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * CREATE VISIT PURPOSE
     */
    public function store(Request $request)
    {
        $this->authorizeRequest('VISIT_PURPOSE_CREATE');

        $validated = $request->validate([
            'name' => 'required|string|max:150|unique:visit_purposes,name',
        ]);

        DB::beginTransaction();

        try {
            $purpose = VisitPurpose::create($validated);

            DB::commit();

            return $this->sendResponse(
                new VisitPurposeResource($purpose),
                'Visit purpose created successfully',
                Response::HTTP_CREATED
            );
        } catch (\Throwable $e) {

            DB::rollBack();

            $this->logError('VisitPurpose store failed', $e, $request);

            return $this->sendError(
                'Failed to create visit purpose',
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * UPDATE VISIT PURPOSE
     */
    public function update(Request $request, VisitPurpose $visitPurpose)
    {
        $this->authorizeRequest('VISIT_PURPOSE_UPDATE');

        $validated = $request->validate([
            'name' => 'required|string|max:150|unique:visit_purposes,name,' . $visitPurpose->id,
        ]);

        DB::beginTransaction();

        try {
            $visitPurpose->update($validated);

            DB::commit();

            return $this->sendResponse(
                new VisitPurposeResource($visitPurpose->fresh()),
                'Visit purpose updated successfully',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {

            DB::rollBack();

            $this->logError('VisitPurpose update failed', $e, $request, [
                'visit_purpose_id' => $visitPurpose->id
            ]);

            return $this->sendError(
                'Failed to update visit purpose',
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * DELETE VISIT PURPOSE
     */
    public function destroy(VisitPurpose $visitPurpose)
    {
        $this->authorizeRequest('VISIT_PURPOSE_DELETE');

        try {
            $visitPurpose->delete();

            return $this->sendResponse(
                null,
                'Visit purpose deleted successfully',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {

            $this->logError('VisitPurpose delete failed', $e, null, [
                'visit_purpose_id' => $visitPurpose->id
            ]);

            return $this->sendError(
                'Failed to delete visit purpose',
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * AUTH CHECK
     */
    private function authorizeRequest(string $permission): void
    {
        abort_if(!auth('api')->check(), Response::HTTP_UNAUTHORIZED, 'Not Authenticated');

        abort_if(Gate::denies($permission), Response::HTTP_FORBIDDEN, 'Unauthorized');
    }

    /**
     * LOG HELPER
     */
    private function logError(string $message, \Throwable $e, $request = null, array $context = []): void
    {
        Log::error($message, array_merge([
            'error' => $e->getMessage(),
            'user_id' => auth('api')->id(),
            'request' => $request ? $request->all() : null,
        ], $context));
    }
}
