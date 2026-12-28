<!doctype html>
<meta charset="utf-8"><title>Podcast</title>
<h1>Podcast Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="title" placeholder="title" value="{{ old('title', $edit?->title) }}" required>
    <input type="text" step="any" name="host" placeholder="host" value="{{ old('host', $edit?->host) }}" required>
    <input type="number" step="any" name="episodes" placeholder="episodes" value="{{ old('episodes', $edit?->episodes) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->title }}</td><td>{{ $r->host }}</td><td>{{ $r->episodes }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
