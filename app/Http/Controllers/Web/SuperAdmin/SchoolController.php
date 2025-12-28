<?php

namespace App\Http\Controllers\Web\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SchoolController extends Controller
{
    public function index()
    {
        $schools = School::withCount(['users', 'students', 'teachers'])->latest()->paginate(10);
        return view('super-admin.schools.index', compact('schools'));
    }

    public function create()
    {
        return view('super-admin.schools.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:schools',
            'email' => 'required|email|unique:schools',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'subscription_start' => 'required|date',
            'subscription_end' => 'required|date|after:subscription_start',
            'subscription_status' => 'required|in:active,inactive,expired,trial',
            'password' => 'nullable|string|min:8',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $school = School::create($validated);

        // Create Admin User for the school
        $password = $request->filled('password') ? $request->password : \Illuminate\Support\Str::random(10);
        $user = \App\Models\User::create([
            'school_id' => $school->id,
            'name' => $school->name . ' Admin',
            'email' => $school->email,
            'password' => \Illuminate\Support\Facades\Hash::make($password),
            'status' => 'active',
        ]);
        $user->assignRole('admin');

        return redirect()->route('super-admin.schools.index')
            ->with('success', "School created successfully. Admin account created for {$school->email} with password: {$password}")
            ->with('generated_password', $password);
    }

    public function edit(School $school)
    {
        return view('super-admin.schools.edit', compact('school'));
    }

    public function update(Request $request, School $school)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => ['required', 'string', 'max:20', Rule::unique('schools')->ignore($school->id)],
            'email' => ['required', 'email', Rule::unique('schools')->ignore($school->id)],
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'subscription_start' => 'required|date',
            'subscription_end' => 'required|date|after:subscription_start',
            'subscription_status' => 'required|in:active,inactive,expired,trial',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $school->update($validated);

        return redirect()->route('super-admin.schools.index')->with('success', 'School updated successfully.');
    }

    public function destroy(School $school)
    {
        if ($school->users()->count() > 0) {
            return back()->with('error', 'Cannot delete school with associated users.');
        }

        $school->delete();

        return redirect()->route('super-admin.schools.index')->with('success', 'School deleted successfully.');
    }

    public function toggleStatus(School $school)
    {
        $school->is_active = !$school->is_active;
        $school->save();

        return back()->with('success', 'School status updated successfully.');
    }
}
