<!doctype html>
<meta charset="utf-8"><title>Event</title>
<h1>Event Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="title" placeholder="title" value="{{ old('title', $edit?->title) }}" required>
    <input type="text" step="any" name="venue" placeholder="venue" value="{{ old('venue', $edit?->venue) }}" required>
    <input type="date" step="any" name="held_on" placeholder="held_on" value="{{ old('held_on', $edit?->held_on) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->title }}</td><td>{{ $r->venue }}</td><td>{{ $r->held_on }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
