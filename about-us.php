<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>
<body>
   <?php include('./components/header.php');?>

<!-- Hero Section -->
<section class="relative bg-blue-900 md:top-[-80px] text-white py-16 sm:py-20 md:py-28 lg:py-32">
    <div class="absolute inset-0 bg-blue bg-cover bg-center opacity-30"></div>
    <div class="container mx-auto px-4 sm:px-6 relative z-10 text-center">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-2xl xs:text-3xl sm:text-4xl lg:text-5xl font-bold mb-3 sm:mb-4 md:mb-6 text-white leading-tight">
                Powering Progress <span class="block sm:inline">Through Innovation</span>
            </h1>
            <p class="text-base sm:text-lg md:text-xl lg:text-2xl text-blue-100 mb-5 sm:mb-6 md:mb-8 max-w-3xl mx-auto">
                Ocentra Group - Excellence across multiple industries since 2010
            </p>
            <a href="#our-philosophy" class="inline-block bg-white text-blue-900 px-5 py-2 sm:px-6 sm:py-2.5 md:px-8 md:py-3 rounded-full font-semibold hover:bg-blue-50 transition-colors duration-200 text-sm sm:text-base">
                Explore Our Journey
            </a>
        </div>
    </div>
</section>

<!-- Mission & Vision Section -->
<section id="our-philosophy" class="py-8 sm:py-12 md:py-16 bg-white">
    <div class="container mx-auto px-4 sm:px-6">
        <div class="max-w-4xl mx-auto text-center mb-10 sm:mb-14 md:mb-20">
            <span class="text-blue-900 font-medium uppercase tracking-wider text-xs sm:text-sm md:text-base">Our Philosophy</span>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-800 mt-1 sm:mt-2 leading-tight">Mission & <span class="text-blue-900">Vision</span></h2>
            <div class="w-20 sm:w-24 h-1 bg-blue-900 mx-auto mt-3 sm:mt-4"></div>
        </div>
        
        <div class="grid grid-cols-1 gap-6 sm:gap-8 md:gap-10 lg:gap-12 sm:max-w-2xl md:max-w-none md:grid-cols-2 mx-auto">
            <!-- Mission Card -->
            <div class="bg-gradient-to-br from-blue-50 to-white p-5 sm:p-6 md:p-8 lg:p-10 rounded-xl sm:rounded-2xl border border-blue-100 shadow-md sm:shadow-lg transform hover:-translate-y-1 sm:hover:-translate-y-2 transition-all duration-300">
                <div class="flex items-center mb-5 sm:mb-6 md:mb-8">
                    <div class="bg-blue-100 p-2.5 sm:p-3 md:p-4 rounded-full mr-3 sm:mr-4 md:mr-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 sm:h-8 md:h-9 lg:h-10 w-7 sm:w-8 md:w-9 lg:w-10 text-blue-900" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-lg sm:text-xl md:text-2xl font-bold text-gray-800">Our Mission</h3>
                </div>
                <p class="text-gray-600 leading-relaxed text-xs sm:text-sm md:text-base">
                    To engineer sustainable solutions that transcend conventional boundaries across all our business divisions. 
                    We commit to delivering exceptional quality through technological mastery, professional integrity, 
                    and client-focused innovation that powers progress for generations to come.
                </p>
            </div>
            
            <!-- Vision Card -->
            <div class="bg-gradient-to-br from-blue-50 to-white p-5 sm:p-6 md:p-8 lg:p-10 rounded-xl sm:rounded-2xl border border-blue-100 shadow-md sm:shadow-lg transform hover:-translate-y-1 sm:hover:-translate-y-2 transition-all duration-300">
                <div class="flex items-center mb-5 sm:mb-6 md:mb-8">
                    <div class="bg-blue-100 p-2.5 sm:p-3 md:p-4 rounded-full mr-3 sm:mr-4 md:mr-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 sm:h-8 md:h-9 lg:h-10 w-7 sm:w-8 md:w-9 lg:w-10 text-blue-900" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                        </svg>
                    </div>
                    <h3 class="text-lg sm:text-xl md:text-2xl font-bold text-gray-800">Our Vision</h3>
                </div>
                <p class="text-gray-600 leading-relaxed text-xs sm:text-sm md:text-base">
                    To establish Ocentra Group as the benchmark for excellence in engineering solutions and diversified services 
                    across the region. We envision a future where our innovations drive sustainable development, energy independence, 
                    and technological sovereignty while maintaining the highest ethical standards.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Leadership Team Section -->
