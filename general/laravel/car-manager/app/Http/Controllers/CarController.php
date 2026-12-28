<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Car::latest()->paginate(10),
            'edit' => Car::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Car::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Car::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Car::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['brand' => 'required|string|max:1000', 'model' => 'required|string|max:1000', 'year' => 'required|numeric']);
    }
}
