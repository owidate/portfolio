<!doctype html>
<meta charset="utf-8"><title>Warehouse</title>
<h1>Warehouse Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="name" placeholder="name" value="{{ old('name', $edit?->name) }}" required>
    <input type="text" step="any" name="location" placeholder="location" value="{{ old('location', $edit?->location) }}" required>
    <input type="number" step="any" name="capacity" placeholder="capacity" value="{{ old('capacity', $edit?->capacity) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->name }}</td><td>{{ $r->location }}</td><td>{{ $r->capacity }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
