<?php

namespace App\Http\Controllers\Api\Staff;

use App\Http\Controllers\Controller;
use App\Http\Resources\StaffResource;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        abort_if(!auth('api')->check(), Response::HTTP_UNAUTHORIZED, 'Not Authenticated');
        abort_if(Gate::denies('STAFF_ACCESS'), Response::HTTP_FORBIDDEN, 'Unauthorized');

        try {
            $query = Staff::with('section');

            if ($request->filled('search')) {
                $search = trim($request->search);

                $query->where(function ($q) use ($search) {
                    $q->where('firstname', 'like', "%$search%")
                        ->orWhere('middlename', 'like', "%$search%")
                        ->orWhere('lastname', 'like', "%$search%");
                });
            }

            $data = $query
                ->orderByDesc('id')
                ->paginate($request->input('size', 10));

            return $this->sendResponse(
                [
                    // Resource transformation
                    'data' => StaffResource::collection($data->items()),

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
                    ? 'Staff retrieved successfully'
                    : 'No staff found',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {

            Log::error('Staff index failed', [
                'message' => $e->getMessage(),
                'user_id' => auth('api')->id(),
                'request' => $request->all()
            ]);

            return $this->sendError(
                'Failed to retrieve staff',
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }
    public function store(Request $request)
    {
        abort_if(!auth('api')->check(), Response::HTTP_UNAUTHORIZED, 'Not Authenticated');
        abort_if(Gate::denies('STAFF_CREATE'), Response::HTTP_FORBIDDEN, 'Unauthorized');

        $validated = $request->validate([
            'firstname'   => 'required|string|max:100',
            'middlename'  => 'nullable|string|max:100',
            'lastname'    => 'required|string|max:100',
            'section_id'  => 'required|exists:sections,id',
            'email'       => 'nullable|email|max:100',
            'phone'       => 'nullable|string|max:20',
            'position'    => 'nullable|string|max:100',
        ]);

        DB::beginTransaction();

        try {
            $staff = Staff::create($validated);

            DB::commit();

            return $this->sendResponse(
                new StaffResource($staff->load('section')),
                'Staff created successfully',
                Response::HTTP_CREATED
            );
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Staff creation failed', [
                'message' => $e->getMessage(),
                'user_id' => auth('api')->id(),
                'request' => $request->all()
            ]);

            return $this->sendError(
                'Failed to create staff',
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    public function update(Request $request, Staff $staff)
    {
        abort_if(!auth('api')->check(), Response::HTTP_UNAUTHORIZED, 'Not Authenticated');
        abort_if(Gate::denies('STAFF_UPDATE'), Response::HTTP_FORBIDDEN, 'Unauthorized');

        $validated = $request->validate([
            'firstname'   => 'required|string|max:100',
            'middlename'  => 'nullable|string|max:100',
            'lastname'    => 'required|string|max:100',
            'section_id'  => 'required|exists:sections,id',
            'email'       => 'nullable|email|max:100',
            'phone'       => 'nullable|string|max:20',
            'position'    => 'nullable|string|max:100',
        ]);

        DB::beginTransaction();

        try {
            $staff->update($validated);

            DB::commit();

            return $this->sendResponse(
                new StaffResource($staff->load('section')),
                'Staff updated successfully',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Staff update failed', [
                'message' => $e->getMessage(),
                'staff_id' => $staff->id,
                'user_id' => auth('api')->id()
            ]);

            return $this->sendError(
                'Failed to update staff',
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    public function destroy(Staff $staff)
    {
        abort_if(!auth('api')->check(), Response::HTTP_UNAUTHORIZED, 'Not Authenticated');
        abort_if(Gate::denies('STAFF_DELETE'), Response::HTTP_FORBIDDEN, 'Unauthorized');

        try {
            $staff->delete();

            return $this->sendResponse(
                null,
                'Staff deleted successfully',
                Response::HTTP_OK   
            );
        } catch (\Exception $e) {
            Log::error('Staff deletion failed', [
                'message' => $e->getMessage(),
                'staff_id' => $staff->id,
                'user_id' => auth('api')->id()
            ]);

            return $this->sendError(
                'Failed to delete staff',
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }
}
