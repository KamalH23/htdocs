@extends('layouts.app')

@section('content')
<h1>Users & Roles</h1>

<table class="table table-striped">
    <thead>
        <tr>
            <th>User</th>
            <th>Email</th>
            <th>Roles</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>
                @foreach($user->roles as $role)
                    {{ $role->name }}{{ !$loop->last ? ',' : '' }}
                @endforeach
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
