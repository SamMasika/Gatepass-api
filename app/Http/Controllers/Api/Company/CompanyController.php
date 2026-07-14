<?php

namespace App\Http\Controllers\Api\Company;

use App\Http\Controllers\Controller;
use App\Http\Resources\CompanyResource;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CompanyController extends Controller
{
    /**
     * LIST COMPANIES
     */
    public function index(Request $request)
    {
        $this->authorizeRequest('COMPANY_ACCESS');

        try {
            $query = Company::query();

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
                    // transform only items, keep paginator intact
                    'data' => CompanyResource::collection($data->items()),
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
                    ? 'Companies retrieved successfully'
                    : 'No companies found',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {

            Log::error('Company index failed', [
                'error' => $e->getMessage(),
                'user_id' => auth('api')->id(),
                'request' => $request->all()
            ]);

            return $this->sendError(
                'Failed to retrieve companies',
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * =========================
     * STORE COMPANY
     * =========================
     */
    public function store(Request $request)
    {
        $this->authorizeRequest('COMPANY_CREATE');

        $validated = $request->validate([
            'name'    => 'required|string|max:100|unique:companies,name',
            'email'   => 'nullable|email|max:100',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();

        try {

            $company = Company::create($validated);

            DB::commit();

            return $this->sendResponse(
                new CompanyResource($company),
                'Company created successfully',
                Response::HTTP_CREATED
            );
        } catch (\Throwable $e) {

            DB::rollBack();

            $this->logError('Company store failed', $e, $request);

            return $this->sendError(
                'Failed to create company',
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * =========================
     * UPDATE COMPANY
     * =========================
     */
    public function update(Request $request, Company $company)
    {
        $this->authorizeRequest('COMPANY_UPDATE');

        $validated = $request->validate([
            'name'    => 'required|string|max:100|unique:companies,name,' . $company->id,
            'email'   => 'nullable|email|max:100',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();

        try {

            $company->update($validated);

            DB::commit();

            return $this->sendResponse(
                new CompanyResource($company),
                'Company updated successfully',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {

            DB::rollBack();

            $this->logError('Company update failed', $e, $request, [
                'company_id' => $company->id
            ]);

            return $this->sendError(
                'Failed to update company',
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * =========================
     * DELETE COMPANY
     * =========================
     */
    public function destroy(Company $company)
    {
        $this->authorizeRequest('COMPANY_DELETE');

        try {

            $company->delete();

            return $this->sendResponse(
                null,
                'Company deleted successfully',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {

            $this->logError('Company delete failed', $e, null, [
                'company_id' => $company->id
            ]);

            return $this->sendError(
                'Failed to delete company',
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * =========================
     * AUTH CHECK (REUSABLE)
     * =========================
     */
    private function authorizeRequest(string $permission): void
    {
        abort_if(!auth('api')->check(), Response::HTTP_UNAUTHORIZED, 'Not Authenticated');

        abort_if(Gate::denies($permission), Response::HTTP_FORBIDDEN, 'Unauthorized');
    }

    /**
     * =========================
     * CENTRALIZED LOGGING
     * =========================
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
