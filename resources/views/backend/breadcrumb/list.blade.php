@extends('backend.admin.master')

@section('admin_title', $title)

@section('admin_content')
    <div class="main-content">
        <section class="section">
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <h4>{{ $title }}</h4>
                            </div>
                            <div class="card-body">
                                @include('widgets.errors')
                                @include('widgets.success')
                                <div class="table-responsive">
                                    <style>
                                        .breadcrumb-table td { vertical-align: middle; padding-top: 12px; padding-bottom: 12px; }
                                        .breadcrumb-table .bc-thumb { width: 120px; height: 60px; margin: 4px 0; border-radius: 4px; background-size: cover; background-position: center; }
                                    </style>
                                    <table class="table table-striped table-hover breadcrumb-table" style="width:100%;">
                                        <thead>
                                            <tr>
                                                <th>SN</th>
                                                <th>Page</th>
                                                <th>Image</th>
                                                <th>Title</th>
                                                <th>Subtitle</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($breadcrumbs as $key => $item)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>{{ $item->page_name }}</td>
                                                    <td>
                                                        @if ($item->image)
                                                            <img src="{{ asset($item->image) }}" class="admin-list-thumb" alt="image" loading="lazy">
                                                        @else
                                                            <span class="text-muted">Default</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $item->title }}</td>
                                                    <td>{{ $item->subtitle }}</td>
                                                    <td>
                                                        <a href="{{ route('admin.breadcrumb.edit', $item->id) }}" class="btn btn-outline-primary" title="Edit"><i class="far fa-edit"></i></a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
