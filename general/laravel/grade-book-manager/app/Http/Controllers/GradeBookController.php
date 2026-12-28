<?php

namespace App\Http\Controllers;

use App\Models\GradeBook;
use Illuminate\Http\Request;

class GradeBookController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => GradeBook::latest()->paginate(10),
            'edit' => GradeBook::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        GradeBook::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        GradeBook::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        GradeBook::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['student' => 'required|string|max:1000', 'subject' => 'required|string|max:1000', 'score' => 'required|numeric']);
    }
}
