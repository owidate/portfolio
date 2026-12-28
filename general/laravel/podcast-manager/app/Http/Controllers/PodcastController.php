<?php

namespace App\Http\Controllers;

use App\Models\Podcast;
use Illuminate\Http\Request;

class PodcastController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Podcast::latest()->paginate(10),
            'edit' => Podcast::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Podcast::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Podcast::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Podcast::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['title' => 'required|string|max:1000', 'host' => 'required|string|max:1000', 'episodes' => 'required|numeric']);
    }
}
