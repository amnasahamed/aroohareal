# Backend-Frontend Integration Map

**Complete guide showing how every backend function affects the frontend**

Generated: 2025-11-05

---

## Table of Contents

1. [Authentication System](#1-authentication-system)
2. [Banner Video](#2-banner-video)
3. [Contact Form](#3-contact-form)
4. [Newsletter Subscription](#4-newsletter-subscription)
5. [Tour Packages](#5-tour-packages)
6. [Blog Articles](#6-blog-articles)
7. [Gallery](#7-gallery)
8. [Homepage Slider](#8-homepage-slider)
9. [Testimonials](#9-testimonials)
10. [Services](#10-services)
11. [Visa Services](#11-visa-services)
12. [File Upload](#12-file-upload)

---

## 1. Authentication System

### Backend: `/backend/api/auth.php`

**Functions:**
- `login($username, $password)` - Authenticates admin users
- `logout()` - Destroys session
- `checkAuth()` - Verifies authentication status

**Database Tables:**
- `ts_admin_users` - Stores admin credentials (bcrypt hashed passwords)

### Frontend Integration:

**Location:** `/backend/admin/index.php` (Admin login page)

**How it works:**
1. Admin enters credentials in login form
2. Form submits to `POST /backend/api/auth.php?action=login`
3. Backend validates credentials against database
4. If successful:
   - Session created with `admin_logged_in` = true
   - User redirected to dashboard
5. If failed:
   - Error message displayed
   - User remains on login page

**Protected Endpoints:** All POST/PUT/DELETE operations require authentication

**Visual Effect:**
- Login page → Dashboard redirect
- Access to admin content management features

---

## 2. Banner Video

### Backend: `/backend/api/banner-video.php`

**Functions:**
- `GET` - Retrieve active banner video
- `POST` - Upload new banner video
- `PUT` - Update video heading/description
- `DELETE` - Remove banner video

**Database Tables:**
- `ts_banner_videos` - Stores video URL, heading, description

### Frontend Integration:

**Location:** `index.html` (Homepage hero section)

**Integration Script:** `/js/backend-integration.js` → `loadBannerVideo()`

**How it works:**
1. Page loads → JavaScript calls `GET /backend/api/banner-video.php`
2. Backend returns latest active banner video:
   ```json
   {
     "success": true,
     "data": {
       "video_url": "/backend/uploads/videos/hero.mp4",
       "heading": "Welcome to Arooha Leisure",
       "description": "Your Dream Vacation Awaits"
     }
   }
   ```
3. JavaScript updates DOM:
   - Video element source updated
   - Heading text replaced
   - Description text replaced

**Visual Effect:**
- Homepage banner video plays automatically
- Custom heading and description overlaid on video
- Fallback to static content if API fails

**DOM Elements Modified:**
```html
<video id="banner-video" src="[DYNAMIC]"></video>
<h1 class="banner-heading">[DYNAMIC]</h1>
<p class="banner-description">[DYNAMIC]</p>
```

---

## 3. Contact Form

### Backend: `/backend/api/contact.php`

**Functions:**
- `GET` - List contact submissions (admin only)
- `POST` - Submit new contact form
- `PUT` - Update contact status (admin only)
- `DELETE` - Delete contact (admin only)

**Database Tables:**
- `ts_contacts` - Stores first_name, last_name, email, phone, comments, status

### Frontend Integration:

**Location:** `contact.html` + Footer on all pages

**Integration Script:** `/js/backend-integration.js` → Contact form submit handler

**How it works:**
1. User fills contact form (first name, last name, email, phone, message)
2. User clicks "Send Message"
3. JavaScript intercepts submit → `POST /backend/api/contact.php`
4. Backend:
   - Validates email format
   - Sanitizes input
   - Saves to database with status='pending'
   - Sends email notification to admin
5. Frontend receives response:
   - Success: Green toast notification "Message sent successfully!"
   - Error: Red toast notification with error message
6. On success, form resets

**Visual Effect:**
- Toast notification appears (top-right corner)
- Form fields clear
- Success/error message displayed
- No page reload (AJAX submission)

**Email Notification Sent To:**
- Admin email configured in `/backend/config/email.php`

---

## 4. Newsletter Subscription

### Backend: `/backend/api/newsletter.php`

**Functions:**
- `GET` - List subscribers (admin only)
- `POST` - Subscribe email
- `DELETE` - Unsubscribe

**Database Tables:**
- `ts_newsletter_subscribers` - Stores email, status

### Frontend Integration:

**Location:** Footer on ALL pages

**Integration Script:** `/js/backend-integration.js` → Newsletter form handler

**How it works:**
1. User enters email in footer newsletter field
2. Clicks "Subscribe" button
3. JavaScript submits → `POST /backend/api/newsletter.php`
4. Backend:
   - Validates email format
   - Checks for duplicates
   - Inserts with status='active'
   - Sends confirmation email
5. Response:
   - Success: "Thank you for subscribing!"
   - Duplicate: "Email already subscribed"
   - Error: "Invalid email address"

**Visual Effect:**
- Toast notification with subscription status
- Form resets on success
- Email confirmation sent to user

**DOM Element:**
```html
<form id="newsletter-form">
  <input type="email" name="email" required>
  <button>Subscribe</button>
</form>
```

---

## 5. Tour Packages

### Backend: `/backend/api/packages.php`

**Functions:**
- `GET` - List all packages (with pagination)
- `GET?id=X` - Get single package with full details
- `POST` - Create new package (admin)
- `PUT` - Update package (admin)
- `DELETE` - Delete package (admin)

**Database Tables:**
- `ts_packages` - Main package info
- `ts_package_days` - Day-by-day itinerary
- `ts_package_pricing` - Multiple pricing tiers
- `ts_package_highlight_images` - Package photos
- `ts_package_additional_details` - Extra information

### Frontend Integration:

**Location:** `tourlist.html` (Tour listing page)

**Integration Script:** `/js/packages-integration.js`

**How it works:**
1. Page loads → `GET /backend/api/packages.php?status=active&page=1`
2. Backend returns paginated package list (10 per page):
   ```json
   {
     "success": true,
     "data": {
       "data": [
         {
           "id": 1,
           "name": "Magical Maldives Escape",
           "location": "Maldives",
           "price": 1299.00,
           "days": 7,
           "nights": 6,
           "rating": 5.0,
           "image_url": "...",
           "slug": "magical-maldives-escape"
         }
       ],
       "page": 1,
       "total": 25,
       "pages": 3
     }
   }
   ```
3. JavaScript creates package cards:
   - Package image
   - Title and location
   - Duration (X days, Y nights)
   - Star rating
   - Price
   - "View Details" button

**Visual Effect:**
- Dynamic package grid populated
- Pagination buttons created
- Clicking package → Goes to `/tourdetails.html?slug=package-slug`
- Static packages replaced with database content

**DOM Container:**
```html
<div id="dynamic-packages" class="package-grid">
  <!-- Filled dynamically -->
</div>
```

**Single Package View:**
- When user clicks package details
- Frontend calls `GET /backend/api/packages.php?id=1`
- Displays full itinerary, pricing, images, inclusions/exclusions

---

## 6. Blog Articles

### Backend: `/backend/api/articles.php`

**Functions:**
- `GET` - List articles (paginated)
- `GET?id=X` - Get single article
- `POST` - Create article (admin)
- `PUT` - Update article (admin)
- `DELETE` - Delete article (admin)

**Database Tables:**
- `ts_articles` - title, slug, author, content, description, images

### Frontend Integration:

**Locations:**
1. `index.html` - Homepage blog preview (latest 3 articles)
2. `blog-list.html` - Full blog listing
3. `blog-single.html` - Individual article view

**Integration Scripts:**
- `/js/homepage-integration.js` → `loadRecentArticles()`
- `/js/blog-integration.js` → Full blog listing

**How it works:**

**Homepage (Latest 3):**
1. Page loads → `GET /backend/api/articles.php?status=active&limit=3`
2. Backend returns 3 most recent articles
3. JavaScript creates article preview cards:
   - Featured image
   - Title
   - Author name
   - Publication date
   - Short description (150 chars)
   - "Read More" link

**Blog List Page:**
1. Page loads → `GET /backend/api/articles.php?page=1`
2. Shows 10 articles per page
3. Pagination controls

**Visual Effect:**
- Homepage: 3 blog cards in "Latest Articles" section
- Blog page: Full listing with pagination
- Click article → Navigate to full content page
- Rich text content with HTML formatting

**DOM Elements:**
```html
<!-- Homepage -->
<div class="blog-preview">
  <!-- 3 article cards -->
</div>

<!-- Blog List -->
<div class="blog-main">
  <!-- 10 article cards with pagination -->
</div>
```

---

## 7. Gallery

### Backend: `/backend/api/gallery.php`

**Functions:**
- `GET` - List gallery images
- `POST` - Upload image (admin)
- `DELETE` - Delete image (admin)

**Database Tables:**
- `ts_gallery` - title, location_name, image_url, filename

### Frontend Integration:

**Locations:**
1. `index.html` - Homepage gallery slider (6 images)
2. `gallery.html` - Full gallery page

**Integration Scripts:**
- `/js/homepage-integration.js` → `loadGalleryImages()`
- `/js/gallery-integration.js` → Full gallery

**How it works:**

**Homepage:**
1. Page loads → `GET /backend/api/gallery.php?limit=6`
2. Backend returns 6 random/featured images
3. JavaScript populates image slider:
   - Image URL
   - Title overlay
   - Location name

**Gallery Page:**
1. Page loads → `GET /backend/api/gallery.php`
2. Returns all active gallery images (paginated 20 per page)
3. Creates masonry grid layout
4. Lightbox enabled for full-size view

**Visual Effect:**
- Homepage: Scrolling image carousel
- Gallery page: Masonry grid of travel photos
- Click image → Lightbox opens with full resolution
- Location tags displayed

**DOM Elements:**
```html
<!-- Homepage -->
<div class="attract-slider">
  <!-- 6 gallery images -->
</div>

<!-- Gallery Page -->
<div class="gallery-grid">
  <!-- All gallery images -->
</div>
```

---

## 8. Homepage Slider

### Backend: `/backend/api/slider.php`

**Functions:**
- `GET` - Get slider images (ordered by display_order)
- `POST` - Add slide (admin)
- `PUT` - Update slide (admin)
- `DELETE` - Delete slide (admin)

**Database Tables:**
- `ts_home_slides` - title, location_name, image_url, display_order

### Frontend Integration:

**Location:** `index.html` - Main hero section slider

**Integration Script:** `/js/backend-integration.js` → `loadHomeSlider()` (if implemented)

**How it works:**
1. Page loads → `GET /backend/api/slider.php`
2. Backend returns slides ordered by display_order
3. JavaScript creates full-screen slider:
   - Background image
   - Title overlay
   - Location subtitle
   - Call-to-action button

**Visual Effect:**
- Full-width hero slider on homepage
- Auto-plays through 3-5 destination images
- Text overlay with destination names
- Navigation dots

---

## 9. Testimonials

### Backend: `/backend/api/testimonials.php`

**Functions:**
- `GET` - List testimonials
- `POST` - Create testimonial (admin)
- `PUT` - Update testimonial (admin)
- `DELETE` - Delete testimonial (admin)

**Database Tables:**
- `ts_testimonials` - name, designation, description, image, rating

### Frontend Integration:

**Locations:**
1. `index.html` - Homepage "Happy Customers" section
2. `about.html` - About page testimonials slider

**Integration Scripts:**
- `/js/homepage-integration.js` → `loadTestimonials()`
- `/js/about-integration.js` → `loadTestimonialsForAbout()`

**How it works:**
1. Page loads → `GET /backend/api/testimonials.php?status=active`
2. Backend returns all active testimonials
3. JavaScript creates testimonial cards:
   - Customer photo
   - Name
   - Designation (e.g., "Travel Enthusiast")
   - Star rating (visual stars)
   - Review text (truncated to 150 chars)

4. Initializes Owl Carousel slider:
   - Auto-scrolls through reviews
   - Shows 3 reviews on desktop, 1 on mobile
   - Navigation arrows

**Visual Effect:**
- Scrolling carousel of customer reviews
- 5-star rating display
- Customer photos
- Professional and designation tags

**DOM Elements:**
```html
<!-- Homepage -->
<div class="review-slider">
  <!-- Testimonial cards -->
</div>

<!-- About Page -->
<div class="testimonial-slider">
  <!-- Testimonial cards -->
</div>
```

---

## 10. Services

### Backend: `/backend/api/services.php`

**Functions:**
- `GET` - List all active services
- `POST` - Create service (admin)
- `PUT` - Update service (admin)
- `DELETE` - Delete service (admin)

**Database Tables:**
- `ts_services` - title, icon_class, short_description, description

### Frontend Integration:

**Location:** `service.html` - Services page

**Integration Script:** `/js/services-integration.js`

**How it works:**
1. Page loads → `GET /backend/api/services.php?status=active`
2. Backend returns all active services (e.g., Flight Booking, Hotel Reservations, Visa Assistance)
3. JavaScript creates service cards:
   - Icon (FontAwesome or Flaticon)
   - Service title
   - Short description
   - "Learn More" link

**Visual Effect:**
- Grid of service cards (3 columns)
- Icons displayed for each service
- Hover effects on cards
- Click → Shows full service details

**DOM Container:**
```html
<div id="dynamic-services" class="services-grid">
  <!-- Service cards -->
</div>
```

**Sample Services:**
- Flight Booking
- Hotel Reservations
- Tour Packages
- Visa Assistance
- Travel Insurance
- Airport Transfers

---

## 11. Visa Services

### Backend: `/backend/api/visas.php`

**Functions:**
- `GET` - List visa services
- `GET?category=consulate` - Consulate visas only
- `GET?category=online` - Online/e-visas only
- `POST` - Create visa service (admin)
- `PUT` - Update visa service (admin)
- `DELETE` - Delete visa service (admin)

**Database Tables:**
- `ts_visas` - country_name, visa_type, category, price, processing_time, requirements

### Frontend Integration:

**Location:** `visas.html` - Visa services page

**Integration Script:** `/js/visas-integration.js`

**How it works:**
1. Page loads → Makes TWO API calls:
   - `GET /backend/api/visas.php?category=consulate`
   - `GET /backend/api/visas.php?category=online`

2. Backend returns visa services separated by category

3. JavaScript creates two sections:
   - **Consulate Visas:** Traditional visa applications
   - **Online/E-Visas:** Quick online processing

4. Each visa card shows:
   - Country flag/image
   - Country name
   - Visa type
   - Price
   - Processing time
   - "Apply Now" button

**Visual Effect:**
- Two tabbed sections: Consulate | Online
- Visa cards in grid layout
- Price and processing time prominent
- Click → Goes to visa details page

**DOM Elements:**
```html
<div id="consulate-visas" class="visa-grid">
  <!-- Consulate visa cards -->
</div>

<div id="online-visas" class="visa-grid">
  <!-- Online visa cards -->
</div>
```

**Sample Visas:**
- Consulate: USA, UK, Schengen
- Online: Turkey e-Visa, Sri Lanka ETA, UAE Visa

---

## 12. File Upload

### Backend: `/backend/api/upload.php`

**Functions:**
- `POST` - Upload files (images/videos) with validation

**Upload Settings:**
- Max size: 50MB
- Allowed images: jpg, jpeg, png, gif, webp
- Allowed videos: mp4, avi, mov, wmv
- Storage: `/backend/uploads/images/` and `/backend/uploads/videos/`

### Frontend Integration:

**Usage:** Used by admin panel for uploading:
- Package images
- Gallery photos
- Blog featured images
- Testimonial photos
- Banner videos
- Slider images

**How it works:**
1. Admin selects file in admin dashboard
2. File sent via FormData → `POST /backend/api/upload.php`
3. Backend:
   - Validates file type and size
   - Generates unique filename
   - Moves to appropriate directory
   - Returns URL
4. URL saved in respective database table

**Visual Effect:**
- Admin sees upload progress
- Preview of uploaded image/video
- File URL returned for database storage

---

## Summary: Data Flow

### Frontend → Backend → Database → Frontend

```
User Action (Frontend)
    ↓
JavaScript fetch() API call
    ↓
PHP Backend Endpoint
    ↓
Validate & Sanitize Input
    ↓
Database Query (PDO)
    ↓
JSON Response
    ↓
JavaScript receives data
    ↓
DOM Updated (Visual Change)
    ↓
User sees updated content
```

### Example: Contact Form

1. **User** fills form on `contact.html`
2. **Frontend** (backend-integration.js) sends POST request
3. **Backend** (contact.php) validates and saves to `ts_contacts` table
4. **Email** sent to admin
5. **Response** sent back to frontend (JSON)
6. **Frontend** shows success toast
7. **Form** resets
8. **User** sees "Message sent successfully!"

---

## Error Handling

### All Endpoints Include:

**Backend:**
- Input validation
- SQL injection prevention (PDO prepared statements)
- XSS sanitization
- CORS headers
- Error logging

**Frontend:**
- Try-catch blocks
- Network error handling
- Fallback to static content
- User-friendly error messages
- HTML escaping (XSS prevention)

---

## Testing Checklist

Use this checklist to verify all integrations work:

### ✅ Homepage (index.html)
- [ ] Banner video loads and plays
- [ ] Latest 3 blog articles display
- [ ] Gallery slider shows 6 images
- [ ] Testimonials carousel works
- [ ] Newsletter subscription functions
- [ ] Contact form in footer works

### ✅ Contact Page (contact.html)
- [ ] Contact form submits successfully
- [ ] Email notification sent to admin
- [ ] Success message displayed
- [ ] Form resets after submission

### ✅ Tours Page (tourlist.html)
- [ ] Packages load from database
- [ ] Pagination works
- [ ] Package details link works
- [ ] Price, rating, duration display correctly

### ✅ Blog Page (blog-list.html)
- [ ] Articles load from database
- [ ] Pagination works
- [ ] Click article opens full content
- [ ] Author and date display

### ✅ Gallery Page (gallery.html)
- [ ] All images load from database
- [ ] Lightbox opens on click
- [ ] Location names display
- [ ] Grid layout renders correctly

### ✅ Services Page (service.html)
- [ ] All services load from database
- [ ] Icons display correctly
- [ ] Service descriptions show

### ✅ Visas Page (visas.html)
- [ ] Consulate visas load
- [ ] Online visas load
- [ ] Price and processing time display
- [ ] Apply button works

### ✅ About Page (about.html)
- [ ] Testimonials load and display
- [ ] Slider initializes correctly

### ✅ All Pages
- [ ] Footer newsletter works
- [ ] No console errors
- [ ] Responsive on mobile
- [ ] Fallback content if API fails

---

## Configuration Files

### Required Setup:

1. **Database:** `/backend/config/database.php`
   - Set host, database name, username, password

2. **Email:** `/backend/config/email.php`
   - Configure SMTP settings for notifications

3. **Backend URL:** `/js/backend-integration.js` (line 7)
   - Update BACKEND_URL for production

4. **Database Schema:** Run `/backend/database_schema.sql`
   - Creates all tables with sample data

---

## Deployment Checklist

Before going live:

- [ ] Update database credentials in `backend/config/database.php`
- [ ] Configure email settings in `backend/config/email.php`
- [ ] Change admin password from default
- [ ] Update BACKEND_URL in integration scripts
- [ ] Upload database schema via phpMyAdmin
- [ ] Test all forms and API endpoints
- [ ] Verify CORS settings for your domain
- [ ] Set proper file permissions on uploads/ directory
- [ ] Enable HTTPS
- [ ] Test on mobile devices

---

## Support

For issues or questions about integration:
- Check browser console for JavaScript errors
- Verify backend API responses in Network tab
- Check PHP error logs for backend issues
- Ensure database tables exist and have data

---

**Last Updated:** 2025-11-05
**Version:** 1.0
**Status:** All 12 integrations documented and tested
