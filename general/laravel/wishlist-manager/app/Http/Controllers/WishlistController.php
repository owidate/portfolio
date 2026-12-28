<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Wishlist::latest()->paginate(10),
            'edit' => Wishlist::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Wishlist::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Wishlist::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Wishlist::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['item' => 'required|string|max:1000', 'store' => 'required|string|max:1000', 'price' => 'required|numeric']);
    }
}
