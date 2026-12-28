<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Quiz::latest()->paginate(10),
            'edit' => Quiz::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Quiz::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Quiz::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Quiz::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['question' => 'required|string|max:1000', 'answer' => 'required|string|max:1000', 'points' => 'required|numeric']);
    }
}
