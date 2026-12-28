<!doctype html>
<meta charset="utf-8"><title>Video</title>
<h1>Video Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="title" placeholder="title" value="{{ old('title', $edit?->title) }}" required>
    <input type="text" step="any" name="channel" placeholder="channel" value="{{ old('channel', $edit?->channel) }}" required>
    <input type="number" step="any" name="minutes" placeholder="minutes" value="{{ old('minutes', $edit?->minutes) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->title }}</td><td>{{ $r->channel }}</td><td>{{ $r->minutes }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
