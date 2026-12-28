<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Donation::latest()->paginate(10),
            'edit' => Donation::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Donation::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Donation::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Donation::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['donor' => 'required|string|max:1000', 'amount' => 'required|numeric', 'given_on' => 'required|date']);
    }
}
