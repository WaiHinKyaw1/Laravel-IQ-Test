<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ServiceType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $serviceTypes = ServiceType::with('services')->get();
        return response()->json($serviceTypes);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $cleanData = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('service_types', 'name')],
        ]);
        $serviceType = ServiceType::create($cleanData);
        return response()->json([
            'message' => 'Service type created successfully',
            'id' => $serviceType->id,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $serviceType = ServiceType::with('services')->find($id);
        if(!$serviceType) {
            return response()->json(['message' => 'Service type not found']);
        }
        return response()->json($serviceType);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $serviceType = ServiceType::find($id);
        if(!$serviceType) {
            return response()->json(['message' => 'Service type not found']);
        }
        $cleanData = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('service_types', 'name')->ignore($serviceType)],
        ]);
        $serviceType->update($cleanData);
        return response()->json(['message' => 'Service type updated successfully', 'id' => $serviceType->id]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $serviceType = ServiceType::find($id);
        if(!$serviceType) {
            return response()->json(['message' => 'Service type not found']);
        }
        if($serviceType->services()->count() > 0) {
            return response()->json(['message' => 'Cannot delete service type with associated services'], 400);
        }
        $serviceType->delete();
        return response()->json(['message' => 'Service type deleted successfully']);
    }
}
