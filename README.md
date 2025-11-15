# Public API List

A modern, SEO-optimized directory website for discovering free public APIs. Built with PHP, HTML, Tailwind CSS, and JavaScript.

## Features

- 🔍 **Powerful Search** - Find APIs quickly with real-time search functionality
- 📚 **Organized Categories** - Browse APIs by category with beautiful card layouts
- 📖 **Detailed API Pages** - Each API has its own dedicated page with complete information
- 📱 **Responsive Design** - Beautiful UI that works on all devices
- ⚡ **Fast & Lightweight** - No database required, uses JSON for data storage
- 🎨 **Modern UI** - Built with Tailwind CSS for a clean, professional look
- 🔗 **SEO Optimized** - Programmatic SEO with proper meta tags and structure
- 📧 **Newsletter Popup** - Collect email subscribers with a beautiful modal popup
- 📊 **Admin Panel** - View and export newsletter subscribers

## Technology Stack

- **Backend**: PHP 7.4+
- **Frontend**: HTML5, Tailwind CSS, JavaScript
- **Data Storage**: JSON file-based database
- **Server**: Apache/Nginx

## Installation

### Requirements

- PHP 7.4 or higher
- Web server (Apache, Nginx, or PHP built-in server)
- No database required!

### Setup Instructions

1. **Clone or download this project** to your web server directory

2. **Ensure proper permissions** for the data directory:
   ```bash
   chmod 755 data/
   chmod 644 data/apis.json
   ```

3. **Configure your web server**:
   
   **For Apache**: The included `.htaccess` file handles URL rewriting
   
   **For Nginx**: Add this to your server configuration:
   ```nginx
   location / {
       try_files $uri $uri/ /index.php?$args;
   }
   ```

4. **Update configuration** (optional):
   - Edit `config.php` to update site name, URL, and other settings

5. **Start using!** Access the website through your web browser

### Quick Start with PHP Built-in Server

For development/testing:

```bash
cd path/to/api-finder
php -S localhost:8000
```

Then visit: http://localhost:8000

## File Structure

```
api-finder/
├── index.php              # Homepage
├── browse.php             # Browse all APIs
├── category.php           # Category page
├── categories.php         # All categories listing
├── api.php               # Individual API detail page
├── search.php            # Search results page
├── about.php             # About page
├── config.php            # Configuration file
├── includes/
│   ├── header.php        # Header component
│   ├── footer.php        # Footer component
│   └── functions.php     # Helper functions
├── data/
│   └── apis.json         # API database (JSON)
├── js/
│   └── main.js           # JavaScript functionality
└── README.md             # This file
```

## Adding New APIs

To add new APIs to the directory:

1. Open `data/apis.json`
2. Add a new entry following this format:

```json
{
    "id": 25,
    "name": "API Name",
    "description": "Description of what the API does",
    "url": "https://api.example.com",
    "category": "Category Name",
    "auth": "No",
    "https": true,
    "cors": "Yes",
    "link": "https://api.example.com/docs"
}
```

### Field Descriptions:

- **id**: Unique identifier (integer)
- **name**: API name
- **description**: Brief description of the API
- **url**: API base URL/endpoint
- **category**: Category name (will auto-create if new)
- **auth**: Authentication type ("No", "API Key", "OAuth", etc.)
- **https**: Boolean - does it support HTTPS?
- **cors**: "Yes" or "No" - CORS support
- **link**: Link to official documentation

## Customization

### Changing Site Information

Edit `config.php`:

```php
define('SITE_NAME', 'Your Site Name');
define('SITE_URL', 'https://yoursite.com');
define('SITE_DESCRIPTION', 'Your description');
```

### Adding Categories

Categories are automatically generated from the APIs in `apis.json`. To add a custom icon for a category, edit the `getCategoryIcons()` function in `includes/functions.php`.

### Styling

The site uses Tailwind CSS via CDN. To customize:

1. Modify the Tailwind classes in the PHP files
2. Or add custom CSS in `includes/header.php` within the `<style>` tag

## SEO Features

- ✅ Unique meta titles and descriptions for each page
- ✅ Semantic HTML structure
- ✅ Clean, readable URLs
- ✅ Fast page load times
- ✅ Mobile-responsive design
- ✅ Proper heading hierarchy
- ✅ Schema markup ready

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## Contributing

Feel free to:
- Add more APIs to the database
- Improve the design
- Add new features
- Fix bugs
- Enhance SEO

## License

Free to use for personal and commercial projects.

## Credits

- API data sourced from public API directories and community contributions
- Built with ❤️ for the developer community

## Support

For issues or questions:
- Check the code comments
- Review this README
- Inspect the browser console for JavaScript errors
- Ensure PHP version compatibility

## Newsletter Feature 📧

Collect email subscribers with a beautiful popup modal!

**View subscribers:**
```
http://localhost:8000/admin/view-subscribers.php
```

**Features:**
- Auto-shows after 5 seconds or 50% scroll
- Local storage to remember user preferences
- Export subscribers to CSV
- Email validation and storage

See [NEWSLETTER.md](NEWSLETTER.md) for detailed documentation.

## Future Enhancements

Potential features to add:
- [ ] API submission form
- [ ] User ratings and reviews
- [ ] API status monitoring
- [ ] Advanced filtering options
- [ ] API comparison tool
- [ ] Export API lists
- [ ] Dark mode
- [ ] Multiple language support
- [x] Newsletter popup (✅ Added!)
- [x] Admin panel for subscribers (✅ Added!)

---

**Happy API Hunting! 🚀**

