<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use Illuminate\Http\Request;

class IdeaController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Idea::latest()->paginate(10),
            'edit' => Idea::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Idea::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Idea::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Idea::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['title' => 'required|string|max:1000', 'category' => 'required|string|max:1000', 'score' => 'required|numeric']);
    }
}
