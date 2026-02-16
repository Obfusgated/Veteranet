<!DOCTYPE html>
<meta charset="UTF-8">
<meta viewport meta tags...>

<!-- Original stylesheets -->
<link rel="stylesheet" href="css/bootstrap.min.css" />
<link href="css/font-awesome.min.css" rel="stylesheet" type="text/css" >
<link href="css/animate.css" rel="stylesheet" type="text/css" >
<link href="css/owl.carousel.css" rel="stylesheet" type="text/css" >
<link href="css/venobox.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="css/styles.css" />

<!-- Tailwind & Alpine -->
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
.nav-item a { color: white !important; padding: 8px 16px; display: block; }
.nav-item a:hover { background: rgba(255,255,255,0.1); }
.side-widget.open { margin-right: 0; margin-inside: 0; margin-top: -10px !important; }
.side-widget { width: 50px; z-index: 9; background-color: #fff; background-color: rgba(255, 255, 255, 0.9); position: fixed;
    right: 0; top: 38%; text-align: center; margin-right: -40px; -webkit-transition: all 0.2s ease-in-out; transition: all 0.2s ease-in-out;
    -webkit-transform: rotate(270deg); -ms-transform: rotate(90deg); transform: rotate(270deg); }
.btn.btn-blue:hover { background-color: #ea451f; }
.btn.btn-blue { background-color: #ea451f; color: #fff; -webkit-transition: all 0.3s ease; transition: all 0.3s ease; }
.widget-close:hover, .widget-close { color: #ccc; position: absolute; left: 3px; top: 0; background: transparent;
    border: none; color: #fff; font-size: 20px; z-index: 1; }
</style>

<!-- Mobile-First Navigation -->
<section x-data="{ mobileMenuOpen: false }">
    <div class="bg-black shadow-xl w-full">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="flex items-center justify-between py-3 md:py-4">
                <!-- Logo -->
                <a href="index.php" class="flex items-center">
                    <img alt="VetEranet" src="images/logo.png" style="width:50px; max-width:15vw">
                </a>

                <!-- Mobile menu button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-white focus:outline-none p-2">
                    <svg class="w-7 h-7 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>

                <!-- Desktop nav -->
                <nav class="hidden md:flex items-center space-x-1 lg:space-x-2">
                    <a href="get-help.php" class="text-white text-sm md:text-base hover:bg-white/10 px-3 md:px-4 py-2 rounded transition-colors">Get Help</a>
                    <a href="give-help.php" class="text-white text-sm md:text-base hover:bg-white/10 px-3 md:px-4 py-2 rounded transition-colors">Give Help</a>
                    <a href="our-vision.php" class="text-white text-sm md:text-base hover:bg-white/10 px-3 md:px-4 py-2 rounded transition-colors">Our Vision</a>
                    <a href="contact-us.php" class="text-white text-sm md:text-base hover:bg-white/10 px-3 md:px-4 py-2 rounded transition-colors">Contact Us</a>
                    <a href="donate-now.php" class="bg-green-600 hover:bg-green-700 text-white text-sm md:text-base px-3 md:px-4 py-2 rounded font-bold transition-colors">Donate Now</a>
                </nav>
            </div>

            <!-- Mobile menu -->
            <nav x-show="mobileMenuOpen" x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 transform -translate-y-10"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 class="md:hidden bg-black/95 py-8 space-y-2">
                <a href="get-help.php" class="text-white text-lg md:text-xl py-3 px-6 block hover:bg-white/10 rounded">Get Help</a>
                <a href="give-help.php" class="text-white text-lg md:text-xl py-3 px-6 block hover:bg-white/10 rounded">Give Help</a>
                <a href="our-vision.php" class="text-white text-lg md:text-xl py-3 px-6 block hover:bg-white/10 rounded">Our Vision</a>
                <a href="contact-us.php" class="text-white text-lg md:text-xl py-3 px-6 block hover:bg-white/10 rounded">Contact Us</a>
                <a href="donate-now.php" class="bg-green-600 hover:bg-green-700 text-white text-lg md:text-xl py-4 px-8 rounded font-bold block">Donate Now</a>
            </nav>
        </div>
    </div>
</section>

<!-- Side Widget -->
<div class="side-widget open">
    <div class="inner">
        <a href="give-help.php" class="btn btn-blue productCheckout"><b>GIVE  HELP</b></a>
    </div>
</div>

<article-event>
    .article-event { background: #fff !important; }
    .single-post-inner { background: #fff !important; }
</article-event>