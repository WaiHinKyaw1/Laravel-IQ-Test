<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceTeam;
use App\Models\Status;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Get statistics
        $totalServices = Service::count();
        $totalTeams = ServiceTeam::count();
        
        // Get status counts
        $newStatus = Status::where('name', 'New')->first();
        $onGoingStatus = Status::where('name', 'On Going')->first();
        $processingStatus = Status::where('name', 'Processing')->first();
        $finishStatus = Status::where('name', 'Finish')->first();
        
        $newServices = $newStatus ? Service::where('status_id', $newStatus->id)->count() : 0;
        $onGoingServices = $onGoingStatus ? Service::where('status_id', $onGoingStatus->id)->count() : 0;
        $processingServices = $processingStatus ? Service::where('status_id', $processingStatus->id)->count() : 0;
        $completedServices = $finishStatus ? Service::where('status_id', $finishStatus->id)->count() : 0;
        
        // Get recent services
        $recentServices = Service::with(['serviceType', 'status', 'serviceTeam'])
            ->latest()
            ->take(5)
            ->get();
        
        // Get status distribution for chart
        $statuses = Status::withCount('services')->get();
        
        // Get team performance
        $teams = ServiceTeam::withCount('services')->get();
        
        return view('dashboard', compact(
            'totalServices',
            'totalTeams',
            'newServices',
            'onGoingServices',
            'processingServices',
            'completedServices',
            'recentServices',
            'statuses',
            'teams'
        ));
    }
}