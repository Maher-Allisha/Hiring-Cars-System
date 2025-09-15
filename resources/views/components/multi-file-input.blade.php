@props([
'type' => 'file', 'label' , 'name', 'attribute' , 'edit' , 'value'=>'null' , 'report' , 'router'
])
<style>
    .custom-delete-button {
        padding: 4px 8px; /* Adjust padding to make the button smaller */
        font-size: 12px; /* Smaller font size */
        border-radius: 4px; /* Rounded corners for better aesthetics */
        line-height: 1; /* Adjust line height to match size */
        height: 30px; /* Set a fixed height */
        width: auto; /* Automatically adjust width to text */
        background-color: #ff4d4f; /* Custom red color for danger button */
        border: none; /* Remove default border */
        transition: all 0.3s ease; /* Smooth hover transition */
    }

    .custom-delete-button:hover {
        background-color: #d9363e; /* Slightly darker red on hover */
        color: #fff; /* Ensure text color is white */
        transform: scale(1.05); /* Slight zoom effect on hover */
    }

    .custom-delete-button:focus {
        outline: none; /* Remove focus outline */
        box-shadow: 0 0 0 3px rgba(255, 77, 79, 0.5); /* Subtle focus shadow */
    }

</style>
<div class="form-group {{$attribute}}">
    <label for="example-text-input" class="col-form-label col-sm-10">{{$label}}</label>

    <input name="{{$name}}[]"
           class="form-control @error($name) is-invalid @enderror"
           type="{{$type}}"
           multiple>
    @error($name)
    <span class="invalid-feedback" role="alert">
        <strong>{{ $message }}</strong>
    </span>
    @enderror

    @if($edit == 'edit')
        <div class="col-sm-6">
            <label for="identity-photo" class="col-form-label {{$attribute}}">{{$label}}</label>
            @if($value->documents && $value->documents->count() > 0)
                @foreach($value->documents as $document)
                    @if($document->file_type == $report)
                        @php
                            $fileExtension = strtolower(pathinfo($document->file_path, PATHINFO_EXTENSION));
                        @endphp

                        @if(in_array($fileExtension, ['jpg', 'png', 'jpeg']))
                            <a href="{{asset('storage/app/public/'.$document->file_path)}}" target="_blank">
                                <img src="{{ asset('storage/app/public/'.$document->file_path) }}"
                                     alt="{{ __('user.image') }}"
                                     class="img-thumbnail"
                                     style="max-width: 100px; margin-right: 5px;">
                            </a>
                                    <button type="button"
                                            class="btn btn-danger delete-doc custom-delete-button"
                                            data-doc-id="{{ $document->id }}">
                                        {{ __('user.delete') }}
                                    </button>
                        @else

                            <li>
                                <a href="{{ asset('storage/app/public/' . $document->file_path) }}" target="_blank">{{ __('user.view_document') }}</a>
                                <input type="checkbox" name="delete_documents[]" value="{{ $document->id }}">
                            </li>

                        @endif
                    @endif
                @endforeach
            @endif
        </div>
    @endif
</div>
@if($edit == 'edit')
    <script>
        $(document).ready(function () {
            $(document).off('click', '.delete-doc').on('click', '.delete-doc', function (event) {
                event.preventDefault(); // Prevent default action
                var documentId = $(this).data('doc-id'); // Get document ID

                if (confirm("{{ __('user.confirm_delete_doc') }}")) {
                    $.ajax({
                        url: "{{ route('dashboard.'.$router.'.deleteDoc') }}", // Adjust this route if necessary
                        method: 'POST',
                        data: {
                            _token: "{{ csrf_token() }}",
                            document_id: documentId
                        },
                        success: function (response) {
                            if (response.success) {
                                location.reload(); // Refresh the page to reflect changes
                            } else {
                                alert("Error: " + response.message);
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error(xhr.responseText);
                            alert("An error occurred while deleting the document.");
                        },
                    });
                }
            });
        });
    </script>
@endif
