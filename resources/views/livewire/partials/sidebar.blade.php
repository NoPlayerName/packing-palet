<div class="vertical-menu">
    <div data-simplebar class="h-100">

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title">Menu</li>

                @foreach ($menus as $menu)
                    <li>
                        @if ($menu->children->count())
                            {{-- Parent menu dengan dropdown --}}
                            <a class="has-arrow waves-effect">
                                <i class="{{ $menu->icon }}"></i>
                                <span>{{ $menu->name }}</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="false">
                                @foreach ($menu->children as $child)
                                    <li>
                                        <a href="{{ route($child->route_name) }}"
                                            class="{{ request()->routeIs($child->route_name) ? 'active' : '' }}">{{ $child->name }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            {{-- Menu tanpa children menu --}}
                            <a href="{{ route($menu->route_name) }}"
                                class="waves-effect {{ request()->routeIs($menu->route_name) ? 'active' : '' }}">
                                <i class="{{ $menu->icon }}"></i>
                                <span>{{ $menu->name }}</span>
                            </a>
                        @endif
                    </li>
                @endforeach

            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>
