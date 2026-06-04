<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'MyCompany — Excellence in Every Detail')</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
  </head>
  <body>
    <!-- APP CONFIG - Inject environment variables -->
    <script>
      window.APP_CONFIG = {
        API_URL: '{{ env('VITE_API_URL', 'http://localhost:8001/api') }}',
        STORAGE_URL: '{{ env('VITE_STORAGE_URL', 'http://localhost:8001/storage') }}'
      };
      console.log('APP_CONFIG:', window.APP_CONFIG);
    </script>

    @include('layouts.navbar')

    <!-- MAIN CONTENT -->
    @yield('content')

    @include('layouts.footer')

    <script type="module" src="{{ asset('js/api.js') }}"></script>
    <script type="module" src="{{ asset('js/common.js') }}"></script>
    @if(Route::is('home'))
      <script type="module" src="{{ asset('js/home.js') }}"></script>
    @endif
    @if(Route::is('about'))
      <script type="module" src="{{ asset('js/about-page.js') }}"></script>
    @endif
    @if(Route::is('services'))
      <script type="module" src="{{ asset('js/services-page.js') }}"></script>
    @endif
    @if(Route::is('portfolio'))
      <script type="module" src="{{ asset('js/portfolio-page.js') }}"></script>
    @endif
  </body>
</html>
