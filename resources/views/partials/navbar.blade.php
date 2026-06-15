<nav class="fixed top-0 left-0 w-full z-50 backdrop-blur-lg bg-white/90 border-b border-gray-200">

<div class="container mx-auto px-6 py-4 flex justify-between items-center">

    <!-- Logo -->
    <a href="/">
        <img src="https://technicalindia.com/assets/img/logo/tp-technical.png"
             alt="Technical India"
             class="h-12">
    </a>

    <!-- Desktop Menu -->
    <div class="hidden lg:flex items-center space-x-8">

        <a href="/" class="hover:text-blue-600">Home</a>
        <a href="/about" class="hover:text-blue-600">About</a>
        <a href="/services" class="hover:text-blue-600">Services</a>
        <a href="/plans" class="hover:text-blue-600">Plans</a>
        <a href="/careers" class="hover:text-blue-600">Careers</a>
        <a href="/blog" class="hover:text-blue-600">Blog</a>

        <button id="darkModeBtn"
            class="px-4 py-2 border rounded-lg hover:bg-gray-100">
            🌙
        </button>

        <a href="/contact"
           class="bg-blue-600 text-white px-5 py-3 rounded-xl hover:bg-blue-700">
            Get Quote
        </a>

    </div>

    <!-- Mobile Button -->
    <button id="menuBtn" class="lg:hidden text-3xl">
        ☰
    </button>

</div>

<!-- Mobile Menu -->
<div id="mobileMenu"
     class="hidden lg:hidden bg-white border-t shadow-lg">

    <a href="/" class="block px-6 py-4 border-b">Home</a>
    <a href="/about" class="block px-6 py-4 border-b">About</a>
    <a href="/services" class="block px-6 py-4 border-b">Services</a>
    <a href="/plans" class="block px-6 py-4 border-b">Plans</a>
    <a href="/careers" class="block px-6 py-4 border-b">Careers</a>
    <a href="/blog" class="block px-6 py-4 border-b">Blog</a>
    <a href="/contact" class="block px-6 py-4">Contact</a>

</div>

</nav>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');

    if(menuBtn && mobileMenu){
        menuBtn.addEventListener('click', function () {
            mobileMenu.classList.toggle('hidden');
        });
    }

});
</script>