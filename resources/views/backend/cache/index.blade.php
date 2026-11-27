@extends('backend.admin.master')

@section('admin_title', $title)

@section('admin_content')
    <div class="main-content">
        <section class="section">
            <div class="section-body">
                <div class="mb-4">
                    <h4 class="mb-1" style="border-left:4px solid #6777ef;padding-left:10px;">Clear Cache</h4>
                    <p class="text-muted mb-0">Refresh the website when it still shows old data after a change or update.</p>
                </div>

                @include('widgets.errors')
                @include('widgets.success')

                <div class="row">
                    <div class="col-lg-7">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <h4>What will be cleared</h4>
                                <span class="badge bg-light text-dark">{{ count($caches) }} caches</span>
                            </div>
                            <div class="card-body p-0">
                                <ul class="list-group list-group-flush">
                                    @foreach ($caches as $cache)
                                        <li class="list-group-item d-flex align-items-center py-3">
                                            <span class="d-inline-flex align-items-center justify-content-center me-3 rounded"
                                                style="width:36px;height:36px;background:#eef0fd;color:#6777ef;"><i class="fas fa-check"></i></span>
                                            <div>
                                                <div class="fw-bold">{{ $cache[0] }}</div>
                                                <small class="text-muted">{{ $cache[1] }}</small>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="card">
                            <div class="card-header"><h4>Clear everything</h4></div>
                            <div class="card-body">
                                <div class="alert alert-light border mb-3">
                                    <i class="fas fa-shield-alt text-success me-1"></i>
                                    Safe to run. No data, images or settings are deleted. The first visit afterwards may load a little slower while the cache rebuilds.
                                </div>
                                <form action="{{ route('admin.cache.clear') }}" method="POST" id="clearCacheForm">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        <i class="fas fa-sync-alt me-1"></i> Clear all cache
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header"><h4>When to use it</h4></div>
                            <div class="card-body">
                                <ol class="mb-0 ps-3">
                                    <li class="mb-2">After uploading new files or an update to the live server.</li>
                                    <li class="mb-2">When a change in the admin panel is not visible on the website.</li>
                                    <li>When a page shows old text, prices or images.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('footer_script')
    <script>
        $('#clearCacheForm').on('submit', function (e) {
            e.preventDefault();
            var form = this;
            Swal.fire({
                title: 'Clear all cache?',
                text: 'This is safe and will not delete any data.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, clear it',
            }).then(function (r) {
                if (r.isConfirmed) {
                    $(form).find('button').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Clearing...');
                    form.submit();
                }
            });
        });
    </script>
@endsection
