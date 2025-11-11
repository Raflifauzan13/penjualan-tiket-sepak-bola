<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
class UserController extends Controller
{
    // ===== LOGIN & LOGOUT =====
    public function Login()
    {
        return view('login');
    }

    public function actionLogin(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Redirect berdasarkan usertype
            return match ($user->usertype) {
                'admin'    => redirect('/dashboard'),
                'customer' => redirect()->route('userdashboard'),
                'scanner'  => redirect()->route('tiket.scan'),
                default    => redirect()->route('login')->with('error', 'Role tidak dikenali'),
            };
        }

        return back()->with('error', 'Email atau password salah.')->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect('/login')->with('success', 'Anda telah logout.');
    }

    public function register()
    {
        return view('register');
    }
    public function actionregister(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'terms'    => 'accepted',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'usertype' => 'customer',
        ]);

        // Log the user in
        Auth::login($user);

        return redirect()->route('login')->with('success', 'Registrasi berhasil. silahkan login.');
    }
    public function index()
    {
        return view('user.dashboard');
    }
    // ===== CRUD USER =====
    public function indexadmin()
    {
        $users = User::all();
        return view('admin.keloladatauser.index', compact('users'));
    }

    public function create()
    {
        return view('admin.keloladatauser.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'usertype' => 'required|in:admin,customer,scanner',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'usertype' => $request->usertype,
        ]);

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan!');
    }

    public function destroy(string $id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('user.index')->with('success', 'User berhasil dihapus!');
    }
}
