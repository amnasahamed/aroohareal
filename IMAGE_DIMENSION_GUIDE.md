# Image Dimension Requirements Guide

## Overview
This document specifies the exact image and video dimensions required for all sections of the Arooha Leisure travel website. These dimensions are enforced during upload to ensure consistent display across the website.

---

## 1. Banner Video (Homepage Hero)

**Location:** Homepage header video background

**Requirements:**
- **Recommended:** 1920x1080px (Full HD)
- **Minimum:** 1280x720px (HD)
- **Aspect Ratio:** 16:9 (Widescreen)
- **Format:** MP4, WEBM, OGG
- **Max File Size:** 50MB
- **Duration:** 30-60 seconds recommended

**Upload Page:** `/backend/admin/banner-video.php`

**Notes:**
- Videos should be optimized for web (compressed)
- Use H.264 codec for MP4 for best compatibility
- Avoid heavy motion or rapid scene changes
- Test on both desktop and mobile before uploading

---

## 2. Home Slider Images

**Location:** Homepage carousel/slider

**Requirements:**
- **Recommended:** 1920x1080px
- **Minimum:** 1600x900px
- **Aspect Ratio:** 16:9 (Widescreen)
- **Format:** JPG, PNG, WEBP
- **Max File Size:** 2MB per image

**Upload Page:** `/backend/admin/slider.php`

**Design Tips:**
- Keep important content centered (safe zone: 1280x720px)
- Avoid text-heavy images (add text overlays via HTML instead)
- Use high-quality, landscape-oriented photos
- Compress images before upload using tools like TinyPNG

---

## 3. Gallery Images

**Location:** Public gallery page

**Requirements:**
- **Option 1 - Square:**
  - Recommended: 800x800px
  - Minimum: 600x600px
  - Aspect Ratio: 1:1

- **Option 2 - Portrait:**
  - Recommended: 866x1300px
  - Minimum: 600x900px
  - Aspect Ratio: 2:3

- **Format:** JPG, PNG, WEBP
- **Max File Size:** 1MB per image

**Upload Page:** `/backend/admin/gallery.php`

**Design Tips:**
- Square images work best for uniform gallery grid
- Portrait images add visual variety
- Images will be cropped to fit display area
- Use high-resolution photos from tours/destinations

---

## 4. Testimonial Profile Photos

**Location:** Customer testimonials section

**Requirements:**
- **Recommended:** 300x300px
- **Minimum:** 200x200px
- **Aspect Ratio:** 1:1 (Square)
- **Format:** JPG, PNG
- **Max File Size:** 500KB

**Upload Page:** `/backend/admin/testimonials.php`

**Design Tips:**
- **STRICT SQUARE REQUIREMENT** - images will be displayed in circles
- Use clear, well-lit headshot photos
- Center the face in the frame
- Avoid busy backgrounds
- Professional or casual photos work best

---

## 5. Package Highlight Images

**Location:** Package detail page sidebar

**Requirements:**
- **Recommended:** 866x1300px
- **Minimum:** 600x900px
- **Aspect Ratio:** 2:3 (Portrait orientation)
- **Format:** JPG, PNG, WEBP
- **Max File Size:** 1MB per image

**Upload Page:** `/backend/admin/package-highlights.php?package_id=X`

**Design Tips:**
- Portrait orientation works best for sidebar display
- Showcase key attractions/destinations in the package
- 2-4 images per package recommended
- Use high-quality, vertically-oriented photos

---

## Validation System

### Backend Validation

The system automatically validates:
1. **File Type:** Only allowed formats accepted
2. **File Size:** Enforces maximum size limits
3. **Image Dimensions:** Checks width and height
4. **Aspect Ratio:** Ensures proper proportions

**Validation Logic:**
- If image is **too small:** Upload rejected with error message
- If image is **too large:** Upload rejected (to prevent massive files)
- If image is **acceptable range:** Upload successful

### Error Messages

