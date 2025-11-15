<?php
// About page
require_once 'config.php';
require_once 'includes/functions.php';

$pageTitle = 'About Us';
$pageDescription = 'Learn more about Public API List and our mission to make APIs accessible to everyone';

require_once 'includes/header.php';

$totalAPIs = count(getAllAPIs());
$totalCategories = count(getAllCategories());
?>

<main class="py-12">
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-5xl md:text-6xl font-bold mb-6">About Public API List</h1>
            <p class="text-xl md:text-2xl max-w-3xl mx-auto">
                Your comprehensive directory for discovering free, public APIs
            </p>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-4xl font-bold text-gray-800 mb-6 text-center">Our Mission</h2>
                <p class="text-xl text-gray-600 mb-6 text-center">
                    Public API List is dedicated to making API discovery easy, accessible, and free for developers, 
                    students, and businesses around the world.
                </p>
                <p class="text-lg text-gray-600 text-center">
                    We believe that access to quality APIs should be simple and straightforward. Our platform curates 
                    and organizes thousands of free APIs, helping you find the perfect solution for your next project.
                </p>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="bg-white p-8 rounded-lg shadow-lg">
                    <div class="text-5xl font-bold text-blue-600 mb-3"><?php echo $totalAPIs; ?>+</div>
                    <div class="text-xl text-gray-700 font-semibold">Free APIs</div>
                    <p class="text-gray-600 mt-2">Carefully curated and documented</p>
                </div>
                <div class="bg-white p-8 rounded-lg shadow-lg">
                    <div class="text-5xl font-bold text-purple-600 mb-3"><?php echo $totalCategories; ?></div>
                    <div class="text-xl text-gray-700 font-semibold">Categories</div>
                    <p class="text-gray-600 mt-2">Organized for easy discovery</p>
                </div>
                <div class="bg-white p-8 rounded-lg shadow-lg">
                    <div class="text-5xl font-bold text-green-600 mb-3">100%</div>
                    <div class="text-xl text-gray-700 font-semibold">Free</div>
                    <p class="text-gray-600 mt-2">Always free to use</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-bold text-gray-800 mb-12 text-center">What We Offer</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition">
                    <div class="text-4xl mb-4">🔍</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Easy Search</h3>
                    <p class="text-gray-600">
                        Find the perfect API quickly with our powerful search and filtering capabilities.
                    </p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition">
                    <div class="text-4xl mb-4">📚</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Organized Categories</h3>
                    <p class="text-gray-600">
                        Browse APIs by category to discover exactly what you need for your project.
                    </p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition">
                    <div class="text-4xl mb-4">📖</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Detailed Information</h3>
                    <p class="text-gray-600">
                        Get complete details including authentication requirements, HTTPS support, and more.
                    </p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition">
                    <div class="text-4xl mb-4">🚀</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Regular Updates</h3>
                    <p class="text-gray-600">
                        Our directory is constantly updated with new APIs and latest information.
                    </p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition">
                    <div class="text-4xl mb-4">💡</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Community Driven</h3>
                    <p class="text-gray-600">
                        Built by developers, for developers, with contributions from the community.
                    </p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition">
                    <div class="text-4xl mb-4">🎯</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Quality Focused</h3>
                    <p class="text-gray-600">
                        We prioritize quality over quantity, featuring only reliable and documented APIs.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Use Cases Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-bold text-gray-800 mb-12 text-center">Who Uses Public API List?</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">👨‍💻 Developers</h3>
                    <p class="text-gray-600">
                        Find APIs to integrate into your applications, whether you're building a mobile app, 
                        web application, or backend service.
                    </p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">🎓 Students</h3>
                    <p class="text-gray-600">
                        Discover APIs for learning projects, homework assignments, or building your portfolio 
                        with real-world data sources.
                    </p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">🚀 Startups</h3>
                    <p class="text-gray-600">
                        Quickly prototype and build MVPs using free APIs to validate your ideas without 
                        large infrastructure costs.
                    </p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">🔬 Researchers</h3>
                    <p class="text-gray-600">
                        Access data sources for research projects, data analysis, and academic studies 
                        across various domains.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="bg-gradient-to-r from-purple-600 to-blue-600 text-white rounded-lg p-12 text-center">
                <h2 class="text-4xl font-bold mb-4">Ready to Discover Your Next API?</h2>
                <p class="text-xl mb-8 max-w-2xl mx-auto">
                    Start exploring our collection of free APIs and bring your ideas to life
                </p>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="browse.php" class="bg-white text-purple-600 hover:bg-gray-100 px-8 py-3 rounded-lg font-semibold text-lg transition">
                        Browse All APIs
                    </a>
                    <a href="categories.php" class="bg-transparent border-2 border-white hover:bg-white hover:text-purple-600 px-8 py-3 rounded-lg font-semibold text-lg transition">
                        View Categories
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>

