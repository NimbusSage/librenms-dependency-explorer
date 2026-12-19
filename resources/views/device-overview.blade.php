<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>{{ $title }}</span>
        <a class="small" href="{{ $url }}">Open in Dependency Explorer</a>
    </div>
    <div class="card-body">
        <p class="mb-2">
            <strong>{{ $parentCount }}</strong> parent{{ $parentCount === 1 ? '' : 's' }},
            <strong>{{ $childCount }}</strong> child{{ $childCount === 1 ? '' : 'ren' }}
        </p>

        @if ($parents !== [])
            <div class="small text-muted">Parents</div>
            <ul class="list-unstyled small mb-2">
                @foreach ($parents as $parent)
                    <li>{{ $parent }}</li>
                @endforeach
            </ul>
        @endif

        @if ($children !== [])
            <div class="small text-muted">Children</div>
            <ul class="list-unstyled small mb-0">
                @foreach ($children as $child)
                    <li>{{ $child }}</li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
