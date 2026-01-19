@extends('layouts.app')

@section('content')
<h1>{{ $system->name }}</h1>
<h3>Planets in this system</h3>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Size (km)</th>
            <th>Details</th>
        </tr>
    </thead>
    <tbody>
        @foreach($system->planets as $planet)
        <tr>
            <td>{{ $planet->id }}</td>
            <td>{{ $planet->name }}</td>
            <td>{{ $planet->size_in_km }}</td>
            <td><a href="{{ route('planets.show', $planet->id) }}">View</a></td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
