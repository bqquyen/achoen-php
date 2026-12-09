@props(['name','label','value' => null,'type' => 'text','required' => false,'options' => null,'placeholder' => null])
@php
    $current = $type !== 'password' ? old($name, $value) : '';
    $current = is_scalar($current) ? $current : '';
@endphp
<label class="hrm-field">
    <span>{{ $label }}</span>
    @if($type === 'checkbox')
        <input type="hidden" name="{{ $name }}" value="0">
        <input type="checkbox" name="{{ $name }}" value="1" @checked((bool) $current) {{ $attributes }}>
    @elseif($options !== null)
        <select name="{{ $name }}" @required($required) {{ $attributes }} @error($name) aria-invalid="true" @enderror>
            <option value="">{{ $placeholder ?? 'Chọn '.mb_strtolower($label) }}</option>
            @foreach($options as $id => $text)<option value="{{ $id }}" @selected((string) $id === (string) $current)>{{ $text }}</option>@endforeach
        </select>
    @else
        <input type="{{ $type }}" name="{{ $name }}" @if($type !== 'password') value="{{ $current }}" @endif @required($required)
            @if($placeholder) placeholder="{{ $placeholder }}" @endif {{ $attributes }} @error($name) aria-invalid="true" @enderror>
    @endif
    @error($name)<span class="error" role="alert">{{ $message }}</span>@enderror
</label>
