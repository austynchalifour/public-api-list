<?php
// Category page - Display APIs by category
require_once 'config.php';
require_once 'includes/functions.php';

$categorySlug = isset($_GET['name']) ? $_GET['name'] : '';

if (empty($categorySlug)) {
    header('Location: categories.php');
    exit;
}

$apis = getAPIsByCategory($categorySlug);
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$paginatedData = paginate($apis, $page);

// Get category name from slug
$categoryName = '';
foreach (getAllCategories() as $cat) {
    if ($cat['slug'] === $categorySlug) {
        $categoryName = $cat['name'];
        break;
    }
}

if (empty($categoryName)) {
    header('Location: categories.php');
    exit;
}

$pageTitle = $categoryName . ' APIs';
$pageDescription = 'Discover free ' . $categoryName . ' APIs for your projects';

require_once 'includes/header.php';
?>

<main class="py-12 min-h-screen">
    <div class="container mx-auto px-4">
        <!-- Breadcrumb -->
        <nav class="mb-6 text-gray-600">
            <a href="index.php" class="hover:text-blue-600">Home</a>
            <span class="mx-2">/</span>
            <a href="categories.php" class="hover:text-blue-600">Categories</a>
            <span class="mx-2">/</span>
            <span class="text-gray-800 font-semibold"><?php echo e($categoryName); ?></span>
        </nav>

        <h1 class="text-4xl md:text-5xl font-bold mb-4 text-gray-800"><?php echo e($categoryName); ?> APIs</h1>
        <p class="text-xl text-gray-600 mb-8">
            Found <?php echo count($apis); ?> API<?php echo count($apis) != 1 ? 's' : ''; ?> in this category
        </p>

        <?php if (empty($apis)): ?>
            <div class="text-center py-12">
                <p class="text-xl text-gray-600 mb-6">No APIs found in this category yet.</p>
                <a href="categories.php" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                    Browse Other Categories
                </a>
            </div>
        <?php else: ?>
            <!-- API Grid -->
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
                            <?php if ($api['https']): ?>
                                <span class="text-sm text-green-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                    </svg>
                                    HTTPS
                                </span>
                            <?php endif; ?>
                            <?php if ($api['cors'] === 'Yes'): ?>
                                <span class="text-sm text-purple-600 font-semibold">CORS Enabled</span>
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
                echo renderPagination($paginatedData['current_page'], $paginatedData['total_pages'], 'category.php?name=' . urlencode($categorySlug));
            }
            ?>
        <?php endif; ?>

        <!-- Other Categories -->
        <div class="mt-16">
            <h2 class="text-3xl font-bold mb-8 text-gray-800">Explore Other Categories</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <?php 
                $otherCategories = array_filter(getAllCategories(), function($cat) use ($categorySlug) {
                    return $cat['slug'] !== $categorySlug;
                });
                $otherCategories = array_slice($otherCategories, 0, 8);
                foreach ($otherCategories as $category): 
                ?>
                    <a 
                        href="category.php?name=<?php echo urlencode($category['slug']); ?>" 
                        class="category-card bg-white hover:bg-blue-50 border-2 border-gray-200 hover:border-blue-400 rounded-lg p-4 text-center transition transform hover:scale-105"
                    >
                        <div class="text-3xl mb-2"><?php echo $category['icon']; ?></div>
                        <h3 class="font-semibold text-gray-800 text-sm"><?php echo e($category['name']); ?></h3>
                        <p class="text-xs text-gray-600"><?php echo $category['count']; ?> APIs</p>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>

