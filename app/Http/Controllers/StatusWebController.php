<?php

namespace App\Http\Controllers;

use App\Models\Status;
use Illuminate\Http\Request;

class StatusWebController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        $statuses = Status::withCount('services')->get();
        return view('statuses.index', compact('statuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    if (!auth()->user()->isAdmin()) {
            return redirect()->route('dashboard')
                ->with('error', 'Unauthorized access. Admin only.');
        }
        return view('statuses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('dashboard')
                ->with('error', 'Unauthorized access. Admin only.');
        }
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:statuses,name',
        ]);
        
        Status::create($validated);
        
        return redirect()->route('statuses.index')
            ->with('success', 'Status created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Status $status)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        $status->load('services');
        return view('statuses.show', compact('status'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Status $status)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('dashboard')
                ->with('error', 'Unauthorized access. Admin only.');
        }
        
        return view('statuses.edit', compact('status'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Status $status)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('dashboard')
                ->with('error', 'Unauthorized access. Admin only.');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:statuses,name,' . $status->id,
        ]);
        
        $status->update($validated);
        
        return redirect()->route('statuses.index')
            ->with('success', 'Status updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Status $status)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('dashboard')
                ->with('error', 'Unauthorized access. Admin only.');
        }
        
        if ($status->services()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete status with associated services.');
        }

        $status->delete();
        
        return redirect()->route('statuses.index')
            ->with('success', 'Status deleted successfully.');
    }
}