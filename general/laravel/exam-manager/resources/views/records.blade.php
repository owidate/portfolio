<!doctype html>
<meta charset="utf-8"><title>Exam</title>
<h1>Exam Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="subject" placeholder="subject" value="{{ old('subject', $edit?->subject) }}" required>
    <input type="text" step="any" name="room" placeholder="room" value="{{ old('room', $edit?->room) }}" required>
    <input type="date" step="any" name="held_on" placeholder="held_on" value="{{ old('held_on', $edit?->held_on) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->subject }}</td><td>{{ $r->room }}</td><td>{{ $r->held_on }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
