<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    // Display all roles
    public function index()
    {
        $roles = Role::all();

        return view('roles.index', compact('roles'));
    }

    // Show create form
    public function create()
    {
        return view('roles.create');
    }

    // Save role
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'nullable'
        ]);

        Role::create($request->only('name', 'description'));

        return redirect()->route('roles.index');
    }

    // Show edit form
    public function edit(Role $role)
    {
        return view('roles.edit', compact('role'));
    }

    // Update role
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'nullable'
        ]);

        $role->update($request->only('name', 'description'));

        return redirect()->route('roles.index');
    }

    // Delete role
    public function destroy(Role $role)
    {
        $role->delete();

        return redirect()->route('roles.index');
    }
}