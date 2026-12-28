<?php

namespace App\Http\Controllers;

use App\Models\Parking;
use Illuminate\Http\Request;

class ParkingController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Parking::latest()->paginate(10),
            'edit' => Parking::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Parking::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Parking::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Parking::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['plate' => 'required|string|max:1000', 'slot' => 'required|string|max:1000', 'entered_on' => 'required|date']);
    }
}
