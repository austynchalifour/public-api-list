<?php
// Search page
require_once 'config.php';
require_once 'includes/functions.php';

$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

$results = [];
$paginatedData = null;

if (!empty($query)) {
    $results = searchAPIs($query);
    $paginatedData = paginate($results, $page);
}

$pageTitle = !empty($query) ? 'Search Results for "' . $query . '"' : 'Search APIs';
$pageDescription = 'Search through thousands of free public APIs';

require_once 'includes/header.php';
?>

<main class="py-12 min-h-screen">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl md:text-5xl font-bold mb-8 text-gray-800">Search APIs</h1>

        <!-- Search Form -->
        <div class="mb-12 max-w-3xl mx-auto">
            <form action="search.php" method="GET" class="relative">
                <input 
                    type="text" 
                    name="q" 
                    value="<?php echo e($query); ?>"
                    placeholder="Search for APIs by name, description, or category..." 
                    class="w-full px-6 py-4 rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:outline-none text-lg"
                    autofocus
                >
                <button 
                    type="submit" 
                    class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-blue-600 hover:bg-blue-700 text-white px-8 py-2 rounded-lg font-semibold transition"
                >
                    Search
                </button>
            </form>
        </div>

        <?php if (!empty($query)): ?>
            <!-- Search Results -->
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    <?php if (empty($results)): ?>
                        No results found for "<?php echo e($query); ?>"
                    <?php else: ?>
                        Found <?php echo count($results); ?> result<?php echo count($results) != 1 ? 's' : ''; ?> for "<?php echo e($query); ?>"
                    <?php endif; ?>
                </h2>
            </div>

            <?php if (!empty($results)): ?>
                <!-- Results Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($paginatedData['items'] as $api): ?>
                        <div class="api-card bg-white rounded-lg shadow-md hover:shadow-xl transition p-6">
                            <div class="flex items-start justify-between mb-4">
                                <h3 class="text-xl font-bold text-gray-800">
                                    <a href="api.php?id=<?php echo $api['id']; ?>" class="hover:text-blue-600">
                                        <?php echo e($api['name']); ?>
                                    </a>
                                </h3>
                                <?php if ($api['auth'] === 'No'): ?>
                                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full whitespace-nowrap ml-2">No Auth</span>
                                <?php else: ?>
                                    <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full whitespace-nowrap ml-2"><?php echo e($api['auth']); ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <p class="text-gray-600 mb-4"><?php echo e($api['description']); ?></p>
                            
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="text-sm text-blue-600 font-semibold">
                                    <?php echo e($api['category']); ?>
                                </span>
                                <?php if ($api['https']): ?>
                                    <span class="text-sm text-green-600 flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                        </svg>
                                        HTTPS
                                    </span>
                                <?php endif; ?>
                                <?php if ($api['cors'] === 'Yes'): ?>
                                    <span class="text-sm text-purple-600">CORS</span>
                                <?php endif; ?>
                            </div>
                            
                            <a 
                                href="api.php?id=<?php echo $api['id']; ?>" 
                                class="block text-center bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg transition font-semibold"
                            >
                                View Details
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php 
                if ($paginatedData['total_pages'] > 1) {
                    echo renderPagination($paginatedData['current_page'], $paginatedData['total_pages'], 'search.php?q=' . urlencode($query));
                }
                ?>
            <?php else: ?>
                <!-- No Results -->
                <div class="text-center py-12 bg-white rounded-lg shadow-md">
                    <div class="text-6xl mb-4">🔍</div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">No APIs found</h3>
                    <p class="text-gray-600 mb-6">Try a different search term or browse by category</p>
                    <div class="flex flex-wrap justify-center gap-4">
                        <a href="browse.php" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                            Browse All APIs
                        </a>
                        <a href="categories.php" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                            Browse Categories
                        </a>
                    </div>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <!-- Popular Searches / Suggestions -->
            <div class="max-w-4xl mx-auto">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Popular Searches</h2>
                <div class="flex flex-wrap justify-center gap-3 mb-12">
                    <?php 
                    $popularSearches = ['weather', 'cryptocurrency', 'animals', 'music', 'news', 'books', 'food', 'games'];
                    foreach ($popularSearches as $term): 
                    ?>
                        <a 
                            href="search.php?q=<?php echo urlencode($term); ?>" 
                            class="bg-gray-100 hover:bg-blue-100 text-gray-800 px-4 py-2 rounded-full transition"
                        >
                            <?php echo ucfirst($term); ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <div class="text-center bg-gradient-to-r from-blue-50 to-purple-50 p-8 rounded-lg">
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Need Help Finding an API?</h3>
                    <p class="text-gray-600 mb-4">Browse our categories or explore all available APIs</p>
                    <div class="flex flex-wrap justify-center gap-4">
                        <a href="categories.php" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                            Browse Categories
                        </a>
                        <a href="browse.php" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                            Browse All APIs
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>

