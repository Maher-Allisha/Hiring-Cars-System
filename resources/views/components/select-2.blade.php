@props(['label', 'name', 'options', 'addNewRoute','value' , 'selectedValue'=>'null'])
<div class="form-group col-sm-4">

<label for="example-text-input" class="col-form-label col-sm-10">{{__('home.select')}} {{' '.$label.' '}}</label> <!-- Adjusted label text -->

    <select  class="js-single {{ $name == 'technical_status_id' ? 'technical_status_id' : ''   }} single-select" name="{{$name}}" style="width: 100% !important;">
        @foreach($options as $option)
            <option value="{{$option->id}}" {{ $selectedValue == $option->id ? 'selected' : '' }}>{{$option->name}}</option>
        @endforeach
        <option value="addNew">إضافة {{$label}}</option> <!-- Adjusted dynamic text -->
    </select>
    @error($name)
    <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>

<script>
    $(document).ready(function() {
        $('.js-single').select2();
        $(".js-single").change(function () {
            var selectedValue = $(this).val();
            if (selectedValue === "addNew") {
                window.location.href = "{{ $addNewRoute }}";
            }
        });
    });
</script>
