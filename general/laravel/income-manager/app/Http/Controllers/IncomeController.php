<?php

namespace App\Http\Controllers;

use App\Models\Income;
use Illuminate\Http\Request;

class IncomeController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Income::latest()->paginate(10),
            'edit' => Income::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Income::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Income::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Income::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['source' => 'required|string|max:1000', 'amount' => 'required|numeric', 'received_on' => 'required|date']);
    }
}
