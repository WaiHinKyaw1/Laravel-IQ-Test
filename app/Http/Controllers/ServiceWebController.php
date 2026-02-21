<?php
namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceType;
use App\Models\ServiceTeam;
use App\Models\Status;
use App\Http\Requests\StoreServiceRequest;
use App\Services\ServiceManagementService;
use Illuminate\Http\Request;

class ServiceWebController extends Controller
{
    protected $serviceManagementService;

    public function __construct(ServiceManagementService $serviceManagementService)
    {
        $this->serviceManagementService = $serviceManagementService;
    }

    public function index(Request $request)
    {
        $query = Service::with(['serviceType', 'status', 'serviceTeam']);

        // filter by team for non-admin users
        if (!auth()->user()->isAdmin()) {
            $query->where('service_team_id', auth()->user()->service_team_id);
        }

        // apply filters
        if ($request->filled('service_type')) {
            $query->where('service_type_id', $request->service_type);
        }

        if ($request->filled('status')) {
            $query->where('status_id', $request->status);
        }

        if ($request->filled('team') && auth()->user()->isAdmin()) {
            $query->where('service_team_id', $request->team);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        $services = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // get data for filters
        $serviceTypes = ServiceType::all();
        $statuses = Status::all();
        $teams = auth()->user()->isAdmin() ? ServiceTeam::all() : [];

        return view('services.index', compact('services', 'serviceTypes', 'statuses', 'teams'));
    }

    public function create()
    {
        $serviceTypes = ServiceType::all();
        $statuses = Status::all();
        
        //non-admin users, only show their team
        if (auth()->user()->isAdmin()) {
            $teams = ServiceTeam::where('available_job_counts', '>', 0)->get();
        } else {
            $teams = ServiceTeam::where('id', auth()->user()->service_team_id)
                ->where('available_job_counts', '>', 0)
                ->get();
        }

        return view('services.create', compact('serviceTypes', 'statuses', 'teams'));
    }

    public function store(StoreServiceRequest $request)
    {
        $service = $this->serviceManagementService->createService(
            $request->validated(),
            auth()->id()
        );

        return redirect()->route('services.index')
            ->with('success', 'Service created successfully.');
    }

    public function show(Service $service)
    {
        // check authorization
        if (!auth()->user()->isAdmin() && auth()->user()->service_team_id != $service->service_team_id) {
            abort(403);
        }

        $service->load(['serviceType', 'status', 'serviceTeam', 'statusHistories.status', 'statusHistories.changedBy']);
        
        return view('services.show', compact('service'));
    }

    public function edit(Service $service)
    {
        //check authorization
        if (!auth()->user()->isAdmin() && auth()->user()->service_team_id != $service->service_team_id) {
            abort(403);
        }

        $serviceTypes = ServiceType::all();
        $statuses = Status::all();
        
        if (auth()->user()->isAdmin()) {
            $teams = ServiceTeam::all();
        } else {
            $teams = ServiceTeam::where('id', auth()->user()->service_team_id)->get();
        }

        return view('services.edit', compact('service', 'serviceTypes', 'statuses', 'teams'));
    }

    public function update(StoreServiceRequest $request, Service $service)
    {
        if (!auth()->user()->isAdmin() && auth()->user()->service_team_id != $service->service_team_id) {
            abort(403);
        }

        $service = $this->serviceManagementService->updateService(
            $service,
            $request->validated(),
            auth()->id()
        );

        return redirect()->route('services.show', $service)
            ->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $this->serviceManagementService->deleteService($service);

        return redirect()->route('services.index')
            ->with('success', 'Service deleted successfully.');
    }

    public function updateStatus(Request $request, Service $service)
    {
        if (!auth()->user()->isAdmin() && auth()->user()->service_team_id != $service->service_team_id) {
            abort(403);
        }

        $request->validate([
            'status_id' => 'required|exists:statuses,id',
            'notes' => 'nullable|string|max:500'
        ]);

        $this->serviceManagementService->updateServiceStatus(
            $service,
            $request->status_id,
            auth()->id(),
            $request->notes
        );

        return redirect()->back()->with('success', 'Status updated successfully.');
    }
}