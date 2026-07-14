<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\PermissionResource;
use App\Http\Resources\RoleResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpFoundation\Response;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeRequest('ROLE_ACCESS');

        try {

            $query = Role::query();

            /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */
            if ($request->filled('search')) {

                $search = trim($request->search);

                $query->where(function ($q) use ($search) {

                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('display_name', 'like', "%{$search}%");
                });
            }

            /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */
            $data = $query
                ->latest()
                ->paginate($request->input('size', 10));

            return $this->sendResponse(

                [

                    // transformed data
                    'data' => RoleResource::collection($data->items()),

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
                    ? 'Roles retrieved successfully'
                    : 'No roles found',

                Response::HTTP_OK

            );
        } catch (\Throwable $e) {

            $this->logError('Role index failed', $e, $request);

            return $this->sendError(
                'Failed to retrieve roles',
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }


    public function store(Request $request)
    {
        if (Gate::allows('ROLE_CREATE')) {
            $request = json_decode($request->getContent(), true);

            $user = auth('api')->user();
            if ($user) {
                $role = Role::firstOrCreate([
                    'name' => $request['name'],
                ]);


                $data = RoleResource::make($role);

                return $this->sendResponse($data, 'Role Created Successfully', Response::HTTP_CREATED);
            }

            return $this->sendError('Not Authenticated', [], Response::HTTP_UNAUTHORIZED);
        }
        return $this->sendError('403 Forbidden', 'This action is not authorized', Response::HTTP_FORBIDDEN);
    }


    public function update(Request $request)
    {
        if (Gate::denies('ROLE_UPDATE')) {
            return $this->sendError('403 Forbidden', 'This action is not authorized', Response::HTTP_FORBIDDEN);
        }

        // Validate request
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer|exists:roles,id',
            'name' => 'required|string',
            'display_name' => 'nullable|string',
            'permissions' => 'required|array|exists:permissions,id',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error', $validator->errors(), Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $user = auth('api')->user();
        if (!$user) {
            return $this->sendError('Not Authenticated', [], Response::HTTP_UNAUTHORIZED);
        }

        try {
            DB::beginTransaction();

            // Find the role
            $role = Role::findOrFail($request->input('id'));

            // Update role details
            $role->update([
                'name' => $request->input('name'),
                'display_name' => $request->input('display_name'),
            ]);

            // Use permission IDs directly since they're already validated
            $permissions = $request->input('permissions');

            // Sync permissions (removes old, adds new)
            $role->syncPermissions($permissions);

            DB::commit();

            return $this->sendResponse(new RoleResource($role->fresh()), 'Role updated successfully!', Response::HTTP_OK);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->sendError('Error Updating Role', ['error' => $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }



    public function assignPerm(Request $request)
    {
        //  Check Authentication
        $user = auth('api')->user();

        if (!$user) {
            return $this->sendError(
                'Not Authenticated',
                [],
                Response::HTTP_UNAUTHORIZED
            );
        }

        //  Check Authorization
        if (!Gate::allows('ROLE_ASSIGN_PERMISSIONS')) {
            return $this->sendError(
                '403 Forbidden',
                'This action is not authorized',
                Response::HTTP_FORBIDDEN
            );
        }

        //  Validate Request
        $validated = $request->validate([
            'roleId' => 'required|exists:roles,id',
            'permissionId' => 'required|array',
            'permissionId.*' => 'exists:permissions,id',
        ]);

        //  Find Role
        $role = Role::findById($validated['roleId']);

        // 5️ Get Permissions
        $permissions = Permission::whereIn('id', $validated['permissionId'])->get();

        // 6 Sync Permissions (Best Practice)
        $role->syncPermissions($permissions);

        // 7️ Return Response
        return $this->sendResponse(
            [
                'role' => RoleResource::make($role->load('permissions'))
            ],
            'Permissions Assigned Successfully',
            Response::HTTP_OK
        );
    }




    public function view($id)
    {
        if (Gate::allows('ROLE_ACCESS')) {

            $user = auth('api')->user();

            if ($user) {
                $data = Role::findOrFail($id);
                if ($data) {
                    return $this->sendResponse($data, 'Role Permission Details Found', Response::HTTP_OK);
                }
                return $this->sendError('Not Found', `Roles with Id $id doesn't exist.`, Response::HTTP_NOT_FOUND);
            }

            return $this->sendError('Not Authenticated', [], Response::HTTP_UNAUTHORIZED);
        }
        return $this->sendError('403 Forbidden', 'This action is not authorized', Response::HTTP_FORBIDDEN);
    }



    //Role permissions

    public function rolePermissions($id)
    {
        if (Gate::allows('ROLE_ACCESS')) {
            $user = auth('api')->user();
            if ($user) {
                $role = Role::find($id);

                if ($role) {
                    $permissions = $role->permissions;
                    return $this->sendResponse($permissions, 'Data Found', Response::HTTP_OK);
                }

                return $this->sendError('Not Found', "Role with ID $id doesn't exist.", Response::HTTP_NOT_FOUND);
            }

            return $this->sendError('Not Authenticated', [], Response::HTTP_UNAUTHORIZED);
        }

        return $this->sendError('403 Forbidden', 'This action is not authorized', Response::HTTP_FORBIDDEN);
    }




    //Role permissions

    public function permissionsNotInRole($roleId, Request $request)
    {
        if (Gate::allows('ROLE_ACCESS')) {
            $user = auth('api')->user();
            if ($user) {
                $role = Role::find($roleId);

                Log::info($request);

                if ($role) {
                    $existingPermissions = $role->permissions()->pluck('id')->toArray();

                    $perms = Permission::whereNotIn('id', $existingPermissions);

                    if ($request->filled('name')) {
                        $perms->where(function ($query) use ($request) {
                            $query->where('name', 'ILIKE', '%' . $request->input('name') . '%')
                                ->orWhere('display_name', 'ILIKE', '%' . $request->input('name') . '%');
                        });
                    }


                    $perPage = $request->input('size');
                    if (!is_numeric($perPage)) {
                        $perPage = 100;
                    }


                    $perms = $perms->orderBy('created_at', 'desc')->paginate($perPage);

                    $data = PermissionResource::collection($perms)->toResponse(app('request'))->getData(true);

                    $pagination = [
                        'current_page' => $perms->currentPage(),
                        'total_pages' => $perms->lastPage(),
                        'total_items' => $perms->total(),
                    ];


                    return $this->sendPaginatedResponse(
                        $data,
                        (count($data['data']) == 0) ? "No records found" : "Permissions not in role found.",
                        $pagination,
                        Response::HTTP_OK
                    );
                }

                return $this->sendError('Not Found', "Role with ID $roleId doesn't exist.", Response::HTTP_NOT_FOUND);
            }

            return $this->sendError('Not Authorized', [], Response::HTTP_UNAUTHORIZED);
        }

        return $this->sendError('403 Forbidden', [], Response::HTTP_FORBIDDEN);
    }

    public function deleteRolePermission($roleId, $permissionId)
    {
        if (Gate::allows('ROLE_ACCESS')) {
            $user = auth('api')->user();

            if ($user) {
                $role = Role::find($roleId);

                if ($role) {
                    $permission = Permission::find($permissionId);

                    if ($permission) {
                        $role->revokePermissionTo($permission);

                        return $this->sendResponse([], 'Permission deleted successfully', Response::HTTP_OK);
                    }

                    return $this->sendError('Not Found', "Permission with ID $permissionId doesn't exist.", Response::HTTP_NOT_FOUND);
                }

                return $this->sendError('Not Found', "Role with ID $roleId doesn't exist.", Response::HTTP_NOT_FOUND);
            }

            return $this->sendError('Not Authenticated', [], Response::HTTP_UNAUTHORIZED);
        }

        return $this->sendError('403 Forbidden', 'This action is not authorized', Response::HTTP_FORBIDDEN);
    }


    public function destroy($id)
    {
        $user = auth('api')->user();

        if ($user) {
            if (Gate::allows('ROLE_DELETE')) {

                $role = Role::find($id);

                if ($role) {
                    if ($role->name != 'Admin') {
                        $role->delete();
                        return $this->sendResponse($role, 'Role deleted successfully', Response::HTTP_OK);
                    }
                    return $this->sendError('Not Allowed!', `Role admin cannot be deleted!`, Response::HTTP_FORBIDDEN);
                }
                return $this->sendError('Not Found', `Role with id .$id. not found`, Response::HTTP_NOT_FOUND);
            }

            return $this->sendError('403 Forbidden', 'This action is not authorized', Response::HTTP_FORBIDDEN);
        }
        return $this->sendError('Not Authenticated', [], Response::HTTP_UNAUTHORIZED);
    }

    public function getPermissions(Request $request)
    {
        $permissions = Permission::all(['id', 'name']);
        return response()->json(['success' => true, 'status' => 300, 'data' => $permissions], 200);
    }

     
    private function authorizeRequest(string $permission): void
    {
        abort_if(!auth('api')->check(), Response::HTTP_UNAUTHORIZED, 'Not Authenticated');

        abort_if(Gate::denies($permission), Response::HTTP_FORBIDDEN, 'Unauthorized');
    }

    /**
     * LOG ERROR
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
