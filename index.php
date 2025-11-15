<?php
// Public API List - Homepage
require_once 'config.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

$apis = getAllAPIs();
$categories = getAllCategories();
$featuredAPIs = array_slice($apis, 0, 6);
?>

<main>
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-20">
        <div class="container mx-auto px-4">
            <h1 class="text-5xl md:text-6xl font-bold mb-6 text-center">Public API List</h1>
            <p class="text-xl md:text-2xl mb-8 text-center max-w-3xl mx-auto">Discover and explore thousands of free APIs for your next project</p>
            
            <!-- Search Bar -->
            <div class="max-w-2xl mx-auto">
                <form action="search.php" method="GET" class="relative">
                    <input 
                        type="text" 
                        name="q" 
                        placeholder="Search for APIs..." 
                        class="w-full px-6 py-4 rounded-full text-gray-800 text-lg focus:outline-none focus:ring-4 focus:ring-blue-300"
                    >
                    <button 
                        type="submit" 
                        class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-blue-600 hover:bg-blue-700 text-white px-8 py-2 rounded-full font-semibold transition"
                    >
                        Search
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-12 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="text-4xl font-bold text-blue-600 mb-2"><?php echo count($apis); ?>+</div>
                    <div class="text-gray-600 text-lg">Free APIs</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="text-4xl font-bold text-purple-600 mb-2"><?php echo count($categories); ?></div>
                    <div class="text-gray-600 text-lg">Categories</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="text-4xl font-bold text-green-600 mb-2">100%</div>
                    <div class="text-gray-600 text-lg">Free to Use</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-bold mb-12 text-center text-gray-800">Browse by Category</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <?php foreach ($categories as $category): ?>
                    <a 
                        href="category.php?name=<?php echo urlencode($category['slug']); ?>" 
                        class="bg-white hover:bg-blue-50 border-2 border-gray-200 hover:border-blue-400 rounded-lg p-6 text-center transition transform hover:scale-105 shadow-sm hover:shadow-md"
                    >
                        <div class="text-4xl mb-3"><?php echo $category['icon']; ?></div>
                        <h3 class="font-semibold text-gray-800 mb-1"><?php echo htmlspecialchars($category['name']); ?></h3>
                        <p class="text-sm text-gray-600"><?php echo $category['count']; ?> APIs</p>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Featured APIs Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-bold mb-12 text-center text-gray-800">Featured APIs</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($featuredAPIs as $api): ?>
                    <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition p-6">
                        <div class="flex items-start justify-between mb-4">
                            <h3 class="text-2xl font-bold text-gray-800">
                                <a href="api.php?id=<?php echo $api['id']; ?>" class="hover:text-blue-600">
                                    <?php echo htmlspecialchars($api['name']); ?>
                                </a>
                            </h3>
                            <?php if ($api['auth'] === 'No'): ?>
                                <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">No Auth</span>
                            <?php else: ?>
                                <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full"><?php echo htmlspecialchars($api['auth']); ?></span>
                            <?php endif; ?>
                        </div>
                        <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($api['description']); ?></p>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-blue-600 font-semibold"><?php echo htmlspecialchars($api['category']); ?></span>
                            <?php if ($api['https']): ?>
                                <span class="text-green-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                    </svg>
                                    HTTPS
                                </span>
                            <?php endif; ?>
                        </div>
                        <a 
                            href="api.php?id=<?php echo $api['id']; ?>" 
                            class="mt-4 block text-center bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg transition font-semibold"
                        >
                            View Details
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-12">
                <a href="browse.php" class="inline-block bg-purple-600 hover:bg-purple-700 text-white px-8 py-3 rounded-lg font-semibold text-lg transition">
                    Browse All APIs
                </a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-gradient-to-r from-purple-600 to-blue-600 text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-4xl font-bold mb-4">Start Building Today</h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto">Access hundreds of free APIs to power your applications, projects, and ideas.</p>
            <a href="browse.php" class="inline-block bg-white text-purple-600 hover:bg-gray-100 px-8 py-3 rounded-lg font-semibold text-lg transition">
                Explore All APIs
            </a>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>

