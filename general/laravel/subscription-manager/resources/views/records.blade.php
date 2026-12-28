<!doctype html>
<meta charset="utf-8"><title>Subscription</title>
<h1>Subscription Manager</h1>
<p>{{ session('status') }} {{ $errors->first() }}</p>
<form method="post" action="{{ $edit ? url('records/'.$edit->id) : url('records') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <input type="text" step="any" name="service" placeholder="service" value="{{ old('service', $edit?->service) }}" required>
    <input type="number" step="any" name="cost" placeholder="cost" value="{{ old('cost', $edit?->cost) }}" required>
    <input type="date" step="any" name="renews_on" placeholder="renews_on" value="{{ old('renews_on', $edit?->renews_on) }}" required>
    <button>Save</button>
</form>
<table border="1">
@foreach($records as $r)
    <tr><td>{{ $r->service }}</td><td>{{ $r->cost }}</td><td>{{ $r->renews_on }}</td><td><a href="?edit={{ $r->id }}">Edit</a>
        <form method="post" action="{{ url('records/'.$r->id) }}">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
@endforeach
</table>
{{ $records->links('pagination::simple-default') }}
