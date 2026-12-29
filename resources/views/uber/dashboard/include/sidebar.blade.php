<!--  Responsive / Mobile Sidebar Start -->
<div id="main" class="flex-init-setup flex-ppal-setup" >
    <button class="openbtn" onclick="openNav()">☰
        <span id="mainImage"  style="font-weight: bold !important;font-size: 28px !important;">{{$siteName->name}}</span>
        <img   src="{{asset('uberimage/'.Auth::user()->photo)}}"  alt=""  width="60"  height="60"  class="rounded-circle"/>

    </button>

</div>
<div id="mySidebar" class="sidebar">
    <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">×</a>

    <div class=" d-flex flex-column flex-shrink-0 p-3 text-white bg-black h-100 ">

        <ul class="nav nav-pills flex-column mb-auto">
        @if(Auth::user()->user_role == 1)
            <!-- ADMIN Dashboard -->
                <li class="nav-item mb-2">
                    <a
                        href="{{route('master-dashboard')}}"
                        class="nav-link text-white menu {{request()->is('dashboard') ? 'active' : ''}}"
                        aria-current="page"
                    >
                        <img class="me-3" src="{{asset('uber')}}/images/icon/dashboard.png" alt="icon" />
                        Dashboard
                    </a>
                </li>
                <!-- ISSUE TYPE  -->
                <li class="nav-item mb-2 ">
                    <a href="#issues"  class="nav-link menu justify-content-between text-white {{request()->is('admin/issue*') ? 'active' : ''}} " data-bs-toggle="collapse">
                        <div>
                            <img class="me-3" src="{{asset('uber')}}/images/icon/discuss-issue.png" alt="icon" />
                            Issues
                        </div>
                        <i class="fas fa-caret-right"></i>
                    </a>
                    <div class="collapse" id="issues">
                        <ul class="list-unstyled fw-normal small ms-5">
                            <li><a href="{{route('add-issue')}}" class="collapse-menu {{request()->is('admin/issue/add') ? 'active' : ''}}">Add Issue</a></li>
                            <li><a href="{{route('list-issue')}}" class="collapse-menu {{request()->is('admin/issue/list') ? 'active' : ''}}">Issue List</a></li>
                        </ul>
                    </div>
                </li>
                <!-- SERVICE TYPE  -->
                <li class="nav-item mb-2">
                    <a href="#service-type" class="nav-link menu justify-content-between text-white  {{request()->is('admin/service-type*') ? 'active' : ''}} " data-bs-toggle="collapse">
                        <div>
                            <img class="me-3" src="{{asset('uber')}}/images/icon/service-type.png" alt="icon" />
                            Service Type
                        </div>
                        <i class="fas fa-caret-right"></i>
                    </a>
                    <div class="collapse" id="service-type">
                        <ul class="list-unstyled fw-normal small ms-5">
                            <li><a href="{{route('add-service')}}" class="collapse-menu {{request()->is('admin/service-type/add') ? 'active' : ''}} ">Add Service</a></li>
                            <li><a href="{{route('list-service')}}" class="collapse-menu {{request()->is('admin/service-type/list') ? 'active' : ''}} ">Service List</a></li>
                        </ul>
                    </div>
                </li>
                <!-- SERVICE POINT  -->
                <li class="nav-item mb-2">
                    <a href="#service-point" class="nav-link menu justify-content-between text-white {{request()->is('admin/service-point*') ? 'active' : ''}} " data-bs-toggle="collapse">
                        <div>
                            <img class="me-3" src="{{asset('uber')}}/images/icon/service point.png" alt="icon" />
                            Service Point
                        </div>
                        <i class="fas fa-caret-right"></i>
                    </a>
                    <div class="collapse" id="service-point">
                        <ul class="list-unstyled fw-normal small ms-5">
                            <li><a href="{{route('add-service-point')}}" class="collapse-menu {{request()->is('admin/service-point/add') ? 'active' : ''}} ">Add Service Point</a></li>
                            <li><a href="{{route('list-service-point')}}" class="collapse-menu {{request()->is('admin/service-point/list') ? 'active' : ''}} ">Service Point List</a></li>
                        </ul>
                    </div>
                </li>
                <!-- RETAILER  -->
                <li class="nav-item mb-2">
                    <a href="#retailer-point" class="nav-link menu justify-content-between text-white {{request()->is('admin/retailer*') ? 'active' : ''}} " data-bs-toggle="collapse">
                        <div>
                            <img class="me-3" src="{{asset('uber')}}/images/icon/retailer-icon.png" alt="icon" />
                            Retailer Point
                        </div>
                        <i class="fas fa-caret-right"></i>
                    </a>
                    <div class="collapse" id="retailer-point">
                        <ul class="list-unstyled fw-normal small ms-5">
                            <li><a href="{{route('add-retailer-camp')}}" class="collapse-menu {{request()->is('admin/retailer/add') ? 'active' : ''}} ">Add Retailer Point</a></li>
                            <li><a href="{{route('list-retailer-camp')}}" class="collapse-menu {{request()->is('admin/retailer/list') ? 'active' : ''}} ">Retailer Point List</a></li>
                        </ul>
                    </div>
                </li>
                <!-- USER  -->
                <li class="nav-item mb-2">
                    <a href="#users" class="nav-link menu justify-content-between text-white {{request()->is('admin/user*') ? 'active' : ''}} " data-bs-toggle="collapse">
                        <div>
                            <img class="me-3" src="{{asset('uber')}}/images/icon/user.png" alt="icon" />
                            Users
                        </div>
                        <i class="fas fa-caret-right"></i>
                    </a>
                    <div class="collapse" id="users">
                        <ul class="list-unstyled fw-normal small ms-5">
                            <li><a href="{{route('add-user')}}" class="collapse-menu {{request()->is('admin/user/add') ? 'active' : ''}} ">Add User</a></li>
                            <li><a href="{{route('list-user')}}" class="collapse-menu {{request()->is('admin/user/list') ? 'active' : ''}} ">Users List</a></li>
                        </ul>
                    </div>
                </li>
            <!-- DISPLAY
            <li class="nav-item mb-2">
                <a href="#display" class="nav-link menu justify-content-between text-white {{request()->is('admin/display*') ? 'active' : ''}} " data-bs-toggle="collapse">
                    <div>
                        <img class="me-3" src="{{asset('uber')}}/images/display-icon.png" alt="icon" />
                        Display
                    </div>
                    <i class="fas fa-caret-right"></i>
                </a>
                <div class="collapse" id="display">
                    <ul class="list-unstyled fw-normal small ms-5">
                        <li><a href="display-service-point-1.html" class="collapse-menu {{request()->is('admin/display*') ? 'active' : ''}} ">Service Point - 1</a></li>
                        <li><a href="display-service-point-1.html" class="collapse-menu {{request()->is('admin/display*') ? 'active' : ''}} ">Service Point - 2</a></li>
                        <li><a href="display-service-point-1.html" class="collapse-menu {{request()->is('admin/display*') ? 'active' : ''}} ">Service Point - 3</a></li>
                    </ul>
                </div>
            </li>
            -->



                <!-- Setting   -->
                <li class="nav-item mb-2 ">
                    <a href="#Setting"  class="nav-link menu justify-content-between text-white {{request()->is('admin/setting*') ? 'active' : ''}} " data-bs-toggle="collapse">
                        <div>
                            <img class="me-3" src="{{asset('uber')}}/images/icon/discuss-issue.png" alt="icon" />
                            Setting
                        </div>
                        <i class="fas fa-caret-right"></i>
                    </a>
                    <div class="collapse" id="Setting">
                        <ul class="list-unstyled fw-normal small ms-5">
                            <li><a href="{{route('view-site-name')}}" class="collapse-menu {{request()->is('admin/setting/website-name') ? 'active' : ''}}">Site Name</a></li>
                            <li><a href="{{route('view-email')}}" class="collapse-menu {{request()->is('admin/setting/email-list') ? 'active' : ''}}">Email</a></li>
                        </ul>
                    </div>
                </li>

        @endif

        <!-- Branch Manager Dashboard with Single Service Point -->
        @if(Auth::user()->user_role == 2)
            <!-- Branch Dashboard -->
                <li class="nav-item mb-2">
                    <a
                        href="{{route('branch-dashboard')}}"
                        class="nav-link text-white menu  {{request()->is('manager/dashboard') ? 'active' : ''}}"
                        aria-current="page"
                    >
                        <img class="me-3" src="{{asset('uber')}}/images/icon/Dashboard.png" alt="icon" />
                        Dashboard (Branch)
                    </a>
                </li>
                <!-- Branch Counter -->
                <li class="nav-item mb-2">
                    <a href="#Counter" class="nav-link menu justify-content-between text-white {{request()->is('manager/counter*') ? 'active' : ''}}" data-bs-toggle="collapse">
                        <div>
                            <img class="me-3" src="{{asset('uber')}}/images/icon/counter-icon.png" alt="icon" />
                            Counter
                        </div>
                        <i class="fas fa-caret-right"></i>
                    </a>
                    <div class="collapse" id="Counter">
                        <ul class="list-unstyled fw-normal small ms-5">
                            <li><a href="{{route('add-counter')}}" class="collapse-menu {{request()->is('manager/counter/add') ? 'active' : ''}}">Add Counter</a></li>
                            <li><a href="{{route('list-counter')}}" class="collapse-menu {{request()->is('manager/counter/list') ? 'active' : ''}}">Counter List</a></li>
                        </ul>
                    </div>
                </li>
                <li class="mb-3">
                    <a href="{{route('service-point-display')}}" target="_blank" class="nav-link text-white menu">
                        <img class="me-2" src="{{asset('uber')}}/images/display-icon.png" alt="icon">
                        Display
                    </a>
                </li>
        @endif

        <!-- Agent Dashboard -->
        @if(Auth::user()->user_role == 3)
            <!-- Branch Dashboard -->
                <li class="nav-item mb-2">
                    <a
                        href="{{route('agent-dashboard')}}"
                        class="nav-link text-white menu  {{request()->is('agent/dashboard') ? 'active' : ''}}"
                        aria-current="page"
                    >
                        <img class="me-3" src="{{asset('uber')}}/images/icon/Dashboard.png" alt="icon" />
                        Dashboard (Agent)
                    </a>
                </li>
                <!-- Token -->
                <li class="nav-item mb-2">
                    <a
                        href="{{route('agent-token-list')}}"
                        class="nav-link text-white menu  {{request()->is('agent/token/list') ? 'active' : ''}}"
                        aria-current="page"
                    >
                        <img class="me-3" src="{{asset('uber')}}/images/icon/menu-token.svg" alt="icon" />
                        Token
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a
                        href="{{route('agent-unsuccessful-token-list')}}"
                        class="nav-link text-white menu  {{request()->is('agent/unsuccessful/token/list') ? 'active' : ''}}"
                        aria-current="page"
                    >
                        <img class="me-3" src="{{asset('uber')}}/images/icon/entypo_squared-cross.svg" alt="icon" />
                        Unsuccessful Token
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a
                        href="{{route('agent-performance')}}"
                        class="nav-link text-white menu  {{request()->is('agent/performance') ? 'active' : ''}}"
                        aria-current="page"
                    >
                        <img style="background-color: white;border-radius: 6px;" class="me-3" src="{{asset('uber')}}/images/icon/eye.svg" alt="icon2" />
                        Performance
                    </a>
                </li>
        @endif
        <!-- Reception Dashboard -->
        @if(Auth::user()->user_role == 4)
            <!-- Reception Dashboard -->
                <li class="nav-item mb-2">
                    <a
                        href="{{route('reception-dashboard')}}"
                        class="nav-link text-white menu  {{request()->is('reception/dashboard') ? 'active' : ''}}"
                        aria-current="page"
                    >
                        <img class="me-3" src="{{asset('uber')}}/images/icon/Dashboard.png" alt="icon" />
                        Dashboard (Reception)
                    </a>
                </li>
                <!-- Token -->

                <li class="mb-3">
                    <a href="{{route('customer-service-point-display')}}" target="_blank" class="nav-link text-white menu">
                        <img class="me-2" src="{{asset('uber')}}/images/display-icon.png" alt="icon">
                        Display
                    </a>
                </li>

        @endif

        <!-- Retailer Dashboard -->
        @if(Auth::user()->user_role == 5)
            <!-- Retailer Dashboard -->
                <li class="nav-item mb-2">
                    <a
                        href="{{route('retailer-dashboard')}}"
                        class="nav-link text-white menu  {{request()->is('retailer/dashboard') ? 'active' : ''}}"
                        aria-current="page"
                    >
                        <img class="me-3" src="{{asset('uber')}}/images/icon/Dashboard.png" alt="icon" />
                        Dashboard (Retailer)
                    </a>
                </li>
                <!-- Token -->
                <li class="nav-item mb-2">
                    <a
                        href="{{route('retailer-queue-token')}}"
                        class="nav-link text-white menu  {{request()->is('retailer/token*') ? 'active' : ''}}"
                        aria-current="page"
                    >
                        <img class="me-3" src="{{asset('uber')}}/images/icon/menu-token.svg" alt="icon" />
                        Token
                    </a>
                </li>

        @endif

        <!-- Retailer Manager Dashboard -->
        @if(Auth::user()->user_role == 6)
            <!-- Branch Dashboard -->
                <li class="nav-item mb-2">
                    <a
                        href="{{route('retailer-manager-dashboard')}}"
                        class="nav-link text-white menu  {{request()->is('retailer-manager/dashboard') ? 'active' : ''}}"
                        aria-current="page"
                    >
                        <img class="me-3" src="{{asset('uber')}}/images/icon/Dashboard.png" alt="icon" />
                        Dashboard (Retailer Manager)
                    </a>
                </li>
                <!-- Branch Counter -->
                <li class="nav-item mb-2">
                    <a href="#Counter1" class="nav-link menu justify-content-between text-white {{request()->is('retailer-manager/retailer-point*') ? 'active' : ''}}" data-bs-toggle="collapse">
                        <div>
                            <img class="me-3" src="{{asset('uber')}}/images/icon/counter-icon.png" alt="icon" />
                            Retailer Point
                        </div>
                        <i class="fas fa-caret-right"></i>
                    </a>
                    <div class="collapse" id="Counter1">
                        <ul class="list-unstyled fw-normal small ms-5">
                            <li><a href="{{route('add-retailer-point')}}" class="collapse-menu {{request()->is('retailer-manager/retailer-point/add') ? 'active' : ''}}">Add  Retailer Point</a></li>
                            <li><a href="{{route('list-retailer-point')}}" class="collapse-menu {{request()->is('retailer-manager/retailer-point/list') ? 'active' : ''}}"> Retailer Point List</a></li>
                        </ul>
                    </div>
                </li>

        @endif
        <!-- Virtual Agent Dashboard -->
        @if(Auth::user()->user_role == 7)

                <li class="nav-item mb-2">
                    <a
                        href="{{route('v-agent-dashboard')}}"
                        class="nav-link text-white menu  {{request()->is('virtual-agent/dashboard') ? 'active' : ''}}"
                        aria-current="page"
                    >
                        <img class="me-3" src="{{asset('uber')}}/images/icon/Dashboard.png" alt="icon" />
                        Dashboard (Virtual Agent)
                    </a>
                </li>
                <!-- Token -->
                <li class="nav-item mb-2">
                    <a
                        href="{{route('v-agent-token-list')}}"
                        class="nav-link text-white menu  {{request()->is('virtual-agent/token/list') ? 'active' : ''}}"
                        aria-current="page"
                    >
                        <img class="me-3" src="{{asset('uber')}}/images/icon/menu-token.svg" alt="icon" />
                        Token
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a
                        href="{{route('v-agent-performance')}}"
                        class="nav-link text-white menu  {{request()->is('virtual-agent/performance') ? 'active' : ''}}"
                        aria-current="page"
                    >
                        <img style="background-color: white;border-radius: 6px;" class="me-3" src="{{asset('uber')}}/images/icon/eye.svg" alt="icon2" />
                        Performance
                    </a>
                </li>
        @endif

        <!-- View Profile -->
            <li class="mb-2">
                <a  class="nav-link text-white menu" href="{{ route('view-profile') }}"><span class="me-3">&#9863</span>Profile
                </a>
            </li>

        <!-- Sign Out -->
            <li class="mb-2">
                <a  class="nav-link text-white menu" href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                    <img
                        class="me-3"
                        src="{{asset('uber')}}/images/icon/sign-out.png"
                        alt="icon"
                    />
                    Sign out
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </a>
            </li>

            <!-- Test User Name & Role -->
            <br>
            <a style="text-decoration: none;border: 1px solid;padding: 6px;text-align: center;" >
                Name: {{Auth::user()->first_name.' '.Auth::user()->last_name}} <br>
                Role:
                @if(Auth::user()->user_role == 1)
                    {{'Admin'}}
                @elseif(Auth::user()->user_role == 2)
                    {{'Manager'}}
                @elseif(Auth::user()->user_role == 3)
                    {{'Service Agent'}}
                @elseif(Auth::user()->user_role == 4)
                    {{'Receptionist'}}
                @elseif(Auth::user()->user_role == 5)
                    {{'Retailer Agent'}}
                @elseif(Auth::user()->user_role == 6)
                    {{'Retailer Manager'}}
                @elseif(Auth::user()->user_role == 7)
                    {{'Virtual Agent'}}
                @endif

            </a>

        </ul>
    </div>

