<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Client::latest()->paginate(10),
            'edit' => Client::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Client::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Client::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Client::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['name' => 'required|string|max:1000', 'company' => 'required|string|max:1000', 'email' => 'required|string|max:1000']);
    }
}
