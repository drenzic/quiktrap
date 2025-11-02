# Kwiktrap Landing Page - Implementation Guide

This guide will help you set up and use the Kwiktrap landing page in your WordPress site.

## 📋 What's Been Implemented

1. **Custom Page Template** - `page-kwiktrap.php`
2. **Custom CSS Stylesheet** - `kwiktrap.css`
3. **Form Handler** - Database storage and email notifications
4. **Image Directory** - `/wp-content/uploads/kwiktrap/`
5. **Enhanced Functions** - Auto-loading of styles and form processing

## 🚀 Quick Start Guide

### Step 1: Create the Page in WordPress

1. Log in to your WordPress admin panel
2. Go to **Pages > Add New**
3. Give your page a title (e.g., "Kwiktrap" or "Storm Drain Solutions")
4. In the **Template** section (usually in the right sidebar), select **Kwiktrap Landing Page**
5. Click **Publish**

### Step 2: Upload Images

You need to upload 3 images to `/wp-content/uploads/kwiktrap/`:

1. **kwiktrap-hero.jpg** - Main hero image (1800x1200px recommended)
2. **diagram-front.png** - Front view diagram (800x800px)
3. **diagram-side.png** - Side view diagram (800x800px)

**Option A: Manual Upload**
- Use FTP/SFTP to upload files directly to the directory
- Make sure file names match exactly

**Option B: WordPress Media Library**
- Go to **Media > Library**
- Upload your images
- Move them to the correct directory using FTP

**Option C: Quick Placeholders (for testing)**
```bash
cd wp-content/uploads/kwiktrap
curl -o kwiktrap-hero.jpg "https://placehold.co/1800x1200/667eea/ffffff.jpg?text=Kwiktrap"
curl -o diagram-front.png "https://placehold.co/800x800/764ba2/ffffff.png?text=Front+View"
curl -o diagram-side.png "https://placehold.co/800x800/2563eb/ffffff.png?text=Side+View"
```

### Step 3: Test the Form

1. Visit your new Kwiktrap page
2. Scroll to the "Request a Pilot" section
3. Fill out and submit the test form
4. Check that you receive an email notification

## 📁 Files Created/Modified

```
wp-content/
├── themes/
│   └── ona/
│       ├── page-kwiktrap.php              ← New page template
│       ├── assets/
│       │   └── css/
│       │       └── kwiktrap.css           ← Custom styles
│       └── functions.php                  ← Enhanced with form handler
└── uploads/
    └── kwiktrap/
        ├── README.md                      ← Image documentation
        ├── kwiktrap-hero.jpg              ← Upload this
        ├── diagram-front.png              ← Upload this
        └── diagram-side.png               ← Upload this
```

## 🎨 Customization

### Changing Colors

Edit `wp-content/themes/ona/assets/css/kwiktrap.css` and modify the CSS variables:

```css
.kwiktrap-landing {
  --primary-color: #2563eb;      /* Main brand color */
  --primary-hover: #1d4ed8;      /* Hover state */
  --text-dark: #1f2937;          /* Headings */
  --text-light: #6b7280;         /* Body text */
  --bg-light: #f9fafb;           /* Light backgrounds */
}
```

### Changing Text Content

Edit `wp-content/themes/ona/page-kwiktrap.php` to modify:
- Headings
- Descriptions
- Button text
- Feature lists

### Modifying the Form

The form submission is handled by the function in `functions.php`:
- Form data is sanitized and validated
- Emails are sent to the admin email
- Data is stored in the `wp_kwiktrap_pilots` database table

To change the recipient email, you can modify line 341 in `functions.php`:
```php
$to = 'your-custom-email@example.com'; // Instead of get_option('admin_email')
```

## 📧 Form Submissions

### Where Form Data Goes

1. **Email Notification** - Sent to WordPress admin email
2. **Database** - Stored in table `wp_kwiktrap_pilots`

### Viewing Form Submissions

You can view submissions by querying the database:

```sql
SELECT * FROM wp_kwiktrap_pilots ORDER BY submitted_at DESC;
```

Or use a database plugin like:
- WP Data Access
- Advanced Database Cleaner
- phpMyAdmin

### Exporting Form Data

```sql
SELECT 
  name as 'Full Name',
  email as 'Email',
  city as 'City/Region',
  basins as 'Basins',
  notes as 'Notes',
  submitted_at as 'Date Submitted'
FROM wp_kwiktrap_pilots 
ORDER BY submitted_at DESC;
```

## 🔌 Optional Enhancements

### Using Contact Form 7 Instead

If you have Contact Form 7 installed:

