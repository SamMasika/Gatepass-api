<?php

namespace App\Http\Controllers\Api\Staff;

use App\Http\Controllers\Controller;
use App\Http\Resources\SectionResource;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class SectionController extends Controller
{
    /**
     * LIST SECTIONS
     */
    public function index(Request $request)
    {
        $this->auth('SECTION_ACCESS');

        try {
            $query = Section::query();

            if ($request->filled('search')) {
                $search = trim($request->search);

                $query->where('name', 'like', "%{$search}%");
            }

            $data = $query
                ->latest('id')
                ->paginate($request->input('size', 10));

            return $this->sendResponse(
                [
                    // Resource transformation
                    'data' => SectionResource::collection($data->items()),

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
                    ? 'Sections retrieved successfully'
                    : 'No sections found',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {

            $this->logError('Section index failed', $e, $request);

            return $this->sendError(
                'Failed to retrieve sections',
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }
    /**
     * STORE SECTION
     */
    public function store(Request $request)
    {
        $this->auth('SECTION_CREATE');

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:sections,name',
        ]);

        DB::beginTransaction();

        try {
            $section = Section::create($validated);

            DB::commit();

            return $this->sendResponse(
                new SectionResource($section),
                'Section created successfully',
                Response::HTTP_CREATED
            );
        } catch (\Throwable $e) {
            DB::rollBack();

            $this->logError('Section creation failed', $e, $request);

            return $this->sendError(
                'Failed to create section',
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * UPDATE SECTION
     */
    public function update(Request $request, Section $section)
    {
        $this->auth('SECTION_UPDATE');

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:sections,name,' . $section->id,
        ]);

        DB::beginTransaction();

        try {
            $section->update($validated);

            DB::commit();

            return $this->sendResponse(
                new SectionResource($section->fresh()),
                'Section updated successfully',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            DB::rollBack();

            $this->logError('Section update failed', $e, $request, [
                'section_id' => $section->id
            ]);

            return $this->sendError(
                'Failed to update section',
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * DELETE SECTION
     */
    public function destroy(Section $section)
    {
        $this->auth('SECTION_DELETE');

        try {
            $section->delete();

            return $this->sendResponse(
                null,
                'Section deleted successfully',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {

            $this->logError('Section deletion failed', $e, null, [
                'section_id' => $section->id
            ]);

            return $this->sendError(
                'Failed to delete section',
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * AUTH HELPER
     */
    private function auth(string $permission): void
    {
        abort_if(!auth('api')->check(), Response::HTTP_UNAUTHORIZED, 'Not Authenticated');

        abort_if(Gate::denies($permission), Response::HTTP_FORBIDDEN, 'Unauthorized');
    }

    /**
     * LOGGING HELPER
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
