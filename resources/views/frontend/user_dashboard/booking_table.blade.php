<div class="form-box mb-0">
    <div class="form-title-wrap">
        <h3 class="title">{{ $title }}</h3>
    </div>
    <div class="form-content p-0">
        @if ($items->isEmpty())
            <p class="text-muted text-center py-5 mb-0">No bookings found.</p>
        @else
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>SN</th>
                            @foreach ($heads as $head)
                                <th>{{ $head }}</th>
                            @endforeach
                            <th>Booked On</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{ $slot }}
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
