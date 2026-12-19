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

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <h3 class="mb-0">Dependency Explorer</h3>
            <div class="text-muted small">Parent and child relationships between monitored devices.</div>
        </div>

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

        <div id="dangling-note" class="alert alert-warning d-none"></div>

        @include('dependency-explorer::partials.summary')

        <ul class="nav nav-tabs mb-3" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="graph-tab" data-bs-toggle="tab" data-bs-target="#graph-pane" type="button" role="tab">Graph</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="table-tab" data-bs-toggle="tab" data-bs-target="#table-pane" type="button" role="tab">Table</button>
            </li>
        </ul>

        <div class="row g-3">
            <div class="col-lg-9">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="graph-pane" role="tabpanel">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    <input class="form-control form-control-sm" style="max-width: 260px;" id="graph-search"
                                           placeholder="Search devices" autocomplete="off">
                                    <select class="form-select form-select-sm" style="max-width: 160px;" id="graph-layout">
                                        <option value="dagre" @selected($settings->defaultLayout === 'dagre')>Hierarchy</option>
                                        <option value="fcose" @selected($settings->defaultLayout === 'fcose')>Organic</option>
                                        <option value="concentric" @selected($settings->defaultLayout === 'concentric')>Hubs first</option>
                                    </select>
                                    <label class="form-check form-check-inline align-self-center mb-0">
                                        <input class="form-check-input" type="checkbox" id="collapse-leaves" @checked($settings->collapseLeaves)>
                                        <span class="form-check-label small">Collapse leaves</span>
                                    </label>
                                    <button class="btn btn-sm btn-outline-secondary ms-auto" id="graph-fit" type="button">Fit</button>
                                    <button class="btn btn-sm btn-outline-secondary" id="graph-export" type="button">Export PNG</button>
                                    <button class="btn btn-sm btn-outline-secondary" id="graph-export-svg" type="button">Export SVG</button>
                                </div>
                                <div id="graph" class="dependency-graph"></div>
                                <div id="graph-fallback" class="alert alert-warning d-none"></div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="table-pane" role="tabpanel">
                        <div class="card">
                            <div class="card-body">
                                <input class="form-control form-control-sm mb-3" style="max-width: 320px;" id="table-search"
                                       placeholder="Filter the table" autocomplete="off">
                                <div class="table-responsive" style="max-height: 65vh; overflow: auto;">
                                    <table class="table table-sm table-striped table-hover mb-0" id="dependency-table">
                                        <thead class="sticky-top">
                                            <tr>
                                                <th>Device</th>
                                                <th class="text-end">Parents</th>
                                                <th class="text-end">Children</th>
                                                <th class="text-end">Component</th>
                                                <th class="text-end">Blast radius</th>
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

            <div class="col-lg-3">
                <div class="card" id="inspector">
                    <div class="card-header">Inspector</div>
                    <div class="card-body">
                        <p class="text-muted mb-0">Select a device in the graph or the table.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ $jsUrl }}"></script>
@endsection
