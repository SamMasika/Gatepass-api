<?php

namespace App\Http\Controllers\Api\GatePass;

use App\Http\Controllers\Controller;
use App\Http\Resources\AccessAreaResource;
use App\Models\AccessArea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class AccessAreaController extends Controller
{
    /**
     * Display Access Areas
     */
    public function index(Request $request)
    {
        $this->authorizeRequest('AREA_ACCESS');

        try {

            $query = AccessArea::query();

            if ($request->filled('search')) {

                $search = trim($request->search);

                $query->where(function ($q) use ($search) {

                    $q->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('code', 'LIKE', "%{$search}%")
                        ->orWhere('description', 'LIKE', "%{$search}%");
                });
            }

            $areas = $query
                ->orderBy('name')
                ->paginate($request->integer('size', 10));

            return $this->sendResponse(
                [
                    'data' => AccessAreaResource::collection($areas->items()),

                    'current_page' => $areas->currentPage(),
                    'from'         => $areas->firstItem(),
                    'to'           => $areas->lastItem(),
                    'per_page'     => $areas->perPage(),
                    'total'        => $areas->total(),
                    'last_page'    => $areas->lastPage(),

                    'links' => [
                        'first' => $areas->url(1),
                        'last'  => $areas->url($areas->lastPage()),
                        'prev'  => $areas->previousPageUrl(),
                        'next'  => $areas->nextPageUrl(),
                    ]

                ],
                'Access Areas retrieved successfully',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {

            $this->logError(
                'Access Area listing failed',
                $e,
                $request
            );

            return $this->sendError(
                'Failed to retrieve access areas',
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * Store Access Area
     */
    public function store(Request $request)
    {
        $this->authorizeRequest('AREA_CREATE');

        $validated = $request->validate([
            'name' => 'required|string|max:150|unique:access_areas,name',
            'code' => 'nullable|string|max:50|unique:access_areas,code',
            'description' => 'nullable|string|max:300',
        ]);

        try {

            $accessArea = DB::transaction(function () use ($validated) {

                return AccessArea::create($validated);
            });

            return $this->sendResponse(
                new AccessAreaResource($accessArea),
                'Access Area created successfully',
                Response::HTTP_CREATED
            );
        } catch (\Throwable $e) {

            $this->logError(
                'Access Area creation failed',
                $e,
                $request
            );

            return $this->sendError(
                'Failed to create access area',
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * Update Access Area
     */
    public function update(Request $request, AccessArea $accessArea)
    {
        $this->authorizeRequest('AREA_UPDATE');

        $validated = $request->validate([
            'name' => 'required|string|max:150|unique:access_areas,name,' . $accessArea->id,
            'code' => 'nullable|string|max:50|unique:access_areas,code,' . $accessArea->id,
            'description' => 'nullable|string|max:300',
        ]);

        try {

            DB::transaction(function () use ($accessArea, $validated) {

                $accessArea->update($validated);
            });

            return $this->sendResponse(
                new AccessAreaResource($accessArea->fresh()),
                'Access Area updated successfully',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {

            $this->logError(
                'Access Area update failed',
                $e,
                $request,
                [
                    'access_area_id' => $accessArea->id
                ]
            );

            return $this->sendError(
                'Failed to update access area',
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * Delete Access Area
     */
    public function destroy(AccessArea $accessArea)
    {
        $this->authorizeRequest('AREA_DELETE');

        try {

            $accessArea->delete();

            return $this->sendResponse(
                null,
                'Access Area deleted successfully',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {

            $this->logError(
                'Access Area deletion failed',
                $e,
                null,
                [
                    'access_area_id' => $accessArea->id
                ]
            );

            return $this->sendError(
                'Failed to delete access area',
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * Authorization Helper
     */
    private function authorizeRequest(string $permission): void
    {
        abort_if(
            !auth('api')->check(),
            Response::HTTP_UNAUTHORIZED,
            'Not Authenticated'
        );

        abort_if(
            Gate::denies($permission),
            Response::HTTP_FORBIDDEN,
            'Unauthorized'
        );
    }

    /**
     * Error Logger
     */
    private function logError(
        string $message,
        \Throwable $e,
        ?Request $request = null,
        array $context = []
    ): void {

        Log::error(
            $message,
            array_merge([
                'error'   => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
                'user_id' => auth('api')->id(),
                'request' => $request?->all(),
            ], $context)
        );
    }
}
