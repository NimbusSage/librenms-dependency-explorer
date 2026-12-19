@extends('layouts.librenmsv1')

@section('title', 'Dependency Explorer Settings')

@section('content')
    <div class="container-fluid">
        <h3>{{ $plugin_name }} settings</h3>

        <form method="post" action="{{ route('plugin.update', ['plugin' => $plugin_name]) }}" class="col-lg-8">
            @csrf
            @php($current = $settings ?? [])

            <div class="mb-3">
                <label class="form-label" for="default_layout">Default graph layout</label>
                <select class="form-select" id="default_layout" name="settings[default_layout]">
                    @foreach (['dagre' => 'Hierarchy', 'fcose' => 'Organic', 'concentric' => 'Hubs first'] as $value => $label)
                        <option value="{{ $value }}" @selected(($current['default_layout'] ?? config('dependency-explorer.default_layout', 'dagre')) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label" for="max_nodes">Node limit before the table fallback</label>
                <input class="form-control" type="number" min="1" id="max_nodes" name="settings[max_nodes]"
                       value="{{ $current['max_nodes'] ?? config('dependency-explorer.max_nodes', 2000) }}">
            </div>

            @foreach ([
                'collapse_leaves' => ['Collapse leaves by default', config('dependency-explorer.collapse_leaves', false)],
                'enable_device_card' => ['Show the card on the device overview page', config('dependency-explorer.enable_device_card', true)],
                'allow_edits' => ['Allow admins to edit relationships', config('dependency-explorer.allow_edits', true)],
            ] as $key => [$label, $default])
                <div class="form-check mb-2">
                    <input type="hidden" name="settings[{{ $key }}]" value="0">
                    <input class="form-check-input" type="checkbox" id="{{ $key }}" name="settings[{{ $key }}]" value="1"
                           @checked(filter_var($current[$key] ?? $default, FILTER_VALIDATE_BOOLEAN))>
                    <label class="form-check-label" for="{{ $key }}">{{ $label }}</label>
                </div>
            @endforeach

            <button type="submit" class="btn btn-primary mt-3">Save settings</button>
        </form>
    </div>
@endsection
