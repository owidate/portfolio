<!doctype html>
<meta charset="utf-8"><title>Match</title>
<h1>Match Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="home" placeholder="home" value="{{ old('home', $edit?->home) }}" required>
    <input type="text" step="any" name="away" placeholder="away" value="{{ old('away', $edit?->away) }}" required>
    <input type="date" step="any" name="played_on" placeholder="played_on" value="{{ old('played_on', $edit?->played_on) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->home }}</td><td>{{ $r->away }}</td><td>{{ $r->played_on }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
