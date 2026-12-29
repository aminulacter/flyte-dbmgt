<!-- Header Part -->
@include('uber.dashboard.include.header')
<!-- Sidebar Part -->
@include('uber.dashboard.include.sidebar')
<!-- Profile Part -->
@include('uber.dashboard.include.profile')

 <!-- Dynamically Change body part -->
@yield('body')

<!-- Footer part -->
@include('uber.dashboard.include.footer')
