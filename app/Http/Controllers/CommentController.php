<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Logs;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $comment = new Comment();
        $comment->task_id = $request->task_id;
        $comment->user_id = Auth::id();
        $comment->comment = $request->comment;
        $comment->save();

        Logs::logCreate('comment', 'Добавлен комментарий');
        return redirect()->route('user.my');
    }

    /**
     * Display the specified resource.
     */
    public function show(Comment $comment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Comment $comment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Comment $comment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        $comment->delete();
        Logs::logDelete('comment', 'Удален комментарий');
        return redirect()->route('user.my');
    }
}
