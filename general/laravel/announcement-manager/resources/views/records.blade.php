<!doctype html>
<meta charset="utf-8"><title>Announcement</title>
<h1>Announcement Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="title" placeholder="title" value="{{ old('title', $edit?->title) }}" required>
    <input type="text" step="any" name="audience" placeholder="audience" value="{{ old('audience', $edit?->audience) }}" required>
    <input type="date" step="any" name="posted_on" placeholder="posted_on" value="{{ old('posted_on', $edit?->posted_on) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->title }}</td><td>{{ $r->audience }}</td><td>{{ $r->posted_on }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
