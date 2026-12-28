<!doctype html>
<meta charset="utf-8"><title>Flight</title>
<h1>Flight Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="code" placeholder="code" value="{{ old('code', $edit?->code) }}" required>
    <input type="text" step="any" name="destination" placeholder="destination" value="{{ old('destination', $edit?->destination) }}" required>
    <input type="date" step="any" name="departs_on" placeholder="departs_on" value="{{ old('departs_on', $edit?->departs_on) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->code }}</td><td>{{ $r->destination }}</td><td>{{ $r->departs_on }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
