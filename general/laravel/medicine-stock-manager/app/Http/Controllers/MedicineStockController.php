<?php

namespace App\Http\Controllers;

use App\Models\MedicineStock;
use Illuminate\Http\Request;

class MedicineStockController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => MedicineStock::latest()->paginate(10),
            'edit' => MedicineStock::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        MedicineStock::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        MedicineStock::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        MedicineStock::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['name' => 'required|string|max:1000', 'quantity' => 'required|numeric', 'expires_on' => 'required|date']);
    }
}
