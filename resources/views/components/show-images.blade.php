@props([
'label' , 'paths'
])

<label for="example-text-input" class="col-form-label col-sm-2 col-form-label">{{$label}}</label>
<div class="col-sm-10">
    @foreach($paths as $image)
        <img src="{{ asset($image->image_path)}}" alt="Image" class="img-thumbnail" style="max-width: 200px; margin-right: 10px;">
    @endforeach
</div>
