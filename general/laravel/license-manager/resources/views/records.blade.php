<!doctype html>
<meta charset="utf-8"><title>License</title>
<h1>License Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="product" placeholder="product" value="{{ old('product', $edit?->product) }}" required>
    <input type="text" step="any" name="license_key" placeholder="license_key" value="{{ old('license_key', $edit?->license_key) }}" required>
    <input type="date" step="any" name="expires_on" placeholder="expires_on" value="{{ old('expires_on', $edit?->expires_on) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->product }}</td><td>{{ $r->license_key }}</td><td>{{ $r->expires_on }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
