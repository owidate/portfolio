<!doctype html>
<meta charset="utf-8"><title>Review</title>
<h1>Review Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="product" placeholder="product" value="{{ old('product', $edit?->product) }}" required>
    <input type="number" step="any" name="stars" placeholder="stars" value="{{ old('stars', $edit?->stars) }}" required>
    <input type="text" step="any" name="comment" placeholder="comment" value="{{ old('comment', $edit?->comment) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->product }}</td><td>{{ $r->stars }}</td><td>{{ $r->comment }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
