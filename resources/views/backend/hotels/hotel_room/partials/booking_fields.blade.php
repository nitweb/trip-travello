<div class="form-group row mb-4">
    <div class="col-md-8">
        <label class="col-form-label">Room Name</label>
        <input type="text" class="form-control" name="name" maxlength="100" value="{{ old('name', $hotel_room->name ?? '') }}">
    </div>
</div>

<div class="form-group row mb-4">
    <div class="col-md-8">
        <label class="col-form-label">Total Rooms (Quantity)</label>
        <input type="number" min="1" max="500" class="form-control" name="quantity" value="{{ old('quantity', $hotel_room->quantity ?? 1) }}">
    </div>
</div>

<div class="form-group row mb-4">
    <div class="col-md-8">
        <label class="col-form-label">Room Image</label>
        <input type="file" class="form-control" name="image" accept="image/*">
        @if (!empty($hotel_room->image))
            <img src="{{ asset($hotel_room->image) }}" width="160" alt="room" class="mt-2">
        @endif
    </div>
</div>

<div class="form-group row mb-4">
    <div class="col-md-4">
        <label class="col-form-label">Max Extra Guests</label>
        <input type="number" min="0" max="20" class="form-control" name="max_extra_guests" value="{{ old('max_extra_guests', $hotel_room->max_extra_guests ?? 0) }}">
    </div>
    <div class="col-md-4">
        <label class="col-form-label">Extra Person Price (per night)</label>
        <input type="number" min="0" step="0.01" class="form-control" name="extra_person_price" value="{{ old('extra_person_price', $hotel_room->extra_person_price ?? 0) }}">
    </div>
</div>

<div class="form-group row mb-4">
    <div class="col-md-8">
        <label><input type="checkbox" name="breakfast_included" value="1" {{ old('breakfast_included', $hotel_room->breakfast_included ?? false) ? 'checked' : '' }}> Breakfast Included</label>
    </div>
</div>

<div class="form-group row mb-4">
    <div class="col-md-8">
        <label class="col-form-label">Room Facilities (one per line)</label>
        <textarea class="form-control" name="facilities" style="height: 140px">{{ old('facilities', $hotel_room->facilities ?? '') }}</textarea>
    </div>
</div>
