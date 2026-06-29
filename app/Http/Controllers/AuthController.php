<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Write static login information to the session.
 * Use for test purposes.
 */
class AuthController extends Controller
{
    public function loginView() {
        return view('login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'ab_name' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt(['ab_name' => $credentials['ab_name'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();
            
            // Set old session variables just in case old code relies on it
            $user = Auth::user();
            $request->session()->put('abalo_user', $user->ab_name);
            $request->session()->put('abalo_mail', $user->ab_mail);
            $request->session()->put('abalo_time', time());

            if ($user->ab_name === 'admin') {
                return redirect('/dashboard');
            }

            return redirect()->intended('/articles');
        }

        return back()->withErrors([
            'ab_name' => 'Die angegebenen Zugangsdaten sind nicht korrekt.',
        ])->onlyInput('ab_name');
    }

    public function registerView() {
        return view('register');
    }

    public function register(Request $request) {
        $credentials = $request->validate([
            'ab_name' => ['required', 'unique:ab_user,ab_name', 'max:80'],
            'ab_mail' => ['required', 'email', 'unique:ab_user,ab_mail', 'max:200'],
            'password' => ['required', 'confirmed', 'min:6'],
        ]);

        $user = new \App\Models\User();
        $user->ab_name = $credentials['ab_name'];
        $user->ab_mail = $credentials['ab_mail'];
        $user->ab_password = \Illuminate\Support\Facades\Hash::make($credentials['password']);
        $user->save();

        Auth::login($user);

        $request->session()->regenerate();
        $request->session()->put('abalo_user', $user->ab_name);
        $request->session()->put('abalo_mail', $user->ab_mail);
        $request->session()->put('abalo_time', time());

        return redirect()->intended('/articles');
    }

    public function logout(Request $request) {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login');
    }

    public function isLoggedIn(Request $request) {
        if(Auth::check()) {
            $user = Auth::user();
            $r["user"] = $user->ab_name;
            $r["time"] = $request->session()->get('abalo_time', time());
            $r["mail"] = $user->ab_mail;
            $r["auth"] = "true";
        } else {
            $r["auth"]="false";
        }
        return response()->json($r);
    }
}
