    <!-- Newsletter Popup -->
    <?php require_once 'includes/newsletter-popup.php'; ?>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">🌐 Public API List</h3>
                    <p class="text-gray-400">Discover thousands of free APIs for your next project.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="index.php" class="text-gray-400 hover:text-white transition">Home</a></li>
                        <li><a href="browse.php" class="text-gray-400 hover:text-white transition">Browse APIs</a></li>
                        <li><a href="categories.php" class="text-gray-400 hover:text-white transition">Categories</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Resources</h4>
                    <ul class="space-y-2">
                        <li><a href="about.php" class="text-gray-400 hover:text-white transition">About</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Documentation</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Submit API</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Connect</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">GitHub</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Twitter</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Contact</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; <?php echo date('Y'); ?> Public API List. All rights reserved. Data sourced from community contributions.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript for interactivity -->
    <script src="js/main.js"></script>
</body>
</html>

