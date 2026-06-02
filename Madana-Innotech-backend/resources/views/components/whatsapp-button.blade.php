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
                 w-16 h-16 rounded-full bg-gradient-to-br from-green-400 to-green-600
                 hover:from-green-500 hover:to-green-700 shadow-2xl
                 transform transition-all duration-300 ease-in-out
                 hover:scale-110 hover:shadow-3xl active:scale-95
                 focus:outline-none focus:ring-4 focus:ring-green-300
                 group"
        aria-label="Chat with us on WhatsApp"
        title="Chat with us on WhatsApp">
        
        {{-- WhatsApp Icon --}}
        <svg class="w-8 h-8 text-white transition-transform group-hover:scale-110" 
             fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.67-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421-7.403h-.004a9.87 9.87 0 00-4.255.949c-.168.071-.327.171-.481.266L7.97 6.497l.601 1.982a9.047 9.047 0 00-1.746 4.518c-.674 2.897.671 5.864 3.488 7.512 2.817 1.648 6.557 1.176 8.934-.874 1.223-1.012 2.168-2.41 2.761-3.95l1.496-.232c-.424 1.933-1.33 3.71-2.663 5.195-1.334 1.487-3.169 2.521-5.14 2.971-1.97.45-4.067.308-6.02-.412-1.952-.72-3.628-1.945-4.789-3.506-1.16-1.56-1.761-3.436-1.761-5.362 0-1.926.601-3.802 1.761-5.362 1.16-1.56 2.837-2.786 4.789-3.506 1.953-.72 4.05-.862 6.02-.412 1.97.45 3.805 1.484 5.14 2.971.757.8 1.392 1.719 1.889 2.7l-1.49.234c-.487-1.08-1.156-2.07-1.998-2.908-1.334-1.487-3.169-2.521-5.14-2.971z"/>
        </svg>

        {{-- Pulse animation ring --}}
        <div class="absolute inset-0 rounded-full bg-green-500 opacity-25 animate-pulse"></div>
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

        #whatsapp-button svg {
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
        
        fetch('/api/whatsapp')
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
