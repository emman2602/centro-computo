<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Location;
use Illuminate\Http\Request;



class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $locations = Location::when($search, function($query, $search){
            $query->where('name', 'LIKE',"%{$search}%")
                ->orWhere('capacity', 'LIKE', "%{$search}%");
        })
        ->latest()
        ->get();
        return view('locations.index', compact('locations','search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('locations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'capacity'=>'required|integer|min:1'

        ]);
        Location::create([
            'name' => $request->name,
            'capacity' => $request->capacity
        ]);

        return redirect()->route('locations.index')
            ->with('success', 'Ubicación añadida exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Location $location)
    {
        return view('locations.show', compact('location'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Location $location)
    {
        return view('locations.edit', compact('location'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Location $location)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'capacity'=>'required|integer|min:1'

        ]);
        $location->update([
            'name' => $request->name,
            'capacity' => $request->capacity
        ]);

        return redirect()->route('locations.index')
            ->with('success', 'Location updated succesfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Location $location)
    {
        $location->delete();
        return redirect()->route('locations.index');
    }
}
