<!doctype html>
<meta charset="utf-8"><title>Quiz</title>
<h1>Quiz Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="question" placeholder="question" value="{{ old('question', $edit?->question) }}" required>
    <input type="text" step="any" name="answer" placeholder="answer" value="{{ old('answer', $edit?->answer) }}" required>
    <input type="number" step="any" name="points" placeholder="points" value="{{ old('points', $edit?->points) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->question }}</td><td>{{ $r->answer }}</td><td>{{ $r->points }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
