<?php

namespace App\Http\Controllers;

use App\Models\License;
use Illuminate\Http\Request;

class LicenseController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => License::latest()->paginate(10),
            'edit' => License::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        License::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        License::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        License::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['product' => 'required|string|max:1000', 'license_key' => 'required|string|max:1000', 'expires_on' => 'required|date']);
    }
}
