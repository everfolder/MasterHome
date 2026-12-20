<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'fio' => ['required', 'regex:/^[А-Яа-яЁё\s-]+$/u'],
            'login' => ['required', 'unique:users,login', 'regex:/^[A-Za-z0-9-]+$/'],
            'phone' => ['required', 'unique:users,phone', 'regex:/^[0-9]+$/'],
            'email' => ['required', 'email', 'unique:users,email'],
            'role' => ['required', 'in:0,1'],
            'password' => ['required', 'min:6'],
            'password_repeat' => ['required', 'same:password'],
            'rules' => ['accepted'],
        ]);

        $user = new User();
        $user->fio = $request->fio;
        $user->login = $request->login;
        $user->phone = $request->phone;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->password = md5($request->password);
        $user->save();

        Auth::login($user);

        return redirect()->route('cabinet');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required'],
            'password' => ['required'],
        ]);

        $user = User::where('login', $request->login)
            ->where('password', md5($request->password))
            ->first();

        if ($user) {
            if ($user->is_blocked) {
                return back()->withErrors(['login' => 'Ваш аккаунт заблокирован'])->withInput();
            }

            Auth::login($user);
            $request->session()->regenerate();

            if ($user->role == 2) {
                return redirect()->route('admin');
            }

            return redirect()->route('cabinet');
        }

        return back()->withErrors(['login' => 'Неверный логин или пароль'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function adminIndex()
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $users = User::paginate(15);
        $profiles = \App\Models\ExecutorProfile::latest()->get();
        return view('admin.users', compact('users', 'profiles'));
    }

    public function toggleBlock($id)
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $user = User::findOrFail($id);
        $user->is_blocked = !$user->is_blocked;
        $user->save();
        return back()->with('success', 'Статус пользователя обновлён');
    }
}
