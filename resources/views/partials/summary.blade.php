<div class="dependency-summary" id="summary-strip">
    @foreach ([
        'devices' => 'Devices',
        'links' => 'Relationships',
        'components' => 'Components',
        'cycles' => 'Cycles',
        'depth' => 'Max depth',
        'isolated' => 'Isolated',
        'hub' => 'Biggest parent',
    ] as $key => $label)
        <div class="panel panel-default">
            <div class="panel-body">
                <div class="text-muted">{{ $label }}</div>
                <div class="dependency-metric" data-metric="{{ $key }}">&mdash;</div>
            </div>
        </div>
    @endforeach
</div>
