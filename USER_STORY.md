# Website Recovery User Story

## Epic: Veteranet.org Website Recovery

### Overview
Recover and restore the Veteranet.org website from the Wayback Machine archive for local development and eventual re-deployment.

## User Stories

### US-1: Archive Website Content Acquisition
**As a** developer  
**I want to** download and archive the Veteranet.org website content from web.archive.org  
**So that** I have a local copy for development and recovery purposes

**Acceptance Criteria:**
- [ ] Download main homepage HTML from web.archive.org (2024-04-22 snapshot)
- [ ] Identify and extract all referenced assets (CSS, JS, images)
- [ ] Create organized folder structure for archived content
- [ ] Verify all core content and resources are captured
- [ ] Document archive source URL and timestamp

### US-2: Clean and Modernize Archived HTML
**As a** developer  
**I want to** clean the archived HTML by removing Wayback Machine overlays  
**So that** the site can be properly rendered without external dependencies

**Acceptance Criteria:**
- [ ] Remove Wayback Machine JavaScript includes and toolbar HTML
- [ ] Remove Wayback Machine CSS references
- [ ] Clean up duplicate meta tags and inline styles
- [ ] Fix relative URLs to work with local development
- [ ] Validate HTML structure remains intact

### US-3: Asset Recovery and Storage
**As a** developer  
**I want to** download and organize all website assets (CSS, JS, images)  
**So that** the recovered website is fully functional locally

**Acceptance Criteria:**
- [ ] Download all CSS files (bootstrap.min.css, font-awesome.min.css, etc.)
- [ ] Download all JavaScript files
- [ ] Download all images (logo, slider backgrounds, content images)
- [ ] Organize assets into proper directory structure (css/, js/, images/)
- [ ] Verify asset paths in HTML match local file structure

### US-4: Local Development Environment Setup
**As a** developer  
**I want to** set up a local development environment  
**So that** I can test and develop the recovered website

**Acceptance Criteria:**
- [ ] Set up Docker container configuration for local serving
- [ ] Configure web server (nginx/apache) for static site serving
- [ ] Enable hot reloading for development
- [ ] Document local development setup instructions
- [ ] Verify website loads correctly at localhost

### US-5: Content Verification and Testing
**As a** developer  
**I want to** verify the recovered website content matches the original  
**So that** no data is lost or corrupted during recovery

**Acceptance Criteria:**
- [ ] Compare text content with original archive
- [ ] Verify all images are loading and displaying correctly
- [ ] Test all navigation links work
- [ ] Verify contact forms and interactive elements are preserved
- [ ] Test responsive design on different screen sizes

### US-6: Deployment Preparation
**As a** developer  
**I want to** prepare the recovered website for deployment  
**So that** it can be hosted and accessible to users again

**Acceptance Criteria:**
- [ ] Optimize assets for production (minify CSS/JS, compress images)
- [ ] Configure CDN for static assets
- [ ] Set up CI/CD pipeline for deployment
- [ ] Configure domain and SSL (using existing domain or new)
- [ ] Create deployment documentation

## Technical Details

### Archive Source
- **URL**: https://web.archive.org/web/20240422134011/https://veteranet.org/
- **Timestamp**: 2024-04-22 13:40:11 UTC
- **Snapshots Available**: 43 captures (Sep 2011 - July 2025)

### Technology Stack
- Original Site: WordPress with custom theme
- Frontend Framework: Bootstrap 3.x
- JavaScript Libraries: jQuery, Owl Carousel, Wow.js, VenoBox
- Font Icons: Font Awesome

### Directory Structure
```
veteranet-website/
├── index.html
├── css/
│   ├── bootstrap.min.css
│   ├── font-awesome.min.css
│   ├── animate.css
│   ├── owl.carousel.css
│   ├── venobox.css
│   └── styles.css
├── js/
│   ├── jquery.min.js
│   ├── bootstrap.min.js
│   ├── wow.min.js
│   ├── jquery.backTop.min.js
│   ├── waypoints.min.js
│   ├── waypoints-sticky.min.js
│   ├── owl.carousel.min.js
│   ├── jquery.stellar.min.js
│   ├── jquery.counterup.min.js
│   ├── venobox.min.js
│   ├── jquery.countdown.min.js
│   └── custom-scripts.js
├── images/
│   ├── logo.png
│   ├── slider1.jpg
│   ├── stats.png
│   ├── fact.png
│   ├── veterans1.png
│   ├── veterans2.png
│   └── abccm.png
└── README.md
```

## Dependencies
- Docker Desktop
- Modern web browser for testing
- Git for version control

## Notes
- Website content was archived using Wayback Machine
- Original site was a WordPress installation
- Partner organization: ABCCM (Asheville Buncombe Community Christian Ministry)
- Contact emails preserved from original site
- Organization is a 501(c)(3) charity focused on veteran homelessness

## Next Steps
1. Complete asset recovery (US-3)
2. Set up local development environment (US-4)
3. Verify all content and functionality (US-5)
4. Prepare for production deployment (US-6)