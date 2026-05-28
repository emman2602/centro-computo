<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\Request;
use App\Models\Location;
use Illuminate\Validation\Rule;

class EquipmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $equipments = Equipment::when($search, function($query, $search){
            $query->where('serial_number', 'LIKE', "%{$search}%")
                 ->orWhere('model', 'LIKE', "%{$search}%")
                  ->orWhere('brand', 'LIKE', "%{$search}%");;
        })
        ->latest()
        ->get();
        return view('equipment.index', compact('equipments', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $locations = Location::orderBy('name')->get();

        return view('equipment.create', compact('locations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'equipment_type' => 'required|string|max:255',
            'serial_number' => 'required|string|max:255|unique:equipments,serial_number',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'specifications' => 'required|string',
            'status'=> 'required|string|max:255',
            'location_id' => 'required|exists:locations,id'
        ]);

        Equipment::create([
            'equipment_type' => $request->equipment_type,
            'serial_number' => $request->serial_number,
            'brand' => $request->brand,
            'model' => $request->model,
            'specifications' => $request->specifications,
            'status'=> $request->status,
            'location_id' => $request->location_id
        ]);

        return redirect()->route('equipment.index')
            ->with('success', 'Equipo añadido exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Equipment $equipment)
    {
        return view('equipment.show', compact('equipment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Equipment $equipment)
    {
        $locations = Location::orderBy('name')->get();

        return view('equipment.edit', compact('equipment', 'locations'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Equipment $equipment)
    {
        $request->validate([
            'equipment_type' => 'required|string|max:255',
            'serial_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('equipments', 'serial_number')->ignore($equipment->id),
            ],
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'specifications' => 'required|string',
            'status'=> 'required|string|max:255',
            'location_id' => 'required|exists:locations,id'
        ]);

        $equipment->update([
            'equipment_type' => $request->equipment_type,
            'serial_number' => $request->serial_number,
            'brand' => $request->brand,
            'model' => $request->model,
            'specifications' => $request->specifications,
            'status'=> $request->status,
            'location_id' => $request->location_id
        ]);

        return redirect()->route('equipment.index')
            ->with('success', 'Equipo editado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Equipment $equipment)
    {
        $equipment->delete();
        return redirect()->route('equipment.index');
    }
}
