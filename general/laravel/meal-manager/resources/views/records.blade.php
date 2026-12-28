<!doctype html>
<meta charset="utf-8"><title>Meal</title>
<h1>Meal Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="name" placeholder="name" value="{{ old('name', $edit?->name) }}" required>
    <input type="number" step="any" name="calories" placeholder="calories" value="{{ old('calories', $edit?->calories) }}" required>
    <input type="date" step="any" name="eaten_on" placeholder="eaten_on" value="{{ old('eaten_on', $edit?->eaten_on) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->name }}</td><td>{{ $r->calories }}</td><td>{{ $r->eaten_on }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
