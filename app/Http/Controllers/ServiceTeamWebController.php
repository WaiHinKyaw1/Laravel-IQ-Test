<?php

namespace App\Http\Controllers;

use App\Models\ServiceTeam;
use App\Http\Requests\StoreServiceTeamRequest;
use App\Services\ServiceTeamService;
use Illuminate\Http\Request;

class ServiceTeamWebController extends Controller
{
    protected $serviceTeamService;

    public function __construct(ServiceTeamService $serviceTeamService)
    {
        $this->serviceTeamService = $serviceTeamService;
    }

    public function index()
    {
        $teams = $this->serviceTeamService->getAllServiceTeams();
        return view('service-teams.index', compact('teams'));
    }

    public function create()
    {
        return view('service-teams.create');
    }

    public function store(StoreServiceTeamRequest $request)
    {
        $this->serviceTeamService->createServiceTeam($request->validated());
        return redirect()->route('service-teams.index')
            ->with('success', 'Team created successfully.');
    }

    public function show(ServiceTeam $serviceTeam)
    {
        $serviceTeam->load(['services', 'users']);
        return view('service-teams.show', compact('serviceTeam'));
    }

    public function edit(ServiceTeam $serviceTeam)
    {
        return view('service-teams.edit', compact('serviceTeam'));
    }

    public function update(StoreServiceTeamRequest $request, ServiceTeam $serviceTeam)
    {
        $this->serviceTeamService->updateServiceTeam($serviceTeam, $request->validated());
        return redirect()->route('service-teams.index')
            ->with('success', 'Team updated successfully.');
    }

    public function destroy(ServiceTeam $serviceTeam)
    {
        try {
            $this->serviceTeamService->deleteTeam($serviceTeam);
            return redirect()->route('service-teams.index')
                ->with('success', 'Team deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }
}