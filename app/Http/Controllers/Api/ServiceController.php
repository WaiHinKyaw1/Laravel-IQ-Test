<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use App\Services\ServiceManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $serviceManagementService;

    public function __construct(ServiceManagementService $serviceManagementService)
    {
        $this->serviceManagementService = $serviceManagementService;
    }
    public function index(Request $request)
    {
        $filter = $request->only(['status_id', 'service_type_id', 'service_team_id', 'search']);
        $services = $this->serviceManagementService->getServicesWithFilters($filter, 10);
        return ServiceResource::collection($services);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreServiceRequest $request)
    {
        $service = $this->serviceManagementService->createService(
            $request->validated(),
            Auth::user()->id
        );

        return new ServiceResource($service->load(['serviceType', 'status', 'serviceTeam']));
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        return new ServiceResource($service->load([
            'serviceType',
            'status',
            'serviceTeam',
            'statusHistories.status',
            'statusHistories.changedBy'
        ]));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreServiceRequest $request, Service $service)
    {
        $service = $this->serviceManagementService->updateService(
            $service,
            $request->validated(),
            Auth::user()->id
        );

        return new ServiceResource($service->load(['serviceType', 'status', 'serviceTeam']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        $this->serviceManagementService->deleteService($service);
        return response()->json(['message' => 'Service deleted successfully']);
    }

    public function updateStatus(Request $request, Service $service)
    {
        $request->validate([
            'status_id' => ['required', Rule::exists('statuses', 'id')],
            'notes' => 'nullable|string|max:500'
        ]);

        if (!auth()->user()->isAdmin() && auth()->user()->service_team_id != $service->service_team_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $service = $this->serviceManagementService->updateServiceStatus(
            $service,
            $request->status_id,
            Auth::user()->id,
            $request->notes
        );

        return new ServiceResource($service->load(['status']));
    }
}
