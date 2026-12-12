<div class="col-md-12 mb-4">
    <label class="col-form-label">Gallery Images (multiple)</label>
    <input type="file" class="form-control" name="gallery[]" accept="image/*" multiple />
    @if (!empty($hotel->gallery))
        <div class="d-flex flex-wrap mt-2">
            @foreach ($hotel->gallery as $photo)
                <label class="mr-3 text-center">
                    <img src="{{ asset($photo) }}" width="120" alt="gallery" class="d-block mb-1">
                    <input type="checkbox" name="remove_gallery[]" value="{{ $photo }}"> Remove
                </label>
            @endforeach
        </div>
    @endif
</div>

<div class="col-md-6 mb-4">
    <label class="col-form-label">Check-in Time</label>
    <input type="time" class="form-control" name="check_in_time" value="{{ old('check_in_time', $hotel->check_in_time ?? '') }}">
</div>

<div class="col-md-6 mb-4">
    <label class="col-form-label">Check-out Time</label>
    <input type="time" class="form-control" name="check_out_time" value="{{ old('check_out_time', $hotel->check_out_time ?? '') }}">
</div>

<div class="col-md-4 mb-4">
    <label class="col-form-label">Amenities (one per line)</label>
    <textarea class="form-control" name="amenities" style="height: 140px">{{ old('amenities', $hotel->amenities ?? '') }}</textarea>
</div>

<div class="col-md-4 mb-4">
    <label class="col-form-label">Cancellation Policy</label>
    <textarea class="form-control" name="cancellation_policy" style="height: 140px">{{ old('cancellation_policy', $hotel->cancellation_policy ?? '') }}</textarea>
</div>

<div class="col-md-4 mb-4">
    <label class="col-form-label">Child Policy</label>
    <textarea class="form-control" name="child_policy" style="height: 140px">{{ old('child_policy', $hotel->child_policy ?? '') }}</textarea>
</div>
