<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\DataTables;

class UserController extends Controller
{
    public function index()
    {
        return view('user.index');
    }

    public function getData(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::of(User::orderBy('name', 'asc'))
                ->addIndexColumn()
                ->addColumn('action', function ($row) {

                    $editUrl = route('users.edit', $row->id);
                    $deleteUrl = route('users.destroy', $row->id);

                    // harus inisialisasi dulu
                    $btn  = '<a href="' . $editUrl . '" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded mr-2">Edit</a>';
                    $btn .= '<button data-id="' . $row->id . '" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded materials-delete-table">Delete</button>';

                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }


    public function create()
    {
        return view('user.create');
    }

    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'name'          => 'required|string|max:255',
                'email'         => 'required|email|unique:users,email',
                'password'      => 'required|string|min:6',
            ]);
    
            User::create([
                'name'          => $data['name'] ?? null,
                'email'         => $data['email'] ?? null,
                'password'      => Hash::make($data['password']),
            ]);
    
            return redirect()->route('users.index')->with('success','User berhasil ditambahkan.');
        } catch (\Throwable $th) {
            return back()->with('failed','Terjadi kesalahan: ' . $th->getMessage());
        }
    }

    public function edit($id)
    {
        $data['user'] = User::findOrFail($id);

        return view('user.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);
    
            $data = $request->validate([
                'name'          => 'required|string|max:255',
                'email'         => 'required|email|unique:users,email,' . $user->id,
                'old_password'  => 'nullable|string|min:6',
                'new_password'  => 'nullable|string|min:6',
            ]);
    
            // Update basic data
            $user->name = $data['name'];
            $user->email = $data['email'];
    
            // Handle password update only if both fields are filled
            if ($request->filled('old_password') && $request->filled('new_password')) {
    
                // Check old password
                if (!Hash::check($request->old_password, $user->password)) {
                    return back()->with('failed', "Old password doesn't match!");
                }
    
                // Update new password
                $user->password = Hash::make($request->new_password);
            }
    
            $user->save();
            return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
        } catch (\Throwable $th) {
            return back()->with('failed','Terjadi kesalahan: ' . $th->getMessage());
        }
    }


    public function delete($id)
    {
        $user = User::findOrFail($id);
        return view('user.delete', compact('user'));
    }

    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();
    
            return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
        } catch (\Throwable $th) {
            return back()->with('failed','Terjadi kesalahan: ' . $th->getMessage());
        }
    }
}
