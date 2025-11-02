# Kwiktrap Landing Page - Image Assets

This directory contains the images used in the Kwiktrap landing page.

## Required Images

### 1. kwiktrap-hero.jpg
**Location:** `/wp-content/uploads/kwiktrap/kwiktrap-hero.jpg`
**Dimensions:** Recommended 1800x1200px (3:2 aspect ratio)
**Description:** Hero section image showing Kwiktrap installed inside a catch basin outlet
**Alt Text:** "Kwiktrap installed inside a catch basin outlet"

### 2. diagram-front.png
**Location:** `/wp-content/uploads/kwiktrap/diagram-front.png`
**Dimensions:** Recommended 800x800px (1:1 aspect ratio)
**Description:** Front view diagram of Kwiktrap covering the outlet
**Alt Text:** "Front view diagram of Kwiktrap covering the outlet"

### 3. diagram-side.png
**Location:** `/wp-content/uploads/kwiktrap/diagram-side.png`
**Dimensions:** Recommended 800x800px (1:1 aspect ratio)
**Description:** Side view diagram showing flow path and debris interception
**Alt Text:** "Side view diagram showing flow path and debris interception"

## Image Guidelines

### File Formats
- **JPEG (.jpg)** - Recommended for photos (hero image)
- **PNG (.png)** - Recommended for diagrams and illustrations with transparency
- **WebP (.webp)** - Optional modern format for better compression

### Optimization
All images should be optimized for web:
- Compress images to reduce file size
- Target file sizes: < 300KB for hero, < 150KB for diagrams
- Use tools like TinyPNG, ImageOptim, or Squoosh

### Responsive Considerations
Images are responsive and will scale automatically. Higher resolution images (2x) are recommended for retina displays, but keep file sizes reasonable.

## Temporary Placeholder Images

If you don't have the actual images yet, you can:

1. **Use placeholder services:**
   - https://placehold.co/1800x1200/667eea/ffffff?text=Kwiktrap+Hero
   - https://placehold.co/800x800/764ba2/ffffff?text=Front+Diagram
   - https://placehold.co/800x800/764ba2/ffffff?text=Side+Diagram

2. **Generate AI images** using:
   - Midjourney
   - DALL-E
   - Stable Diffusion

3. **Create diagrams** using:
   - Figma
   - Canva
   - Adobe Illustrator
   - Inkscape (free)

## Uploading Images via WordPress

1. Go to **Media > Library** in WordPress admin
2. Click **Add New**
3. Upload your images
4. For best results, rename files before uploading to match the required names
5. After upload, copy the file URL and ensure it matches the paths in the template

## Quick Setup Script

To download placeholder images quickly (requires internet):

```bash
cd wp-content/uploads/kwiktrap
curl -o kwiktrap-hero.jpg "https://placehold.co/1800x1200/667eea/ffffff.jpg?text=Kwiktrap+Hero+Image"
curl -o diagram-front.png "https://placehold.co/800x800/764ba2/ffffff.png?text=Front+View+Diagram"
curl -o diagram-side.png "https://placehold.co/800x800/2563eb/ffffff.png?text=Side+View+Diagram"
```

## Support

For questions about image requirements or the landing page template, contact your web developer or theme support.

