<?php

namespace App\Http\Controllers;

use App\Models\Birthday;
use Illuminate\Http\Request;

class BirthdayController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Birthday::latest()->paginate(10),
            'edit' => Birthday::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Birthday::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Birthday::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Birthday::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['name' => 'required|string|max:1000', 'date' => 'required|date', 'gift_idea' => 'required|string|max:1000']);
    }
}
