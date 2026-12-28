<!doctype html>
<meta charset="utf-8"><title>Grade Book</title>
<h1>Grade Book Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="student" placeholder="student" value="{{ old('student', $edit?->student) }}" required>
    <input type="text" step="any" name="subject" placeholder="subject" value="{{ old('subject', $edit?->subject) }}" required>
    <input type="number" step="any" name="score" placeholder="score" value="{{ old('score', $edit?->score) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->student }}</td><td>{{ $r->subject }}</td><td>{{ $r->score }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
