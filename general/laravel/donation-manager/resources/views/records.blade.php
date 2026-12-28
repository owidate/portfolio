<!doctype html>
<meta charset="utf-8"><title>Donation</title>
<h1>Donation Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="donor" placeholder="donor" value="{{ old('donor', $edit?->donor) }}" required>
    <input type="number" step="any" name="amount" placeholder="amount" value="{{ old('amount', $edit?->amount) }}" required>
    <input type="date" step="any" name="given_on" placeholder="given_on" value="{{ old('given_on', $edit?->given_on) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->donor }}</td><td>{{ $r->amount }}</td><td>{{ $r->given_on }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
