@extends('layouts.librenmsv1')

@section('title', 'Dependency Explorer')

@section('content')
    <link rel="stylesheet" href="{{ $cssUrl }}">

    <div class="container-fluid dependency-explorer"
         id="dependency-explorer"
         data-url="{{ $dataUrl }}"
         data-can-edit="{{ $canEdit ? '1' : '0' }}"
         data-max-nodes="{{ $maxNodes }}"
         data-edit-url="{{ route('dependency-explorer.relationships') }}"
         data-csrf="{{ csrf_token() }}"
         data-selected-node="{{ $selectedNode }}"
         data-layout="{{ $settings->defaultLayout }}"
         data-collapse-leaves="{{ $settings->collapseLeaves ? '1' : '0' }}">

        <h3 class="dependency-header">Dependency Explorer <small>Parent and child relationships between monitored devices.</small></h3>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div id="dangling-note" class="alert alert-warning hidden"></div>

        @include('dependency-explorer::partials.summary')

        <div class="row">
            <div class="col-md-9">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="active" role="presentation">
                        <a href="#graph-pane" id="graph-tab" data-toggle="tab" role="tab" aria-controls="graph-pane">Graph</a>
                    </li>
                    <li role="presentation">
                        <a href="#table-pane" id="table-tab" data-toggle="tab" role="tab" aria-controls="table-pane">Table</a>
                    </li>
                </ul>

                <div class="tab-content">
                    <div class="tab-pane active" id="graph-pane" role="tabpanel" aria-labelledby="graph-tab">
                        <div class="panel panel-default dependency-tab-panel">
                            <div class="panel-body">
                                <div class="dependency-toolbar">
                                    <input class="form-control input-sm" id="graph-search" placeholder="Search devices"
                                           aria-label="Search devices" autocomplete="off">
                                    <select class="form-control input-sm" id="graph-layout" aria-label="Graph layout">
                                        <option value="dagre" @selected($settings->defaultLayout === 'dagre')>Hierarchy</option>
                                        <option value="fcose" @selected($settings->defaultLayout === 'fcose')>Organic</option>
                                        <option value="concentric" @selected($settings->defaultLayout === 'concentric')>Hubs first</option>
                                    </select>
                                    <label class="checkbox-inline">
                                        <input type="checkbox" id="collapse-leaves" @checked($settings->collapseLeaves)> Collapse leaves
                                    </label>
                                    <div class="btn-group btn-group-sm dependency-actions">
                                        <button class="btn btn-default" id="graph-fit" type="button">Fit</button>
                                        <button class="btn btn-default" id="graph-export" type="button">Export PNG</button>
                                        <button class="btn btn-default" id="graph-export-svg" type="button">Export SVG</button>
                                    </div>
                                </div>
                                <div id="graph" class="dependency-graph"></div>
                                <div id="graph-fallback" class="alert alert-warning hidden"></div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="table-pane" role="tabpanel" aria-labelledby="table-tab">
                        <div class="panel panel-default dependency-tab-panel">
                            <div class="panel-body">
                                <div class="dependency-toolbar">
                                    <input class="form-control input-sm" id="table-search" placeholder="Filter the table"
                                           aria-label="Filter the table" autocomplete="off">
                                </div>
                                <div class="dependency-table">
                                    <table class="table table-condensed table-hover" id="dependency-table">
                                        <thead>
                                            <tr>
                                                <th>Device</th>
                                                <th class="text-right">Parents</th>
                                                <th class="text-right">Children</th>
                                                <th class="text-right">Component</th>
                                                <th class="text-right">Blast radius</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="panel panel-default" id="inspector">
                    <div class="panel-heading">Inspector</div>
                    <div class="panel-body">
                        <span class="text-muted">Select a device in the graph or the table.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ $jsUrl }}"></script>
@endsection
