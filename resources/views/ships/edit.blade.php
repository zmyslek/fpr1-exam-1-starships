<div>
    <div class="form-group">
        <label for="holodeck_id">Holodeck</label>
        <select name="holodeck_id" id="holodeck_id" class="form-control">
            @foreach ($holodecks as $holodeck)
                <option value="{{ $holodeck->id }}"
                    @selected(old('holodeck_id', $starship->holodeck_id ?? null) == $holodeck->id)>
                    {{ $holodeck->type }}
                </option>
            @endforeach
        </select>
    </div>
</div>
