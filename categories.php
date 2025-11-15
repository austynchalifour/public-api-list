<?php
// Categories listing page
require_once 'config.php';
require_once 'includes/functions.php';

$pageTitle = 'API Categories';
$pageDescription = 'Browse APIs by category - explore our organized collection of free public APIs';

require_once 'includes/header.php';

$categories = getAllCategories();
?>

<main class="py-12 min-h-screen">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl md:text-5xl font-bold mb-4 text-gray-800">Browse by Category</h1>
        <p class="text-xl text-gray-600 mb-12">
            Explore <?php echo count($categories); ?> categories of free public APIs
        </p>

        <!-- Search Categories -->
        <div class="mb-8">
            <input 
                type="text" 
                id="category-search" 
                placeholder="Search categories..." 
                class="w-full max-w-2xl px-6 py-3 rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:outline-none text-lg"
            >
        </div>

        <!-- Categories Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            <?php foreach ($categories as $category): ?>
                <a 
                    href="category.php?name=<?php echo urlencode($category['slug']); ?>" 
                    class="category-card bg-white hover:bg-blue-50 border-2 border-gray-200 hover:border-blue-400 rounded-lg p-6 text-center transition transform hover:scale-105 shadow-sm hover:shadow-md"
                    data-category="<?php echo strtolower(e($category['name'])); ?>"
                >
                    <div class="text-5xl mb-3"><?php echo $category['icon']; ?></div>
                    <h3 class="font-semibold text-gray-800 mb-1"><?php echo e($category['name']); ?></h3>
                    <p class="text-sm text-gray-600"><?php echo $category['count']; ?> API<?php echo $category['count'] != 1 ? 's' : ''; ?></p>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Popular Categories Highlight -->
        <div class="mt-16">
            <h2 class="text-3xl font-bold mb-8 text-gray-800 text-center">Popular Categories</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php 
                // Get top 6 categories by count
                $popularCategories = $categories;
                usort($popularCategories, function($a, $b) {
                    return $b['count'] - $a['count'];
                });
                $popularCategories = array_slice($popularCategories, 0, 6);
                
                foreach ($popularCategories as $category): 
                ?>
                    <a 
                        href="category.php?name=<?php echo urlencode($category['slug']); ?>" 
                        class="bg-gradient-to-br from-blue-500 to-purple-600 text-white rounded-lg p-6 hover:shadow-xl transition transform hover:scale-105"
                    >
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-4xl"><?php echo $category['icon']; ?></span>
                            <span class="bg-white bg-opacity-20 px-3 py-1 rounded-full text-sm font-semibold">
                                <?php echo $category['count']; ?> APIs
                            </span>
                        </div>
                        <h3 class="text-xl font-bold mb-2"><?php echo e($category['name']); ?></h3>
                        <p class="text-blue-100">Explore APIs in this category →</p>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="mt-16 text-center bg-gradient-to-r from-purple-600 to-blue-600 text-white rounded-lg p-12">
            <h2 class="text-3xl font-bold mb-4">Can't Find What You're Looking For?</h2>
            <p class="text-xl mb-6">Browse all APIs or use our search feature</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="browse.php" class="bg-white text-purple-600 hover:bg-gray-100 px-8 py-3 rounded-lg font-semibold transition">
                    Browse All APIs
                </a>
                <a href="index.php#search" class="bg-transparent border-2 border-white hover:bg-white hover:text-purple-600 px-8 py-3 rounded-lg font-semibold transition">
                    Search APIs
                </a>
            </div>
        </div>
    </div>
</main>

<script>
// Category search functionality
document.getElementById('category-search')?.addEventListener('input', function() {
    const query = this.value.toLowerCase();
    const cards = document.querySelectorAll('.category-card');
    
    cards.forEach(card => {
        const categoryName = card.getAttribute('data-category');
        if (categoryName.includes(query)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>

