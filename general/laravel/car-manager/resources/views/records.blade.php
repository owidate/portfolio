<!doctype html>
<meta charset="utf-8"><title>Car</title>
<h1>Car Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="brand" placeholder="brand" value="{{ old('brand', $edit?->brand) }}" required>
    <input type="text" step="any" name="model" placeholder="model" value="{{ old('model', $edit?->model) }}" required>
    <input type="number" step="any" name="year" placeholder="year" value="{{ old('year', $edit?->year) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->brand }}</td><td>{{ $r->model }}</td><td>{{ $r->year }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
