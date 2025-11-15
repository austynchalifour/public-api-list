<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? e($pageTitle) . ' - ' . SITE_NAME : DEFAULT_META_TITLE; ?></title>
    <meta name="description" content="<?php echo isset($pageDescription) ? e($pageDescription) : DEFAULT_META_DESCRIPTION; ?>">
    <meta name="keywords" content="<?php echo isset($pageKeywords) ? e($pageKeywords) : DEFAULT_META_KEYWORDS; ?>">
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo isset($pageTitle) ? e($pageTitle) . ' - ' . SITE_NAME : DEFAULT_META_TITLE; ?>">
    <meta property="og:description" content="<?php echo isset($pageDescription) ? e($pageDescription) : DEFAULT_META_DESCRIPTION; ?>">
    <meta property="og:type" content="website">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Custom Styles -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .animate-fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center">
                    <a href="<?php echo SITE_URL; ?>/index.php" class="text-2xl font-bold text-blue-600">
                        🌐 Public API List
                    </a>
                </div>
                <div class="hidden md:flex items-center space-x-6">
                    <a href="index.php" class="text-gray-700 hover:text-blue-600 font-medium transition">Home</a>
                    <a href="browse.php" class="text-gray-700 hover:text-blue-600 font-medium transition">Browse All</a>
                    <a href="categories.php" class="text-gray-700 hover:text-blue-600 font-medium transition">Categories</a>
                    <a href="about.php" class="text-gray-700 hover:text-blue-600 font-medium transition">About</a>
                </div>
                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-gray-700 hover:text-blue-600 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
            <div class="px-4 py-3 space-y-3">
                <a href="index.php" class="block text-gray-700 hover:text-blue-600 font-medium">Home</a>
                <a href="browse.php" class="block text-gray-700 hover:text-blue-600 font-medium">Browse All</a>
                <a href="categories.php" class="block text-gray-700 hover:text-blue-600 font-medium">Categories</a>
                <a href="about.php" class="block text-gray-700 hover:text-blue-600 font-medium">About</a>
            </div>
        </div>
    </nav>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button')?.addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>

