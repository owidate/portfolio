<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Appointment::latest()->paginate(10),
            'edit' => Appointment::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Appointment::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Appointment::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Appointment::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['client' => 'required|string|max:1000', 'service' => 'required|string|max:1000', 'date' => 'required|date']);
    }
}
