@extends('layouts.app')

@section('title', 'Our Services — Madana Innotech')

@section('content')
    <!-- SERVICES SECTION -->
    <section id="services">
        <div class="container">
            <div class="section-label reveal">What We Do</div>
            <h2 class="services-section-title reveal">Our Services</h2>
            <div class="services-grid" id="servicesContent" class="mt-4">
                <!-- filled by JS -->
            </div>

            <!-- PAGINATION -->
            <div class="pagination" id="pagination" class="mt-4" style="text-align: center;">
                <!-- pagination buttons -->
            </div>
        </div>
    </section>

    <script type="module" src="{{ asset('js/services-page.js') }}"></script>
@endsection
