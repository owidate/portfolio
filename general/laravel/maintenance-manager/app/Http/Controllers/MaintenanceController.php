<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Maintenance::latest()->paginate(10),
            'edit' => Maintenance::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Maintenance::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Maintenance::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Maintenance::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['unit' => 'required|string|max:1000', 'issue' => 'required|string|max:1000', 'status' => 'required|string|max:1000']);
    }
}