</div>

<!--  Responsive / Mobile Sidebar End -->

<!--  Laptop Sidebar -->

<div class="col-xl-2 col-lg-3 col-md-4 sidebar " style=" min-height: 100vh;">

    <div class=" d-flex flex-column flex-shrink-0 p-3 text-white bg-black h-100  ">
        <a
            @if(Auth::user()->user_role == 1)
             href="{{route('master-dashboard')}}"
            @elseif(Auth::user()->user_role == 2)
              href="{{route('branch-dashboard')}}"
            @elseif(Auth::user()->user_role == 3)
             href="{{route('agent-dashboard')}}"
            @elseif(Auth::user()->user_role == 4)
             href="{{route('reception-dashboard')}}"
            @elseif(Auth::user()->user_role == 5)
             href="{{route('retailer-dashboard')}}"
            @elseif(Auth::user()->user_role == 6)
            href="{{route('retailer-manager-dashboard')}}"
            @elseif(Auth::user()->user_role == 7)
            href="{{route('v-agent-dashboard')}}"
            @endif
           class=" d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none mx-auto dashboard-logo">
               <span style="font-weight: bold !important;font-size: 32px !important;font-family: uberMove !important; margin-top: -10px !important; ">{{$siteName->name}}</span>
        </a>

        <ul class="nav nav-pills flex-column mb-auto">
            @if(Auth::user()->user_role == 1)
                  <!-- ADMIN Dashboard -->
            <li class="nav-item mb-2">
                <a
                    href="{{route('master-dashboard')}}"
                    class="nav-link text-white menu {{request()->is('dashboard') ? 'active' : ''}}"
                    aria-current="page"
                >
                    <img class="me-3" src="{{asset('uber')}}/images/icon/Dashboard.png" alt="icon" />
                    Dashboard
                </a>
            </li>
                  <!-- ISSUE TYPE  -->
            <li class="nav-item mb-2 ">
                <a href="#issues"  class="nav-link menu justify-content-between text-white {{request()->is('admin/issue*') ? 'active' : ''}} " data-bs-toggle="collapse">
                    <div>
                        <img class="me-3" src="{{asset('uber')}}/images/icon/discuss-issue.png" alt="icon" />
                        Issues
                    </div>
                    <i class="fas fa-caret-right"></i>
                </a>
                <div class="collapse" id="issues">
                    <ul class="list-unstyled fw-normal small ms-5">
                        <li><a href="{{route('add-issue')}}" class="collapse-menu {{request()->is('admin/issue/add') ? 'active' : ''}}">Add Issue</a></li>
                        <li><a href="{{route('list-issue')}}" class="collapse-menu {{request()->is('admin/issue/list') ? 'active' : ''}}">Issue List</a></li>
                    </ul>
                </div>
            </li>
                  <!-- SERVICE TYPE  -->
            <li class="nav-item mb-2">
                <a href="#service-type" class="nav-link menu justify-content-between text-white  {{request()->is('admin/service-type*') ? 'active' : ''}} " data-bs-toggle="collapse">
                    <div>
                        <img class="me-3" src="{{asset('uber')}}/images/icon/service-type.png" alt="icon" />
                        Service Type
                    </div>
                    <i class="fas fa-caret-right"></i>
                </a>
                <div class="collapse" id="service-type">
                    <ul class="list-unstyled fw-normal small ms-5">
                        <li><a href="{{route('add-service')}}" class="collapse-menu {{request()->is('admin/service-type/add') ? 'active' : ''}} ">Add Service</a></li>
                        <li><a href="{{route('list-service')}}" class="collapse-menu {{request()->is('admin/service-type/list') ? 'active' : ''}} ">Service List</a></li>
                    </ul>
                </div>
            </li>
                  <!-- SERVICE POINT  -->
            <li class="nav-item mb-2">
                <a href="#service-point" class="nav-link menu justify-content-between text-white {{request()->is('admin/service-point*') ? 'active' : ''}} " data-bs-toggle="collapse">
                    <div>
                        <img class="me-3" src="{{asset('uber')}}/images/icon/service point.png" alt="icon" />
                        Service Point
                    </div>
                    <i class="fas fa-caret-right"></i>
                </a>
                <div class="collapse" id="service-point">
                    <ul class="list-unstyled fw-normal small ms-5">
                        <li><a href="{{route('add-service-point')}}" class="collapse-menu {{request()->is('admin/service-point/add') ? 'active' : ''}} ">Add Service Point</a></li>
                        <li><a href="{{route('list-service-point')}}" class="collapse-menu {{request()->is('admin/service-point/list') ? 'active' : ''}} ">Service Point List</a></li>
                    </ul>
                </div>
            </li>
                 <!-- RETAILER  -->
            <li class="nav-item mb-2">
                <a href="#retailer-point" class="nav-link menu justify-content-between text-white {{request()->is('admin/retailer*') ? 'active' : ''}} " data-bs-toggle="collapse">
                    <div>
                        <img class="me-3" src="{{asset('uber')}}/images/icon/retailer-icon.png" alt="icon" />
                        Retailer Point
                    </div>
                    <i class="fas fa-caret-right"></i>
                </a>
                <div class="collapse" id="retailer-point">
                    <ul class="list-unstyled fw-normal small ms-5">
                        <li><a href="{{route('add-retailer-camp')}}" class="collapse-menu {{request()->is('admin/retailer/add') ? 'active' : ''}} ">Add Retailer Point</a></li>
                        <li><a href="{{route('list-retailer-camp')}}" class="collapse-menu {{request()->is('admin/retailer/list') ? 'active' : ''}} ">Retailer Point List</a></li>
                    </ul>
                </div>
            </li>
                 <!-- USER  -->
            <li class="nav-item mb-2">
                <a href="#users" class="nav-link menu justify-content-between text-white {{request()->is('admin/user*') ? 'active' : ''}} " data-bs-toggle="collapse">
                    <div>
                        <img class="me-3" src="{{asset('uber')}}/images/icon/user.png" alt="icon" />
                        Users
                    </div>
                    <i class="fas fa-caret-right"></i>
                </a>
                <div class="collapse" id="users">
                    <ul class="list-unstyled fw-normal small ms-5">
                        <li><a href="{{route('add-user')}}" class="collapse-menu {{request()->is('admin/user/add') ? 'active' : ''}} ">Add User</a></li>
                        <li><a href="{{route('list-user')}}" class="collapse-menu {{request()->is('admin/user/list') ? 'active' : ''}} ">Users List</a></li>
                    </ul>
                </div>
            </li>

            <!-- Setting   -->
            <li class="nav-item mb-2 ">
                <a href="#Setting"  class="nav-link menu justify-content-between text-white {{request()->is('admin/setting*') ? 'active' : ''}} " data-bs-toggle="collapse">
                    <div>
                        <img class="me-3" src="{{asset('uber')}}/images/icon/discuss-issue.png" alt="icon" />
                        Setting
                    </div>
                    <i class="fas fa-caret-right"></i>
                </a>
                <div class="collapse" id="Setting">
                    <ul class="list-unstyled fw-normal small ms-5">
                        <li><a href="{{route('view-site-name')}}" class="collapse-menu {{request()->is('admin/setting/website-name') ? 'active' : ''}}">Site Name</a></li>
                        <li><a href="{{route('view-email')}}" class="collapse-menu {{request()->is('admin/setting/email-list') ? 'active' : ''}}">Email</a></li>
                    </ul>
                </div>
            </li>


                 <!-- DISPLAY
            <li class="nav-item mb-2">
                <a href="#display" class="nav-link menu justify-content-between text-white {{request()->is('admin/display*') ? 'active' : ''}} " data-bs-toggle="collapse">
                    <div>
                        <img class="me-3" src="{{asset('uber')}}/images/display-icon.png" alt="icon" />
                        Display
                    </div>
                    <i class="fas fa-caret-right"></i>
                </a>
                <div class="collapse" id="display">
                    <ul class="list-unstyled fw-normal small ms-5">
                        <li><a href="display-service-point-1.html" class="collapse-menu {{request()->is('admin/display*') ? 'active' : ''}} ">Service Point - 1</a></li>
                        <li><a href="display-service-point-1.html" class="collapse-menu {{request()->is('admin/display*') ? 'active' : ''}} ">Service Point - 2</a></li>
                        <li><a href="display-service-point-1.html" class="collapse-menu {{request()->is('admin/display*') ? 'active' : ''}} ">Service Point - 3</a></li>
                    </ul>
                </div>
            </li>
            -->

            @endif

            <!-- Branch Manager Dashboard with Single Service Point -->
            @if(Auth::user()->user_role == 2)
                <!-- Branch Dashboard -->
            <li class="nav-item mb-2">
                <a
                    href="{{route('branch-dashboard')}}"
                    class="nav-link text-white menu  {{request()->is('manager/dashboard') ? 'active' : ''}}"
                    aria-current="page"
                >
                    <img class="me-3" src="{{asset('uber')}}/images/icon/Dashboard.png" alt="icon" />
                    Dashboard (Branch)
                </a>
            </li>
                <!-- Branch Counter -->
            <li class="nav-item mb-2">

            <a href="#Counter" class="nav-link menu justify-content-between text-white {{request()->is('manager/counter*') ? 'active' : ''}}" data-bs-toggle="collapse">
                <div>
                    <img class="me-3" src="{{asset('uber')}}/images/icon/counter-icon.png" alt="icon" />
                    Counter
                </div>
                <i class="fas fa-caret-right"></i>
            </a>

            <div class="collapse {{request()->is('manager/counter/add') || request()->is('manager/counter/list') ? 'in show' : ''}} " id="Counter">
                <ul class="list-unstyled fw-normal small ms-5">
                    <li><a href="{{route('add-counter')}}" class="collapse-menu {{request()->is('manager/counter/add') ? 'active' : ''}}">Add Counter</a></li>
                    <li><a href="{{route('list-counter')}}" class="collapse-menu {{request()->is('manager/counter/list') ? 'active' : ''}}">Counter List</a></li>
                </ul>
            </div>

            </li>

            <!-- Branch Manager Service Like Agent -->
            <li class="nav-item mb-2 ">

            <a href="#serviceManager" class=" nav-link menu justify-content-between text-white " data-bs-toggle="collapse">
                <div>
                    <img class="me-3" src="{{asset('uber')}}/images/icon/discuss-issue.png" alt="icon" />
                    Token Service
                </div>
                <i class="fas fa-caret-right"></i>
            </a>

            <div class="collapse {{request()->is('manager/performance')||request()->is('manager/unsuccessful/token/list')||request()->is('manager/token/list')||request()->is('manager/waiting') ? 'in show' : ''}} " id="serviceManager">
                <ul class="list-unstyled fw-normal small ms-5">
                    <li class="nav-item mb-2"><a href="{{route('manager-agent-dashboard')}}" class="collapse-menu  {{request()->is('manager/waiting') ? 'active' : ''}}" >Waiting Token</a></li>
                    <!-- Token -->
                    <li class="nav-item mb-2">
                        <a
                            href="{{route('manager-agent-token-list')}}"
                            class="collapse-menu  {{request()->is('manager/token/list') ? 'active' : ''}}"

                        >

                            Token
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a
                            href="{{route('manager-agent-unsuccessful-token-list')}}"
                            class="collapse-menu  {{request()->is('manager/agent/unsuccessful/token/list') ? 'active' : ''}}"

                        >

                            Unsuccessful Token
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a
                            href="{{route('manager-agent-performance')}}"
                            class="collapse-menu  {{request()->is('manager/agent/performance') ? 'active' : ''}}"

                        >

                            Performance
                        </a>
                    </li>
                </ul>
            </div>

            </li>


            <li class="mb-3">
              <a href="{{route('service-point-display')}}" target="_blank" class="nav-link text-white menu">
                 <img class="me-2" src="{{asset('uber')}}/images/display-icon.png" alt="icon">
                    Display
              </a>
            </li>

            @endif

            <!-- Agent Dashboard -->
            @if(Auth::user()->user_role == 3)
                <!-- Branch Dashboard -->
                    <li class="nav-item mb-2">
                        <a
                            href="{{route('agent-dashboard')}}"
                            class="nav-link text-white menu  {{request()->is('agent/dashboard') ? 'active' : ''}}"
                            aria-current="page"
                        >
                            <img class="me-3" src="{{asset('uber')}}/images/icon/Dashboard.png" alt="icon" />
                            Dashboard (Agent)
                        </a>
                    </li>
                    <!-- Token -->
                    <li class="nav-item mb-2">
                        <a
                            href="{{route('agent-token-list')}}"
                            class="nav-link text-white menu  {{request()->is('agent/token/list') ? 'active' : ''}}"
                            aria-current="page"
                        >
                            <img class="me-3" src="{{asset('uber')}}/images/icon/menu-token.svg" alt="icon" />
                            Token
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a
                            href="{{route('agent-unsuccessful-token-list')}}"
                            class="nav-link text-white menu  {{request()->is('agent/unsuccessful/token/list') ? 'active' : ''}}"
                            aria-current="page"
                        >
                            <img class="me-3" src="{{asset('uber')}}/images/icon/entypo_squared-cross.svg" alt="icon" />
                            Unsuccessful Token
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a
                            href="{{route('agent-performance')}}"
                            class="nav-link text-white menu  {{request()->is('agent/performance') ? 'active' : ''}}"
                            aria-current="page"
                        >
                            <img style="background-color: white;border-radius: 6px;" class="me-3" src="{{asset('uber')}}/images/icon/eye.svg" alt="icon2" />
                            Performance
                        </a>
                    </li>
            @endif
            <!-- Reception Dashboard -->
            @if(Auth::user()->user_role == 4)
                <!-- Reception Dashboard -->
                    <li class="nav-item mb-2">
                        <a
                            href="{{route('reception-dashboard')}}"
                            class="nav-link text-white menu  {{request()->is('reception/dashboard') ? 'active' : ''}}"
                            aria-current="page"
                        >
                            <img class="me-3" src="{{asset('uber')}}/images/icon/Dashboard.png" alt="icon" />
                            Dashboard (Reception)
                        </a>
                    </li>
                    <!-- Token -->

                    <li class="mb-3">
                        <a href="{{route('customer-service-point-display')}}" target="_blank" class="nav-link text-white menu">
                            <img class="me-2" src="{{asset('uber')}}/images/display-icon.png" alt="icon">
                            Display
                        </a>
                    </li>

            @endif

            <!-- Retailer Dashboard -->
            @if(Auth::user()->user_role == 5)
                <!-- Retailer Dashboard -->
                    <li class="nav-item mb-2">
                        <a
                            href="{{route('retailer-dashboard')}}"
                            class="nav-link text-white menu  {{request()->is('retailer/dashboard') ? 'active' : ''}}"
                            aria-current="page"
                        >
                            <img class="me-3" src="{{asset('uber')}}/images/icon/Dashboard.png" alt="icon" />
                            Dashboard (Retailer)
                        </a>
                    </li>
                    <!-- Token -->
                    <li class="nav-item mb-2">
                        <a
                            href="{{route('retailer-queue-token')}}"
                            class="nav-link text-white menu  {{request()->is('retailer/token*') ? 'active' : ''}}"
                            aria-current="page"
                        >
                            <img class="me-3" src="{{asset('uber')}}/images/icon/menu-token.svg" alt="icon" />
                            Token
                        </a>
                    </li>

            @endif

            <!-- Retailer Manager Dashboard -->
            @if(Auth::user()->user_role == 6)
                <!-- Branch Dashboard -->
                    <li class="nav-item mb-2">
                        <a
                            href="{{route('retailer-manager-dashboard')}}"
                            class="nav-link text-white menu  {{request()->is('retailer-manager/dashboard') ? 'active' : ''}}"
                            aria-current="page"
                        >
                            <img class="me-3" src="{{asset('uber')}}/images/icon/Dashboard.png" alt="icon" />
                            Dashboard (Retailer Manager)
                        </a>
                    </li>
                    <!-- Branch Counter -->
                    <li class="nav-item mb-2">
                        <a href="#Counter1" class="nav-link menu justify-content-between text-white {{request()->is('retailer-manager/retailer-point*') ? 'active' : ''}}" data-bs-toggle="collapse">
                            <div>
                                <img class="me-3" src="{{asset('uber')}}/images/icon/counter-icon.png" alt="icon" />
                                Retailer Point
                            </div>
                            <i class="fas fa-caret-right"></i>
                        </a>
                        <div class="collapse" id="Counter1">
                            <ul class="list-unstyled fw-normal small ms-5">
                                <li><a href="{{route('add-retailer-point')}}" class="collapse-menu {{request()->is('retailer-manager/retailer-point/add') ? 'active' : ''}}">Add  Retailer Point</a></li>
                                <li><a href="{{route('list-retailer-point')}}" class="collapse-menu {{request()->is('retailer-manager/retailer-point/list') ? 'active' : ''}}"> Retailer Point List</a></li>
                            </ul>
                        </div>
                    </li>

            @endif

            <!-- Virtual Agent Dashboard -->
            @if(Auth::user()->user_role == 7)

                    <li class="nav-item mb-2">
                        <a
                            href="{{route('v-agent-dashboard')}}"
                            class="nav-link text-white menu  {{request()->is('virtual-agent/dashboard') ? 'active' : ''}}"
                            aria-current="page"
                        >
                            <img class="me-3" src="{{asset('uber')}}/images/icon/Dashboard.png" alt="icon" />
                            Dashboard (Virtual Agent)
                        </a>
                    </li>
                    <!-- Token -->
                    <li class="nav-item mb-2">
                        <a
                            href="{{route('v-agent-token-list')}}"
                            class="nav-link text-white menu  {{request()->is('virtual-agent/token/list') ? 'active' : ''}}"
                            aria-current="page"
                        >
                            <img class="me-3" src="{{asset('uber')}}/images/icon/menu-token.svg" alt="icon" />
                            Token
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a
                            href="{{route('v-agent-performance')}}"
                            class="nav-link text-white menu  {{request()->is('virtual-agent/performance') ? 'active' : ''}}"
                            aria-current="page"
                        >
                            <img style="background-color: white;border-radius: 6px;" class="me-3" src="{{asset('uber')}}/images/icon/eye.svg" alt="icon2" />
                            Performance
                        </a>
                    </li>
            @endif

            <!-- Sign Out -->
            <li class="mb-2">
                <a  class="nav-link text-white menu" href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                    <img
                        class="me-3"
                        src="{{asset('uber')}}/images/icon/sign-out.png"
                        alt="icon"
                    />
                    Sign out
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </a>
            </li>

                <!-- Cache Clear -->
                <li class="mb-2">
                    <a  class="nav-link text-white menu" href="{{ route('admin-clear') }}">
                        <img
                            class="me-3"
                            src="{{asset('uber')}}/images/icon/uil_calender.svg"
                            alt="icon"
                        />
                       Cache Clear

                    </a>
                </li>

            <!-- Test User Name & Role -->
                <br>
                <a  style="text-decoration: none;border: 1px solid;padding: 6px;text-align: center;" >
                Name: {{Auth::user()->first_name.' '.Auth::user()->last_name}} <br>
                Role:
                @if(Auth::user()->user_role == 1)
                    {{'Admin'}}
                @elseif(Auth::user()->user_role == 2)
                    {{'Manager'}}
                @elseif(Auth::user()->user_role == 3)
                    {{'Service Agent'}}
                @elseif(Auth::user()->user_role == 4)
                    {{'Receptionist'}}
                @elseif(Auth::user()->user_role == 5)
                    {{'Retailer Agent'}}
                @elseif(Auth::user()->user_role == 6)
                    {{'Retailer Manager'}}
                @elseif(Auth::user()->user_role == 7)
                    {{'Virtual Agent'}}
                @endif

            </a>

        </ul>
    </div>
</div>

<!--  Laptop Sidebar End -->
