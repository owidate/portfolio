<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => MenuItem::latest()->paginate(10),
            'edit' => MenuItem::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        MenuItem::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        MenuItem::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        MenuItem::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['name' => 'required|string|max:1000', 'category' => 'required|string|max:1000', 'price' => 'required|numeric']);
    }
}
