<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\RoleResource;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpFoundation\Response;

class UserController extends Controller
{
    /**
     * LIST USERS
     */
    public function index(Request $request)
    {
        $this->authorizeRequest('USER_ACCESS');

        try {
            $query = User::query();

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
                    // transform items using Resource
                    'data' => UserResource::collection($data->items()),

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
                    ? 'Users retrieved successfully'
                    : 'No users found',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {

            $this->logError('User index failed', $e, $request);

            return $this->sendError(
                'Failed to retrieve users',
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * SHOW SINGLE USER
     */
    public function show(User $user)
    {
        if (!Gate::allows('USER_VIEW')) {
            return $this->sendError('403 Forbidden', 'Unauthorized', Response::HTTP_FORBIDDEN);
        }

        return $this->sendResponse(
            new UserResource($user),
            'User details fetched successfully',
            Response::HTTP_OK
        );
    }

    /**
     * CREATE USER
     */
    public function store(Request $request)
    {
        if (!Gate::allows('USER_CREATE')) {
            return $this->sendError(
                '403 Forbidden',
                'Unauthorized',
                Response::HTTP_FORBIDDEN
            );
        }


        $validated = $request->validate([
            'first_name'  => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name'   => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email',
            'phone'       => 'required|string|max:20',
            'status'      => 'nullable|boolean',
            'signature'   => 'nullable|image|mimes:png,jpg,jpeg|max:2048',

            // ROLES
            'roles'       => 'nullable|array',
            'roles.*'     => 'integer|exists:roles,id',
            'section_id'  => 'nullable|exists:sections,id',
        ]);


        /*
    |--------------------------------------------------------------------------
    | GENERATE DEFAULT PASSWORD
    |--------------------------------------------------------------------------
    |
    | Example:
    | Last Name: Masika
    | Password: @MASIKA
    |
    */
        $defaultPassword = '@' . strtoupper($validated['last_name']);


        /*
    |--------------------------------------------------------------------------
    | HASH PASSWORD
    |--------------------------------------------------------------------------
    */
        $validated['password'] = Hash::make($defaultPassword);


        /*
    |--------------------------------------------------------------------------
    | FORCE PASSWORD CHANGE
    |--------------------------------------------------------------------------
    */
        $validated['force_password_change'] = true;



        /*
    |--------------------------------------------------------------------------
    | HANDLE SIGNATURE UPLOAD
    |--------------------------------------------------------------------------
    */
        if ($request->hasFile('signature')) {

            $validated['signature'] = $this->uploadSignature(
                $request->file('signature')
            );
        }



        /*
    |--------------------------------------------------------------------------
    | CREATE USER WITHOUT ROLES
    |--------------------------------------------------------------------------
    */
        $user = User::create(
            collect($validated)
                ->except('roles')
                ->toArray()
        );



        /*
    |--------------------------------------------------------------------------
    | ASSIGN ROLES
    |--------------------------------------------------------------------------
    */
        if (!empty($validated['roles'])) {

            $user->roles()->sync($validated['roles']);
        }



        return $this->sendResponse(
            new UserResource($user->load('roles')),
            "User created successfully. Default password is {$defaultPassword}",
            Response::HTTP_CREATED
        );
    }
    /**
     * UPDATE USER
     */
    public function update(Request $request, User $user)
    {
        if (!Gate::allows('USER_UPDATE')) {
            return $this->sendError(
                '403 Forbidden',
                'Unauthorized',
                Response::HTTP_FORBIDDEN
            );
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'unique:users,email,' . $user->id,
            ],

            'phone' => 'required|string|max:20',

            'password' => 'nullable|same:confirm_password',

            'status' => 'nullable|boolean',

            'signature' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',

            // ROLES
            'roles' => 'required|array',
            'roles.*' => 'exists:roles,id',
        ]);

        /*
    |--------------------------------------------------------------------------
    | REMOVE PASSWORD IF EMPTY
    |--------------------------------------------------------------------------
    */
        $input = $request->except([
            'password',
            'confirm_password',
            'roles',
        ]);

        /*
    |--------------------------------------------------------------------------
    | PASSWORD
    |--------------------------------------------------------------------------
    */
        if (!empty($request->password)) {
            $input['password'] = Hash::make($request->password);
        }

        /*
    |--------------------------------------------------------------------------
    | SIGNATURE
    |--------------------------------------------------------------------------
    */
        if ($request->hasFile('signature')) {

            // DELETE OLD SIGNATURE
            if (
                $user->signature &&
                Storage::disk('public')->exists($user->signature)
            ) {
                Storage::disk('public')->delete($user->signature);
            }

            // UPLOAD NEW SIGNATURE
            $input['signature'] = $this->uploadSignature(
                $request->file('signature')
            );
        }

        /*
    |--------------------------------------------------------------------------
    | UPDATE USER
    |--------------------------------------------------------------------------
    */
        $user->update($input);

        /*
    |--------------------------------------------------------------------------
    | UPDATE ROLES
    |--------------------------------------------------------------------------
    */
        DB::table('model_has_roles')
            ->where('model_id', $user->id)
            ->delete();

        $roles = Role::whereIn('id', $request->roles)
            ->pluck('name')
            ->toArray();

        $user->syncRoles($roles);

        /*
    |--------------------------------------------------------------------------
    | RESPONSE
    |--------------------------------------------------------------------------
    */
        return $this->sendResponse(
            new UserResource(
                $user->fresh()->load('roles')
            ),
            'User updated successfully!',
            Response::HTTP_OK
        );
    }
    public function toggleStatus($id)
    {

        $user = User::find($id);
        if ($user->status == 0) {
            $user->status = 1;
            $user->save();

            return $this->sendResponse('', 'User is Activated Successfully!', Response::HTTP_OK); // 200 OK
        } elseif ($user->status == 1) {
            $user->status = 0;
            $user->save();
            return $this->sendResponse('', 'User is Deactivated Successfully!', Response::HTTP_OK); // 200 OK
        }
    }

    /**
     * DELETE USER
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if (!Gate::allows('USER_DELETE')) {
            return $this->sendError('403 Forbidden', 'Unauthorized', Response::HTTP_FORBIDDEN);
        }

        // delete signature file (optional cleanup)
        if ($user->signature && Storage::disk('public')->exists($user->signature)) {
            Storage::disk('public')->delete($user->signature);
        }

        // SOFT DELETE (NOT permanent)
        $user->delete();

        return $this->sendResponse(
            null,
            'User moved to trash successfully',
            Response::HTTP_OK
        );
    }
    /**
     * CHANGE PASSWORD
     */
    public function changePassword(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return $this->sendError(
                'Current password is incorrect',
                [],
                Response::HTTP_UNAUTHORIZED
            );
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return $this->sendResponse(
            null,
            'Password changed successfully',
            Response::HTTP_OK
        );
    }

    /**
     * ROLES & PERMISSIONS
     */
    public function rolesPermissions(User $user)
    {
        if (!Gate::allows('USER_ACCESS')) {
            return $this->sendError('403 Forbidden', 'Unauthorized', Response::HTTP_FORBIDDEN);
        }

        return $this->sendResponse(
            RoleResource::collection($user->roles()->with('permissions')->get()),
            'Roles and permissions fetched successfully',
            Response::HTTP_OK
        );
    }

    /**
     * UPLOAD SIGNATURE
     */
    private function uploadSignature($file)
    {
        return $file->store('signatures', 'public');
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
