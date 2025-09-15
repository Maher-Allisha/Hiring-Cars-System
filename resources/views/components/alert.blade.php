@if(session('success'))
    <div class="alert alert-success text-center" style="font-size: 18px;">
        {{ session('success') }}
    </div>
@endif
