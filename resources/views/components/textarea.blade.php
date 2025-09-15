{{-- resources/views/components/textarea.blade.php --}}
@props([
'label', 'name', 'placeholder' , 'value' , 'attribute' , 'id'=>'null'
])

<div class="form-group {{$attribute}}">
        <label for="{{ $name }}" class="col-form-label {{$attribute}}">{{ $label }}</label>
        <textarea
            id="{{$id}}"
            name="{{ $name }}"
            class="form-control @error($name) is-invalid @enderror" rows="7"
            placeholder="{{ $placeholder }}">{{ old($name, $value) }}</textarea>

        @error($name)
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
</div>

