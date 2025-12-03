<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    // TAMPILKAN TABLE DI DASHBOARD
    public function index(Request $request)
{
    $search = $request->search;
    $role = $request->role;

    $users = User::when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%$search%")
                      ->orWhere('email', 'like', "%$search%");
            })
            ->when($role, function ($query) use ($role) {
                $query->where('role', $role);
            })
            ->paginate(5)
            ->withQueryString();

    return view('dashboard.user.index', compact('users'));
}

    
    

    // FORM TAMBAH USER
    public function create()
{
    return view('dashboard.user.create');
}


    // PROSES SIMPAN USER BARU
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'role'     => 'required|in:admin,pegawai,pelanggan',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'role'     => $request->role,
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'User berhasil ditambahkan.');
    }

    // READ -> DETAIL USER
    public function show(User $user)
    {
        return view('dashboard.user.show', compact('user'));

    }

    // FORM EDIT USER
    public function edit(User $user)
    {
        return view('dashboard.user.edit', compact('user'));

    }

    // PROSES UPDATE USER
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => 'required|in:admin,pegawai,pelanggan',
            'password' => 'nullable|min:6',
        ]);

        $user->name  = $request->name;
        $user->email = $request->email;
        $user->role  = $request->role;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.dashboard')->with('success', 'User berhasil diperbarui.');
    }

    // DELETE USER
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.dashboard')->with('success', 'User berhasil dihapus.');
    }

    // UPDATE ROLE
    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:admin,pegawai,pelanggan',
        ]);

        $user->update(['role' => $request->role]);

        return redirect()->route('admin.dashboard')->with('success', 'Role berhasil diubah.');
    }
}