<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Comment::latest()->paginate(10),
            'edit' => Comment::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Comment::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Comment::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Comment::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['author' => 'required|string|max:1000', 'message' => 'required|string|max:1000', 'rating' => 'required|numeric']);
    }
}
