<?php
// Helper functions for Public API List

/**
 * Load all APIs from JSON file
 */
function getAllAPIs() {
    if (!file_exists(API_DATA_FILE)) {
        return [];
    }
    $data = file_get_contents(API_DATA_FILE);
    $apis = json_decode($data, true);
    return $apis ?? [];
}

/**
 * Get API by ID
 */
function getAPIById($id) {
    $apis = getAllAPIs();
    foreach ($apis as $api) {
        if ($api['id'] == $id) {
            return $api;
        }
    }
    return null;
}

/**
 * Get APIs by category
 */
function getAPIsByCategory($categorySlug) {
    $apis = getAllAPIs();
    return array_filter($apis, function($api) use ($categorySlug) {
        return slugify($api['category']) === $categorySlug;
    });
}

/**
 * Search APIs
 */
function searchAPIs($query) {
    $apis = getAllAPIs();
    $query = strtolower($query);
    
    return array_filter($apis, function($api) use ($query) {
        return stripos($api['name'], $query) !== false 
            || stripos($api['description'], $query) !== false 
            || stripos($api['category'], $query) !== false;
    });
}

/**
 * Get all unique categories with counts
 */
function getAllCategories() {
    $apis = getAllAPIs();
    $categories = [];
    $categoryIcons = getCategoryIcons();
    
    foreach ($apis as $api) {
        $cat = $api['category'];
        if (!isset($categories[$cat])) {
            $categories[$cat] = [
                'name' => $cat,
                'slug' => slugify($cat),
                'count' => 0,
                'icon' => $categoryIcons[$cat] ?? '📦'
            ];
        }
        $categories[$cat]['count']++;
    }
    
    // Sort by name
    usort($categories, function($a, $b) {
        return strcmp($a['name'], $b['name']);
    });
    
    return $categories;
}

/**
 * Get category icons mapping
 */
function getCategoryIcons() {
    return [
        'Animals' => '🐾',
        'Anime' => '🎌',
        'Anti-Malware' => '🛡️',
        'Art & Design' => '🎨',
        'Books' => '📚',
        'Business' => '💼',
        'Calendar' => '📅',
        'Cloud Storage & File Sharing' => '☁️',
        'Cryptocurrency' => '💰',
        'Currency Exchange' => '💱',
        'Data Validation' => '✅',
        'Development' => '💻',
        'Dictionaries' => '📖',
        'Documents & Productivity' => '📄',
        'Email' => '📧',
        'Entertainment' => '🎬',
        'Environment' => '🌍',
        'Events' => '🎉',
        'Finance' => '💳',
        'Food & Drink' => '🍔',
        'Games & Comics' => '🎮',
        'Geocoding' => '🗺️',
        'Government' => '🏛️',
        'Health' => '🏥',
        'Jobs' => '💼',
        'Machine Learning' => '🤖',
        'Music' => '🎵',
        'News' => '📰',
        'Open Data' => '📊',
        'Open Source Projects' => '🔓',
        'Patent' => '📜',
        'Personality' => '🎭',
        'Phone' => '📱',
        'Photography' => '📷',
        'Programming' => '⌨️',
        'Science & Math' => '🔬',
        'Security' => '🔒',
        'Shopping' => '🛒',
        'Social' => '👥',
        'Sports & Fitness' => '⚽',
        'Test Data' => '🧪',
        'Text Analysis' => '📝',
        'Tracking' => '📍',
        'Transportation' => '🚗',
        'URL Shorteners' => '🔗',
        'Vehicle' => '🚙',
        'Video' => '📹',
        'Weather' => '🌤️'
    ];
}

/**
 * Create URL-friendly slug
 */
function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return $text;
}

/**
 * Paginate array
 */
function paginate($items, $page = 1, $perPage = ITEMS_PER_PAGE) {
    $total = count($items);
    $totalPages = ceil($total / $perPage);
    $page = max(1, min($page, $totalPages));
    $offset = ($page - 1) * $perPage;
    
    return [
        'items' => array_slice($items, $offset, $perPage),
        'current_page' => $page,
        'total_pages' => $totalPages,
        'total_items' => $total,
        'per_page' => $perPage
    ];
}

/**
 * Generate pagination HTML
 */
function renderPagination($currentPage, $totalPages, $baseUrl) {
    if ($totalPages <= 1) return '';
    
    $html = '<div class="flex justify-center items-center space-x-2 mt-12">';
    
    // Previous button
    if ($currentPage > 1) {
        $html .= '<a href="' . $baseUrl . '&page=' . ($currentPage - 1) . '" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Previous</a>';
    }
    
    // Page numbers
    for ($i = max(1, $currentPage - 2); $i <= min($totalPages, $currentPage + 2); $i++) {
        $active = $i === $currentPage ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300';
        $html .= '<a href="' . $baseUrl . '&page=' . $i . '" class="px-4 py-2 rounded transition ' . $active . '">' . $i . '</a>';
    }
    
    // Next button
    if ($currentPage < $totalPages) {
        $html .= '<a href="' . $baseUrl . '&page=' . ($currentPage + 1) . '" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Next</a>';
    }
    
    $html .= '</div>';
    return $html;
}

/**
 * Escape HTML output
 */
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
?>

