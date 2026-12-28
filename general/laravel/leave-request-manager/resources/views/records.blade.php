<!doctype html>
<meta charset="utf-8"><title>Leave Request</title>
<h1>Leave Request Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="employee" placeholder="employee" value="{{ old('employee', $edit?->employee) }}" required>
    <input type="text" step="any" name="reason" placeholder="reason" value="{{ old('reason', $edit?->reason) }}" required>
    <input type="date" step="any" name="from_date" placeholder="from_date" value="{{ old('from_date', $edit?->from_date) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->employee }}</td><td>{{ $r->reason }}</td><td>{{ $r->from_date }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
