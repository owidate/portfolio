<!doctype html>
<meta charset="utf-8"><title>Vendor Quote</title>
<h1>Vendor Quote Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="vendor" placeholder="vendor" value="{{ old('vendor', $edit?->vendor) }}" required>
    <input type="text" step="any" name="item" placeholder="item" value="{{ old('item', $edit?->item) }}" required>
    <input type="number" step="any" name="price" placeholder="price" value="{{ old('price', $edit?->price) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->vendor }}</td><td>{{ $r->item }}</td><td>{{ $r->price }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
