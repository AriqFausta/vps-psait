@extends('layouts.app')

@section('title', 'Our Portfolio — Madana Innotech')

@section('content')
    <!-- PORTFOLIO SECTION -->
    <section id="portfolio">
        <div class="container">
        <div class="portfolio-header">
            <div>
            <div class="section-label reveal">Our Work</div>
            <h2 class="portfolio-section-title reveal color-main">Selected Projects</h2>
            </div>
        </div>
        <div class="portfolio-grid" id="portfolioContent" class="mt-4">
            <!-- filled by JS -->
        </div>

        <!-- PAGINATION -->
        <div class="pagination" id="pagination" class="mt-4" style="text-align: center;">
            <!-- pagination buttons -->
        </div>
        </div>
    </section>

    <script type="module" src="{{ asset('js/portfolio-page.js') }}"></script>
@endsection
