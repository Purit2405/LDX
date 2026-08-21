@extends('layouts.admin.app')

@section('title', 'Admin Dashboard')

@section('page-title', 'Dashboard')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <div class="bg-white rounded-lg shadow p-6">

        <p class="text-gray-500">
            Welcome
        </p>

        <h3 class="text-2xl font-bold mt-2">
            {{ auth()->user()->name }}
        </h3>

    </div>

    <div class="bg-white rounded-lg shadow p-6">

        <p class="text-gray-500">
            Role
        </p>

        <h3 class="text-2xl font-bold mt-2">
            Administrator
        </h3>

    </div>

    <div class="bg-white rounded-lg shadow p-6">

        <p class="text-gray-500">
            Status
        </p>

        <h3 class="text-2xl font-bold mt-2">
            Active
        </h3>

    </div>

</div>

@endsection