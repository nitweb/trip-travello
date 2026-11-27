@php
    $statusOptions = ($statusType ?? 'global') === 'booking'
        ? App\Inc\Settings::getHotelBookingStatus()
        : App\Inc\Settings::getGlobalStatus();
@endphp

<div class="modal fade" id="globalStatusModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="globalStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="globalStatusModalLabel">Update Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.status.update') }}" method="post">
                    @csrf
                    <input type="hidden" name="id" id="globalStatusId">
                    <input type="hidden" name="module" id="globalStatusModule">
                    <div class="form-group mb-4">
                        <label>Status</label>
                        <select class="form-control selectric" name="status" id="globalStatusSelect" required>
                            <option value="">- SELECT STATUS -</option>
                            @foreach ($statusOptions as $statusKey => $statusName)
                                <option value="{{ $statusKey }}">{{ $statusName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).on('click', '.statusBtn[data-module]', function () {
        $('#globalStatusId').val($(this).data('id'));
        $('#globalStatusModule').val($(this).data('module'));
        $('#globalStatusSelect').val($(this).data('status'));
        if ($.fn.selectric) { $('#globalStatusSelect').selectric('refresh'); }
    });
</script>
