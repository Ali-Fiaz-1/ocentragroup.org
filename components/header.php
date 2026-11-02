<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<div class="flex sticky top-0 z-50 justify-center items-center">
  <header class="backdrop-blur-lg bg-white text-black shadow-lg w-full md:w-[100%] md:rounded-sm sticky top-0 z-50 border-b border-gray-200">
    <div class="container mx-auto px-4 py-3">
      <div class="flex justify-between items-center">
        <!-- Logo -->
        <a href="index.php" class="flex items-center focus:outline-none focus:ring-2 focus:ring-blue-500 rounded">
          <img src="/Images/Logo group of campany high.png" alt="Ocentra Group Logo" class="w-[180px]" loading="eager">
        </a>

        <!-- Desktop Nav -->
        <nav class="hidden md:flex items-center space-x-6">
          <a href="index.php" class="px-3 py-2 rounded-md text-[17px] font-medium hover:text-[#FB7701]  transition-colors duration-300 whitespace-nowrap">Home</a>
          
          <div class="relative group">
            <a href="about-us.php" class="px-3 py-2 rounded-md text-[17px] font-medium hover:text-[#FB7701]  transition-colors duration-300 whitespace-nowrap">About Us</a>
          </div>
          
          <div class="relative group">
            <button class="px-3 py-2 rounded-md text-[17px] font-medium hover:text-[#FB7701]  transition-colors duration-300 flex items-center whitespace-nowrap">
              Services
              <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
              </svg>
            </button>
            <div class="absolute hidden group-hover:block bg-white shadow-lg rounded-md mt-1 py-1 w-56 z-50 border border-gray-200">
              <a href="https://Oespak.com" class="block px-4 py-2 text-[17px] text-gray-700 hover:bg-blue-50 whitespace-nowrap">Renewable Services</a>
              <a href="https://ocentratechnologies.com" class="block px-4 py-2 text-[17px] text-gray-700 hover:bg-blue-50 whitespace-nowrap">IT Solutions</a>
              <a href="https://ocentratravelandtourism.com" class="block px-4 py-2 text-[17px] text-gray-700 hover:bg-blue-50 whitespace-nowrap">Travel & Study Visa</a>
              <a href="https://ocentratrainingcenter.com" class="block px-4 py-2 text-[17px] text-gray-700 hover:bg-blue-50 whitespace-nowrap">Professional Trainings</a>
              <a href="https://abdullah-traders.org" class="block px-4 py-2 text-[17px] text-gray-700 hover:bg-blue-50 whitespace-nowrap">Abdullah Trader</a>
            </div>
          </div>
          
          <a href="careers.php" class="px-3 py-2 rounded-md text-[17px] font-medium hover:text-[#FB7701]  transition-colors duration-300 whitespace-nowrap">Careers</a>
          
          <a href="contact-us.php" class="ml-2 px-3 py-2 text-[#FB7701] bg-blue-900  text-white rounded-md text-xl font-medium hover:bg-blue-800 transition-colors duration-300 whitespace-nowrap">
            Get a Quote
          </a>
        </nav>

        <!-- Mobile Menu Toggle -->
        <button id="menu-toggle" class="md:hidden text-gray-800 focus:outline-none p-1" aria-label="Toggle mobile menu">
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="md:hidden hidden bg-white shadow-lg absolute w-full left-0">
      <div class="px-4 pt-2 pb-4 space-y-1">
        <a href="index.php" class="block px-4 py-3 text-gray-800 hover:bg-blue-50 rounded-md font-medium">Home</a>
        
        <div class="accordion">
          <a href="about-us.php" class="block px-4 py-3 text-gray-800 hover:bg-blue-50 rounded-md font-medium">About Us</a>
        </div>
        
        <div class="accordion">
          <button class="accordion-btn flex justify-between items-center w-full px-4 py-3 text-gray-800 hover:bg-blue-50 rounded-md font-medium">
            Services
            <svg class="w-4 h-4 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </button>
          <div class="accordion-content hidden">
            <a href="https://Oespak.com" class="block px-6 py-2 text-[17px] text-gray-700 hover:bg-blue-50 rounded-md">Renewable Services</a>
            <a href="https://ocentratechnologies.com" class="block px-6 py-2 text-[17px] text-gray-700 hover:bg-blue-50 rounded-md">IT Solutions</a>
            <a href="https://ocentratravelandtourism.com" class="block px-6 py-2 text-[17px] text-gray-700 hover:bg-blue-50 rounded-md">Travel & Study Visa</a>
            <a href="https://ocentratrainingcenter.com" class="block px-6 py-2 text-[17px] text-gray-700 hover:bg-blue-50 rounded-md">Professional Trainings</a>
            <a href="https://abdullah-traders.org" class="block px-6 py-2 text-[17px] text-gray-700 hover:bg-blue-50 rounded-md">Abdullah Trader</a>
          </div>
        </div>
        
        <a href="careers.php" class="block px-4 py-3 text-gray-800 hover:bg-blue-50 rounded-md font-medium">Careers</a>
        <a href="contact-us.php" class="block px-4 py-3 text-gray-800 hover:bg-blue-50 rounded-md font-medium">Contact Us</a>
        
        <a href="contact-us.php" class="block mt-2 px-4 py-3 text-[#FB7701] text-white text-center rounded-md font-medium hover:bg-blue-800">
          Get a Quote
        </a>
      </div>
    </div>
  </header>
</div>

<!-- JavaScript for mobile menu and accordion -->
<script>
  // Mobile menu toggle
  const menuToggle = document.getElementById('menu-toggle');
  const mobileMenu = document.getElementById('mobile-menu');
  
  menuToggle.addEventListener('click', (e) => {
    e.stopPropagation();
    mobileMenu.classList.toggle('hidden');
  });
  
  // Accordion functionality for mobile menu
  document.querySelectorAll('.accordion-btn').forEach(button => {
    button.addEventListener('click', (e) => {
      e.stopPropagation();
      const accordionContent = button.nextElementSibling;
      const arrow = button.querySelector('svg');
      
      accordionContent.classList.toggle('hidden');
      arrow.classList.toggle('rotate-180');
      
      // Close other open accordions
      document.querySelectorAll('.accordion-content').forEach(content => {
        if (content !== accordionContent && !content.classList.contains('hidden')) {
          content.classList.add('hidden');
          content.previousElementSibling.querySelector('svg').classList.remove('rotate-180');
        }
      });
    });
  });
  
  // Close mobile menu when clicking outside
  document.addEventListener('click', (e) => {
    if (!mobileMenu.contains(e.target) && !menuToggle.contains(e.target)) {
      mobileMenu.classList.add('hidden');
    }
  });
</script>