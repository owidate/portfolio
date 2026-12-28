<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Announcement::latest()->paginate(10),
            'edit' => Announcement::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Announcement::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Announcement::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Announcement::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['title' => 'required|string|max:1000', 'audience' => 'required|string|max:1000', 'posted_on' => 'required|date']);
    }
}
