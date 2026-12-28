<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Review::latest()->paginate(10),
            'edit' => Review::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Review::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Review::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Review::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['product' => 'required|string|max:1000', 'stars' => 'required|numeric', 'comment' => 'required|string|max:1000']);
    }
}
