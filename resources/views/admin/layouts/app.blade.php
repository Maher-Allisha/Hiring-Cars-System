<!DOCTYPE html>
<html lang="ar" class="{{ session('lang', 'ar') == 'ar' ? 'rtl' : 'ltr' }}">

@include('admin.layouts.partials._meta')

<body class="rtl">

<!-- Begin page -->
<div id="wrapper">

   @include('admin.layouts.base._header')

{{--    @include('admin.layouts.base._sidebar')--}}
       <x-sidebar />

    <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="content-page">
        <!-- Start content -->
        @yield('content')
        <!-- content -->

    </div>
    <!-- ============================================================== -->
    <!-- End Right content here -->
    <!-- ============================================================== -->

</div>
<!-- END wrapper -->
@include('admin.layouts.partials._scripts')

{{--<script>--}}
{{--    const switchLanguage = (lang) => {--}}
{{--        if (lang === 'ar') {--}}
{{--            document.body.setAttribute('dir', 'rtl');--}}
{{--        } else {--}}
{{--            document.body.setAttribute('dir', 'ltr');--}}
{{--        }--}}
{{--    };--}}
{{--</script>--}}

</body>

</html>
