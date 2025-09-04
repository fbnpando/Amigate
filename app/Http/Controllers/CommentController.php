<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;

class CommentController extends Controller
{
   public function index() {
       $comments = Comment::with(['report', 'user'])->get();
       return view('comments.index', compact('comments'));
   }

   public function create() {
       $reports = Report::all();
       $users = User::all();
       return view('comments.create', compact('reports', 'users'));
   }

   public function store(Request $request) {
       $data = $request->validate([
           'report_id'=>'required|exists:reports,id',
           'user_id'=>'required|exists:users,id',
           'message'=>'required'
       ]);
       Comment::create($data);
       return redirect()->route('comments.index');
   }

   public function edit(Comment $comment) {
       $reports = Report::all();
       $users = User::all();
       return view('comments.edit', compact('comment', 'reports', 'users'));
   }

   public function update(Request $request, Comment $comment) {
       $data = $request->validate([
           'report_id'=>'required|exists:reports,id',
           'user_id'=>'required|exists:users,id',
           'message'=>'required'
       ]);
       $comment->update($data);
       return redirect()->route('comments.index');
   }

   public function destroy(Comment $comment) {
       $comment->delete();
       return redirect()->route('comments.index');
   }
}