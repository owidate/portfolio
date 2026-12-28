<!doctype html>
<meta charset="utf-8"><title>Income</title>
<h1>Income Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="source" placeholder="source" value="{{ old('source', $edit?->source) }}" required>
    <input type="number" step="any" name="amount" placeholder="amount" value="{{ old('amount', $edit?->amount) }}" required>
    <input type="date" step="any" name="received_on" placeholder="received_on" value="{{ old('received_on', $edit?->received_on) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->source }}</td><td>{{ $r->amount }}</td><td>{{ $r->received_on }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
