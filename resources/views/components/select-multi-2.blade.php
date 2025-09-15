@props(['label', 'name', 'options', 'addNewRoute', 'selectedValues' => []])

<div class="form-group col-sm-4">
    <label for="example-text-input" class="col-form-label col-sm-10">{{ $label }}</label>

    <select class="js-multiple multiple-select" name="{{ $name }}[]" multiple style="width: 100%;">
        @foreach($options as $option)
            <option value="{{ $option->id }}" data-price="{{ $option->price }}"
                    {{ in_array($option->id, $selectedValues) ? 'selected' : '' }}>
                {{ $option->name }}
            </option>
        @endforeach
        {{-- Uncomment this if you want to add the dynamic option --}}
        {{-- <option value="addNew">إضافة {{ $label }}</option> --}}
    </select>

    @error($name)
    <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>

<script>
    $(document).ready(function() {
        $('.js-multiple').select2();

        $(".js-multiple").change(function () {
            var selectedValues = $(this).val();
            if (selectedValues.includes("addNew")) {
                window.location.href = "{{ $addNewRoute }}";
            }
        });
    });
</script>
