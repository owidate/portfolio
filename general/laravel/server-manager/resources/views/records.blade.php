<!doctype html>
<meta charset="utf-8"><title>Server</title>
<h1>Server Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="name" placeholder="name" value="{{ old('name', $edit?->name) }}" required>
    <input type="text" step="any" name="ip_address" placeholder="ip_address" value="{{ old('ip_address', $edit?->ip_address) }}" required>
    <input type="text" step="any" name="region" placeholder="region" value="{{ old('region', $edit?->region) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->name }}</td><td>{{ $r->ip_address }}</td><td>{{ $r->region }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
