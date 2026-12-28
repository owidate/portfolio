<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Subscription::latest()->paginate(10),
            'edit' => Subscription::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Subscription::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Subscription::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Subscription::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['service' => 'required|string|max:1000', 'cost' => 'required|numeric', 'renews_on' => 'required|date']);
    }
}
