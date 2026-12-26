@props([ 'disabled'=>'', 'name', 'label', 'type' => 'text', 'value' => '', 'AddClass' => ''])
<div class="form-group">
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
    <div class="input-group"> 
        <input type="{{ $type }}"
            name="{{ $name }}" 
            id="{{ $name }}" 
            class="form-control @error($name) is-invalid @enderror {{$AddClass}}" 
            value="{{ old($name, $value) }}"
            {{ $disabled }}>
        @error($name)
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="clearfix"></div>
    </div>
</div>