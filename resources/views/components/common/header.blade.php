<div>
    <!-- NAVBAR -->
<nav class="bg-white shadow-md">
  <div class="max-w-7xl mx-auto px-6">
    <div class="flex justify-between items-center h-16">
      <!-- Logo -->
      <div class="flex-shrink-0">
        <a href="index.html" class="text-2xl font-bold text-green-600">Cookify</a>
      </div>
      <!-- Menu Links -->
      <div class="hidden md:flex space-x-8 items-center">
        <a href="{{ route('home') }}" class="text-gray-700 hover:text-green-600 font-medium">Home</a>
        

        <a href="{{ route('cook-about') }}" class="text-gray-700 hover:text-green-600 font-medium">About</a>
        <a href="{{ route('cook-contact') }}" class="text-gray-700 hover:text-green-600 font-medium">Contact</a>
        <a href="{{ route('login') }}" class="text-white bg-green-600 px-4 py-2 rounded hover:bg-green-700 transition">Login</a>
        <a href="{{ route('register') }}" class="text-green-600 border border-green-600 px-4 py-2 rounded hover:bg-green-600 hover:text-white transition">Register</a>
      </div>
      <!-- Mobile Menu Button -->
      <div class="md:hidden flex items-center">
        <button id="mobile-menu-btn" class="text-gray-700 focus:outline-none">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 6h16M4 12h16M4 18h16"></path>
          </svg>
        </button>
      </div>
    </div>
    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden flex flex-col space-y-4 mt-4">
      <a href="index.html" class="text-gray-700 hover:text-green-600">Home</a>
      <a href="about.html" class="text-gray-700 hover:text-green-600">About</a>
      <a href="contact.html" class="text-gray-700 hover:text-green-600">Contact</a>
      <a href="login.html" class="text-white bg-green-600 px-4 py-2 rounded hover:bg-green-700">Login</a>
      <a href="register.html" class="text-green-600 border border-green-600 px-4 py-2 rounded hover:bg-green-600 hover:text-white">Register</a>
    </div>
  </div>
</nav>

<script>
  const btn = document.getElementById('mobile-menu-btn');
  const menu = document.getElementById('mobile-menu');
  btn.addEventListener('click', () => {
    menu.classList.toggle('hidden');
  });
</script>

</div>