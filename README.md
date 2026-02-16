# Veteranet Website Recovery

This is the recovered Veteranet.org website from the Wayback Machine archive.

## Archive Source
- **URL**: https://web.archive.org/web/20240422134011/https://veteranet.org/
- **Timestamp**: April 22, 2024, 13:40:11 UTC

## Completed Tasks

### 1. User Story Document Created
- Created `USER_STORY.md` with recovery requirements and acceptance criteria
- Documented 6 user stories covering acquisition, cleanup, testing, and deployment

### 2. Homepage HTML Recovered
- Downloaded and cleaned the main homepage HTML
- Removed Wayback Machine toolbar overlays
- Removed duplicate meta tags and inline styles
- Fixed relative URLs for local development

### 3. CSS Assets Downloaded
- bootstrap.min.css ✅
- font-awesome.min.css ✅
- animate.css ✅
- owl.carousel.css ✅
- venobox.css ✅
- styles.css ✅

### 4. JavaScript Assets Downloaded
- jquery.min.js ✅
- bootstrap.min.js ✅
- wow.min.js ✅
- owl.carousel.min.js ✅
- venobox.min.js ✅
- custom-scripts.js ✅

### 5. Images Downloaded
- logo.png ✅
- stats.png ✅
- fact.png ✅
- veterans1.png ✅
- veterans2.png ✅
- abccm.png ✅

## Pending Tasks

### Missing Assets
- Slider background image (failed - no longer hosted)
- Additional JS libraries: jquery.backTop.min.js, waypoints.min.js, jquery.stellar.min.js, jquery.counterup.min.js, jquery.countdown.min.js

### Next Steps
1. Find alternative sources for missing assets (CDN or replacements)
2. Test website locally with Docker or static server
3. Verify all functionality works
4. Set up production deployment

## Technology Stack
- WordPress with custom theme (original)
- Bootstrap 3.x
- jQuery + various plugins
- Owl Carousel
- Font Awesome icons
- VenoBox (lightbox)

## Organization Details
- **Name**: Veteranet Inc.
- **Type**: 501(c)(3) non-profit veterans charity
- **Contact**:
  - Christopher.Snook@Veteranet.org
  - Michael.Clermont@Veteranet.org
  - 25457 SE 42ND PL, ISSAQUAH, WA 98029
- **Partner**: ABCCM (Asheville Buncombe Community Christian Ministry)

## Running Locally

### Option 1: Simple HTTP Server
```bash
cd veteranet-website
python -m http.server 8000
# Open http://localhost:8000
```

### Option 2: Docker (Recommended)
```bash
cd docker
docker-compose -f docker-compose-simple.yml up
```

### Option 3: Nginx
```bash
docker run -p 80:80 -v $(pwd)/veteranet-website:/usr/share/nginx/html nginx
```

## Notes
The website was recovered from the Wayback Machine archive. Some features may require additional scripts or assets that were not accessible during the initial recovery.