Users will see clear error messages:
```
❌ Image too small. Current: 640x480px.
   Required: minimum 1600x900px.
   Full-width banner slider image (1920x1080 recommended, minimum 1600x900)
```

---

## Image Preparation Tips

### Before Upload:

1. **Resize Images**
   - Use tools like Photoshop, GIMP, or online tools
   - Match recommended dimensions exactly when possible

2. **Compress Images**
   - Use TinyPNG, ImageOptim, or similar tools
   - Aim for web-optimized file sizes
   - Quality setting: 80-85% is usually optimal

3. **Check Orientation**
   - Ensure correct aspect ratio (portrait vs landscape)
   - Crop if needed to match requirements

4. **Test Display**
   - Upload to staging environment first
   - Check on desktop, tablet, and mobile
   - Verify image isn't pixelated or distorted

### Recommended Tools:

**Online:**
- [TinyPNG](https://tinypng.com/) - Image compression
- [Squoosh](https://squoosh.app/) - Image optimization
- [Photopea](https://www.photopea.com/) - Free online Photoshop

**Desktop:**
- Adobe Photoshop
- GIMP (free)
- Affinity Photo

---

## Quick Reference Table

| Section | Dimensions | Ratio | Format | Max Size |
|---------|-----------|-------|--------|----------|
| **Banner Video** | 1920x1080 (1280x720 min) | 16:9 | MP4/WEBM | 50MB |
| **Home Slider** | 1920x1080 (1600x900 min) | 16:9 | JPG/PNG | 2MB |
| **Gallery Square** | 800x800 (600x600 min) | 1:1 | JPG/PNG | 1MB |
| **Gallery Portrait** | 866x1300 (600x900 min) | 2:3 | JPG/PNG | 1MB |
| **Testimonials** | 300x300 (200x200 min) | 1:1 | JPG/PNG | 500KB |
| **Package Highlights** | 866x1300 (600x900 min) | 2:3 | JPG/PNG | 1MB |

---

## Common Issues & Solutions

### Issue: "Image too small" error
**Solution:** Resize your image to meet minimum dimensions before uploading

### Issue: "File size exceeds limit" error
**Solution:** Compress your image using TinyPNG or reduce quality in image editor

### Issue: "Invalid file type" error
**Solution:** Convert image to JPG, PNG, or WEBP format

### Issue: Image appears pixelated on website
**Solution:** Use higher resolution images (recommended dimensions, not minimum)

### Issue: Image looks stretched or distorted
**Solution:** Ensure your image matches the required aspect ratio

### Issue: Testimonial photo not circular
**Solution:** Upload a square image (1:1 ratio) - it will be auto-cropped to circle

---

## For Developers

### Adding New Image Sections

To add dimension requirements for a new section:

1. Edit `backend/includes/functions.php`
2. Add entry to `getImageDimensionRequirements()` array:
```php
'new_section' => [
    'width' => 1200,
    'height' => 800,
    'min_width' => 900,
    'min_height' => 600,
    'ratio' => '3:2',
    'description' => 'Description of this image type',
    'strict' => false  // Set true for exact dimension matching
]
```

3. Update upload call in admin page:
```php
$upload = uploadFile($_FILES['image'], 'image', 'new_section');
```

4. Add dimension display in admin form HTML

---

## Support

If images meeting these requirements are rejected:
1. Check the error message for specific issue
2. Verify image dimensions using image properties
3. Ensure file format is correct
4. Try compressing the image
5. Contact system administrator if issues persist

---

**Last Updated:** 2025-11-03
**Version:** 1.0

---

## Checklist for Content Managers

Before uploading any image:

- [ ] Image meets minimum dimension requirements
- [ ] Image is in correct aspect ratio
- [ ] File size is under the limit
- [ ] File format is supported (JPG, PNG, WEBP)
- [ ] Image is properly compressed for web
- [ ] Image quality is good (not blurry or pixelated)
- [ ] Image content is appropriate for the section
- [ ] Image is tested on preview before publishing

---

*This validation system ensures all images display perfectly across desktop, tablet, and mobile devices.*
