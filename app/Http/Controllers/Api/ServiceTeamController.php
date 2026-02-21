<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceTeamRequest;
use App\Http\Resources\ServiceTeamResource;
use App\Models\ServiceTeam;
use App\Services\ServiceTeamService;
use Illuminate\Http\Request;

class ServiceTeamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $serviceTeamService;
    public function __construct(ServiceTeamService $serviceTeamService)
    {
        $this->serviceTeamService = $serviceTeamService;
    }
    public function index()
    {
        $serviceTeams = $this->serviceTeamService->getAllServiceTeams();
        return ServiceTeamResource::collection($serviceTeams);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreServiceTeamRequest $request)
    {
        $serviceTeam = $this->serviceTeamService->createServiceTeam($request->validated());
        return new ServiceTeamResource($serviceTeam);
    }

    /**
     * Display the specified resource.
     */
    public function show(ServiceTeam  $serviceTeam)
    {
        return new ServiceTeamResource($serviceTeam->load('services'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreServiceTeamRequest $request, ServiceTeam $serviceTeam)
    {
        $team = $this->serviceTeamService->updateServiceTeam($serviceTeam, $request->validated());
        return new ServiceTeamResource($team);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ServiceTeam $serviceTeam)
    {
        $this->serviceTeamService->deleteTeam($serviceTeam);
        return response()->json(['message' => 'Service team deleted successfully']);
    }
}
