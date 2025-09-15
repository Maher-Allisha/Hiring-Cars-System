<!-- Top Bar Start -->

<!-- Top Bar Start -->
<div class="topbar">

    <!-- LOGO -->
    <div class="topbar-left">
        <a href="{{route('dashboard.analyses')}}" class="logo">
            <span class="logo-light">
                <i class="mdi mdi-camera-control"></i> لوحة التحكم
            </span>
            <span class="logo-sm">
                <i class="mdi mdi-camera-control"></i>
            </span>
        </a>
    </div>

    <nav class="navbar-custom">
        <ul class="navbar-right list-inline float-right mb-0 d-flex flex-row header_actions">

            <!-- full screen -->
            <li class="dropdown notification-list list-inline-item d-none d-md-inline-block">
                <a class="nav-link waves-effect" href="#" id="btn-fullscreen">
                    <i class="mdi mdi-arrow-expand-all noti-icon"></i>
                </a>
            </li>

{{--            <!-- Language toggle button -->--}}
{{--            <li class="dropdown notification-list list-inline-item">--}}
{{--                <a class="nav-link waves-effect" href="#" id="language-toggle">--}}
{{--                    <i class="mdi mdi-translate noti-icon"></i> <!-- Language toggle icon -->--}}
{{--                </a>--}}
{{--            </li>--}}

        <!-- Language toggle button -->
            <li class="dropdown notification-list list-inline-item">
                <a class="nav-link dropdown-toggle arrow-none waves-effect" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                    <i class="mdi mdi-translate noti-icon"></i> <!-- Language toggle icon -->
                </a>
                <div class="dropdown-menu dropdown-menu-right profile-dropdown rightPos">
                    <a class="dropdown-item en_lang" href="{{ LaravelLocalization::getLocalizedURL('en') }}">English</a>
                    <a class="dropdown-item ar_lang" href="{{ LaravelLocalization::getLocalizedURL('ar') }}">العربية</a>
                </div>
            </li>




            <!-- Notification -->
            <li class="dropdown notification-list list-inline-item">
                <a class="nav-link dropdown-toggle arrow-none waves-effect" data-toggle="dropdown" href="" role="button" aria-haspopup="false" aria-expanded="false">
                    <i class="mdi mdi-bell-outline noti-icon"></i>
                    <span class="badge badge-pill badge-danger noti-icon-badge">{{ \App\Models\Notification::query()->where('is_read', false)->count() }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-right dropdown-menu-animated dropdown-menu-lg px-1">
                    <!-- Notifications will be dynamically loaded here -->
                    <div class="slimscroll notification-item-list" id="notification-list"></div>
                    <a href="javascript:void(0);" class="dropdown-item text-center notify-all text-primary">
                        View all <i class="fi-arrow-right"></i>
                    </a>
                </div>
            </li>

            <!-- User Profile -->
            <li class="dropdown notification-list list-inline-item">
                <div class="dropdown notification-list nav-pro-img">
                    <a class="dropdown-toggle nav-link arrow-none nav-user" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        <img src="{{asset('assets/images/users/user-4.png')}}" alt="user" class="rounded-circle">
                    </a>
                    <div class="dropdown-menu dropdown-menu-right profile-dropdown rightPos">
                        <a class="dropdown-item"><i class="mdi mdi-account-circle"></i> {{ Auth::user('admin')->username }}</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item text-danger" href="/dashboard/logout"><i class="mdi mdi-power text-danger"></i> تسجيل الخروج</a>
                    </div>
                </div>
            </li>

        </ul>

        <ul class="list-inline menu-left mb-0">
            <li class="float-left">
                <button class="button-menu-mobile open-left waves-effect">
                    <i class="mdi mdi-menu"></i>
                </button>
            </li>
        </ul>
    </nav>

</div>
<!-- Top Bar End -->

{{--<div class="topbar">--}}

{{--    <!-- LOGO -->--}}
{{--    <div class="topbar-left">--}}
{{--        <a href="{{route('dashboard.analyses')}}" class="logo">--}}
{{--            <span class="logo-light">--}}
{{--                <i class="mdi mdi-camera-control"></i> لوحة التحكم--}}
{{--            </span>--}}

{{--        </a>--}}
{{--    </div>--}}

{{--    <nav class="navbar-custom">--}}
{{--        <ul class="navbar-right list-inline float-right mb-0">--}}

{{--            <!-- full screen -->--}}
{{--            <li class="dropdown notification-list list-inline-item d-none d-md-inline-block">--}}
{{--                <a class="nav-link waves-effect" href="#" id="btn-fullscreen">--}}
{{--                    <i class="mdi mdi-arrow-expand-all noti-icon"></i>--}}
{{--                </a>--}}
{{--            </li>--}}

{{--            <!-- Language toggle button -->--}}
{{--            <li class="dropdown notification-list list-inline-item">--}}
{{--                <a class="nav-link waves-effect" href="#" id="language-toggle">--}}
{{--                    <i class="mdi mdi-translate noti-icon"></i> <!-- You can use any suitable icon -->--}}
{{--                </a>--}}
{{--            </li>--}}
{{--            <!--End Language toggle button -->--}}


{{--            <!-- notification -->--}}
{{--            <li class="dropdown notification-list list-inline-item">--}}
{{--                <a class="nav-link dropdown-toggle arrow-none waves-effect" data-toggle="dropdown" href="" role="button" aria-haspopup="false" aria-expanded="false">--}}
{{--                    <i class="mdi mdi-bell-outline noti-icon"></i>--}}
{{--                    <span class="badge badge-pill badge-danger noti-icon-badge">{{ \App\Models\Notification::query()->where('is_read', false)->count() }}</span>--}}
{{--                </a>--}}
{{--                <div class="dropdown-menu dropdown-menu-right dropdown-menu-animated dropdown-menu-lg px-1">--}}
{{--                    <!-- item-->--}}
{{--                    <div class="slimscroll notification-item-list" id="notification-list">--}}
{{--                        <!-- Notifications will be dynamically loaded here -->--}}
{{--                    </div>--}}
{{--                    <!-- All-->--}}
{{--                    <a href="javascript:void(0);" class="dropdown-item text-center notify-all text-primary">--}}
{{--                        View all <i class="fi-arrow-right"></i>--}}
{{--                    </a>--}}
{{--                </div>--}}
{{--            </li>--}}

{{--            <li class="dropdown notification-list list-inline-item">--}}
{{--                <div class="dropdown notification-list nav-pro-img">--}}
{{--                    <a class="dropdown-toggle nav-link arrow-none nav-user" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">--}}
{{--                        <img src="{{asset('assets/images/users/user-4.png')}}" alt="user" class="rounded-circle">--}}
{{--                    </a>--}}
{{--                    <div class="dropdown-menu dropdown-menu-right profile-dropdown ">--}}
{{--                        <!-- item-->--}}
{{--                        <a class="dropdown-item"><i class="mdi mdi-account-circle"></i> {{ Auth::user('admin')->name }}</a>--}}
{{--                        <div class="dropdown-divider"></div>--}}
{{--                        <a class="dropdown-item text-danger" href="/dashboard/logout"><i class="mdi mdi-power text-danger"></i> تسجيل الخروج </a>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </li>--}}

{{--        </ul>--}}

{{--        <ul class="list-inline menu-left mb-0">--}}
{{--            <li class="float-left">--}}
{{--                <button class="button-menu-mobile open-left waves-effect">--}}
{{--                    <i class="mdi mdi-menu"></i>--}}
{{--                </button>--}}
{{--            </li>--}}
{{--        </ul>--}}

{{--    </nav>--}}

{{--</div>--}}
<!-- Top Bar End -->

<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {
        $('.notification-list .nav-link').on('click', function(e) {
            e.preventDefault();

            $.ajax({
                url: '{{ route("dashboard.notifications.latest") }}',
                method: 'GET',
                success: function(data) {
                    let notificationList = $('#notification-list');
                    notificationList.empty(); // Clear current notifications

                    if(data.length > 0) {
                        data.forEach(function(notification) {
                            notificationList.append(`
                            <a href="javascript:void(0);" class="dropdown-item notify-item">
                                <div class="notify-icon bg-danger"><i class="mdi mdi-message-text-outline"></i></div>
                                <p class="notify-details">${notification.message}</p>
                            </a>
                        `);
                        });
                    } else {
                        notificationList.append('<p class="text-center">لا يوجد اشعارات لعرضها الان</p>');
                    }
                }
            });
        });
    });

    $(document).ready(function() {
        function adjustLayout() {
            // let isRTL = $('body').attr('class').split(' ')[0];

            $('.ar_lang').on('click', function(event) {
                // Store the RTL preference in localStorage before the page reloads
                localStorage.setItem('langDirection', 'rtl');
                // Let the page redirect and load the new localized URL (no preventDefault)
            });

            $('.en_lang').on('click', function(event) {
                // Store the LTR preference in localStorage before the page reloads
                localStorage.setItem('langDirection', 'ltr');
                // Let the page redirect and load the new localized URL (no preventDefault)
            });
            let isRTL = localStorage.getItem('langDirection');
            if (isRTL === 'ltr') {
                $('body').removeClass('rtl').addClass('ltr');
                // Adjust positions for LTR
                $('.header_actions').removeClass('flex-row').addClass('flex-row-reverse')
                $('.topbar-left').removeClass('f_right').addClass('f_left'); // Ensure this is handled
                $('.menu-left').removeClass('float-left').addClass('float-right');
                $('.navbar-right').removeClass('float-right').addClass('float-left');
                $('.profile-dropdown').removeClass("leftPos").addClass('rightPos');
                $('.metismenu').css({'direction':'ltr', "text-align":'left'});
                $('.container-fluid').css({'direction':'ltr'});
                $('.col-form-label').css({"text-align":'left'});
                $('.mdi').css({"transform":'scaleX(-1)'});

            } else {
                $('body').removeClass('ltr').addClass('rtl');
                // Adjust positions for RTL
                $('.topbar-left').removeClass('f_left').addClass('f_right');
                $('.menu-left').removeClass('float-right').addClass('float-left');
                $('.navbar-right').removeClass('float-left').addClass('float-right');
                $('.header_actions').removeClass('flex-row-reverse').addClass('flex-row');

                $('.profile-dropdown').removeClass("rightPos").addClass('leftPos');
                $('.metismenu').css({'direction':'rtl', "text-align":'right'});
                $('.container-fluid').css({'direction':'rtl'});
                $('.col-form-label').css({"text-align":'right'});
                $('.mdi').css({"transform":'scaleX(1)'});

            }
        }

        // Initial adjustment based on the current language
        adjustLayout();

        $('#language-toggle').on('click', function(e) {
            e.preventDefault();

            // Toggle the language between Arabic (RTL) and English (LTR)
            let currentLang = $('html').attr('lang');
            if (currentLang === 'ar') {
                // Switch to English (LTR)
                $('html').attr('lang', 'en');
                $('body').removeClass('rtl').addClass('ltr');
            } else {
                // Switch back to Arabic (RTL)
                $('html').attr('lang', 'ar');
                $('body').removeClass('ltr').addClass('rtl');
            }

            // Adjust the layout after language switch
            adjustLayout();

            // Save the preference via AJAX
            $.ajax({
                url: '{{ route("dashboard.language.toggle") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    lang: $('html').attr('lang')
                },
                success: function(response) {
                    console.log(response.message);
                }
            });
        });
    });

</script>


