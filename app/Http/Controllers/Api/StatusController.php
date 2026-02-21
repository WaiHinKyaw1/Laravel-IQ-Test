<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StatusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $statuses = Status::with('services')->get();
        return response()->json($statuses);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $cleanData = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('statuses', 'name')],
        ]);
        $status = Status::create($cleanData);
        return response()->json([
            'message' => 'Status created successfully',
            'id' => $status->id,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $status = Status::find($id);
        if(!$status) {
            return response()->json(['message' => 'Status not found']);
        }
        return response()->json($status);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $status = Status::find($id);
        if(!$status) {
            return response()->json(['message' => 'Status not found']);
        }
        $cleanData = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('statuses', 'name')->ignore($status)],
        ]);
        $status->update($cleanData);
        return response()->json(['message' => 'Status updated successfully', 'id' => $status->id]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $status = Status::find($id);
        if(!$status) {
            return response()->json(['message' => 'Status not found']);
        }
        if($status->services()->count() > 0) {
            return response()->json(['message' => 'Cannot delete status with associated services'], 400);
        }
        $status->delete();
        return response()->json(['message' => 'Status deleted successfully']);
    }
}
