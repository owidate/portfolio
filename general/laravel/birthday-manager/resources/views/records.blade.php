<!doctype html>
<meta charset="utf-8"><title>Birthday</title>
<h1>Birthday Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="name" placeholder="name" value="{{ old('name', $edit?->name) }}" required>
    <input type="date" step="any" name="date" placeholder="date" value="{{ old('date', $edit?->date) }}" required>
    <input type="text" step="any" name="gift_idea" placeholder="gift_idea" value="{{ old('gift_idea', $edit?->gift_idea) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->name }}</td><td>{{ $r->date }}</td><td>{{ $r->gift_idea }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
