
<div class="left side-menu" id="sidebar">
    <div class="slimscroll-menu" id="remove-scroll">
        <div id="sidebar-menu">
            <ul class="metismenu" id="side-menu">
            @foreach($items as $item)
                @if(auth()->user()->can($item['permission'])) <!-- Check main item permission -->
                    @if(isset($item['route']))
                        <li>
                            <a href="{{ route($item['route']) }}" class="waves-effect">
                                <i class="{{ $item['icon'] }}"></i>
                                <span>{{ trans($item['title']) }}</span>
                            </a>
                        </li>
                    @else
                        <li>
                            <a href="javascript:void(0);" class="waves-effect d-flex">
                                <div>
                                    <i class="{{ $item['icon'] }}"></i>
                                    <span>{{ trans($item['title']) }}</span>
                                </div>
                                <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span>
                            </a>
                            <ul class="submenu">
                            @foreach($item['subItems'] as $subItem)
                                @if(auth()->user()->can($subItem['permission'])) <!-- Check sub-item permission -->
                                    @if(isset($subItem['route']))
                                        <li>
                                            <a href="{{ route($subItem['route']) }}">{{ trans($subItem['title']) }}</a>
                                        </li>
                                    @elseif(isset($subItem['subSubItems']))
                                        <li>
                                            <a href="javascript:void(0);" class="waves-effect d-flex">
                                                <div>
                                                    <i class="{{ $subItem['icon'] }}"></i>
                                                    <span>{{ trans($subItem['title']) }}</span>
                                                </div>
                                                <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span>
                                            </a>
                                            <ul class="submenu">
                                            @foreach($subItem['subSubItems'] as $subSubItem)
                                                @if(auth()->user()->can($subSubItem['permission'])) <!-- Check sub-sub-item permission -->
                                                    <li>
                                                        <a href="{{ route($subSubItem['route']) }}">{{ trans($subSubItem['title']) }}</a>
                                                    </li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </li>
                                    @endif
                                    @endif
                                @endforeach
                            </ul>
                        </li>
                    @endif
                    @endif
                @endforeach
            </ul>
        </div>
        <div class="clearfix"></div>
    </div>
</div>


{{--<div class="left side-menu" id="sidebar">--}}
{{--    <div class="slimscroll-menu" id="remove-scroll">--}}
{{--        <div id="sidebar-menu">--}}
{{--            <ul class="metismenu" id="side-menu">--}}
{{--                <li class="menu-title">Menu</li>--}}
{{--            @foreach($items as $item)--}}
{{--                @if(auth()->user()->can($item['permission'])) <!-- Check main item permission -->--}}
{{--                    @if(isset($item['route']))--}}
{{--                        <li>--}}
{{--                            <a href="{{ route($item['route']) }}" class="waves-effect">--}}
{{--                                <i class="{{ $item['icon'] }}"></i>--}}
{{--                                <span>{{ trans($item['title']) }}</span>--}}
{{--                            </a>--}}
{{--                        </li>--}}
{{--                    @else--}}
{{--                        <li>--}}
{{--                            <a href="javascript:void(0);" class="waves-effect d-flex">--}}
{{--                                <div>--}}
{{--                                    <i class="{{ $item['icon'] }}"></i>--}}
{{--                                    <span>{{ trans($item['title']) }}</span>--}}
{{--                                </div>--}}
{{--                                <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span>--}}
{{--                            </a>--}}
{{--                            <ul class="submenu">--}}
{{--                            @foreach($item['subItems'] as $subItem)--}}
{{--                                @if(auth()->user()->can($subItem['permission'])) <!-- Check subitem permission -->--}}
{{--                                    <li><a href="{{ route($subItem['route']) }}">{{ trans($subItem['title']) }}</a></li>--}}
{{--                                    @endif--}}
{{--                                @endforeach--}}
{{--                            </ul>--}}
{{--                        </li>--}}
{{--                    @endif--}}
{{--                    @endif--}}
{{--                @endforeach--}}
{{--            </ul>--}}
{{--        </div>--}}
{{--        <div class="clearfix"></div>--}}
{{--    </div>--}}
{{--</div>--}}


    <!-- ========== Left Sidebar Start ========== -->
{{--    <div class="left side-menu" id="sidebar">--}}
{{--        <div class="slimscroll-menu" id="remove-scroll">--}}

{{--            <!--- Sidemenu -->--}}
{{--            <div id="sidebar-menu">--}}
{{--                <!-- Left Menu Start -->--}}
{{--                <ul class="metismenu" id="side-menu">--}}
{{--                    <li class="menu-title">Menu</li>--}}
{{--                    @foreach($items as $item)--}}
{{--                        @if(isset($item['route']))--}}
{{--                            <li>--}}
{{--                                <a href="{{ route($item['route']) }}" class="waves-effect">--}}
{{--                                    <i class="{{ $item['icon'] }}"></i>--}}
{{--                                    <span class="badge badge-success badge-pill float-right"></span>--}}
{{--                                    <!-- Translate the title here -->--}}
{{--                                    <span>{{ trans($item['title']) }}</span>--}}
{{--                                </a>--}}
{{--                            </li>--}}
{{--                        @else--}}
{{--                            <li>--}}
{{--                                <a href="javascript:void(0);" class="waves-effect d-flex">--}}
{{--                                    <div>--}}
{{--                                        <i class="{{ $item['icon'] }}"></i>--}}
{{--                                        <!-- Translate the title here -->--}}
{{--                                        <span>{{ trans($item['title']) }}</span>--}}
{{--                                    </div>--}}
{{--                                    <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span>--}}
{{--                                </a>--}}
{{--                                <ul class="submenu">--}}
{{--                                    @foreach($item['subItems'] as $subItem)--}}
{{--                                        <li>--}}
{{--                                            <a href="{{ route($subItem['route']) }}">--}}
{{--                                                {{ trans($subItem['title']) }}--}}
{{--                                            </a>--}}
{{--                                        </li>--}}
{{--                                    @endforeach--}}
{{--                                </ul>--}}
{{--                            </li>--}}
{{--                        @endif--}}
{{--                    @endforeach--}}
{{--                </ul>--}}

{{--            </div>--}}
{{--            <!-- Sidebar -->--}}
{{--            <div class="clearfix"></div>--}}
{{--        </div>--}}
{{--        <!-- Sidebar -left -->--}}
{{--    </div>--}}
    <!-- Left Sidebar End -->
