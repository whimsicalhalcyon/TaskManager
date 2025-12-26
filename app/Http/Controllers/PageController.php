<?php

namespace App\Http\Controllers;

use App\Models\Logs;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function welcome(){
        if (Auth::check() ){
            $user = Auth::user();

            if ($user->role == 'admin'){
                return redirect()->route('admin.dashboard');
            } elseif ($user->role == 'manager'){
                return redirect()->route('manager.project.index');
            } elseif($user->role == 'user') {
                return redirect()->route('user.my');
            }
        }
        return view('welcome');
    }
    public function register(){
        return view('registration');
    }
    public function authorization(){
        return view('authorization');
    }
    public function dashboard(){
        $users = User::all();
        $project = Project::all();
        $task = Task::all();
        $logs = Logs::all();
        return view('admin.dashboard', ['users' => $users, 'project' => $project, 'task' => $task, 'logs' => $logs]);
    }

    public function error(){
        return view('error');
    }
}
