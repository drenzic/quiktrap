# Kwiktrap WordPress Application - Quick Reference

## Project Overview
- **Type:** WordPress Full Site Editing Theme with Custom Landing Page
- **Purpose:** Product landing page for Kwiktrap (municipal stormwater management)
- **Status:** Production-ready with 85% WordPress standards compliance
- **Active Theme:** Ona v1.23.2
- **Custom Feature:** Kwiktrap pilot request form with email notifications

## Critical File Locations

| File | Purpose | Path |
|------|---------|------|
| Kwiktrap Page Template | Main landing page | `/wp-content/themes/ona/page-kwiktrap.php` |
| Kwiktrap Styles | Landing page CSS | `/wp-content/themes/ona/assets/css/kwiktrap.css` |
| Theme Config | Color/font/layout settings | `/wp-content/themes/ona/theme.json` |
| Theme Functions | Hooks & form handlers | `/wp-content/themes/ona/functions.php` |
| Database Config | Connection & security | `/wp-config.php` |
| Form Handler | Lines 340-434 in functions.php | Process pilot requests |

## Quick Tech Stack

**Backend:**
- WordPress 6.7+
- PHP 5.6+ (likely 7.4+)
- MySQL/MariaDB
- Full Site Editing (Block theme)

**Frontend:**
- HTML5
- CSS3 with variables
- SCSS/SASS
- Vanilla JavaScript
- Schema.org JSON-LD

**Assets:**
- 4 custom web fonts (WOFF)
- 500+ PNG/JPG/SVG images
- Responsive design with clamp()
- Mobile-first approach

## Key Features

### Kwiktrap Landing Page
1. **Hero Section** - Product pitch with CTAs
2. **Value Proposition** - 4 key benefits grid
3. **How It Works** - 3-step process with diagrams
4. **Proof Section** - Municipal retrofit benefits
5. **Pilot Form** - Lead capture form
   - Fields: name, email, city, basins, notes
   - Sends email notification
   - Stores in `wp_kwiktrap_pilots` table
   - Success/error feedback

### Secondary Features
- WordPress CMS (posts, pages, media)
- Contact Form 7 integration
- Mailchimp newsletter
- Multi-language support (i18n)
- Accessibility compliant (ARIA, semantic HTML)
- SEO optimized

## Database

**Custom Table:** `wp_kwiktrap_pilots`
```sql
CREATE TABLE wp_kwiktrap_pilots (
  id mediumint(9) AUTO_INCREMENT,
  name varchar(255) NOT NULL,
  email varchar(255) NOT NULL,
  city varchar(255) NOT NULL,
  basins int NOT NULL,
  notes text,
  submitted_at datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
)
```

## Form Flow

```
User Submission
    ↓
Nonce Verification (Security)
    ↓
Input Sanitization & Validation
    ↓
Email to Admin (wp_mail)
    ↓
Database Insert (wp_kwiktrap_pilots)
    ↓
Redirect with Success/Error Message
```

## Important Paths

```
/wp-content/themes/ona/
  ├── page-kwiktrap.php           ← LANDING PAGE
  ├── functions.php               ← FORM HANDLER (lines 340-434)
  ├── assets/
  │   ├── css/
  │   │   └── kwiktrap.css        ← LANDING PAGE STYLES
  │   ├── fonts/                  ← Web fonts
  │   └── img/                    ← Theme images
  ├── templates/                  ← Block templates
  └── parts/                      ← Header/footer variants

/wp-content/uploads/kwiktrap/
  ├── kwiktrap-hero.jpg           ← Product hero image
  ├── diagram-front.png           ← Front view diagram
  └── diagram-side.png            ← Side view diagram
```

## Plugins

| Plugin | Purpose | Status |
|--------|---------|--------|
| Akismet | Spam protection | Active |
| Secure Custom Fields (ACF) | Advanced custom fields | Active |
| Hello Dolly | Sample plugin | Default |
| Contact Form 7 | Form plugin (optional) | Available |
| Mailchimp for WP | Newsletter | Optional |

## Theme Design System

**Colors:**
- Primary: #000000 (black)
- Secondary: #F9F3F0 (light pink)
- Accents: #2563eb (blue), #10b981 (green), #ef4444 (red)

**Typography:**
- Headings: Gilda Display (serif)
- Body: Nunito Sans (sans-serif)
- Alt: Bestermind (sans-serif)

**Spacing:**
- Small: 1.25rem / 5vw
- Medium: 4rem
- Large: 6-8rem

**Sizes:**
- Content: 720px
- Wide: 1170px

## Recent Updates

✅ XSS vulnerability fixed in form messages (Nov 2025)
✅ WordPress standards compliance (85% → 95% with config)
✅ Security hardening implemented
✅ Comprehensive documentation created
✅ Form validation and sanitization enhanced

## Deployment

**URL:** https://quicktrapca.wpcomstaging.com (staging)
**Host:** WP.com Staging
**SSL:** Enforced on admin
**Debug Mode:** Disabled

## Current Branch

**Branch:** `feature/remake-with-react-tailwind-shadcn-x27-claude`
**Status:** Feature development
**Intent:** Potential React + Tailwind + shadcn modernization planned

## Common Tasks

### Deploy Changes
1. Make edits to files
2. Test in staging
3. Commit with clear message
4. Push to main when ready

### Update Kwiktrap Page Content
**Edit:** `/wp-content/themes/ona/page-kwiktrap.php`
- Lines 18-28: Hero section
- Lines 30-49: Value proposition
- Lines 51-62: How it works
- Lines 64-75: Proof section
- Lines 77-106: Pilot form

### Update Kwiktrap Styles
**Edit:** `/wp-content/themes/ona/assets/css/kwiktrap.css`
- Lines 1-34: CSS variables & base styles
- Lines 72-109: Hero section styling
- Lines 111-150: Button styles
- Lines 200+: Form styles

### Add Form Messages
**Edit:** `/wp-content/themes/ona/functions.php` (lines 422-433)
Function: `ona_kwiktrap_form_messages()`

### Modify Theme Colors/Fonts
**Edit:** `/wp-content/themes/ona/theme.json`
- Settings.color.palette for colors
- Settings.typography for fonts
- Settings.spacing for spacing

## Security Notes

✅ Secure
- Nonce verification on forms
- Input sanitization (sanitize_text_field, absint)
- Output escaping (esc_url, esc_html)
- CSRF protection
- SSL enforcement
- File edit disabled
- XSS fixes implemented

⚠️ Needs Attention
- Regenerate authentication keys (wp-config.php lines 51-58)
- Verify database credentials
- Consider implementing CAPTCHA for form
- Regular security audits

## Resources

- Theme: https://ona.deothemes.com/
- Documentation: CODEBASE_STRUCTURE_ANALYSIS.md
- Implementation: KWIKTRAP_IMPLEMENTATION_GUIDE.md
- Security: SECURITY_CONFIGURATION_GUIDE.md
- Compliance: WORDPRESS_STANDARDS_COMPLIANCE_REPORT.md

---

**Generated:** November 3, 2025
**Status:** Production Ready
