#!/bin/bash
# Kwiktrap Placeholder Image Downloader
# This script downloads placeholder images for testing

echo "========================================"
echo "Kwiktrap Placeholder Image Downloader"
echo "========================================"
echo ""
echo "This will download placeholder images to test the landing page."
echo "Replace these with your actual product images later."
echo ""

# Change to the script's directory
cd "$(dirname "$0")"

# Download hero image
echo "Downloading hero image..."
if curl -o kwiktrap-hero.jpg "https://placehold.co/1800x1200/667eea/ffffff.jpg?text=Kwiktrap+Hero+Image"; then
    echo "[OK] Hero image downloaded"
else
    echo "[ERROR] Failed to download hero image"
fi

echo ""

# Download front diagram
echo "Downloading front diagram..."
if curl -o diagram-front.png "https://placehold.co/800x800/764ba2/ffffff.png?text=Front+View+Diagram"; then
    echo "[OK] Front diagram downloaded"
else
    echo "[ERROR] Failed to download front diagram"
fi

echo ""

# Download side diagram
echo "Downloading side diagram..."
if curl -o diagram-side.png "https://placehold.co/800x800/2563eb/ffffff.png?text=Side+View+Diagram"; then
    echo "[OK] Side diagram downloaded"
else
    echo "[ERROR] Failed to download side diagram"
fi

echo ""
echo "========================================"
echo "Download complete!"
echo "========================================"
echo ""
echo "Next steps:"
echo "1. Replace these placeholders with your actual images"
echo "2. Keep the same file names"
echo "3. Optimize images for web before uploading"
echo ""

