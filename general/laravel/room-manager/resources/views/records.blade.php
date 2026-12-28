<!doctype html>
<meta charset="utf-8"><title>Room</title>
<h1>Room Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="number" placeholder="number" value="{{ old('number', $edit?->number) }}" required>
    <input type="text" step="any" name="type" placeholder="type" value="{{ old('type', $edit?->type) }}" required>
    <input type="number" step="any" name="price" placeholder="price" value="{{ old('price', $edit?->price) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->number }}</td><td>{{ $r->type }}</td><td>{{ $r->price }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
