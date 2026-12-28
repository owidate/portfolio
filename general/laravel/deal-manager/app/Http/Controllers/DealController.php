<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use Illuminate\Http\Request;

class DealController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Deal::latest()->paginate(10),
            'edit' => Deal::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Deal::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Deal::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Deal::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['title' => 'required|string|max:1000', 'value' => 'required|numeric', 'stage' => 'required|string|max:1000']);
    }
}
