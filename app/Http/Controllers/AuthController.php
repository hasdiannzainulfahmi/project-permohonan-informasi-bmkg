<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
   
    public function showLogin()
    {
        return view('auth.login');
    }

   public function processLogin(Request $request)
{
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required'
    ]);

    if (Auth::attempt($request->only('email', 'password'), $request->remember)) {
        $request->session()->regenerate();

        $user = Auth::user();

        // 🔥 CEK ROLE
        if ($user->role === 'admin') {
            return redirect()->route('dashboard')
                ->with('success', 'Selamat datang Admin 👋');
        }

        // default pelanggan / user
        return redirect()->route('home')
            ->with('success', 'Login berhasil, selamat datang 👋');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah',
    ]);
}


   
    public function showRegister()
    {
        return view('auth.register');
    }

    public function processRegister(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed'
        ], [
            'email.unique' => 'Email sudah terdaftar'
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'pelanggan'
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil, silakan login 🎉');
    }

    // =====================
    // LOGOUT
    // =====================
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Berhasil logout 👋');
    }


    //user 
    public function index()
{
    if (auth()->user()->role != 'admin') {
        abort(403);
    }

    $users = User::all();
    return view('Backend.user.index', compact('users'));
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
        'role' => 'required'
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role
    ]);

    return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan');
}

public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email,' . $user->id_user . ',id_user',
        'role' => 'required'
    ]);

    $data = [
        'name' => $request->name,
        'email' => $request->email,
        'role' => $request->role
    ];

    if ($request->password) {
        $data['password'] = Hash::make($request->password);
    }

    $user->update($data);

    return redirect()->route('user.index')->with('success', 'User berhasil diupdate');
}

public function delete($id)
{
    User::where('id_user', $id)->delete();

    return redirect()->route('user.index')->with('success', 'User berhasil dihapus');
}
}
