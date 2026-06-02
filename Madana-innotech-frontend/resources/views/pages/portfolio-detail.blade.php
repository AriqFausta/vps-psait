@extends('layouts.app')

@section('title', 'Project Details — Madana Innotech')

@section('content')
    <!-- SECTION 1: HERO -->
    <section id="portfolio-hero" class="portfolio-hero">
        <div class="container">
            <div class="portfolio-hero-layout">
                <!-- Left Content -->
                <div class="portfolio-hero-left">
                    <div class="section-label reveal" id="heroLabel">PROJECT DETAIL</div>
                    <h1 class="portfolio-hero-title reveal" id="heroTitle">Loading...</h1>
                    <p class="section-description reveal" id="heroDescription"></p>
                    
                    <!-- Tags -->
                    <div class="portfolio-tags reveal" id="heroTags">
                        <span class="tag">WEB DEVELOPMENT</span>
                        <span class="tag">UI/UX DESIGN</span>
                    </div>
                    
                    <!-- Metrics -->
                    <div class="portfolio-metrics reveal">
                        <div class="portfolio-metric">
                            <div class="portfolio-metric-value" id="metricConversion">-</div>
                            <div class="portfolio-metric-label">Conversion</div>
                        </div>
                        <div class="portfolio-metric">
                            <div class="portfolio-metric-value" id="metricCheckout">-</div>
                            <div class="portfolio-metric-label">Checkout Steps</div>
                        </div>
                        <div class="portfolio-metric">
                            <div class="portfolio-metric-value" id="metricDuration">-</div>
                            <div class="portfolio-metric-label">Delivery Time</div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Content: Image -->
                <div class="portfolio-hero-right reveal">
                    <div class="portfolio-image-placeholder" id="heroImage">
                        <svg width="100%" height="100%" viewBox="0 0 400 500" fill="none">
                            <rect width="400" height="500" fill="#e8e8e8"/>
                            <rect x="40" y="40" width="320" height="420" rx="16" fill="#d0d0d0"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 2: OVERVIEW -->
    <section id="portfolio-overview" class="portfolio-overview">
        <div class="container">
            <div class="portfolio-overview-layout">
                <!-- Left: Title & Description -->
                <div class="portfolio-overview-left">
                    <div class="section-label reveal">OVERVIEW</div>
                    <h2 class="portfolio-overview-title reveal" id="overviewTitle">Loading...</h2>
                    <p class="section-description reveal" id="overviewText"></p>
                </div>
                
                <!-- Right: Info Card -->
                <div class="portfolio-overview-right">
                    <div class="portfolio-info-card reveal">
                        <h3 class="portfolio-info-title">Project Info</h3>
                        <div class="portfolio-info-items">
                            <div class="portfolio-info-item">
                                <span class="portfolio-info-label">Client</span>
                                <span class="portfolio-info-value" id="infoClient">-</span>
                            </div>
                            <div class="portfolio-info-item">
                                <span class="portfolio-info-label">Year</span>
                                <span class="portfolio-info-value" id="infoYear">-</span>
                            </div>
                            <div class="portfolio-info-item">
                                <span class="portfolio-info-label">Scope</span>
                                <span class="portfolio-info-value" id="infoScope">-</span>
                            </div>
                            <div class="portfolio-info-item">
                                <span class="portfolio-info-label">Industry</span>
                                <span class="portfolio-info-value" id="infoIndustry">-</span>
                            </div>
                            <div class="portfolio-info-item">
                                <span class="portfolio-info-label">Duration</span>
                                <span class="portfolio-info-value" id="infoDuration">-</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 3: SERVICES/DELIVERABLES -->
    <section id="portfolio-services" class="portfolio-services">
        <div class="container">
            <div class="portfolio-services-layout">
                <!-- Left: Header -->
                <div class="portfolio-services-left">
                    <div class="section-label reveal">WHAT WE DELIVER</div>
                    <h2 class="portfolio-services-section-title reveal">A Complete Digital<br>Commerce Experience</h2>
                    <p class="section-description reveal">Our comprehensive approach to ecommerce design and development ensures your platform is optimized for performance, user experience, and conversion.</p>
                </div>
            </div>
            
            <!-- Grid: Full Width -->
            <div class="portfolio-services-grid" id="deliverablesGrid">
                <!-- Filled by JS -->
            </div>
        </div>
    </section>

    <script type="module" src="{{ asset('js/portfolio-detail.js') }}"></script>
@endsection
