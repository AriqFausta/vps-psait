@extends('layouts.app')

@section('title', 'Home — Madana Innotech')

@section('content')
    <!-- HERO -->
    <section id="home" class="hero">
      <div class="hero-grid-lines"></div>
      <div class="hero-inner" id="heroContent">
        <div class="hero-tag" id="heroTag">Est. 2015 · Jakarta, Indonesia</div>
        <h2>We Build <em>Digital</em><br />Experiences</h2>
        <p>Crafting purposeful design and cutting-edge technology solutions that elevate brands and move businesses forward.</p>
        <div class="hero-cta">
          <a href="#services" class="btn-primary">Explore Services</a>
          <a href="#contact" class="btn-ghost">Get in Touch</a>
        </div>
        <div class="hero-stats">
          <div class="stat-item">
            <div class="num" id="yearsExp">10+</div>
            <div class="label">Years Experience</div>
          </div>

          <div class="stat-item">
            <div class="num" id="projectsDone">200+</div>
            <div class="label">Projects Done</div>
          </div>

          <div class="stat-item">
            <div class="num" id="clientSat">98%</div>
            <div class="label">Client Satisfaction</div>
          </div>
        </div>
      </div>
    </section>

    <!-- ABOUT -->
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

    <!-- SERVICES -->
    <section id="services">
      <div class="container">
        <div class="section-label reveal">What We Do</div>
        <h2 class="services-section-title reveal">Our Services</h2>
        <div class="services-grid" id="servicesContent" class="mt-4">
          <!-- filled by JS or default -->
        </div>
      </div>
    </section>

    <!-- PORTFOLIO -->
    <section id="portfolio">
      <div class="container">
        <div class="portfolio-header">
          <div>
            <div class="section-label reveal">Our Work</div>
            <h2 class="portfolio-section-title reveal color-main">Selected Projects</h2>
          </div>
        </div>
        <div class="portfolio-grid" id="portfolioContent">
          <!-- filled by JS or default -->
        </div>
      </div>
    </section>

    <!-- TECHNOLOGIES -->
    <section id="technologies">
      <div class="container">
        <div class="section-label reveal">Tech Stack</div>
        <h2 class="technologies-section-title reveal">Technologies We Use</h2>
        <div class="technologies-grid" id="technologiesContent" class="mt-4">
          <!-- filled by JS or default -->
        </div>
      </div>
    </section>

    <!-- CONTACT -->
    <section id="contact">
      <div class="container">
        <div class="contact-layout">
          <div class="contact-info">
            <div class="section-label reveal">Contact</div>
            <h2 class="contact-section-title reveal">Let's Work<br />Together</h2>
            <p class="reveal">Have a project in mind? We'd love to hear about it. Send us a message and we'll get back to you within 24 hours.</p>
            <div class="contact-detail reveal" id="contactDetail">
              <div class="contact-item">
                <div class="contact-icon">📍</div>
                <div class="contact-item-text">
                  <div class="label">Office</div>
                  <div class="value" id="officeAddress">Jl. Sudirman No. 1, Jakarta Pusat</div>
                </div>
              </div>
              <div class="contact-item">
                <div class="contact-icon">✉️</div>
                <div class="contact-item-text">
                  <div class="label">Email</div>
                  <div class="value" id="contactEmail">hello@mycompany.id</div>
                </div>
              </div>
              <div class="contact-item">
                <div class="contact-icon">📞</div>
                <div class="contact-item-text">
                  <div class="label">Phone</div>
                  <div class="value" id="contactPhone">+62 21 5500 1234</div>
                </div>
              </div>
            </div>
          </div>

          <div class="reveal">
            <div class="contact-form" id="contactFormWrapper">
              <form id="contactForm" method="POST" action="{{ route('contact.store') }}">
                @csrf
                <div class="form-row">
                  <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="John Doe" required />
                  </div>
                  <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="john@email.com" required />
                  </div>
                </div>
                <div class="form-group">
                  <label for="message">Message</label>
                  <textarea id="message" name="message" placeholder="Tell us about your project..." required></textarea>
                </div>
                <button type="submit" class="form-submit" id="submitBtn">Send Message →</button>
                <div id="contactMessage"></div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>

    <script type="module" src="{{ asset('js/home.js') }}"></script>

    {{-- Floating WhatsApp Button Inline --}}
    <div id="whatsapp-container" style="display: none;">
        <div id="whatsapp-loading" style="position: fixed; bottom: 2rem; right: 2rem; z-index: 40; display: flex; align-items: center; justify-content: center;">
            <div style="border: 4px solid #ddd; border-top: 4px solid #22c55e; border-radius: 50%; width: 4rem; height: 4rem; animation: spin 1s linear infinite;"></div>
        </div>

        <a 
            id="whatsapp-button"
            href="#"
            target="_blank"
            rel="noopener noreferrer"
            style="position: fixed; bottom: 2rem; right: 2rem; z-index: 50; display: flex; align-items: center; justify-content: center; width: 4rem; height: 4rem; border-radius: 50%; background: transparent; box-shadow: none; transform-origin: center; transition: all 0.3s ease-in-out; text-decoration: none; border: none; cursor: pointer; padding: 0; margin: 0;"
            aria-label="Chat with us on WhatsApp"
            title="Chat with us on WhatsApp"
            onmouseover="this.style.transform='scale(1.1)'; this.style.boxShadow='0 25px 30px -5px rgba(0, 0, 0, 0.4)';"
            onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 20px 25px -5px rgba(0, 0, 0, 0.3)';">
            
            <img src="/assets/whatsapp_logo.png" alt="WhatsApp" style="width: 2.25rem; height: 2.25rem; transition: transform 0.3s ease;">
        </a>

        <div id="whatsapp-tooltip" 
             style="position: fixed; bottom: 7rem; right: 2rem; z-index: 50; background: #1f2937; color: white; padding: 0.5rem 1rem; border-radius: 0.5rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3); opacity: 0; transition: opacity 0.3s ease-in-out; white-space: nowrap; font-size: 0.875rem; font-weight: 500; pointer-events: none;">
            Chat with us on WhatsApp
            <div style="position: absolute; top: 100%; right: 1rem; width: 0.75rem; height: 0.75rem; background: #1f2937; transform: rotate(45deg) translateY(-50%);"></div>
        </div>
    </div>

    <style>
        @keyframes bounce-in {
            0% {
                opacity: 0;
                transform: scale(0.3);
            }
            50% {
                opacity: 1;
            }
            100% {
                transform: scale(1);
            }
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 0.25;
            }
            50% {
                opacity: 0.5;
            }
        }

        #whatsapp-button {
            animation: bounce-in 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55) forwards;
        }

        @media (max-width: 640px) {
            #whatsapp-button {
                bottom: 1rem !important;
                right: 1rem !important;
                width: 3.5rem !important;
                height: 3.5rem !important;
            }

            #whatsapp-button img {
                width: 1.75rem !important;
                height: 1.75rem !important;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #whatsapp-button,
            #whatsapp-loading > div,
            #whatsapp-container > div {
                animation: none !important;
            }

            #whatsapp-button:hover {
                transform: scale(1) !important;
            }
        }
    </style>

    <script>
        console.log('WhatsApp Button Script Loaded - Frontend Home');
        
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM Content Loaded - Frontend Home');
            
            const container = document.getElementById('whatsapp-container');
            const loading = document.getElementById('whatsapp-loading');
            const button = document.getElementById('whatsapp-button');
            const tooltip = document.getElementById('whatsapp-tooltip');

            console.log('Elements found:', {
                container: !!container,
                loading: !!loading,
                button: !!button,
                tooltip: !!tooltip
            });

            // Add tooltip events
            if (button && tooltip) {
                button.addEventListener('mouseenter', () => {
                    tooltip.style.opacity = '1';
                });

                button.addEventListener('mouseleave', () => {
                    tooltip.style.opacity = '0';
                });
            }

            const API_BASE = window.APP_CONFIG?.API_URL || 'http://localhost:8001/api';
            fetch(`${API_BASE}/whatsapp`)
                .then(response => {
                    console.log('API Response:', response.status);
                    if (!response.ok) throw new Error('API Error');
                    return response.json();
                })
                .then(data => {
                    console.log('API Data:', data);
                    if (loading) loading.style.display = 'none';

                    if (data.success && data.waLink) {
                        console.log('Setting WhatsApp link:', data.waLink);
                        button.href = data.waLink;
                        if (container) container.style.display = 'block';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    if (loading) loading.style.display = 'none';
                });
        });
    </script>
@endsection
