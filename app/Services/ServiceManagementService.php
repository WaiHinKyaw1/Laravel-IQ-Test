<?php
namespace App\Services;

use App\Models\Service;
use App\Models\ServiceTeam;
use App\Models\ServiceStatusHistory;
use App\Models\Status;
use Illuminate\Support\Facades\DB;
use Exception;

class ServiceManagementService
{
    public function createService(array $data, $userId = null)
    {
        return DB::transaction(function () use ($data, $userId) {
            $newStatus = Status::where('name', 'New')->first();
            if (!$newStatus) {
                throw new Exception('New status not found');
            }
            $data['status_id'] = $newStatus->id;
            
            $service = Service::create($data);
            
            // Update team job counts
            if (isset($data['service_team_id'])) {
                $team = ServiceTeam::find($data['service_team_id']);
                $team->incrementJobCounts();
            }
            
            // Create status history
            ServiceStatusHistory::create([
                'service_id' => $service->id,
                'status_id' => $newStatus->id,
                'changed_by' => $userId,
            ]);
            
            return $service;
        });
    }

    public function updateService(Service $service, array $data, $userId = null)
    {
        return DB::transaction(function () use ($service, $data, $userId) {
            $oldTeamId = $service->service_team_id;
            $oldStatusId = $service->status_id;
            
            $service->fill($data);
            
            //team change
            if (isset($data['service_team_id']) && $data['service_team_id'] != $oldTeamId) {
                if ($oldTeamId) {
                    $oldTeam = ServiceTeam::find($oldTeamId);
                    $oldTeam->decrementJobCounts();
                }
                
                $newTeam = ServiceTeam::find($data['service_team_id']);
                $newTeam->incrementJobCounts();
            }
            
            $service->save();
            
            //status change
            if ($oldStatusId != $service->status_id) {
                ServiceStatusHistory::create([
                    'service_id' => $service->id,
                    'status_id' => $service->status_id,
                    'changed_by' => $userId,
                ]);
            }
            
            return $service;
        });
    }

    public function updateServiceStatus(Service $service, $statusId, $userId = null, $notes = null)
    {
        return DB::transaction(function () use ($service, $statusId, $userId, $notes) {
            
            $service->status_id = $statusId;
            $service->save();
            
            ServiceStatusHistory::create([
                'service_id' => $service->id,
                'status_id' => $statusId,
                'changed_by' => $userId,
                'notes' => $notes ?? 'Status updated'
            ]);
            
            return $service;
        });
    }

    public function deleteService(Service $service)
    {
        return DB::transaction(function () use ($service) {
            //update team job counts
            if ($service->service_team_id) {
                $team = ServiceTeam::find($service->service_team_id);
                $team->decrementJobCounts();
            }
            
            //delete status histories
            $service->statusHistories()->delete();
            return $service->delete();
        });
    }

    public function getServicesWithFilters($filters = [], $perPage = 10)
    {
        $query = Service::with(['serviceType', 'status', 'serviceTeam']);
        
        if (isset($filters['service_type_id'])) {
            $query->where('service_type_id', $filters['service_type_id']);
        }
        
        if (isset($filters['service_team_id'])) {
            $query->where('service_team_id', $filters['service_team_id']);
        }
        
        if (isset($filters['status_id'])) {
            $query->where('status_id', $filters['status_id']);
        }
        
        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }
        
        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }
}