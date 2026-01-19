@extends('layouts.app')

@section('content')
<h1>Solar Systems</h1>
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Number of Planets</th>
        </tr>
    </thead>
    <tbody>
        @foreach($systems as $system)
        <tr>
            <td>{{ $system->id }}</td>
            <td><a href="{{ route('solarsystems.show', $system->id) }}">{{ $system->name }}</a></td>
            <td>{{ $system->planets_count }}</td> {{-- <-- hier met withCount --}}
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
