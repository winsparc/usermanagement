<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // Assuming you use default User model
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Storage;

class UserController extends Controller
{
    // Show all users
    public function index()
    {
       // $users = User::all();
         $users = User::with('salary')->get();
        return view('users.index', compact('users'));
    }

    // Show form to create user
    public function create()
    {
        return view('users.create');
    }

    // Store user data
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
             'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
           $imagePath = null;
           if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('users', 'public');
    }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'image' => $imagePath,
        ]);

        return redirect('/users')->with('success', 'User created successfully!');
    }

    // Show edit form
    public function edit($id)
    {
        $user = User::findOrFail($id);
       return view('users.create', compact('user'));
    }

    // Update user
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
             'image' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);
          $data = [
        'name' => $request->name,
        'email' => $request->email,
    ];

        if ($request->hasFile('image')) {
        // Delete old image if exists
        if ($user->image && Storage::disk('public')->exists($user->image)) {
            Storage::disk('public')->delete($user->image);
        }

        // Upload new one
        $data['image'] = $request->file('image')->store('users', 'public');
    }


        $user->update(
         $data
    );

        return redirect('/users')->with('success', 'User updated successfully!');
    }

    // Delete user
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect('/users')->with('success', 'User deleted successfully!');
    }
}
