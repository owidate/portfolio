<?php

namespace App\Http\Controllers;

use App\Models\GardenTask;
use Illuminate\Http\Request;

class GardenTaskController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => GardenTask::latest()->paginate(10),
            'edit' => GardenTask::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        GardenTask::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        GardenTask::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        GardenTask::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['title' => 'required|string|max:1000', 'season' => 'required|string|max:1000', 'due_date' => 'required|date']);
    }
}
