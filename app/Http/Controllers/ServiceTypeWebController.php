<?php

namespace App\Http\Controllers;

use App\Models\ServiceType;
use App\Http\Requests\StoreServiceTypeRequest;
use Illuminate\Http\Request;

class ServiceTypeWebController extends Controller
{

    public function index()
    {
        $serviceTypes = ServiceType::withCount('services')->get();
        return view('service-types.index', compact('serviceTypes'));
    }

    public function create()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized access. Admin only.');
        }

        return view('service-types.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized access. Admin only.');
        }

       $cleanData = $request->validate([
            'name' => 'required|string|max:255|unique:service_types,name',
        ]);
        ServiceType::create($cleanData);
        return redirect()->route('service-types.index')
            ->with('success', 'Service type created successfully.');
    }

    public function show(ServiceType $serviceType)
    {
        $serviceType->load('services');
        return view('service-types.show', compact('serviceType'));
    }

    public function edit(ServiceType $serviceType)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized access. Admin only.');
        }
        return view('service-types.edit', compact('serviceType'));
    }

    public function update(Request $request, ServiceType $serviceType)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized access. Admin only.');
        }
        $clenData = $request->validate([
            'name' => 'required|string|max:255|unique:service_types,name,' . $serviceType->id,
        ]);
        $serviceType->update($clenData);
        return redirect()->route('service-types.index')
            ->with('success', 'Service type updated successfully.');
    }

    public function destroy(ServiceType $serviceType)
    {
        if ($serviceType->services()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete service type with associated services.');
        }

        $serviceType->delete();
        return redirect()->route('service-types.index')
            ->with('success', 'Service type deleted successfully.');
    }
}