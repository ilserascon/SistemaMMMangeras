<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        $users = User::when($request->name, function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->name . '%');
            })
            ->when($request->role_id, function ($query) use ($request) {
                $query->where('role_id', $request->role_id);
            })
            ->paginate(10);

        $roles = Role::all()->keyBy('id');

        return view('admin.users.index', compact('users', 'roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'role_id' => 'required|exists:roles,id',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Usuario creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        $roles = Role::all();
        $user = User::findOrFail($id); 
        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        $user = User::findOrFail($id); 

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role_id' => 'required|exists:roles,id',
        ]);

        $data = $request->only(['name', 'email', 'role_id', 'inhabilitado']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Usuario actualizado.');
    }

    /**s
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        $user = User::findOrFail($id);
        $user->inhabilitado = true;
        $user->save();

        return redirect()->route('admin.users.index')
            ->with('success', 'Usuario inhabilitado correctamente');
    }

    public function validarPasswordAdmin(Request $request)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }
        
        $user = User::find(1); // usuario con id 1

        if (!$user) {
            return response()->json([
                'success' => false
            ]);
        }

        if (Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => true
            ]);
        }

        return response()->json([
            'success' => false
        ]);
    }
}
