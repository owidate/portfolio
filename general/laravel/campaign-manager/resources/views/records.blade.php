<!doctype html>
<meta charset="utf-8"><title>Campaign</title>
<h1>Campaign Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="title" placeholder="title" value="{{ old('title', $edit?->title) }}" required>
    <input type="number" step="any" name="budget" placeholder="budget" value="{{ old('budget', $edit?->budget) }}" required>
    <input type="date" step="any" name="starts_on" placeholder="starts_on" value="{{ old('starts_on', $edit?->starts_on) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->title }}</td><td>{{ $r->budget }}</td><td>{{ $r->starts_on }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
