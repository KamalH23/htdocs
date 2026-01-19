@extends('layouts.app')

@section('content')
<h1>All Planets</h1>
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Solar System</th>
            <th>Details</th>
        </tr>
    </thead>
    <tbody>
        @foreach($planets as $planet)
        <tr>
            <td>{{ $planet->id }}</td>
            <td>{{ $planet->name }}</td>
            <td>{{ $planet->solarSystem ? $planet->solarSystem->name : 'None' }}</td>
            <td><a href="{{ route('planets.show', $planet->id) }}">View</a></td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
