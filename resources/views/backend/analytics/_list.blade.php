<div class="card h-100">
    <div class="card-header d-flex justify-content-between">
        <h4>{{ $heading }}</h4>
        <small class="text-muted">Views</small>
    </div>
    <div class="card-body">
        @forelse ($items as $item)
            <div class="d-flex align-items-center mb-3">
                <div class="flex-grow-1 text-truncate me-2" title="{{ $item->label }}">{{ $item->label }}</div>
                <strong class="me-2">{{ number_format($item->total) }}</strong>
                <div class="progress me-2" style="width:60px;height:6px;">
                    <div class="progress-bar" style="width: {{ $item->percent }}%"></div>
                </div>
                <small class="text-muted" style="width:45px;text-align:right;">{{ $item->percent }}%</small>
            </div>
        @empty
            <p class="text-muted mb-0">No data yet.</p>
        @endforelse
    </div>
    @if ($items->count())
        <div class="card-footer text-center">
            <a href="{{ route('admin.analytics.all', ['type' => $type, 'range' => $days]) }}">View All</a>
        </div>
    @endif
</div>
