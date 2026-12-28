<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Exam::latest()->paginate(10),
            'edit' => Exam::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Exam::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Exam::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Exam::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['subject' => 'required|string|max:1000', 'room' => 'required|string|max:1000', 'held_on' => 'required|date']);
    }
}
