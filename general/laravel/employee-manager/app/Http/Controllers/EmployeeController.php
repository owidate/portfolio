<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Employee::latest()->paginate(10),
            'edit' => Employee::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Employee::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Employee::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Employee::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['name' => 'required|string|max:1000', 'position' => 'required|string|max:1000', 'salary' => 'required|numeric']);
    }
}
