@props([
    'type' => 'text', 'label' , 'name', 'placeholder' , 'value' , 'attribute' => 'col-sm-4',  'multiple' , 'id'=>'null'
])
<div class="form-group {{$attribute}}">
    <label for="{{ $id }}"  class="col-form-label">{{$label}}</label>
{{--    <div class="{{}}">--}}
{{--    <div class="col-sm-10">--}}

        <input name="{{ $name }}"
               id="{{$id}}"
               value="{{old($name , $value)}}"
               class="form-control @error($name) is-invalid @enderror"
               type="{{$type}}"
               placeholder="{{$placeholder}}" >
        @error($name)
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror

{{--    </div>--}}
</div>
