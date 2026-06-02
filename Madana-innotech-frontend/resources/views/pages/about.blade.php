@extends('layouts.app')

@section('title', 'About Us — Madana Innotech')

@section('content')
    <!-- ABOUT SECTION -->
    <section id="about">
        <div class="container">
        <div class="about-layout">
            <div class="about-visual reveal">
            <div class="about-box-big"></div>
            <div class="about-box-accent">
                <div>
                <div class="big-num" id="aboutNum">10+</div>
                <div class="small-label" id="aboutLabel">Years of<br />Excellence</div>
                </div>
            </div>
            </div>
            <div class="about-text" id="aboutContent">
            <div class="section-label reveal">About Us</div>
            <h2 class="about-section-title reveal">Driven by Craft,<br />Defined by Results</h2>
            <p class="reveal">We are a full-service digital agency founded on a simple belief: that great work comes from the intersection of strategy, design, and technology.</p>
            <p class="reveal">Our multidisciplinary team partners with ambitious brands to create digital products that don't just look good — they perform, convert, and endure.</p>
            <div class="about-pills reveal">
                <span class="pill">Strategy</span>
                <span class="pill">Design</span>
                <span class="pill">Development</span>
                <span class="pill">Marketing</span>
                <span class="pill">Consulting</span>
            </div>
            </div>
        </div>
        </div>
    </section>

    <script type="module" src="{{ asset('js/about-page.js') }}"></script>
@endsection
