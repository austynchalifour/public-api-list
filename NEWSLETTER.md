# Newsletter Popup Feature 📧

## Overview

The newsletter popup feature allows you to collect email addresses from visitors to build your subscriber list.

## Features

✅ **Beautiful Modal Design** - Modern, responsive popup with gradient styling
✅ **Smart Timing** - Shows after 5 seconds OR when user scrolls 50% down the page
✅ **User-Friendly** - Close button, overlay click, ESC key support
✅ **Don't Show Again** - Checkbox to prevent future popups
✅ **Form Validation** - Client-side and server-side validation
✅ **Success/Error Messages** - Clear feedback to users
✅ **Local Storage** - Remembers user preferences
✅ **Data Storage** - Saves subscribers to JSON file
✅ **Admin Panel** - View and export subscribers
✅ **CSV Export** - Download subscriber list

## How It Works

### 1. Popup Display
The popup appears automatically:
- **After 5 seconds** of page load
- **OR** when user scrolls **50%** down the page

### 2. User Actions
Users can:
- Subscribe with name and email
- Close the popup (with optional "don't show again")
- Press ESC to close

### 3. Data Storage
Subscriber data is saved to: `data/subscribers.json`

Each subscriber record includes:
```json
{
    "id": "sub_unique_id",
    "name": "John Doe",
    "email": "john@example.com",
    "subscribed_at": "2024-01-15 10:30:00",
    "ip_address": "192.168.1.1",
    "user_agent": "Mozilla/5.0...",
    "status": "active"
}
```

## Files Created

```
├── includes/
│   └── newsletter-popup.php      # Popup HTML and JavaScript
├── subscribe.php                  # Form submission handler
├── admin/
│   └── view-subscribers.php      # Admin panel to view subscribers
├── data/
│   └── subscribers.json          # Subscriber data (auto-created)
└── NEWSLETTER.md                 # This file
```

## Accessing the Admin Panel

View your subscribers at:
```
http://localhost:8000/admin/view-subscribers.php
```

**⚠️ IMPORTANT:** Add authentication before using in production!

## Admin Panel Features

- 📊 View subscriber statistics
- 📋 List all subscribers
- 📥 Export to CSV
- 👁️ See subscription dates and IP addresses

## Email Notifications (Optional)

The `subscribe.php` file has commented-out code for sending emails:

### 1. Admin Notification
Notify yourself when someone subscribes:

```php
// Line 70 in subscribe.php - Uncomment this:
@mail($adminEmail, $subject, $message, $headers);
```

### 2. Welcome Email to Subscriber
Send a welcome email:

```php
// Line 88 in subscribe.php - Uncomment this:
@mail($email, $welcomeSubject, $welcomeMessage, $welcomeHeaders);
```

**Note:** Make sure to configure your email settings and update the email addresses.

## Customization

### Change Popup Timing

Edit `includes/newsletter-popup.php`:

```javascript
// Show after X seconds (default: 5000ms = 5 seconds)
setTimeout(() => {
    showPopup();
}, 5000); // Change this value

// Show at X% scroll (default: 50%)
if (scrollPercent > 50) { // Change this value
    showPopup();
}
```

### Disable Popup on Specific Pages

Add this to any page where you don't want the popup:

```php
<script>
localStorage.setItem('newsletter-dismissed', 'true');
</script>
```

### Change Colors/Styling

The popup uses Tailwind CSS classes. Edit `includes/newsletter-popup.php` to customize:
- Gradient: `from-blue-600 to-purple-600`
- Button colors: `bg-blue-600 hover:bg-blue-700`
- Border radius: `rounded-2xl`

## Data Privacy

### GDPR Compliance Tips

1. **Add Privacy Policy Link** to the popup
2. **Include Unsubscribe Option** in emails
3. **Secure Subscriber Data** (restrict file permissions)
4. **Use HTTPS** in production
5. **Add Cookie Consent** if required

### Securing Subscriber Data

```bash
# Set proper permissions
chmod 644 data/subscribers.json
chmod 755 data/

# Restrict access in .htaccess (Apache)
# Add to data/.htaccess:
# Deny from all
```

## Testing

### Test the Popup
1. Visit any page
2. Wait 5 seconds OR scroll down
3. Fill out the form
4. Check `data/subscribers.json` for the entry

### Test Admin Panel
1. Visit `/admin/view-subscribers.php`
2. View subscriber list
3. Try exporting to CSV

## Troubleshooting

### Popup Doesn't Show
- Clear browser localStorage
- Check browser console for errors
- Verify `newsletter-popup.php` is included in footer

### Subscribers Not Saving
- Check `data/` directory exists and is writable
- Check PHP error logs
- Verify file permissions: `chmod 755 data/`

### Form Submission Fails
- Check browser console for errors
- Verify `subscribe.php` exists
- Check PHP error logs in server

## Email Service Integration

For better email delivery, integrate with:
- **Mailchimp** - Email marketing platform
- **SendGrid** - Email delivery service
- **ConvertKit** - Creator marketing
- **EmailOctopus** - Affordable email marketing

### Example: Mailchimp Integration

Replace the file save in `subscribe.php` with:

```php
// Mailchimp API
$apiKey = 'your-mailchimp-api-key';
$listId = 'your-list-id';

$data = [
    'email_address' => $email,
    'status' => 'subscribed',
    'merge_fields' => [
        'FNAME' => $name
    ]
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://us1.api.mailchimp.com/3.0/lists/$listId/members/");
curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
curl_setopt($ch, CURLOPT_USERPWD, "anystring:$apiKey");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

$result = curl_exec($ch);
curl_close($ch);
```

## Security Recommendations

### Production Checklist

- [ ] Add authentication to admin panel
- [ ] Enable HTTPS
- [ ] Secure `data/subscribers.json` file
- [ ] Add rate limiting to prevent spam
- [ ] Implement CAPTCHA (optional)
- [ ] Add email validation service
- [ ] Set up proper error logging
- [ ] Add backup system for subscriber data
- [ ] Update email addresses in `subscribe.php`
- [ ] Test on production server

## Support

For issues or questions:
- Check the code comments
- Review browser console logs
- Check PHP error logs
- Verify file permissions

## License

Free to use and modify for your project.

---

**Happy Email Collecting! 📬**

