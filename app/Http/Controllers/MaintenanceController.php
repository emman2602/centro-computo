<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Maintenance;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;
         $maintenances = Maintenance::with('equipment')
            ->when($search, function ($query, $search) {
                $query->where('maintenance_type', 'LIKE', "%{$search}%")
                    ->orWhere('failure_description', 'LIKE', "%{$search}%")
                    ->orWhere('actions_performed', 'LIKE', "%{$search}%")
                    ->orWhereHas('equipment', function ($equipmentQuery) use ($search) {
                        $equipmentQuery->where('serial_number', 'LIKE', "%{$search}%")
                            ->orWhere('brand', 'LIKE', "%{$search}%")
                            ->orWhere('model', 'LIKE', "%{$search}%");
                    });
            })
            ->latest()
            ->get();

        return view('maintenances.index', compact('maintenances', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $equipments = Equipment::orderBy('serial_number')->get();

        return view('maintenances.create', compact('equipments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'equipment_id' => 'required|exists:equipments,id',
            'maintenance_type' => 'required|string|max:255',
            'failure_description' => 'required|string',
            'actions_performed' => 'required|string',
            'maintenance_date' => 'required|date'

        ]);
        Maintenance::create([
            'equipment_id' => $request->equipment_id,
            'maintenance_type' => $request->maintenance_type,
            'failure_description' => $request->failure_description,
            'actions_performed' => $request->actions_performed,
            'maintenance_date' => $request->maintenance_date
        ]);

        return redirect()->route('maintenances.index')
            ->with('success', 'Mantenimiento agregado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Maintenance $maintenance)
    {
        return view('maintenances.show', compact('maintenance'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Maintenance $maintenance)
    {
       $equipments = Equipment::orderBy('serial_number')->get();
       return view('maintenances.edit', compact('maintenance', 'equipments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Maintenance $maintenance)
    {
         $request->validate([
            'equipment_id' => 'required|exists:equipments,id',
            'maintenance_type' => 'required|string|max:255',
            'failure_description' => 'required|string',
            'actions_performed' => 'required|string',
            'maintenance_date' => 'required|date'

        ]);
        $maintenance->update([
            'equipment_id' => $request->equipment_id,
            'maintenance_type' => $request->maintenance_type,
            'failure_description' => $request->failure_description,
            'actions_performed' => $request->actions_performed,
            'maintenance_date' => $request->maintenance_date
        ]);

        return redirect()->route('maintenances.index')
            ->with('success', 'Mantenimiento editado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Maintenance $maintenance)
    {
        $maintenance->delete();
        return redirect()->route('maintenances.index');
    }
}
