<?php

namespace App\Http\Controllers;
 
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
 
class AuthController extends Controller
{
    public function showRegister() { return view('auth.register'); }
    public function showLogin()    { return view('auth.login'); }
 
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',  // 'confirmed' checks password_confirmation field
            'phone'    => 'nullable|string|max:20',
        ]);
 
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'phone'    => $request->phone,
        ]);
 
        Auth::login($user);  // Auto login after registration
 
        return redirect()->route('home')->with('success', 'Welcome to Edwin\'s Merchandise!');
    }
 
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);
 
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
 
            // Redirect admins to admin dashboard, customers to homepage
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
 
            return redirect()->intended(route('home'));
        }
 
        return back()->withErrors(['email' => 'Email or password is incorrect.']);
    }
 
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
 
        return redirect()->route('home');
    }
 
    public function profile()
    {
        /** @var \App\Models\User $user */
        $user   = Auth::user();
        $orders = $user->orders()->latest()->take(5)->get();
    return view('auth.profile', compact('orders'));
    }
 
    public function updateProfile(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $request->validate([
            'name'    => 'required|string|max:100',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city'    => 'nullable|string|max:50',
            'state'   => 'nullable|string|max:50',
    ]);
        $user->update($request->only('name', 'phone', 'address', 'city', 'state'));
        return back()->with('success', 'Profile updated!');
    }
}
 
