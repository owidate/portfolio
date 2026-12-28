<?php

namespace App\Http\Controllers;

use App\Models\Match;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Match::latest()->paginate(10),
            'edit' => Match::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Match::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Match::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Match::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['home' => 'required|string|max:1000', 'away' => 'required|string|max:1000', 'played_on' => 'required|date']);
    }
}
