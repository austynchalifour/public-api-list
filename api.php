<?php
// Individual API detail page
require_once 'config.php';
require_once 'includes/functions.php';

$apiId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$api = getAPIById($apiId);

if (!$api) {
    header('Location: browse.php');
    exit;
}

$pageTitle = $api['name'] . ' API';
$pageDescription = $api['description'];
$pageKeywords = $api['name'] . ', ' . $api['category'] . ', free api, public api';

require_once 'includes/header.php';

// Get related APIs from same category
$relatedAPIs = array_slice(getAPIsByCategory(slugify($api['category'])), 0, 3);
$relatedAPIs = array_filter($relatedAPIs, function($relatedApi) use ($apiId) {
    return $relatedApi['id'] != $apiId;
});
?>

<main class="py-12 min-h-screen">
    <div class="container mx-auto px-4">
        <!-- Breadcrumb -->
        <nav class="mb-6 text-gray-600">
            <a href="index.php" class="hover:text-blue-600">Home</a>
            <span class="mx-2">/</span>
            <a href="browse.php" class="hover:text-blue-600">Browse</a>
            <span class="mx-2">/</span>
            <a href="category.php?name=<?php echo urlencode(slugify($api['category'])); ?>" class="hover:text-blue-600">
                <?php echo e($api['category']); ?>
            </a>
            <span class="mx-2">/</span>
            <span class="text-gray-800 font-semibold"><?php echo e($api['name']); ?></span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <!-- Header -->
                    <div class="mb-6">
                        <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4"><?php echo e($api['name']); ?></h1>
                        <p class="text-xl text-gray-600"><?php echo e($api['description']); ?></p>
                    </div>

                    <!-- Badges -->
                    <div class="flex flex-wrap gap-2 mb-8">
                        <span class="bg-blue-100 text-blue-800 px-4 py-2 rounded-full font-semibold">
                            <?php echo e($api['category']); ?>
                        </span>
                        <?php if ($api['auth'] === 'No'): ?>
                            <span class="bg-green-100 text-green-800 px-4 py-2 rounded-full font-semibold">
                                🔓 No Authentication Required
                            </span>
                        <?php else: ?>
                            <span class="bg-yellow-100 text-yellow-800 px-4 py-2 rounded-full font-semibold">
                                🔑 <?php echo e($api['auth']); ?> Required
                            </span>
                        <?php endif; ?>
                        <?php if ($api['https']): ?>
                            <span class="bg-green-100 text-green-800 px-4 py-2 rounded-full font-semibold">
                                🔒 HTTPS
                            </span>
                        <?php endif; ?>
                        <?php if ($api['cors'] === 'Yes'): ?>
                            <span class="bg-purple-100 text-purple-800 px-4 py-2 rounded-full font-semibold">
                                🌐 CORS Enabled
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- API Details -->
                    <div class="border-t border-gray-200 pt-6">
                        <h2 class="text-2xl font-bold text-gray-800 mb-4">API Details</h2>
                        <div class="space-y-4">
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h3 class="font-semibold text-gray-700 mb-2">API Endpoint</h3>
                                <div class="flex items-center justify-between bg-white p-3 rounded border border-gray-300">
                                    <code class="text-blue-600 break-all"><?php echo e($api['url']); ?></code>
                                    <button 
                                        class="copy-btn ml-4 bg-blue-600 hover:bg-blue-700 text-white px-4 py-1 rounded transition text-sm whitespace-nowrap" 
                                        data-copy="<?php echo e($api['url']); ?>"
                                    >
                                        Copy
                                    </button>
                                </div>
                            </div>

                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h3 class="font-semibold text-gray-700 mb-2">Official Documentation</h3>
                                <a 
                                    href="<?php echo e($api['link']); ?>" 
                                    target="_blank" 
                                    rel="noopener noreferrer" 
                                    class="text-blue-600 hover:text-blue-800 hover:underline break-all"
                                >
                                    <?php echo e($api['link']); ?> ↗
                                </a>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h3 class="font-semibold text-gray-700 mb-2">Authentication</h3>
                                    <p class="text-gray-800"><?php echo e($api['auth']); ?></p>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h3 class="font-semibold text-gray-700 mb-2">Category</h3>
                                    <a 
                                        href="category.php?name=<?php echo urlencode(slugify($api['category'])); ?>" 
                                        class="text-blue-600 hover:text-blue-800 hover:underline"
                                    >
                                        <?php echo e($api['category']); ?>
                                    </a>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h3 class="font-semibold text-gray-700 mb-2">HTTPS</h3>
                                    <p class="text-gray-800"><?php echo $api['https'] ? '✅ Yes' : '❌ No'; ?></p>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h3 class="font-semibold text-gray-700 mb-2">CORS</h3>
                                    <p class="text-gray-800"><?php echo $api['cors'] === 'Yes' ? '✅ Enabled' : '❌ Not Enabled'; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Call to Action -->
                    <div class="mt-8 text-center bg-gradient-to-r from-blue-50 to-purple-50 p-6 rounded-lg">
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Ready to Get Started?</h3>
                        <p class="text-gray-600 mb-4">Visit the official documentation to learn more</p>
                        <a 
                            href="<?php echo e($api['link']); ?>" 
                            target="_blank" 
                            rel="noopener noreferrer" 
                            class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold transition"
                        >
                            View Documentation ↗
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Quick Info Card -->
                <div class="bg-white rounded-lg shadow-lg p-6 mb-6 sticky top-20">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Quick Info</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Authentication:</span>
                            <span class="font-semibold text-gray-800"><?php echo e($api['auth']); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">HTTPS:</span>
                            <span class="font-semibold text-gray-800"><?php echo $api['https'] ? 'Yes' : 'No'; ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">CORS:</span>
                            <span class="font-semibold text-gray-800"><?php echo $api['cors']; ?></span>
                        </div>
                    </div>
                    
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <a 
                            href="category.php?name=<?php echo urlencode(slugify($api['category'])); ?>" 
                            class="block text-center bg-purple-600 hover:bg-purple-700 text-white py-2 rounded-lg transition font-semibold mb-3"
                        >
                            More in <?php echo e($api['category']); ?>
                        </a>
                        <a 
                            href="browse.php" 
                            class="block text-center bg-gray-200 hover:bg-gray-300 text-gray-800 py-2 rounded-lg transition font-semibold"
                        >
                            Browse All APIs
                        </a>
                    </div>
                </div>

                <!-- Related APIs -->
                <?php if (!empty($relatedAPIs)): ?>
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-4">Related APIs</h3>
                        <div class="space-y-4">
                            <?php foreach (array_slice($relatedAPIs, 0, 3) as $relatedApi): ?>
                                <a 
                                    href="api.php?id=<?php echo $relatedApi['id']; ?>" 
                                    class="block p-4 bg-gray-50 hover:bg-blue-50 rounded-lg transition"
                                >
                                    <h4 class="font-semibold text-gray-800 mb-1"><?php echo e($relatedApi['name']); ?></h4>
                                    <p class="text-sm text-gray-600 line-clamp-2"><?php echo e($relatedApi['description']); ?></p>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>

