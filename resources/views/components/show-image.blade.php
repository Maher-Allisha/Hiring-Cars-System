@props([
    'label' , 'path'
])
<label for="example-text-input" class="col-sm-2 col-form-label">{{$label}}</label>
<div class="col-sm-4">
    <img src="{{asset($path)}}" style="width: 80px">
</div>
