<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class UserController extends Controller
{
    public function index(Request $request)
    {
        $data['title'] = 'Data User';
        $data['q'] = $request->q;
        $data['rows'] = User::where('name', 'like', '%' . $request->q . '%')->get();
        return view('superAdmin.users.index', $data);
    }

    public function create(Request $request)
    {
        $data['title'] = 'Tambah User';
        $data['role_id'] = ['1' => 'Super Admin', '2' => 'Admin'];
        return view('superAdmin.users.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:users',
            'password' => 'required',
            'role_id' => 'required',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role_id = $request->role_id;
        $user->save();
        return redirect('superAdmin/users')->with('success', 'Tambah Data Berhasil');
    }

    public function show(User $user)
    {
    }

    public function edit(User $user)
    {
        $data['title'] = 'Edit User';
        $data['row'] = $user;
        $data['role_id'] = ['1' => 'Super Admin', '2' => 'Admin'];
        return view('superAdmin.users.edit', $data);
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'role_id' => 'required',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->password)
            $user->password = Hash::make($request->password);
        $user->role_id = $request->role_id;
        $user->save();
        return redirect('superAdmin/users')->with('success', 'Ubah Data Berhasil');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect('superAdmin/users')->with('success', 'Hapus Data Berhasil');
    }
}
