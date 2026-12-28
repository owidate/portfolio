<?php

namespace App\Http\Controllers;

use App\Models\VendorQuote;
use Illuminate\Http\Request;

class VendorQuoteController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => VendorQuote::latest()->paginate(10),
            'edit' => VendorQuote::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        VendorQuote::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        VendorQuote::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        VendorQuote::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['vendor' => 'required|string|max:1000', 'item' => 'required|string|max:1000', 'price' => 'required|numeric']);
    }
}
