<!doctype html>
<meta charset="utf-8"><title>Maintenance</title>
<h1>Maintenance Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="unit" placeholder="unit" value="{{ old('unit', $edit?->unit) }}" required>
    <input type="text" step="any" name="issue" placeholder="issue" value="{{ old('issue', $edit?->issue) }}" required>
    <input type="text" step="any" name="status" placeholder="status" value="{{ old('status', $edit?->status) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->unit }}</td><td>{{ $r->issue }}</td><td>{{ $r->status }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
