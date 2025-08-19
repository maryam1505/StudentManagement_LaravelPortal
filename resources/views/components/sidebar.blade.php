<aside class="sidenav bg-default navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4 " id="sidenav-main">
    <div class="sidenav-header">
      <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
      <a class="text-center navbar-brand m-0" href=" https://demos.creative-tim.com/argon-dashboard/pages/dashboard.html " target="_blank">
        <span class="ms-1 font-weight-bold">@yield('subtitle')</span>
      </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse  w-auto" id="sidenav-collapse-main">

      @if (Request::routeIs('admin.*'))
      <ul class="navbar-nav">
        {{-- Dashboard --}}
        <li class="nav-item">
          <a class="nav-link {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-tv-2 text-light text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Dashboard</span>
          </a>
        </li>

        {{-- Applicants --}}
        <li class="nav-item">
          <a class="nav-link {{ Request::routeIs('admin.applicants*') ? 'active' : '' }}" href="{{ route('admin.applicants')}}">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-hat-3 text-light text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Applicants</span>
          </a>
        </li>

        {{-- Students --}}
        <li class="nav-item">
          <a class="nav-link {{ Request::routeIs('admin.students*') ? 'active' : '' }}" href="{{ route('admin.students') }}">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-single-02 text-light text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Students</span>
          </a>
        </li>

        {{-- Programs --}}
        <li class="nav-item">
          <a class="nav-link {{ Request::routeIs('admin.programs*') ? 'active' : '' }}" href="{{ route('admin.programs') }}">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-single-copy-04 text-light text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Programs</span>
          </a>
        </li>

        {{-- Courses --}}
        <li class="nav-item">
          <a class="nav-link {{ Request::routeIs('admin.courses*') ? 'active' : '' }}" href="{{route('admin.courses')}}">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-books text-light text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Courses</span>
          </a>
        </li>

        

        {{-- Faculty --}}
        <li class="nav-item">
          <a class="nav-link {{ Request::routeIs('admin.faculty*') ? 'active' : '' }}" href="{{ route('admin.faculty')}}">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              {{-- <i class="ni ni-single-02 text-light text-sm opacity-10"></i> --}}
              <i class="ni ni-badge text-light text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Faculty</span>
          </a>
        </li>

        {{-- Manage Account --}}

        <li class="nav-item mt-3">
          <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Manage Account</h6>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="../pages/profile.html">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-circle-08 text-light text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Profile</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="../pages/sign-in.html">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-settings-gear-65 text-light text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Settings</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="{{route('admin.logout')}}">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-button-power text-light text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Log Out</span>
          </a>
        </li>
      </ul>
      @endif

      @if (Request::routeIs('user.*'))
      <ul class="navbar-nav">
        {{-- Dashboard --}}
        <li class="nav-item">
          <a class="nav-link {{ Request::routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-tv-2 text-light text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Dashboard</span>
          </a>
        </li>
        {{-- Personal Information --}}
        <li class="nav-item">
          <a class="nav-link {{ Request::routeIs('user.personal_info') ? 'active' : '' }}" href="{{ route('user.personal_info') }}">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-single-02 text-light text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Personal Information</span>
          </a>
        </li>
        {{-- Academic Information --}}
        <li class="nav-item">
          <a class="nav-link {{ Request::routeIs('user.academic_info') ? 'active' : '' }}" href="{{ route('user.academic_info') }}">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-books text-light text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Academic Information</span>
          </a>
        </li>
        {{-- Program Details --}}
        <li class="nav-item">
          <a class="nav-link {{ Request::routeIs('user.program_info') ? 'active' : '' }}" href="{{ route('user.program_info') }}">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-single-copy-04 text-light text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Program Information</span>
          </a>
        </li>

        {{-- Review Application --}}
        <li class="nav-item">
          <a class="nav-link {{ Request::routeIs('user.review_application') ? 'active' : '' }}" href="{{ route('user.review_application') }}">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-collection text-light text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Review Application</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link " href="{{route('user.logout')}}">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-button-power text-light text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Log Out</span>
          </a>
        </li>
      </ul>
      @endif
    </div>
    
  </aside>