@props([
        'label' , 'name', 'options' , 'selectedValue'=>'null'
])
<div class="form-group col-sm-4">
<label for="example-text-input" class="col-form-label col-sm-10">{{$label}}</label> <!-- Adjusted label text -->

    <select id="{{$name}}" name="{{$name}}" class="single-select" style="width: 100%;"> <!-- Set width to 100% -->
        @foreach($options as $option)
            <option value="{{$option->id}}" {{ $selectedValue == $option->id ? 'selected' : '' }}>{{$option->name}}</option>
        @endforeach
    </select>
    @error($name)
    <span class="invalid-feedback" role="alert">
        <strong>{{ $message }}</strong>
    </span>
    @enderror

</div>

<script>
    $(document).ready(function() {
        $('.js-example-basic-single').select2();
    });
</script>
