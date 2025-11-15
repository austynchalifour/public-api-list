<?php
// Browse all APIs page
require_once 'config.php';
require_once 'includes/functions.php';

$pageTitle = 'Browse All APIs';
$pageDescription = 'Browse and explore our complete collection of free public APIs';

require_once 'includes/header.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$apis = getAllAPIs();
$paginatedData = paginate($apis, $page);
?>

<main class="py-12 min-h-screen">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl md:text-5xl font-bold mb-4 text-gray-800">Browse All APIs</h1>
        <p class="text-xl text-gray-600 mb-8">Explore our complete collection of <?php echo count($apis); ?> free APIs</p>

        <!-- Real-time Search -->
        <div class="mb-8">
            <input 
                type="text" 
                id="realtime-search" 
                placeholder="Search APIs by name or description..." 
                class="w-full max-w-2xl px-6 py-3 rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:outline-none text-lg"
            >
        </div>

        <!-- Results count -->
        <div class="mb-6 text-gray-600">
            Showing <?php echo count($paginatedData['items']); ?> of <?php echo $paginatedData['total_items']; ?> APIs
        </div>

        <!-- API Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($paginatedData['items'] as $api): ?>
                <div class="api-card bg-white rounded-lg shadow-md hover:shadow-xl transition p-6" data-category="<?php echo e(slugify($api['category'])); ?>">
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
                    
                    <p class="text-gray-600 mb-4 line-clamp-3"><?php echo e($api['description']); ?></p>
                    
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
            echo renderPagination($paginatedData['current_page'], $paginatedData['total_pages'], 'browse.php?');
        }
        ?>
    </div>
</main>

<!-- Back to Top Button -->
<button 
    id="back-to-top" 
    onclick="scrollToTop()" 
    class="hidden fixed bottom-8 right-8 bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-full shadow-lg transition"
>
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
    </svg>
</button>

<?php require_once 'includes/footer.php'; ?>

