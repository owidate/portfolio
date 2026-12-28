<!doctype html>
<meta charset="utf-8"><title>Score</title>
<h1>Score Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="player" placeholder="player" value="{{ old('player', $edit?->player) }}" required>
    <input type="number" step="any" name="points" placeholder="points" value="{{ old('points', $edit?->points) }}" required>
    <input type="date" step="any" name="scored_on" placeholder="scored_on" value="{{ old('scored_on', $edit?->scored_on) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->player }}</td><td>{{ $r->points }}</td><td>{{ $r->scored_on }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
