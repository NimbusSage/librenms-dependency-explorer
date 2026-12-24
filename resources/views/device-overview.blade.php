<div class="panel panel-default">
    <div class="panel-heading">
        <a class="pull-right" href="{{ $url }}">Open in Dependency Explorer</a>
        <strong>{{ $title }}</strong>
    </div>
    <div class="panel-body">
        <div>
            <strong>{{ $parentCount }}</strong> parent{{ $parentCount === 1 ? '' : 's' }},
            <strong>{{ $childCount }}</strong> child{{ $childCount === 1 ? '' : 'ren' }}
        </div>

        @foreach (['Parents' => $parents, 'Children' => $children] as $heading => $names)
            @if ($names !== [])
                <div class="text-muted" style="margin-top: 8px;">{{ $heading }}</div>
                <ul class="list-unstyled" style="margin-bottom: 0;">
                    @foreach ($names as $name)
                        <li>{{ $name }}</li>
                    @endforeach
                </ul>
            @endif
        @endforeach
    </div>
</div>
