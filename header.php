<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<meta name="description" content="Activism Buddies - Social Campaign & Activism HTML5 Template">
<meta name="author" content="xenioushk">
<link rel="shortcut icon" href="images/logo.png" />

<!-- HTML5 shim, for IE6-8 support of HTML5 elements -->
<!--[if lt IE 9]>
<script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
<![endif]-->

<!-- The styles -->
<link rel="stylesheet" href="css/bootstrap.min.css" />
<link href="css/font-awesome.min.css" rel="stylesheet" type="text/css" >
<link href="css/animate.css" rel="stylesheet" type="text/css" >
<link href="css/owl.carousel.css" rel="stylesheet" type="text/css" >
<link href="css/venobox.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="css/styles.css" />

<!-- Tailwind CSS for mobile-first modern styling + Alpine.js for interactivity -->
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script>
tailwind.config = {
theme: {
extend: {
colors: {
veteran: {
primary: '#4ade80',
secondary: '#22c55e',
dark: '#166534'
}
}
}
}
}
</script>

<style>
    .nav-item a { color: white !important; }
    .side-widget.open { margin-right: 0; margin-inside: 0; margin-top: -10px !important; }
    .side-widget { width: 50px; z-index: 9; background-color: #fff; background-color: rgba(255, 255, 255, 0.9); position: fixed;
        right: 0; top: 38%; text-align: center; margin-right: -40px; -webkit-transition: all 0.2s ease-in-out; transition: all 0.2s ease-in-out;
        -webkit-transform: rotate(270deg); -ms-transform: rotate(90deg); transform: rotate(270deg); }
    .btn.btn-blue:hover { background-color: #ea451f; }
    .btn.btn-blue { background-color: #ea451f; color: #fff; -webkit-transition: all 0.3s ease; transition: all 0.3s ease; }
    .widget-close:hover, .widget-close { color: #ccc; position: absolute; left: 3px; top: 0; background: transparent;
        border: none; color: #fff; font-size: 20px; z-index: 1; }
    .article-event { background: #fff !important; }
    .single-post-inner { background: #fff !important; }
    
    /* FALLBACK for PC menu display */
    @media (min-width: 768px) {
        .alpine-desktop-nav { display: flex !important; }
        .alpine-mobile-only { display: none !important; }
    }
    @media (max-width: 767px) {
        .alpine-desktop-nav { display: none !important; }
        .alpine-mobile-only { display: block !important; }
    }
    
    /* Ensure black bar and white text */
    .veteranet-navbar {
        background: #000000;
        color: white;
        padding: 12px 24px;
    }
    .veteranet-navbar a {
        color: white;
        text-decoration: none;
        padding: 8px 16px;
        margin: 0 4px;
    }
    .veteranet-navbar a:hover {
        background: rgba(255,255,255,0.1);
        border-radius: 4px;
    }
    .veteranet-donate {
        background: #16a34a;
        padding: 8px 16px;
        border-radius: 4px;
        font-weight: bold;
    }
    .veteranet-donate:hover {
        background: #15803d;
    }
</style>

<!-- Mobile-First Navigation -->
<header class="w-full">
    <section x-data="{ mobileMenuOpen: false }">
        <div class="veteranet-navbar shadow w-full">
            <div class="flex items-center justify-between" style="max-width: 1200px; margin: 0 auto;">
                <!-- Logo -->
                <a href="index.php" class="flex items-center">
                    <img alt="VetEranet" src="images/logo.png" style="width:50px; max-width:15vw">
                </a>

                <!-- Mobile menu button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="alpine-mobile-only text-white focus:outline-none p-2" style="background: none; border: none; cursor: pointer;">
                    <svg class="w-7 h-7" fill="none" stroke="#ffffff" viewBox="0 0 24 24">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>

                <!-- Desktop nav -->
                <nav class="alpine-desktop-nav items-center" style="gap: 8px;">
                    <a href="get-help.php" class="veteranet-navlink">Get Help</a>
                    <a href="give-help.php" class="veteranet-navlink">Give Help</a>
                    <a href="our-vision.php" class="veteranet-navlink">Our Vision</a>
                    <a href="contact-us.php" class="veteranet-navlink">Contact Us</a>
                    <a href="donate-now.php" class="veteranet-donate">Donate Now</a>
                </nav>
            </div>

            <!-- Mobile menu -->
            <nav x-show="mobileMenuOpen" x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 class="alpine-mobile-only" style="background: rgba(0,0,0,0.95); padding: 32px 0; display: none;">
                <a href="get-help.php" class="veteranet-mobile-link">Get Help</a>
                <a href="give-help.php" class="veteranet-mobile-link">Give Help</a>
                <a href="our-vision.php" class="veteranet-mobile-link">Our Vision</a>
                <a href="contact-us.php" class="veteranet-mobile-link">Contact Us</a>
                <a href="donate-now.php" class="veteranet-donate-mobile">Donate Now</a>
            </nav>
        </div>
    </section>
</header>

<style>
    /* Mobile menu link styling */
    .veteranet-mobile-link {
        display: block;
        color: white;
        text-decoration: none;
        padding: 16px 24px;
        font-size: 18px;
    }
    .veteranet-mobile-link:hover {
        background: rgba(255,255,255,0.1);
    }
    .veteranet-donate-mobile {
        background: #16a34a;
        display: block;
        color: white;
        text-decoration: none;
        padding: 16px 32px;
        font-size: 20px;
        font-weight: bold;
    }
</style>

<!-- Side Widget -->
<div class="side-widget open">
    <div class="inner">
        <a href="give-help.php" class="btn btn-blue productCheckout"><b>GIVE  HELP</b></a>
    </div>
</div>
