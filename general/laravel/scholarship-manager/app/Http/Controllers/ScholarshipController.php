<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use Illuminate\Http\Request;

class ScholarshipController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Scholarship::latest()->paginate(10),
            'edit' => Scholarship::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Scholarship::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Scholarship::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Scholarship::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['title' => 'required|string|max:1000', 'amount' => 'required|numeric', 'deadline' => 'required|date']);
    }
}
