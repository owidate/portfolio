<!doctype html>
<meta charset="utf-8"><title>Password Hint</title>
<h1>Password Hint Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="site" placeholder="site" value="{{ old('site', $edit?->site) }}" required>
    <input type="text" step="any" name="username" placeholder="username" value="{{ old('username', $edit?->username) }}" required>
    <input type="text" step="any" name="hint" placeholder="hint" value="{{ old('hint', $edit?->hint) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->site }}</td><td>{{ $r->username }}</td><td>{{ $r->hint }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
