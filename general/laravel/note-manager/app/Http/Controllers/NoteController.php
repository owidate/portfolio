<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Note::latest()->paginate(10),
            'edit' => Note::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Note::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Note::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Note::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['title' => 'required|string|max:1000', 'body' => 'required|string|max:1000']);
    }
}
