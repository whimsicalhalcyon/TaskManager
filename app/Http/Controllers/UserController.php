<?php

namespace App\Http\Controllers;

use App\Models\Logs;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function reg(Request $request){
        $request->validate([
            'surname' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Zа-яА-ЯёЁ\s-]+$/u'],
            'name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Zа-яА-ЯёЁ\s-]+$/u'],
            'login' => ['required', 'string', 'max:50', 'unique:users,login', 'regex:/^[a-zA-Z0-9_]+$/'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'surname.regex' => 'Фамилия должна содержать только буквы кириллицы или латиницы.',
            'name.regex' => 'Имя должно содержать только буквы кириллицы или латиницы.',
            'login.regex' => 'Логин должен содержать только латинские буквы, цифры и символ подчеркивания.',
        ]);

        $user = new User();
        $user->surname=$request->surname;
        $user->name=$request->name;
        $user->login=$request->login;
        $user->email=$request->email;
        $user->password=md5($request->password);
       // $user->role=$request->role;
        $user->save();

        Logs::logCreate('user', "Создан пользователь {$user->login}");
        return redirect()->route('welcome');

    }

    public function auth(Request $request){

        $request->validate([
            'login' => ['required'],
            'password' => ['required'],
        ], [
            'login.required' => 'Поле логин обязательно для заполнения.',
            'password.required' => 'Поле пароль обязательно для заполнения.',
        ]);

        $user = User::query()
            ->where('login', $request->login)
            ->where('password', md5($request->password))
            ->first();

        if($user){
            Auth::login($user);
            return redirect()->route('welcome');
        } else {
            return redirect()->back();
        }
    }

    public function logout(){
        Auth::logout();
        return redirect()->route('authorization');
    }

    public function index()
    {
        $users = User::all();
        return view('admin.user.index', ['users' => $users]);
    }

    public function store(Request $request) {
        $user = new User();
        $user->surname=$request->surname;
        $user->name=$request->name;
        $user->login=$request->login;
        $user->email=$request->email;
        $user->password=md5($request->password);
        $user->role=$request->role;
        $user->save();
        Logs::logCreate('user', "Создан пользователь {$user->login}");
        return redirect()->route('admin.user.index');
    }

    public function update(Request $request, User $user) {
        $user->surname=$request->surname;
        $user->name=$request->name;
        $user->login=$request->login;
        $user->email=$request->email;
        $user->role=$request->role;
        $user->update();
        Logs::logUpdate('user', "Обновлен пользователь {$user->login}");
        return redirect()->route('admin.user.index');
    }

    public function destroy(User $user) {
        $user->delete();
        Logs::logDelete('user', "Удален пользователь {$user->login}");
        return redirect()->route('admin.user.index');
    }

    public function sorted(Request $request) {
        $query = User::query();

        if($request->role) {
            $query = $query->where('role', $request->role);
        }
        $users = $query->paginate()->appends($request->query());
        return view('admin.user.index', ['users' => $users]);

    }
}
