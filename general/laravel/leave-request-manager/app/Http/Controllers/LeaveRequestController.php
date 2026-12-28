<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => LeaveRequest::latest()->paginate(10),
            'edit' => LeaveRequest::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        LeaveRequest::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        LeaveRequest::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        LeaveRequest::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['employee' => 'required|string|max:1000', 'reason' => 'required|string|max:1000', 'from_date' => 'required|date']);
    }
}
