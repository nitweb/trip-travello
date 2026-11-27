@extends('backend.admin.master')

@section('admin_title', $title)

@section('admin_content')
    <div class="main-content">
        <section class="section">
            <div class="section-body">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h4>{{ $title }} ({{ $ranges[$days] }})</h4>
                        <a href="{{ route('admin.analytics.index', ['range' => $days]) }}" class="btn btn-outline-primary">Back</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="table-1" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th>SN</th>
                                        <th>{{ ucfirst($type) }}</th>
                                        <th>Views</th>
                                        <th>Percent</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($items as $key => $item)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $item->label }}</td>
                                            <td>{{ number_format($item->total) }}</td>
                                            <td>{{ $item->percent }}%</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