<section class="py-10 sm:py-12 md:py-16 bg-white">
    <div class="container mx-auto px-4 sm:px-6 max-w-6xl">
        <!-- Founder Message -->
        <div class="flex flex-col md:flex-row gap-5 sm:gap-6 md:gap-8 mb-10 sm:mb-12 md:mb-16">
            <div class="md:w-2/3">
                <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800 mb-3 sm:mb-4 md:mb-6 leading-tight">Founder Message</h2>
                <div class="prose max-w-none">
                    <p class="text-gray-700 mb-3 sm:mb-4 md:mb-6 text-xs sm:text-sm md:text-base leading-relaxed">
                        At OCENTRA, I built this company with a simple but strong belief honesty, hard work, and trust are the foundations of success. From the beginning, my vision was to offer reliable and innovative engineering solutions that truly make a difference. Today, I am proud to see our dedicated team carry that vision forward, delivering quality service and building long-term relationships with our clients. We are not just providing services; we are creating value with integrity and passion in everything we do.
                    </p>
                    <div class="border-t pt-3 sm:pt-4">
                        <p class="text-gray-800 font-bold text-xs sm:text-sm md:text-base">RAO QAMAR MUHAMMAD IQBAL</p>
                        <p class="text-gray-600 text-xs sm:text-sm md:text-base">OCENTRA GROUP CHAIRPERSON AND FOUNDER</p>
                    </div>
                </div>
            </div>
            <div class="md:w-1/3 flex items-center justify-center mt-4 sm:mt-5 md:mt-0">
                <img src="images/sir-1.png" alt="Founder" class="w-full max-w-[240px] sm:max-w-xs rounded-lg shadow-md">
            </div>
        </div>

        <!-- CEO Message -->
        <div class="flex flex-col md:flex-row gap-5 sm:gap-6 md:gap-8">
            <div class="md:w-2/3">
                <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800 mb-3 sm:mb-4 md:mb-6 leading-tight">CEO Message</h2>
                <div class="prose max-w-none">
                    <p class="text-gray-700 mb-3 sm:mb-4 md:mb-6 text-xs sm:text-sm md:text-base leading-relaxed">
                        As the CEO of OCENTRA , I take great pride in leading a team that is passionate, skilled, and fully committed to excellence. Our goal is not just to meet expectations but to exceed them by delivering practical and efficient engineering solutions. We believe in continuous learning, innovation, and building strong partnerships with our clients. I want to thank all our clients and team members who have been part of this journey. Together, we will continue to grow and create a better, more reliable future through engineering.
                    </p>
                    <div class="border-t pt-3 sm:pt-4">
                        <p class="text-gray-800 font-bold text-xs sm:text-sm md:text-base">RAO QAMAR HASSAN IQBAL</p>
                        <p class="text-gray-600 text-xs sm:text-sm md:text-base">CEO AND FOUNDER</p>
                    </div>
                </div>
            </div>
            <div class="md:w-1/3 flex items-center justify-center mt-4 sm:mt-5 md:mt-0">
                <img src="images/ceo.jpg" alt="CEO" class="w-full max-w-[240px] sm:max-w-xs rounded-lg shadow-md">
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-10 sm:py-14 md:py-16 lg:py-20 bg-blue-900 text-white">
    <div class="container mx-auto px-4 sm:px-6 text-center">
        <div id="cta-content" data-animate>
            <h2 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold mb-3 sm:mb-4 md:mb-6 leading-tight">
                Ready to Work With Us?
            </h2>
            <p class="text-base sm:text-lg md:text-xl mb-5 sm:mb-6 md:mb-8 max-w-2xl mx-auto">
                Whether you need electrical solutions, travel services, IT expertise, training, or trading services, we've got you covered.
            </p>
            <div class="flex flex-wrap justify-center gap-2 sm:gap-3 md:gap-4">
                <a href="mailto:info@ocentragroup.org" class="border-2 border-white text-white px-4 py-1.5 sm:px-5 sm:py-2 md:px-6 md:py-2.5 rounded-lg font-semibold hover:bg-white hover:text-blue-900 transition-colors duration-200 text-xs sm:text-sm md:text-base lg:text-lg">
                    Get In Touch
                </a>
                <a href="tel:+923111777079" class="border-2 border-white text-white px-5 py-2 sm:px-6 sm:py-2.5 md:px-7 md:py-3 lg:px-8 lg:py-3.5 rounded-lg font-semibold hover:bg-white hover:text-blue-900 transition-colors duration-200 text-xs sm:text-sm md:text-base lg:text-lg">
                    Call Us Now
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Floating Action Buttons Container -->
<!-- Floating Action Buttons Container -->
<div class="fixed bottom-6 right-6 flex flex-col items-end gap-4 z-50">
  
  <!-- Scroll to Top Button -->
  <button onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
    class="bg-blue-900 text-white w-12 h-12 rounded-full flex items-center justify-center shadow-lg hover:bg-blue-800 transition duration-300"
    aria-label="Scroll to top">
    ↑
  </button>

  <!-- WhatsApp Button -->
  <a href="https://wa.me/923084182063" target="_blank" class="group relative w-12 h-12">
    <!-- Tooltip -->
    <div class="absolute right-full bottom-0 mr-2 bg-green-800 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity duration-200 whitespace-nowrap">
      WhatsApp us
    </div>
    <!-- WhatsApp Logo -->
    <img src="Images/whatsapp-logo.png" alt="WhatsApp" class="w-full h-full transition-transform duration-300 hover:scale-110">
  </a>

</div>
   <?php include('./components/footer.php');?>
</body>
</html>