1. Create a new contact form with fields: name, email, city, basins, notes
2. Note the form ID
3. In `page-kwiktrap.html`, replace the shortcode:
   ```html
   [contact-form-7 id="YOUR_FORM_ID"]
   ```

### Adding Google Analytics

Add tracking to form submissions by adding to `functions.php`:

```php
function ona_kwiktrap_analytics() {
  if (isset($_GET['kwiktrap_success'])) {
    ?>
    <script>
      gtag('event', 'conversion', {
        'send_to': 'YOUR_CONVERSION_ID',
        'event_category': 'Form',
        'event_label': 'Kwiktrap Pilot Request'
      });
    </script>
    <?php
  }
}
add_action('wp_footer', 'ona_kwiktrap_analytics');
```

### Adding reCAPTCHA

For spam protection, you can integrate Google reCAPTCHA:
1. Get reCAPTCHA keys from Google
2. Add the script to the template
3. Validate in the form handler

## 🎯 SEO Optimization

The template includes:
- ✅ Schema.org structured data (Product schema)
- ✅ Semantic HTML5 elements
- ✅ Responsive design
- ✅ Fast-loading CSS

### Additional SEO Steps:

1. **Set a custom page title**
   - Edit the page in WordPress
   - Use an SEO plugin (Yoast, Rank Math) to set a custom title

2. **Add meta description**
   - Use your SEO plugin to add a description like:
   - "One-piece aluminum outlet trap for catch basins. Blocks debris, keeps storm lines open."

3. **Set a featured image**
   - This helps with social media sharing
   - Use the hero image as the featured image

## 📱 Mobile Responsiveness

The design is fully responsive and optimized for:
- ✅ Desktop (1920px+)
- ✅ Laptop (1366px-1920px)
- ✅ Tablet (768px-1365px)
- ✅ Mobile (320px-767px)

Test on multiple devices or use browser dev tools.

## 🐛 Troubleshooting

### CSS Not Loading

1. Check that `kwiktrap.css` exists in `/wp-content/themes/ona/assets/css/`
2. Clear your WordPress cache (if using a caching plugin)
3. Hard refresh your browser (Ctrl+Shift+R or Cmd+Shift+R)

### Template Not Appearing

1. Make sure you're using the Ona theme (or child theme)
2. Check that `page-kwiktrap.html` exists in `/wp-content/themes/ona/templates/`
3. Try switching to a default theme and back

### Images Not Showing

1. Verify images exist in `/wp-content/uploads/kwiktrap/`
2. Check file permissions (should be 644)
3. Check file names match exactly (case-sensitive)

### Form Not Working

1. Check that you're logged in to test as admin
2. Verify email settings in WordPress (Settings > General)
3. Test with an SMTP plugin if emails aren't sending
4. Check PHP error logs for validation issues

### Database Table Not Created

The table is created automatically on first form submission. If it fails:

1. Check database permissions
2. Manually create the table using phpMyAdmin:

```sql
CREATE TABLE `wp_kwiktrap_pilots` (
  `id` mediumint(9) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `basins` int NOT NULL,
  `notes` text,
  `submitted_at` datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

## 🔄 Updates & Maintenance

### Theme Updates

When updating the Ona theme:
- ⚠️ Custom files in `templates/` and `assets/css/` may be overwritten
- ✅ The `functions.php` modifications should persist
- 💡 Consider creating a child theme for permanent customizations

### Creating a Child Theme (Recommended)

1. Create folder: `/wp-content/themes/ona-child/`
2. Create `style.css`:
   ```css
   /*
   Theme Name: Ona Child
   Template: ona
   */
   ```
3. Create `functions.php`:
   ```php
   <?php
   // Enqueue parent theme styles
   add_action('wp_enqueue_scripts', 'ona_child_enqueue_styles');
   function ona_child_enqueue_styles() {
     wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
   }
   ```
4. Move custom files to child theme
5. Activate child theme

## 📚 Additional Resources

- [WordPress Template Hierarchy](https://developer.wordpress.org/themes/basics/template-hierarchy/)
- [WordPress Child Themes](https://developer.wordpress.org/themes/advanced-topics/child-themes/)
- [Contact Form 7 Documentation](https://contactform7.com/docs/)
- [CSS Custom Properties](https://developer.mozilla.org/en-US/docs/Web/CSS/--*)

## 📞 Support

If you need help with customization or encounter issues:
1. Check the troubleshooting section above
2. Review WordPress and theme documentation
3. Contact your web developer or theme support

---

**Version:** 1.0  
**Last Updated:** November 2025  
**Compatible With:** WordPress 6.0+, Ona Theme 1.23.2+

