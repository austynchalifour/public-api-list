<?php
// Newsletter subscription handler
header('Content-Type: application/json');

// Enable error reporting for debugging (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Response function
function sendResponse($success, $message, $data = null) {
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

// Check if POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Invalid request method');
}

// Get and validate input
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';

// Validation
if (empty($name)) {
    sendResponse(false, 'Please enter your name');
}

if (empty($email)) {
    sendResponse(false, 'Please enter your email address');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendResponse(false, 'Please enter a valid email address');
}

// Sanitize inputs
$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$email = filter_var($email, FILTER_SANITIZE_EMAIL);

// Prepare subscriber data
$subscriber = [
    'id' => uniqid('sub_', true),
    'name' => $name,
    'email' => $email,
    'subscribed_at' => date('Y-m-d H:i:s'),
    'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'Unknown',
    'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
    'status' => 'active'
];

// Data directory
$dataDir = __DIR__ . '/data';
$subscribersFile = $dataDir . '/subscribers.json';

// Create data directory if it doesn't exist
if (!file_exists($dataDir)) {
    mkdir($dataDir, 0755, true);
}

// Load existing subscribers
$subscribers = [];
if (file_exists($subscribersFile)) {
    $jsonData = file_get_contents($subscribersFile);
    $subscribers = json_decode($jsonData, true) ?? [];
}

// Check if email already exists
foreach ($subscribers as $existingSub) {
    if (strtolower($existingSub['email']) === strtolower($email)) {
        sendResponse(false, 'This email is already subscribed!');
    }
}

// Add new subscriber
$subscribers[] = $subscriber;

// Save to file
$result = file_put_contents($subscribersFile, json_encode($subscribers, JSON_PRETTY_PRINT));

if ($result === false) {
    sendResponse(false, 'Unable to save subscription. Please try again.');
}

// Optional: Send email notification to admin
$adminEmail = 'your-email@example.com'; // Change this to your email
$subject = 'New Newsletter Subscription - Public API List';
$message = "New newsletter subscription:\n\n";
$message .= "Name: {$name}\n";
$message .= "Email: {$email}\n";
$message .= "Date: " . date('Y-m-d H:i:s') . "\n";
$message .= "IP: {$subscriber['ip_address']}\n";

$headers = "From: noreply@publicapilist.com\r\n";
$headers .= "Reply-To: noreply@publicapilist.com\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

// Uncomment to send email notification
// @mail($adminEmail, $subject, $message, $headers);

// Optional: Send welcome email to subscriber
$welcomeSubject = 'Welcome to Public API List Newsletter!';
$welcomeMessage = "Hi {$name},\n\n";
$welcomeMessage .= "Thank you for subscribing to Public API List!\n\n";
$welcomeMessage .= "You'll now receive weekly updates on:\n";
$welcomeMessage .= "- New APIs added to our directory\n";
$welcomeMessage .= "- Trending developer tools\n";
$welcomeMessage .= "- API tips and best practices\n\n";
$welcomeMessage .= "Stay tuned for our next newsletter!\n\n";
$welcomeMessage .= "Best regards,\n";
$welcomeMessage .= "The Public API List Team\n\n";
$welcomeMessage .= "---\n";
$welcomeMessage .= "To unsubscribe, please contact us.\n";

$welcomeHeaders = "From: Public API List <noreply@publicapilist.com>\r\n";
$welcomeHeaders .= "Reply-To: hello@publicapilist.com\r\n";
$welcomeHeaders .= "X-Mailer: PHP/" . phpversion();

// Uncomment to send welcome email
// @mail($email, $welcomeSubject, $welcomeMessage, $welcomeHeaders);

sendResponse(true, 'Successfully subscribed! Check your email for confirmation.', [
    'subscriber_id' => $subscriber['id']
]);
?>

