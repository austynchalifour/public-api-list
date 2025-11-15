<?php
// Generate XML sitemap for SEO
require_once 'config.php';
require_once 'includes/functions.php';

header('Content-Type: application/xml; charset=utf-8');

$apis = getAllAPIs();
$categories = getAllCategories();
$baseUrl = SITE_URL;

echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <!-- Homepage -->
    <url>
        <loc><?php echo $baseUrl; ?>/index.php</loc>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>
    
    <!-- Browse Page -->
    <url>
        <loc><?php echo $baseUrl; ?>/browse.php</loc>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
    </url>
    
    <!-- Categories Page -->
    <url>
        <loc><?php echo $baseUrl; ?>/categories.php</loc>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    
    <!-- About Page -->
    <url>
        <loc><?php echo $baseUrl; ?>/about.php</loc>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    
    <!-- Search Page -->
    <url>
        <loc><?php echo $baseUrl; ?>/search.php</loc>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    
    <!-- Category Pages -->
    <?php foreach ($categories as $category): ?>
    <url>
        <loc><?php echo $baseUrl; ?>/category.php?name=<?php echo urlencode($category['slug']); ?></loc>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    <?php endforeach; ?>
    
    <!-- API Detail Pages -->
    <?php foreach ($apis as $api): ?>
    <url>
        <loc><?php echo $baseUrl; ?>/api.php?id=<?php echo $api['id']; ?></loc>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    <?php endforeach; ?>
</urlset>

