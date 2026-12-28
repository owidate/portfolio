<!doctype html>
<meta charset="utf-8"><title>Member</title>
<h1>Member Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="name" placeholder="name" value="{{ old('name', $edit?->name) }}" required>
    <input type="text" step="any" name="plan" placeholder="plan" value="{{ old('plan', $edit?->plan) }}" required>
    <input type="date" step="any" name="joined_on" placeholder="joined_on" value="{{ old('joined_on', $edit?->joined_on) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->name }}</td><td>{{ $r->plan }}</td><td>{{ $r->joined_on }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
