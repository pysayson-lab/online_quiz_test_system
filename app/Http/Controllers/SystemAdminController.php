<?php

namespace App\Http\Controllers;

use App\Models\SystemAdmin;
use Illuminate\Http\Request;

class SystemAdminController extends Controller
{
    /**
     * Display a listing of all system admins.
     */
    public function index()
    {
        $admins = SystemAdmin::all();
        return view('admins.index', ['admins' => $admins]);
    }

    /**
     * Show the form for creating a new system admin.
     */
    public function create()
    {
        return view('admins.create');
    }

    /**
     * Store a newly created system admin in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:system_admins,email',
            'role' => 'required|string|max:255',
            'last_login' => 'nullable|date_time',
        ]);

        $admin = SystemAdmin::create($validated);
        return redirect()->route('admins.show', $admin->admin_id)->with('success', 'Admin created successfully');
    }

    /**
     * Display the specified system admin.
     */
    public function show(SystemAdmin $systemAdmin)
    {
        return view('admins.show', ['admin' => $systemAdmin]);
    }

    /**
     * Show the form for editing the specified system admin.
     */
    public function edit(SystemAdmin $systemAdmin)
    {
        return view('admins.edit', ['admin' => $systemAdmin]);
    }

    /**
     * Update the specified system admin in storage.
     */
    public function update(Request $request, SystemAdmin $systemAdmin)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:system_admins,email,' . $systemAdmin->admin_id . ',admin_id',
            'role' => 'sometimes|required|string|max:255',
            'last_login' => 'nullable|date_time',
        ]);

        $systemAdmin->update($validated);
        return redirect()->route('admins.show', $systemAdmin->admin_id)->with('success', 'Admin updated successfully');
    }

    /**
     * Remove the specified system admin from storage.
     */
    public function destroy(SystemAdmin $systemAdmin)
    {
        $systemAdmin->delete();
        return redirect()->route('admins.index')->with('success', 'Admin deleted successfully');
    }
}
