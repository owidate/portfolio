<?php

namespace App\Http\Controllers;

use App\Models\PackingItem;
use Illuminate\Http\Request;

class PackingItemController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => PackingItem::latest()->paginate(10),
            'edit' => PackingItem::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        PackingItem::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        PackingItem::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        PackingItem::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['item' => 'required|string|max:1000', 'quantity' => 'required|numeric', 'category' => 'required|string|max:1000']);
    }
}
