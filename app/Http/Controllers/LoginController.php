<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Обработка формы аутентификации (POST /authenticate).
     */
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Перезашифровываем сессию (защита от fixation)
            $request->session()->regenerate();

            return redirect()->route('tasks.index')
                ->with('success', 'Вы вошли в систему.');
        }

        return back()->withInput($credentials)
            ->withErrors(['email' => 'Неверный e-mail или пароль.']);
    }

    /**
     * Показ формы аутентификации (или приветствия, если уже вошли).
     */
    public function login()
    {
        return view('login');
    }

    /**
     * Выход из системы.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
