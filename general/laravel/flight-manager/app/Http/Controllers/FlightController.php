<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use Illuminate\Http\Request;

class FlightController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Flight::latest()->paginate(10),
            'edit' => Flight::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Flight::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Flight::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Flight::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['code' => 'required|string|max:1000', 'destination' => 'required|string|max:1000', 'departs_on' => 'required|date']);
    }
}
