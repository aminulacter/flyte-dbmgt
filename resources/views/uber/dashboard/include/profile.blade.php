<div id="dynamicBodyHeight" class="col-xl-10 col-lg-9 col-md-8">
    <div id="headerPart" class="row g-0 top-box">
        <div class="col-md-11">
            <h5> Token - Queue Management System </h5>
           <!-- <h5> <marquee  direction="left"  style="color:red">
                Website Under Mentainence, Respected member please continue your work.it's won't hamper your task
            </marquee> </h5>
            -->
        </div>
        <div class="col-md-1">
            <div class="dropdown">
                <a
                    href="#"
                    class="
                      d-flex
                      align-items-center
                      text-white text-decoration-none
                      dropdown-toggl
                    "
                    id="dropdownUser1"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >
                    <img
                        src="{{ File::exists(public_path('uberimage/'.Auth::user()->photo))  ? asset('uberimage/'.Auth::user()->photo) : asset('uber/images/uhero_avatar.png') }}"
                        alt=""
                        width="32"
                        height="32"
                        class="rounded-circle"
                    />
                </a>
                <ul
                    class="dropdown-menu dropdown-menu-dark text-small shadow"
                    aria-labelledby="dropdownUser1"
                >
                    <li><a class="dropdown-item" href="{{route('view-profile')}}">Profile</a></li>
                    <li>
                        <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                            Sign out
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
