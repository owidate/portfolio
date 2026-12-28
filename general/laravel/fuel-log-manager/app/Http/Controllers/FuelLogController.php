<?php

namespace App\Http\Controllers;

use App\Models\FuelLog;
use Illuminate\Http\Request;

class FuelLogController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => FuelLog::latest()->paginate(10),
            'edit' => FuelLog::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        FuelLog::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        FuelLog::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        FuelLog::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['plate' => 'required|string|max:1000', 'liters' => 'required|numeric', 'filled_on' => 'required|date']);
    }
}
