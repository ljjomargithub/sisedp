@props([ 'disabled'=>'', 'name', 'label', 'type' => 'text', 'layout'=>'', 'value' => '', 'AddClass' => ''])

@if($layout == "horizontal")

<div class="form-group row">
    <label for="{{ $name }}" class="col-form-label col-sm-2 col-lg-3 text-sm-right">{{ $label }}</label>
    <div class="col-sm-10 col-lg-9">
        <input type="{{ $type }}"
            name="{{ $name }}"
            placeholder="{{ $label }}" 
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

@else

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

@endif