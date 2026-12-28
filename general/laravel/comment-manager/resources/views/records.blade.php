<!doctype html>
<meta charset="utf-8"><title>Comment</title>
<h1>Comment Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="author" placeholder="author" value="{{ old('author', $edit?->author) }}" required>
    <input type="text" step="any" name="message" placeholder="message" value="{{ old('message', $edit?->message) }}" required>
    <input type="number" step="any" name="rating" placeholder="rating" value="{{ old('rating', $edit?->rating) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->author }}</td><td>{{ $r->message }}</td><td>{{ $r->rating }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
