<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Member::latest()->paginate(10),
            'edit' => Member::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Member::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Member::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Member::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['name' => 'required|string|max:1000', 'plan' => 'required|string|max:1000', 'joined_on' => 'required|date']);
    }
}
