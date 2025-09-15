@props([
'title'=>'title' , 'route' , 'add'=>'null' , 'import' => 'import' , 'search' , 'permission'
])
<style>

    .page-title-nav
    {
        font-size: 14px;
        margin: 0;
        line-height: 30px;
        border-bottom: 2px solid blue; /* Add a blue line under the text */
        display: inline-block; /
    }
    #panel, #flip {
        padding: 0px;
        text-align: center;
    }

    #panel {
        padding: 50px;
        display: none;
    }
</style>

<div class="page-title-box">
    <div class="row align-items-center justify-content-between">
        <ol class="breadcrumb">
            <div class="">
                <h4 class="page-title">{{$title}} </h4>
            </div>
        </ol>

        <div class="">
            <ol class="breadcrumb float-right">
                @if(!empty($route) && $route != 'receives' && $route != 'debtCollections' && $route !='debtExchanges')
                    @can($permission)
                        <li class="breadcrumb-item active">
                            <a href="{{ route('dashboard.'.$route.'.create') }}" class="btn btn-primary text-white">{{$add}}</a>
                        </li>
                    @endcan
                @endif
            </ol>
        </div>
    </div> <!-- end row -->


    <div class="d-flex">

            @if(!empty($import))
                <div>
                    <ol class="breadcrumb float-right">

                        <li style="margin-left: 20px;" class="breadcrumb-item active row-cols-1">
                            <a href="{{ route('dashboard.export.'.$route) }}" class="btn btn-primary text-white">
                                {{ __('driver.export_excel') }}
                            </a>
                        </li>

                        <form action="{{ route('dashboard.'.$import.'.'.$route) }}" method="post" enctype="multipart/form-data">
                            @csrf
{{--                                                <button style="margin-left: 10px" type="submit" class="btn btn-primary">استيراد ملف الاكسل</button>--}}
                            <button style="margin-left: 10px" type="submit" class="btn btn-primary">{{ __('driver.import_excel_file') }}</button>

                            <input type="file" name="file">
                            @error('file')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </form>

                        <li class="breadcrumb-item active row-cols-1">
                            <div id="flip">
                                <h1 style="color: black; cursor: pointer" class="page-title-nav">{{ __('driver.column_names_order') }}</h1>
                            </div>
                        </li>

                        <div id="panel">
                            @if($route == 'cars' || $route == 'reports')
                                @include('admin.layouts.partials._car_import_excel')
                            @endif
                        </div>

                    </ol>
                </div>
            @endif
        </div>

    @if(!empty($search) || $route == 'cars')
        <div class="d-flex">
            @if($route == 'cars')

                <form action="{{ route('dashboard.rent_cars') }}" method="GET" role="filter" class="mr-3" style="display: flex; align-items: flex-end;"> <!-- Added margin-right -->
                    <div class="form-group mb-0">
                        <select name="status" class="form-control" onchange="this.form.submit()">
                            <option value="">-- {{ __('car.choose_status') }} --</option>
                            {{-- Check if status is either '1' or 'available' --}}
                            @if(request('status') == '1' || request('status') == 'available')
                                <option value="1" selected>{{ __('car.available_not_rented') }}</option>
                            @else
                                <option value="1">{{ __('car.available_not_rented') }}</option>
                            @endif

                            {{-- Check if status is either '2' or 'rented' --}}
                            @if(request('status') == '2' || request('status') == 'rented')
                                <option value="2" selected>{{ __('car.financially_late') }}</option>
                            @else
                                <option value="2">{{ __('car.financially_late') }}</option>
                        @endif
                        <!-- Add more options if needed -->
                        </select>
                    </div>
                </form>

            @endif

            @if(!empty($search))
                <li class="d-none d-md-inline-block">
                    <form action="{{ route('dashboard.'.$search.'.search') }}" method="GET" role="search" class="app-search">
                        <div class="form-group mb-0">
                            <input name="search" type="search" class="form-control" placeholder="{{__('home.search')}}">
                            <button type="submit"><i class="fa fa-search"></i></button>
                        </div>
                    </form>
                </li>
            @endif
        </div>
    @endif
</div>
<script>
    $(document).ready(function(){
        $("#flip").click(function(){
            $("#panel").slideToggle("slow");
        });
    });
</script>
