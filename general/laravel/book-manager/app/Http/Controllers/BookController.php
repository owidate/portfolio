<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        return view('records', [
            'records' => Book::latest()->paginate(10),
            'edit' => Book::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Book::create($this->rules($request));
        return redirect('/')->with('status', 'Saved');
    }

    public function update(Request $request, int $id)
    {
        Book::findOrFail($id)->update($this->rules($request));
        return redirect('/')->with('status', 'Updated');
    }

    public function destroy(int $id)
    {
        Book::findOrFail($id)->delete();
        return redirect('/')->with('status', 'Deleted');
    }

    private function rules(Request $request): array
    {
        return $request->validate(['title' => 'required|string|max:1000', 'author' => 'required|string|max:1000', 'year' => 'required|numeric']);
    }
}
