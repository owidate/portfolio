<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Property::latest()->paginate(10),
            'edit' => Property::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Property::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Property::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Property::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['address' => 'required|string|max:1000', 'type' => 'required|string|max:1000', 'rent' => 'required|numeric']);
    }
}
