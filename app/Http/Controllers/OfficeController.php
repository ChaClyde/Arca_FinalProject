<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Office;

class OfficeController extends Controller
{
    /**
     * Display all offices
     */
    public function index()
    {
        $offices = Office::latest()->get();
        return view('office', compact('offices'));
    }

    /**
     * Store a new office
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'office_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        Office::create($validated);

        return redirect()->back()->with('success', 'Office created successfully.');
    }

    /**
     * Update an office
     */
    public function update(Request $request, Office $office)
    {
        $validated = $request->validate([
            'office_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $office->update($validated);

        return redirect()->back()->with('success', 'Office updated successfully.');
    }

    /**
     * Delete an office
     */
    public function destroy(Office $office)
    {
        $office->delete();

        return redirect()->back()->with('success', 'Office deleted successfully.');
    }
}
