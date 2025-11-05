# Frontend-Backend Connection Verification Checklist

## Testing Methodology
For each page, we will verify:
1. ✅ Backend admin page exists and has full CRUD
2. ✅ Backend API endpoint exists and returns data
3. ✅ Frontend JavaScript integration file exists
4. ✅ Frontend page loads data from API
5. ✅ Data added in admin appears on frontend
6. ✅ All links and interactions work correctly

---

## 1. HOMEPAGE (`index.html`)

### 1.1 Banner Video Section
- [ ] **Backend Admin:** `backend/admin/banner-video.php` - EXISTS?
- [ ] **Backend API:** `backend/api/banner-video.php` - EXISTS?
- [ ] **Frontend JS:** JavaScript integration - EXISTS?
- [ ] **Data Flow Test:** Upload video → appears on homepage
- [ ] **Status:** NOT VERIFIED

### 1.2 Services Section (Homepage Preview)
- [ ] **Backend Admin:** `backend/admin/services.php` - EXISTS?
- [ ] **Backend API:** `backend/api/services.php` - EXISTS?
- [ ] **Frontend JS:** JavaScript loads services on homepage
- [ ] **Data Flow Test:** Add service → appears on homepage
- [ ] **Status:** NOT VERIFIED

### 1.3 Packages Section (Homepage Preview)
- [ ] **Backend Admin:** `backend/admin/packages.php` - EXISTS?
- [ ] **Backend API:** `backend/api/packages.php` - EXISTS?
- [ ] **Frontend JS:** JavaScript loads packages on homepage
- [ ] **Data Flow Test:** Add package → appears on homepage
- [ ] **Status:** NOT VERIFIED

### 1.4 Testimonials Section
- [ ] **Backend Admin:** `backend/admin/testimonials.php` - EXISTS?
- [ ] **Backend API:** `backend/api/testimonials.php` - EXISTS?
- [ ] **Frontend JS:** JavaScript integration - EXISTS?
- [ ] **Data Flow Test:** Add testimonial → appears on homepage
- [ ] **Status:** NOT VERIFIED

### 1.5 Gallery Section (Homepage Preview)
- [ ] **Backend Admin:** `backend/admin/gallery.php` - EXISTS?
- [ ] **Backend API:** `backend/api/gallery.php` - EXISTS?
- [ ] **Frontend JS:** JavaScript integration - EXISTS?
- [ ] **Data Flow Test:** Upload image → appears on homepage
- [ ] **Status:** NOT VERIFIED

### 1.6 Blog Section (Homepage Preview)
- [ ] **Backend Admin:** `backend/admin/articles.php` - EXISTS?
- [ ] **Backend API:** `backend/api/articles.php` - EXISTS?
- [ ] **Frontend JS:** JavaScript loads articles on homepage
- [ ] **Data Flow Test:** Add article → appears on homepage
- [ ] **Status:** NOT VERIFIED

---

## 2. SERVICES PAGE (`service.html`)

- [ ] **Backend Admin:** `backend/admin/services.php`
  - [ ] CREATE - Add new service
  - [ ] READ - View all services
  - [ ] UPDATE - Edit service
  - [ ] DELETE - Remove service
- [ ] **Backend API:** `backend/api/services.php`
  - [ ] GET all services returns JSON
  - [ ] Services have all required fields
- [ ] **Frontend Integration:** `js/services-integration.js`
  - [ ] File exists
  - [ ] Script included in service.html
  - [ ] Container ID exists: `id="dynamic-services"`
- [ ] **Complete Data Flow Test:**
  - [ ] Login to admin
  - [ ] Create new service "Test Service"
  - [ ] Open service.html
  - [ ] Verify "Test Service" appears
  - [ ] Edit service name to "Updated Service"
  - [ ] Refresh service.html
  - [ ] Verify name updated
- [ ] **Status:** NOT VERIFIED

---

## 3. VISA SERVICES PAGE (`visas.html`)

- [ ] **Backend Admin:** `backend/admin/visas.php`
  - [ ] CREATE - Add new visa
  - [ ] READ - View all visas
  - [ ] UPDATE - Edit visa
  - [ ] DELETE - Remove visa
  - [ ] Image upload works
- [ ] **Backend API:** `backend/api/visas.php`
  - [ ] GET consulate visas returns JSON
  - [ ] GET online visas returns JSON
  - [ ] Category filtering works
- [ ] **Frontend Integration:** `js/visas-integration.js`
  - [ ] File exists
  - [ ] Script included in visas.html
  - [ ] Container IDs exist: `id="consulate-visas"` and `id="online-visas"`
