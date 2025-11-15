<!-- Newsletter Popup Modal -->
<div id="newsletter-popup" class="hidden fixed inset-0 z-[9999] overflow-y-auto">
    <!-- Overlay -->
    <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" id="popup-overlay"></div>
    
    <!-- Modal -->
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full p-8 transform transition-all animate-fade-in">
            <!-- Close Button -->
            <button 
                id="close-popup" 
                class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition"
                aria-label="Close popup"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <!-- Icon -->
            <div class="text-center mb-4">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>

            <!-- Content -->
            <h2 class="text-3xl font-bold text-gray-800 text-center mb-2">
                Stay Updated! 📬
            </h2>
            <p class="text-gray-600 text-center mb-6">
                Get weekly updates on new APIs, trending tools, and developer resources directly to your inbox.
            </p>

            <!-- Success Message (Hidden by default) -->
            <div id="success-message" class="hidden mb-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-green-800 font-semibold">Thanks for subscribing! 🎉</p>
                </div>
            </div>

            <!-- Error Message (Hidden by default) -->
            <div id="error-message" class="hidden mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-red-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-red-800" id="error-text">Something went wrong. Please try again.</p>
                </div>
            </div>

            <!-- Form -->
            <form id="newsletter-form" class="space-y-4">
                <div>
                    <label for="newsletter-name" class="block text-sm font-medium text-gray-700 mb-1">
                        Your Name
                    </label>
                    <input 
                        type="text" 
                        id="newsletter-name" 
                        name="name" 
                        placeholder="John Doe"
                        required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:outline-none transition"
                    >
                </div>
                <div>
                    <label for="newsletter-email" class="block text-sm font-medium text-gray-700 mb-1">
                        Email Address
                    </label>
                    <input 
                        type="email" 
                        id="newsletter-email" 
                        name="email" 
                        placeholder="you@example.com"
                        required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:outline-none transition"
                    >
                </div>
                <button 
                    type="submit" 
                    id="submit-btn"
                    class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-semibold py-3 rounded-lg transition transform hover:scale-105"
                >
                    Subscribe Now
                </button>
            </form>

            <!-- Footer -->
            <div class="mt-6 text-center">
                <label class="flex items-center justify-center text-sm text-gray-600 cursor-pointer">
                    <input 
                        type="checkbox" 
                        id="dont-show-again" 
                        class="mr-2 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    >
                    Don't show this again
                </label>
            </div>
            <p class="mt-4 text-xs text-gray-500 text-center">
                We respect your privacy. Unsubscribe at any time.
            </p>
        </div>
    </div>
</div>

<style>
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: scale(0.95) translateY(20px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }
    
    .animate-fade-in {
        animation: fadeIn 0.3s ease-out;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const popup = document.getElementById('newsletter-popup');
    const closeBtn = document.getElementById('close-popup');
    const overlay = document.getElementById('popup-overlay');
    const form = document.getElementById('newsletter-form');
    const dontShowAgain = document.getElementById('dont-show-again');
    const successMessage = document.getElementById('success-message');
    const errorMessage = document.getElementById('error-message');
    const submitBtn = document.getElementById('submit-btn');

    // Check if user has dismissed the popup
    const isDismissed = localStorage.getItem('newsletter-dismissed');
    const hasSubscribed = localStorage.getItem('newsletter-subscribed');

    // Show popup after 5 seconds if not dismissed
    if (!isDismissed && !hasSubscribed) {
        setTimeout(() => {
            showPopup();
        }, 5000);
    }

    // Also show on scroll (50% of page)
    let hasShownOnScroll = false;
    window.addEventListener('scroll', function() {
        if (!isDismissed && !hasSubscribed && !hasShownOnScroll) {
            const scrollPercent = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
            if (scrollPercent > 50) {
                showPopup();
                hasShownOnScroll = true;
            }
        }
    });

    function showPopup() {
        popup.classList.remove('hidden');
        document.body.style.overflow = 'hidden'; // Prevent scrolling
    }

    function hidePopup() {
        popup.classList.add('hidden');
        document.body.style.overflow = ''; // Restore scrolling
    }

    // Close button click
    closeBtn.addEventListener('click', function() {
        if (dontShowAgain.checked) {
            localStorage.setItem('newsletter-dismissed', 'true');
        }
        hidePopup();
    });

    // Overlay click
    overlay.addEventListener('click', function() {
        if (dontShowAgain.checked) {
            localStorage.setItem('newsletter-dismissed', 'true');
        }
        hidePopup();
    });

    // ESC key to close
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !popup.classList.contains('hidden')) {
            if (dontShowAgain.checked) {
                localStorage.setItem('newsletter-dismissed', 'true');
            }
            hidePopup();
        }
    });

    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(form);
        submitBtn.disabled = true;
        submitBtn.textContent = 'Subscribing...';
        
        // Hide any previous messages
        successMessage.classList.add('hidden');
        errorMessage.classList.add('hidden');

        fetch('subscribe.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                successMessage.classList.remove('hidden');
                form.reset();
                localStorage.setItem('newsletter-subscribed', 'true');
                
                // Close popup after 2 seconds
                setTimeout(() => {
                    hidePopup();
                }, 2000);
            } else {
                errorMessage.classList.remove('hidden');
                document.getElementById('error-text').textContent = data.message || 'Something went wrong. Please try again.';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            errorMessage.classList.remove('hidden');
            document.getElementById('error-text').textContent = 'Network error. Please try again.';
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Subscribe Now';
        });
    });
});
</script>

