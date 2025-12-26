<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Logs;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Project $project)
    {
        $tasks = Task::where('project_id', $project->id)->get();
        $users = User::all();
        $comments = Comment::all();
        return view('manager.task.index', [
            'project' => $project,
            'tasks'   => $tasks,
            'users'   => $users,
            'comments' => $comments,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function updateUser(Request $request, Task $task)
    {
        $task->status=$request->status;
        $task->update();
        Logs::logCreate('task', 'Обновлена задача');
        return redirect()->route('user.my');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'deadline' => ['required', 'date', 'after_or_equal:today'],
        ], [
            'deadline.after_or_equal' => 'Дедлайн не может быть ранее текущей даты.',
        ]);
        $task = new Task();
        $task->title=$request->title;
        $task->description=$request->description;
        $task->priority=$request->priority;
        $task->deadline=$request->deadline;
        $task->status='new';
        $task->user_id=$request->user_id;
        $task->project_id=$request->project_id;
        $task->save();
        Logs::logCreate('task', 'Добавлена задача');
        return redirect()->route('manager.task.index', $request->project_id);
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $tasks = Task::query()->where('user_id', Auth::id())->with('comment')->get();
        $logs = Logs::query()->where('user_id', Auth::id())->orderByDesc('created_at', 'desc')->get();
        return view('user.my', ['tasks' => $tasks, 'logs' => $logs]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        //dd($request);
        $task->title=$request->title;
        $task->description=$request->description;
        $task->priority=$request->priority;
        $task->deadline=$request->deadline;
        $task->status=$request->status;
        $task->user_id=$request->user_id;
        $task->update();
        Logs::logCreate('task', 'Обновлена задача');
        return redirect()->route('manager.task.index', $request->project_id);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();
        Logs::logDelete('task', 'Удалена задача');
        return redirect()->route('manager.task.index', $task->project_id);
    }

    public function sorted(Request $request, Project $project){
        $tasks = Task::query()->where('project_id', $request->project_id);

        if ($request->filled('deadline')) {
            $tasks->where('deadline', $request->deadline);
        }

        if ($request->filled('priority')) {
            $tasks->where('priority', $request->priority);
        }

        if ($request->filled('status')) {
            $tasks->where('status', $request->status);
        }

        $tasks = $tasks->with('user')->get();
        $users = User::all();
        $project = Project::find($request->project_id);

        return view('manager.task.index', ['tasks' => $tasks, 'users' => $users, 'project' => $project,
        ]);
    }
}
