@extends('layouts.app')

@section('content')
<h1>{{ $planet->name }}</h1>
<p><strong>Size:</strong> {{ $planet->size_in_km }} km</p>
<p><strong>Description:</strong> {{ $planet->description }}</p>
<p><strong>Solar System:</strong> 
    @if($planet->solarSystem)
        <a href="{{ route('solarsystems.show', $planet->solarSystem->id) }}">{{ $planet->solarSystem->name }}</a>
    @else
        None
    @endif
</p>
@endsection
