<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Room::latest()->paginate(10),
            'edit' => Room::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Room::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Room::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Room::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['number' => 'required|string|max:1000', 'type' => 'required|string|max:1000', 'price' => 'required|numeric']);
    }
}