- [ ] **Complete Data Flow Test:**
  - [ ] Login to admin
  - [ ] Create new consulate visa "Test Consulate Visa"
  - [ ] Create new online visa "Test Online Visa"
  - [ ] Open visas.html
  - [ ] Verify both visas appear in correct sections
  - [ ] Edit visa details
  - [ ] Refresh visas.html
  - [ ] Verify changes appear
- [ ] **Status:** NOT VERIFIED

---

## 4. TOUR PACKAGES LISTING (`tourlist.html`)

- [ ] **Backend Admin:** `backend/admin/packages.php`
  - [ ] CREATE - Add new package
  - [ ] READ - View all packages
  - [ ] UPDATE - Edit package
  - [ ] DELETE - Remove package
  - [ ] Main image upload works
  - [ ] Gallery images upload works
- [ ] **Backend API:** `backend/api/packages.php`
  - [ ] GET all packages returns JSON
  - [ ] Pagination works
  - [ ] main_image field present
  - [ ] gallery_images field present
- [ ] **Frontend Integration:** `js/packages-integration.js`
  - [ ] File exists
  - [ ] Script included in tourlist.html
  - [ ] Container ID exists: `id="dynamic-packages"`
- [ ] **Complete Data Flow Test:**
  - [ ] Login to admin
  - [ ] Create new package "Test Package"
  - [ ] Upload main image
  - [ ] Upload 2-3 gallery images
  - [ ] Open tourlist.html
  - [ ] Verify package appears with image
  - [ ] Click package card
  - [ ] Verify redirects to package-detail.php
- [ ] **Status:** NOT VERIFIED

---

## 5. PACKAGE DETAIL PAGE (`package-detail.php`)

- [ ] **Backend Admin:** Related pages
  - [ ] `backend/admin/package-itinerary.php` - EXISTS?
  - [ ] `backend/admin/package-pricing.php` - EXISTS?
  - [ ] `backend/admin/package-highlights.php` - EXISTS?
- [ ] **Backend Data:**
  - [ ] Package data loads from database
  - [ ] Itinerary/days load correctly
  - [ ] Pricing loads correctly
  - [ ] Highlights load correctly
  - [ ] Gallery images display
- [ ] **Frontend Display:**
  - [ ] Page accepts ?slug= parameter
  - [ ] All package details display
  - [ ] Images display correctly
  - [ ] Itinerary displays day by day
  - [ ] Pricing table displays
- [ ] **Complete Data Flow Test:**
  - [ ] Add itinerary days in admin
  - [ ] Add multiple pricing options
  - [ ] Add highlight images
  - [ ] Open package-detail.php?slug=test-package
  - [ ] Verify all data displays correctly
- [ ] **Status:** NOT VERIFIED

---

## 6. BLOG LISTING PAGE (`blog-full.html`)

- [ ] **Backend Admin:** `backend/admin/articles.php`
  - [ ] CREATE - Add new article
  - [ ] READ - View all articles
  - [ ] UPDATE - Edit article (RECENTLY ADDED)
  - [ ] DELETE - Remove article
  - [ ] Featured image upload works
  - [ ] Banner image upload works
- [ ] **Backend API:** `backend/api/articles.php`
  - [ ] GET all articles returns JSON
  - [ ] No PHP warnings/errors
  - [ ] Status filtering works
- [ ] **Frontend Integration:** `js/blog-integration.js`
  - [ ] File exists
  - [ ] Script included in blog-full.html
  - [ ] Container ID exists: `id="dynamic-articles"`
  - [ ] Alternating layout works
- [ ] **Complete Data Flow Test:**
  - [ ] Login to admin
  - [ ] Create new article "Test Article"
  - [ ] Upload featured image
  - [ ] Add content with HTML
  - [ ] Open blog-full.html
  - [ ] Verify article appears
  - [ ] Verify image displays
  - [ ] Click article
  - [ ] Verify redirects to blog-single.php
- [ ] **Status:** NOT VERIFIED

---

## 7. BLOG SINGLE PAGE (`blog-single.php`)

- [ ] **Backend Data:**
  - [ ] Page accepts ?slug= parameter
  - [ ] Article loads from database
  - [ ] Featured/banner image displays
  - [ ] Author info displays
  - [ ] Full content renders with HTML
- [ ] **Frontend Display:**
  - [ ] Title displays correctly
  - [ ] Date formats correctly
  - [ ] Content HTML renders properly
  - [ ] Images load correctly
  - [ ] Author section displays
- [ ] **Complete Data Flow Test:**
  - [ ] Create article with rich HTML content
  - [ ] Add banner image
  - [ ] Open blog-single.php?slug=test-article
  - [ ] Verify all content displays
  - [ ] Edit article in admin
  - [ ] Refresh page
  - [ ] Verify changes appear
- [ ] **Status:** NOT VERIFIED

---

## 8. GALLERY PAGE (`gallery.html`)

