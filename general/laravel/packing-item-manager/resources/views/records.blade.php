<!doctype html>
<meta charset="utf-8"><title>Packing Item</title>
<h1>Packing Item Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="item" placeholder="item" value="{{ old('item', $edit?->item) }}" required>
    <input type="number" step="any" name="quantity" placeholder="quantity" value="{{ old('quantity', $edit?->quantity) }}" required>
    <input type="text" step="any" name="category" placeholder="category" value="{{ old('category', $edit?->category) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->item }}</td><td>{{ $r->quantity }}</td><td>{{ $r->category }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
