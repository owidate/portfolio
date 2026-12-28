<?php

namespace App\Http\Controllers;

use App\Models\PasswordHint;
use Illuminate\Http\Request;

class PasswordHintController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => PasswordHint::latest()->paginate(10),
            'edit' => PasswordHint::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        PasswordHint::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        PasswordHint::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        PasswordHint::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['site' => 'required|string|max:1000', 'username' => 'required|string|max:1000', 'hint' => 'required|string|max:1000']);
    }
}
