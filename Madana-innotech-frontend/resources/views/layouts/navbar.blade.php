<!-- NAVBAR -->
<nav class="navbar">
  <div class="nav-inner">
    <div class="nav-logo" id="navLogo">
      <img src="{{ asset('assets/navbar-logo.png') }}" alt="MyCompany Logo" class="navbar-logo" />
    </div>
    <ul class="nav-links" id="navLinks">
      <li><a href="{{ route('home') }}">Home</a></li>
      <li><a href="{{ route('about') }}">About</a></li>
      <li><a href="{{ route('services') }}">Services</a></li>
      <li><a href="{{ route('portfolio') }}">Portfolio</a></li>
      <li><a href="{{ route('home') }}#contact">Contact</a></li>
    </ul>
    <div class="hamburger" id="hamburger"><span></span><span></span><span></span></div>
  </div>
</nav>
