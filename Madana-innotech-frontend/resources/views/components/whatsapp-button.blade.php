{{-- Floating WhatsApp Button Component --}}
<div id="whatsapp-container" class="hidden">
    <div id="whatsapp-loading" class="fixed bottom-8 right-8 z-40 flex items-center justify-center">
        <div class="animate-spin rounded-full h-16 w-16 border-4 border-gray-300 border-t-green-500"></div>
    </div>

    <a 
        id="whatsapp-button"
        href="#"
        target="_blank"
        rel="noopener noreferrer"
        class="fixed bottom-8 right-8 z-50 flex items-center justify-center
                 w-16 h-16 rounded-full
                 transform transition-all duration-300 ease-in-out
                 hover:scale-110 active:scale-95
                 focus:outline-none
                 group"
        aria-label="Chat with us on WhatsApp"
        title="Chat with us on WhatsApp">
        
        {{-- WhatsApp Logo --}}
        <img src="{{ asset('assets/whatsapp_logo.png') }}" 
             alt="WhatsApp" 
             class="w-10 h-10 transition-transform group-hover:scale-110">
    </a>

    {{-- Tooltip --}}
    <div id="whatsapp-tooltip" 
         class="fixed bottom-28 right-8 z-50 bg-gray-900 text-white px-4 py-2 rounded-lg
                  shadow-lg opacity-0 transition-opacity duration-300 whitespace-nowrap
                  text-sm font-medium pointer-events-none">
        Chat with us on WhatsApp
        <div class="absolute top-full right-4 w-3 h-3 bg-gray-900 transform rotate-45 -translate-y-1.5"></div>
    </div>
</div>

{{-- Styles --}}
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

    #whatsapp-button {
        animation: bounce-in 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55) forwards;
    }

    @media (max-width: 640px) {
        #whatsapp-button {
            bottom: 1rem;
            right: 1rem;
            width: 56px;
            height: 56px;
        }

        #whatsapp-button img {
            width: 28px;
            height: 28px;
        }
    }

    /* Reduce motion for accessibility */
    @media (prefers-reduced-motion: reduce) {
        #whatsapp-button,
        .animate-spin,
        .animate-pulse {
            animation: none !important;
        }

        #whatsapp-button:hover {
            transform: scale(1);
        }
    }
</style>

{{-- Script --}}
<script>
    // Debug logging
    console.log('WhatsApp Button Component Loaded');
    
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM Content Loaded - Starting WhatsApp initialization');
        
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

        // Fetch WhatsApp number from API
        console.log('Fetching from /api/whatsapp');
        
        fetch(`${window.APP_CONFIG?.API_URL || 'http://localhost:8001/api'}/whatsapp`)
            .then(response => {
                console.log('API Response Status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP Error: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('API Response Data:', data);
                loading.classList.add('hidden');

                if (data.success && data.waLink) {
                    console.log('Success! Setting WhatsApp link:', data.waLink);
                    
                    // Set WhatsApp link
                    button.href = data.waLink;
                    container.classList.remove('hidden');
                    
                    console.log('Button visible, showing container');

                    // Show tooltip on hover
                    button.addEventListener('mouseenter', () => {
                        tooltip.classList.remove('opacity-0');
                    });

                    button.addEventListener('mouseleave', () => {
                        tooltip.classList.add('opacity-0');
                    });

                    // Analytics tracking (optional)
                    button.addEventListener('click', () => {
                        console.log('WhatsApp button clicked', {
                            phone: data.phone,
                            timestamp: new Date().toISOString()
                        });
                    });
                } else {
                    console.log('No success data or waLink available', data);
                    container.classList.add('hidden');
                }
            })
            .catch(error => {
                console.error('Error fetching WhatsApp number:', error);
                console.error('Error details:', error.message);
                loading.classList.add('hidden');
                container.classList.add('hidden');
            });
    });
</script>
