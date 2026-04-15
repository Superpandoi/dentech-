<?php

namespace App\Http\Controllers;

use App\Models\Treatment;
use Illuminate\Http\Request;

class TreatmentController extends Controller
{
    public function index()
    {
        if (session('role') !== 'admin') {
            return redirect('/admin/login')->with('error', 'Admin access required.');
        }

        $treatments = Treatment::all();
        return view('admin.treatments.index', compact('treatments'));
    }

    public function create()
    {
        if (session('role') !== 'admin') {
            return redirect('/admin/login')->with('error', 'Admin access required.');
        }

        return view('admin.treatments.create');
    }

    public function store(Request $request)
    {
        if (session('role') !== 'admin') {
            return redirect('/admin/login')->with('error', 'Admin access required.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:100|unique:treatments',
            'description' => 'required|string|max:500',
            'price' => 'required|numeric|min:0|max:999999.99',
            'duration' => 'required|integer|min:15|max:480',
            'status' => 'required|in:available,unavailable',
        ]);

        Treatment::create($data);

        return redirect('/admin/treatments')->with('success', 'Treatment created successfully.');
    }

    public function edit($id)
    {
        if (session('role') !== 'admin') {
            return redirect('/admin/login')->with('error', 'Admin access required.');
        }

        $treatment = Treatment::findOrFail($id);
        return view('admin.treatments.edit', compact('treatment'));
    }

    public function update(Request $request, $id)
    {
        if (session('role') !== 'admin') {
            return redirect('/admin/login')->with('error', 'Admin access required.');
        }

        $treatment = Treatment::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:100|unique:treatments,name,' . $id,
            'description' => 'required|string|max:500',
            'price' => 'required|numeric|min:0|max:999999.99',
            'duration' => 'required|integer|min:15|max:480',
            'status' => 'required|in:available,unavailable',
        ]);

        $treatment->update($data);

        return redirect('/admin/treatments')->with('success', 'Treatment updated successfully.');
    }

    public function destroy($id)
    {
        if (session('role') !== 'admin') {
            return redirect('/admin/login')->with('error', 'Admin access required.');
        }

        $treatment = Treatment::findOrFail($id);

        // Check if treatment has appointments
        if ($treatment->appointments()->count() > 0) {
            return redirect('/admin/treatments')->with('error', 'Cannot delete treatment with existing appointments.');
        }

        $treatment->delete();

        return redirect('/admin/treatments')->with('success', 'Treatment deleted successfully.');
    }
}
