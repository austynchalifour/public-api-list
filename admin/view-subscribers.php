<?php
// Simple admin page to view subscribers
// WARNING: Add proper authentication before using in production!

require_once '../config.php';

$pageTitle = 'Newsletter Subscribers';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow-lg p-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">📧 Newsletter Subscribers</h1>
                <a href="../index.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
                    ← Back to Site
                </a>
            </div>

            <?php
            $subscribersFile = '../data/subscribers.json';
            
            if (!file_exists($subscribersFile)) {
                echo '<div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-yellow-800">';
                echo '<p>No subscribers yet. The file will be created when the first subscription is made.</p>';
                echo '</div>';
            } else {
                $jsonData = file_get_contents($subscribersFile);
                $subscribers = json_decode($jsonData, true) ?? [];
                
                if (empty($subscribers)) {
                    echo '<div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-blue-800">';
                    echo '<p>No subscribers yet. Start collecting emails!</p>';
                    echo '</div>';
                } else {
                    // Statistics
                    $totalSubscribers = count($subscribers);
                    $activeSubscribers = count(array_filter($subscribers, function($sub) {
                        return $sub['status'] === 'active';
                    }));
                    
                    echo '<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">';
                    echo '<div class="bg-blue-50 rounded-lg p-4">';
                    echo '<div class="text-3xl font-bold text-blue-600">' . $totalSubscribers . '</div>';
                    echo '<div class="text-gray-600">Total Subscribers</div>';
                    echo '</div>';
                    echo '<div class="bg-green-50 rounded-lg p-4">';
                    echo '<div class="text-3xl font-bold text-green-600">' . $activeSubscribers . '</div>';
                    echo '<div class="text-gray-600">Active</div>';
                    echo '</div>';
                    echo '<div class="bg-purple-50 rounded-lg p-4">';
                    echo '<div class="text-3xl font-bold text-purple-600">' . ($totalSubscribers - $activeSubscribers) . '</div>';
                    echo '<div class="text-gray-600">Inactive</div>';
                    echo '</div>';
                    echo '</div>';
                    
                    // Export button
                    echo '<div class="mb-4">';
                    echo '<button onclick="exportToCSV()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition">';
                    echo '📥 Export to CSV';
                    echo '</button>';
                    echo '</div>';
                    
                    // Subscribers table
                    echo '<div class="overflow-x-auto">';
                    echo '<table class="min-w-full divide-y divide-gray-200">';
                    echo '<thead class="bg-gray-50">';
                    echo '<tr>';
                    echo '<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>';
                    echo '<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>';
                    echo '<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subscribed</th>';
                    echo '<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>';
                    echo '<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</th>';
                    echo '</tr>';
                    echo '</thead>';
                    echo '<tbody class="bg-white divide-y divide-gray-200">';
                    
                    // Reverse to show newest first
                    $subscribers = array_reverse($subscribers);
                    
                    foreach ($subscribers as $subscriber) {
                        $statusColor = $subscriber['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800';
                        
                        echo '<tr>';
                        echo '<td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">' . htmlspecialchars($subscriber['name']) . '</td>';
                        echo '<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">' . htmlspecialchars($subscriber['email']) . '</td>';
                        echo '<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">' . htmlspecialchars($subscriber['subscribed_at']) . '</td>';
                        echo '<td class="px-6 py-4 whitespace-nowrap">';
                        echo '<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ' . $statusColor . '">';
                        echo ucfirst($subscriber['status']);
                        echo '</span>';
                        echo '</td>';
                        echo '<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">' . htmlspecialchars($subscriber['ip_address']) . '</td>';
                        echo '</tr>';
                    }
                    
                    echo '</tbody>';
                    echo '</table>';
                    echo '</div>';
                }
            }
            ?>
        </div>
    </div>

    <script>
        function exportToCSV() {
            <?php if (isset($subscribers) && !empty($subscribers)): ?>
            const subscribers = <?php echo json_encode($subscribers); ?>;
            
            let csv = 'Name,Email,Subscribed At,Status,IP Address\n';
            subscribers.forEach(sub => {
                csv += `"${sub.name}","${sub.email}","${sub.subscribed_at}","${sub.status}","${sub.ip_address}"\n`;
            });
            
            const blob = new Blob([csv], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'newsletter-subscribers-' + new Date().toISOString().split('T')[0] + '.csv';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
            <?php else: ?>
            alert('No subscribers to export');
            <?php endif; ?>
        }
    </script>
</body>
</html>

