@extends('backend.admin.master')

@section('admin_title', $title)

@section('admin_content')
    <div class="main-content">
        <section class="section">
            <div class="section-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="mb-1">Analytics Dashboard</h4>
                        <p class="text-muted mb-0">Track your website performance and user insights</p>
                    </div>
                    <form method="GET" class="d-flex gap-2 mt-2 mt-md-0">
                        <select name="range" class="form-select">
                            @foreach ($ranges as $k => $v)
                                <option value="{{ $k }}" @selected($days == $k)>{{ $v }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-primary text-nowrap">Apply Filters</button>
                    </form>
                </div>

                <div class="row">
                    @foreach ([[number_format($views), 'Views'], [number_format($visitors), 'Visitors'], [$bounce . '%', 'Bounce Rate'], [$avgTime, 'Average Visit Time']] as $card)
                        <div class="col-xl-3 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h3 class="mb-1">{{ $card[0] }}</h3>
                                    <span class="text-muted">{{ $card[1] }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="card">
                    <div class="card-header d-block">
                        <h4 class="mb-0">Traffic Overview</h4>
                        <small class="text-muted">Daily visitor and page view trends</small>
                    </div>
                    <div class="card-body">
                        <div id="trafficChart"></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6 mb-4">@include('backend.analytics._list', ['heading' => 'Pages', 'items' => $stats['pages'], 'type' => 'pages'])</div>
                    <div class="col-lg-6 mb-4">@include('backend.analytics._list', ['heading' => 'Referrers', 'items' => $stats['referrers'], 'type' => 'referrers'])</div>
                </div>

                <div class="row">
                    <div class="col-xl-3 col-md-6 mb-4">@include('backend.analytics._list', ['heading' => 'Browser', 'items' => $stats['browsers'], 'type' => 'browsers'])</div>
                    <div class="col-xl-3 col-md-6 mb-4">@include('backend.analytics._list', ['heading' => 'Operating Systems', 'items' => $stats['os'], 'type' => 'os'])</div>
                    <div class="col-xl-3 col-md-6 mb-4">@include('backend.analytics._list', ['heading' => 'Devices', 'items' => $stats['devices'], 'type' => 'devices'])</div>
                    <div class="col-xl-3 col-md-6 mb-4">@include('backend.analytics._list', ['heading' => 'Countries', 'items' => $stats['countries'], 'type' => 'countries'])</div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('footer_script')
    <script>
        (function () {
            if (typeof ApexCharts === 'undefined') return;
            new ApexCharts(document.querySelector('#trafficChart'), {
                chart: { type: 'line', height: 360, toolbar: { show: false } },
                series: [
                    { name: 'Views', data: @json($chartViews) },
                    { name: 'Visitors', data: @json($chartVisitors) }
                ],
                xaxis: { categories: @json($labels) },
                yaxis: { min: 0, forceNiceScale: true, labels: { formatter: v => Math.round(v) } },
                stroke: { curve: 'smooth', width: [3, 3], dashArray: [0, 6] },
                markers: { size: 4 },
                colors: ['#db2777', '#22c55e'],
                legend: { position: 'top' },
                grid: { borderColor: '#f1f1f1' }
            }).render();
        })();
    </script>
@endsection
