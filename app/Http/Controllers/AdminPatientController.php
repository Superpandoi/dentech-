<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AdminPatientController extends Controller
{
    public function index()
    {
        if (session('role') !== 'admin') {
            return redirect('/admin/login')->with('error', 'Admin access required.');
        }

        $patients = User::where('role', 'patient')->withCount('appointments')->get();
        return view('admin.patients.index', compact('patients'));
    }

    public function show($id)
    {
        if (session('role') !== 'admin') {
            return redirect('/admin/login')->with('error', 'Admin access required.');
        }

        $patient = User::where('role', 'patient')->findOrFail($id);
        $appointments = Appointment::where('user_id', $id)->orderBy('scheduled_at', 'desc')->get();

        return view('admin.patients.show', compact('patient', 'appointments'));
    }

    public function destroy($id)
    {
        if (session('role') !== 'admin') {
            return redirect('/admin/login')->with('error', 'Admin access required.');
        }

        $patient = User::where('role', 'patient')->findOrFail($id);

        // Check if patient has any appointments
        $appointmentCount = Appointment::where('user_id', $id)->count();

        if ($appointmentCount > 0) {
            return redirect('/admin/patients')->with('error', 'Cannot delete patient with existing appointments. Please cancel all appointments first.');
        }

        $patient->delete();

        return redirect('/admin/patients')->with('success', 'Patient deleted successfully.');
    }
}
