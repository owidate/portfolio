<!doctype html>
<meta charset="utf-8"><title>Property</title>
<h1>Property Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="address" placeholder="address" value="{{ old('address', $edit?->address) }}" required>
    <input type="text" step="any" name="type" placeholder="type" value="{{ old('type', $edit?->type) }}" required>
    <input type="number" step="any" name="rent" placeholder="rent" value="{{ old('rent', $edit?->rent) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->address }}</td><td>{{ $r->type }}</td><td>{{ $r->rent }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
