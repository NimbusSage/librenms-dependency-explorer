<div class="row g-2 mb-3" id="summary-strip">
    @foreach ([
        'devices' => 'Devices',
        'links' => 'Relationships',
        'components' => 'Components',
        'cycles' => 'Cycles',
        'depth' => 'Max depth',
        'isolated' => 'Isolated',
        'hub' => 'Biggest parent',
    ] as $key => $label)
        <div class="col-6 col-md-3 col-xl">
            <div class="card h-100">
                <div class="card-body py-2">
                    <div class="text-muted small">{{ $label }}</div>
                    <div class="fs-4" data-metric="{{ $key }}">&mdash;</div>
                </div>
            </div>
        </div>
    @endforeach
</div>
