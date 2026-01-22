<div class="form-group">
    <label for="{{ $name }}">{{ $label }}:</label>

    @if ($type === 'select')
        <select id="{{ $name }}" name="{{ $name }}" class="form-control">
            <option value="">-- Select {{ $label }} --</option>
            @foreach ($options as $option)
                <option value="{{ $option }}" {{ old($name) == $option ? 'selected' : '' }}>
                    {{ $option }}
                </option>
            @endforeach
        </select>
    @else
        <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" class="form-control" value="{{ old($name) }}">
    @endif
</div>
