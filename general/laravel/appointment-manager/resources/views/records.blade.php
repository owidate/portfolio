<!doctype html>
<meta charset="utf-8"><title>Appointment</title>
<h1>Appointment Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="client" placeholder="client" value="{{ old('client', $edit?->client) }}" required>
    <input type="text" step="any" name="service" placeholder="service" value="{{ old('service', $edit?->service) }}" required>
    <input type="date" step="any" name="date" placeholder="date" value="{{ old('date', $edit?->date) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->client }}</td><td>{{ $r->service }}</td><td>{{ $r->date }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
