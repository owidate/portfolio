<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Campaign::latest()->paginate(10),
            'edit' => Campaign::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Campaign::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Campaign::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Campaign::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['title' => 'required|string|max:1000', 'budget' => 'required|numeric', 'starts_on' => 'required|date']);
    }
}
