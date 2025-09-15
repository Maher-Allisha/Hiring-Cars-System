
<div class="page-title-box">
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h4 class="page-title">{{$title}}</h4>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-right">
                @if($sub_title)
                <li class="breadcrumb-item"><a href="javascript:void(0);">{{$sub_title}}</a></li>
                @endif
                <li class="breadcrumb-item active">{{$title}}</li>
            </ol>
        </div>
    </div>
    <!-- end row -->
</div>
