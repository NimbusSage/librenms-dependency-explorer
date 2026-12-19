@extends('layouts.librenmsv1')

@section('title', 'Dependency Explorer')

@section('content')
    <link rel="stylesheet" href="{{ route('dependency-explorer.asset', ['asset' => 'app.css']) }}">

    <div class="container-fluid dependency-explorer">
        <h3>Dependency Explorer</h3>
        <p class="text-muted">The graph and summary are added in the next tasks.</p>
    </div>

    <script src="{{ route('dependency-explorer.asset', ['asset' => 'app.js']) }}"></script>
@endsection
