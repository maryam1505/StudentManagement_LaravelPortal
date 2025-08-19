{{-- header --}}
@include('components.header')

<body class="g-sidenav-show   bg-gray-100">
    <div class="min-height-300 bg-dark position-absolute w-100"></div>
    {{-- sidebar --}}
    @include('components.sidebar')
    <main class="main-content position-relative border-radius-lg ">
        {{-- Navbar --}}
        @if (Request::routeIs('admin.'))
            @include('components.navbar')
        @endif
        <div class="container-fluid py-4">
            {{-- Sales row --}}

            @yield('content')
        </div>
    </main>

    {{-- scripts --}}
    @include('components.scripts')
</body>

</html>