- [ ] **Backend Admin:** `backend/admin/gallery.php`
  - [ ] EXISTS?
  - [ ] CREATE - Upload images
  - [ ] READ - View all images
  - [ ] UPDATE - Edit image details
  - [ ] DELETE - Remove images
- [ ] **Backend API:** `backend/api/gallery.php`
  - [ ] EXISTS?
  - [ ] Returns gallery images
- [ ] **Frontend Integration:**
  - [ ] JavaScript integration exists?
  - [ ] Container ID exists?
- [ ] **Complete Data Flow Test:**
  - [ ] Upload images in admin
  - [ ] Open gallery.html
  - [ ] Verify images display
- [ ] **Status:** NOT VERIFIED

---

## 9. CONTACT FORM (`contact.html`)

- [ ] **Backend API:** `backend/api/contact.php`
  - [ ] EXISTS?
  - [ ] Accepts POST requests
  - [ ] Saves to database
  - [ ] Returns success response
- [ ] **Backend Admin:** View submissions
  - [ ] Admin page to view contacts?
- [ ] **Frontend Integration:**
  - [ ] Form submits to correct endpoint
  - [ ] Shows success/error messages
  - [ ] Form validation works
- [ ] **Complete Data Flow Test:**
  - [ ] Fill and submit contact form
  - [ ] Check database for entry
  - [ ] Check admin panel for entry
- [ ] **Status:** NOT VERIFIED

---

## 10. NEWSLETTER SIGNUP (Footer on all pages)

- [ ] **Backend API:** `backend/api/newsletter.php`
  - [ ] EXISTS?
  - [ ] Accepts POST requests
  - [ ] Saves email to database
  - [ ] Prevents duplicates
- [ ] **Backend Admin:** View subscribers
  - [ ] Admin page to view subscribers?
- [ ] **Frontend Integration:**
  - [ ] Form submits to correct endpoint
  - [ ] Shows success/error messages
- [ ] **Complete Data Flow Test:**
  - [ ] Submit email through newsletter form
  - [ ] Check database for entry
  - [ ] Check admin panel for entry
- [ ] **Status:** NOT VERIFIED

---

## 11. HOME SLIDER (`index.html`)

- [ ] **Backend Admin:** `backend/admin/slider.php`
  - [ ] EXISTS?
  - [ ] Upload slider images
  - [ ] Add captions/text
  - [ ] Set order
  - [ ] CRUD operations
- [ ] **Backend API:** `backend/api/slider.php`
  - [ ] EXISTS?
  - [ ] Returns slider data
- [ ] **Frontend Integration:**
  - [ ] JavaScript integration exists?
  - [ ] Slider displays correctly
- [ ] **Complete Data Flow Test:**
  - [ ] Add slider images in admin
  - [ ] Open homepage
  - [ ] Verify slider displays
- [ ] **Status:** NOT VERIFIED

---

## SUMMARY CHECKLIST

### Pages with COMPLETE integration (Need verification):
1. [ ] service.html ↔ services.php (admin) ↔ services.php (API)
2. [ ] visas.html ↔ visas.php (admin) ↔ visas.php (API)
3. [ ] tourlist.html ↔ packages.php (admin) ↔ packages.php (API)
4. [ ] package-detail.php ↔ packages.php (admin) ↔ packages.php (API)
5. [ ] blog-full.html ↔ articles.php (admin) ↔ articles.php (API)
6. [ ] blog-single.php ↔ articles.php (admin) ↔ articles.php (API)

### Pages MISSING integration:
7. [ ] index.html (homepage sections)
8. [ ] gallery.html ↔ gallery admin ↔ gallery API
9. [ ] contact.html ↔ contact admin/API
10. [ ] Newsletter ↔ newsletter admin/API
11. [ ] Home slider ↔ slider admin/API
12. [ ] Testimonials section ↔ testimonials admin/API

### Admin Pages to Verify:
- [ ] backend/admin/dashboard.php
- [ ] backend/admin/services.php - Full CRUD?
- [ ] backend/admin/visas.php - Full CRUD?
- [ ] backend/admin/packages.php - Full CRUD?
- [ ] backend/admin/articles.php - Full CRUD?
- [ ] backend/admin/gallery.php - EXISTS?
- [ ] backend/admin/testimonials.php - EXISTS?
- [ ] backend/admin/slider.php - EXISTS?
- [ ] backend/admin/banner-video.php - EXISTS?

---

## NEXT STEPS:

1. First, verify all FILES EXIST (admin pages, API endpoints, JS files)
2. Then, systematically test each page's data flow
3. Document any missing pieces
4. Create missing integrations
5. Test again until all checkboxes are ✅

---

**CURRENT STATUS:** Checklist created. Ready to begin systematic verification.
