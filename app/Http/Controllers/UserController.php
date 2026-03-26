<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // ------ Регистрация ----------

    // Вывод страницы регистрации
    public function create()
    {
        return view('register');
    }

    // Логика регистрации
    public function store(Request $request)
    {
        // Проверяем входящие данные на соответствие правилам валидации
        $request->validate([
            'fullname' => 'required|regex:/^[а-яА-Я ]+$/iu',
            'login' => 'required|unique:users|regex:/(^([a-zA-z]+)(\d+)?$)/u',
            'email' => 'email|unique:users',
            'password' => 'required|min:4|confirmed',
            'agree' => 'required',
        ]);

        //Записываем данные в таблицу
        User::create([
            'fullname' => $request->fullname,
            'login' => $request->login,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'agree' => $request->agree
        ]);

        //Возврат на страницу какую-нибудь
        return view('login');
    }

    // ---------- Авторизация -----------

    // Вывод страницы авторизации
    public function indexLogin()
    {
        return view('login');
    }

    // Логика авторизации
    public function login(Request $request)
    {
        if(Auth::attempt($request->only(['login', 'password']))) {
            return redirect('products');
        }
        return back()->with(['message' => 'Неверный логин или пароль']);
    }

    // Логика выхода из учетной записи
    public function logout()
    {
        Auth::logout();
        return view('login');
    }
}
