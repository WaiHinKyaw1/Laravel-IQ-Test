<?php

namespace App\Services;
use App\Models\ServiceTeam;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Exception;

class ServiceTeamService
{
    public function getAllServiceTeams()
    {
        return ServiceTeam::withCount('services')->get();
    }

    public function createServiceTeam(array $data)
    {
        return DB::transaction(function () use ($data) {
            $data['available_job_counts'] = $data['man_power'];
            $data['current_job_counts'] = 0;
            return ServiceTeam::create($data);
        });
    }

    public function updateServiceTeam(ServiceTeam $team, array $data)
    {
        return DB::transaction(function () use ($team, $data) {
            if (isset($data['man_power'])) {
                $team->fill($data);
                $team->available_job_counts = $team->man_power - $team->current_job_counts;
            } else {
                $team->fill($data);
            }
            
            $team->save();
            return $team;
        });
    }

    public function deleteTeam(ServiceTeam $team)
    {
        return DB::transaction(function () use ($team) {
            if ($team->services()->count() > 0) {
                throw new Exception('Cannot delete team with assigned services');
            }
            
            if ($team->users()->count() > 0) {
                throw new Exception('Cannot delete team with assigned users');
            }
            
            return $team->delete();
        });
    }
}