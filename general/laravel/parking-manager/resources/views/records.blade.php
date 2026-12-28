<!doctype html>
<meta charset="utf-8"><title>Parking</title>
<h1>Parking Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="plate" placeholder="plate" value="{{ old('plate', $edit?->plate) }}" required>
    <input type="text" step="any" name="slot" placeholder="slot" value="{{ old('slot', $edit?->slot) }}" required>
    <input type="date" step="any" name="entered_on" placeholder="entered_on" value="{{ old('entered_on', $edit?->entered_on) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->plate }}</td><td>{{ $r->slot }}</td><td>{{ $r->entered_on }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
