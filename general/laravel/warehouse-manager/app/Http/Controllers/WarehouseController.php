<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Warehouse::latest()->paginate(10),
            'edit' => Warehouse::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Warehouse::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Warehouse::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Warehouse::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['name' => 'required|string|max:1000', 'location' => 'required|string|max:1000', 'capacity' => 'required|numeric']);
    }
}
