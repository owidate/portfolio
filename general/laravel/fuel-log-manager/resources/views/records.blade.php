<!doctype html>
<meta charset="utf-8"><title>Fuel Log</title>
<h1>Fuel Log Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="plate" placeholder="plate" value="{{ old('plate', $edit?->plate) }}" required>
    <input type="number" step="any" name="liters" placeholder="liters" value="{{ old('liters', $edit?->liters) }}" required>
    <input type="date" step="any" name="filled_on" placeholder="filled_on" value="{{ old('filled_on', $edit?->filled_on) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->plate }}</td><td>{{ $r->liters }}</td><td>{{ $r->filled_on }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
