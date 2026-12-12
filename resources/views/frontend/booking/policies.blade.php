<div class="tt-title">Check-in / Check-out</div>
<div class="tt-grid">
    <div><small>Check-in</small>{{ $hotel->check_in_time ?: 'N/A' }}</div>
    <div><small>Check-out</small>{{ $hotel->check_out_time ?: 'N/A' }}</div>
</div>
<div class="tt-title">Cancellation Policy</div>
<div class="tt-note">{{ $hotel->cancellation_policy ?: 'Please contact us for the cancellation policy.' }}</div>
@if ($hotel->child_policy)
    <div class="tt-title">Child Policy</div>
    <div class="tt-note">{{ $hotel->child_policy }}</div>
@endif
