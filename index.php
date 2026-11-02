<?php include('./components/header.php')?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--<title>Ocentra Group</title>-->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.4/gsap.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <style>
        /* For the scroll animation */
        [data-animate] {
            opacity: 0;
            transform: translateY(20px);
        }
        *{
          margin:0;
          padding:0;
          box-sizing: border-box;
        }
    </style>
</head>
<body>

<!-- Hero Section -->
<!-- Hero Section -->
<section class="relative bg-blue-900 flex justify-center items-center flex-col text-white">
  <!-- Background Overlay -->
  <div class="absolute inset-0 bg-blue-900 bg-cover bg-center opacity-30"></div>

  <!-- Content Container -->
  <div class="container mx-auto relative z-10 text-center py-32 px-6">
    <div class="max-w-3xl mx-auto">
      <!-- Heading -->
      <h1 class="text-4xl md:text-5xl font-extrabold mb-0 py-4">
        Powering <span class="text-[#FB7701] bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-200">Progress</span> Across <br /> Multiple Industries
      </h1>

      <!-- Subtext -->
      <p id="hero-text" class="text-lg md:text-xl text-white/80 mb-10 leading-relaxed">
        From pioneering electrical innovations to delivering world-class travel experiences, <strong>Ocentra Group</strong> creates impact through every venture.
      </p>

      <!-- Buttons -->
      <div id="hero-buttons" class="flex flex-wrap justify-center gap-4">
  <a href="#programs" class="border-2 border-white text-white px-3 py-1 rounded-lg font-semibold text-lg hover:bg-white hover:text-blue-900 transition-colors duration-300">
    Explore Our Businesses
  </a>
  <a href="mailto:info@ocentragroup.org" class="border-2 border-[#FB7701] text-white px-3 py-1 rounded-lg font-semibold text-lg bg-[#FB7701] hover:bg-white hover:text-blue-900 transition-colors duration-300">
    Get In Touch
  </a>
</div>
    </div>
  </div>
  <div class="absolute bottom-10">
    <a href="#programs" class="animate-bounce" id="scroll-down-btn">
      <div class="w-12 h-12 flex items-center justify-center rounded-full bg-white hover:bg-blue-800 transition-colors duration-300 shadow-lg">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
      </div>
    </a>
  </div>
</section>

<!-- Stats Section -->
<section class="bg-gray-50 py-8">
  <div class="container mx-auto px-4">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
      <div class="p-4">
        <p class="counter text-6xl font-bold text-blue-900 mb-2" data-target="15">0</p>
        <p class="text-gray-600">Years of Experience</p>
      </div>
      <div class="p-4">
        <p class="counter text-6xl font-bold text-blue-900 mb-2" data-target="500">0</p>
        <p class="text-gray-600">Satisfied Clients</p>
      </div>
      <div class="p-4">
        <p class="counter text-6xl font-bold text-blue-900 mb-2" data-target="50">0</p>
        <p class="text-gray-600">Certified Professionals</p>
      </div>
      <div class="p-4">
        <p class="text-6xl font-bold text-blue-900 mb-2">24/7</p>
        <p class="text-gray-600">Customer Support</p>
      </div>
    </div>
  </div>
</section>
    
 <!-- Business Showcase -->
<section id="programs" class="pt-[50px] bg-gradient-to-br from-gray-50 via-white to-gray-100 ">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 ]">
    <div class="text-center mb-16">
      <h2 class="text-4xl md:text-5xl font-extrabold leading-tight mb-4">
        <span class="bg-clip-text text-black bg-gradient-to-r from-blue-600 to-indigo-600">
          Our <span class="text-[#FB7701] bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-200">Core</span> Services
        </span>
      </h2>
      <p class="text-lg text-gray-600 max-w-2xl mx-auto px-6">
        Explore our professional offerings in engineering, tourism, software, education, and trade.
      </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 mb-16 px-6">

      <!-- Card 1: Renewable Services (Solar - Pale Yellow) -->
<a href="https://Oespak.com" class="group relative hover:cursor-pointer">
  <div class="relative overflow-hidden rounded-2xl shadow-xl bg-white border border-transparent group-hover:border-blue-500 transition duration-500" data-program>
    <img src="Images/solar.jpg" alt="Electrical Engineering"
       class="w-full h-60 object-cover transform transition-transform duration-500 group-hover:scale-110 group-hover:rotate-2" />
          <div
            class="absolute inset-0 bg-gradient-to-tr from-indigo-300 via-blue-300 to-cyan-400 bg-opacity-90 backdrop-blur-md flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-700 text-white text-center">
      <img src="Images/Ocentra Engineering Services.png" alt="Icon 1" class="w-24 mb-4 drop-shadow-xl">
      <h3 class="text-xl font-semibold">Renewable Services</h3>
    </div>
  </div>
</a>

    <!-- Card 2: Travel (Mehroon) -->
<a href="https://ocentratravelandtourism.com" class="group relative">
  <div class="relative overflow-hidden rounded-2xl shadow-xl bg-white border border-transparent group-hover:border-blue-500 transition duration-500" data-program>
    <img src="Images/travel.jpg" alt="Travel"
      class="w-full h-60 object-cover transform transition-transform duration-500 group-hover:scale-110 group-hover:rotate-2" />
          <div
            class="absolute inset-0 bg-gradient-to-tr from-indigo-300 via-blue-300 to-cyan-400 bg-opacity-90 backdrop-blur-md flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-700 text-white text-center">
      <img src="Images/Ocentra Travel & Tourism.png" alt="Icon 2" class="w-24 mb-4 drop-shadow-xl">
      <h3 class="text-xl font-semibold">Travel & Study VISA Services</h3>
    </div>
  </div>
</a>

      <!-- Card 3: IT & Software -->
      <a href="https://ocentratechnologies.com" class="group relative hover:cursor-pointer">
        <div class="relative overflow-hidden rounded-2xl shadow-sm bg-white border border-transparent group-hover:border-blue-500 transition duration-500" data-program>
          <img src="Images/software.jpg" alt="Web App"
            class="w-full h-60 object-cover transform transition-transform duration-500 group-hover:scale-110 group-hover:rotate-2" />
          <div
            class="absolute inset-0 bg-gradient-to-tr from-indigo-300 via-blue-300 to-cyan-400 bg-opacity-90 backdrop-blur-md flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-700 text-white text-center">
            <img src="Images/Ocentra technologies.png" alt="Icon 3" class="w-24 mb-4 drop-shadow-xl">
            <h3 class="text-xl font-semibold">IT & Software Solution</h3>
          </div>
        </div>
      </a>

      <!-- Card 4: Trainings -->
      <a href="https://ocentratrainingcenter.com" class="group relative hover:cursor-pointer">
        <div class="relative overflow-hidden rounded-2xl shadow-sm bg-white border border-transparent group-hover:border-blue-500 transition duration-500" data-program>
          <img src="Images/training.jpg" alt="Training"
            class="w-full h-60 object-cover transform transition-transform duration-500 group-hover:scale-110 group-hover:rotate-2" />
          <div
            class="absolute inset-0 bg-gradient-to-tr from-indigo-300 via-blue-300 to-cyan-400 bg-opacity-90 backdrop-blur-md flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-700 text-white text-center">
            <img src="/Images/Ocentra Training Center Logo.png" alt="Icon 4" class="w-24 mb-4 drop-shadow-xl">
            <h3 class="text-xl font-semibold">Professional Trainings</h3>
          </div>
        </div>
      </a>

      <!-- Card 5: Abdullah Traders -->
      <a href="https://abdullah-traders.org" class="group relative hover:cursor-pointer">
        <div class="relative overflow-hidden rounded-2xl shadow-sm bg-white border border-transparent group-hover:border-blue-500 transition duration-500" data-program>
          <img src="Images/whisk.png" alt="Trading"
          class="w-full h-60 object-cover transform transition-transform duration-500 group-hover:scale-110 group-hover:rotate-2" />
          <div
            class="absolute inset-0 bg-gradient-to-tr from-indigo-300 via-blue-300 to-cyan-400 bg-opacity-90 backdrop-blur-md flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-700 text-white text-center">
            <img src="Images/Program-5.png" alt="Icon 5" class="w-24 mb-4 drop-shadow-xl">
            <h3 class="text-xl font-semibold">Abdullah Traders</h3>
          </div>
        </div>
      </a>

    </div>
  </div>
</section>




<!-- GSAP Script for Hero Text -->
<script>
  gsap.from("h1", { opacity: 0, y: 20, duration: 1 });
  gsap.from("p", { opacity: 0, y: 20, delay: 0.2, duration: 1 });
  gsap.from(".flex.flex-wrap.justify-center.gap-4", { opacity: 0, y: 20, delay: 0.4, duration: 1 });
</script>

<!-- Border line divider -->
<div class="border-t border-gray-200  w-full max-w-3xl mx-auto"></div>

<!-- Counter Scroll Animation Script -->
<script>
  const counters = document.querySelectorAll('.counter');
  const options = {
    threshold: 0.5
  };

  const animateCounter = (entry) => {
    const el = entry.target;
    const target = +el.getAttribute('data-target');
    const duration = 2000;
    const startTime = performance.now();

    const updateCounter = (currentTime) => {
      const elapsed = currentTime - startTime;
      const progress = Math.min(elapsed / duration, 1);
      const value = Math.floor(progress * target);
      el.textContent = value + '+';
      if (progress < 1) requestAnimationFrame(updateCounter);
    };

    requestAnimationFrame(updateCounter);
  };

  const observer = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCounter(entry);
        observer.unobserve(entry.target);
      }
    });
  }, options);

  counters.forEach(counter => observer.observe(counter));
</script>


<!-- Enhanced Partner Section with All Logos -->
<section class=" pt-16 mb-16 bg-gradient-to-br from-white via-blue-50 to-white overflow-hidden">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 ]">
    <div class="text-center mb-16">
      <h2 class="text-4xl md:text-5xl font-extrabold leading-tight mb-4">
        <span class="bg-clip-text text-black bg-gradient-to-r from-blue-600 to-indigo-600">
          Our <span class="text-[#FB7701] bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-200">Trusted</span> Partners
        </span>
      </h2>
      <p class="text-lg text-gray-600 max-w-2xl mx-auto px-6">
Collaborating with leading universities and industry partners worldwide to drive innovation and growth.
      </p>
    </div>

    <!-- Partner Categories -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 px-6 mb-12">
      <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
        <div class="text-5xl mb-4 text-blue-900">🏛️</div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">University Partners</h3>
        <p class="text-gray-600 text-sm">leading academic institutions worldwide</p>
      </div>
      <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
        <div class="text-5xl mb-4 text-purple-600">🏢</div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">Corporate Partners</h3>
        <p class="text-gray-600 text-sm">industry-leading organizations</p>
      </div>
      <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
        <div class="text-5xl mb-4 text-indigo-600">🌐</div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">Global Reach</h3>
        <p class="text-gray-600 text-sm">Partners across 5 continents</p>
      </div>
      <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
        <div class="text-5xl mb-4 text-teal-600">🚀</div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">Innovation</h3>
        <p class="text-gray-600 text-sm">Cutting-edge collaborations</p>
      </div>
    </div>

  <!-- University Partners Slider -->
<div class="mb-16">
  <h3 class="text-2xl font-bold text-center mb-8 text-gray-800">University Partners</h3>
  <div class="relative w-full overflow-hidden py-4">
    <div class="slider-track flex gap-6 sm:gap-8 w-max animate-scroll-slow">
      <!-- University Logos 1-16 -->
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/UNI-1.png" alt="University 1" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/UNI-2.png" alt="University 2" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/UNI-3.png" alt="University 3" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/UNI-4.png" alt="University 4" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/UNI-5.png" alt="University 5" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/UNI-6.png" alt="University 6" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/UNI-7.png" alt="University 7" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/UNI-8.png" alt="University 8" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/UNI-9.png" alt="University 9" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/UNI-10.png" alt="University 10" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/UNI-11.png" alt="University 11" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/UNI-12.png" alt="University 12" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/UNI-13.png" alt="University 13" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/UNI-14.png" alt="University 14" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/UNI-15.png" alt="University 15" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/UNI-16.png" alt="University 16" class="object-contain h-full w-full max-w-full" />
      </div>
    </div>
  </div>
</div>

<!-- Corporate Partners Slider -->
<div class="mb-8">
  <h3 class="text-2xl font-bold text-center mb-8 text-gray-800">Corporate Partners</h3>
  <div class="relative w-full overflow-hidden py-4">
    <div class="slider-track flex gap-6 sm:gap-8 w-max animate-scroll-slow-reverse">
      <!-- Corporate Logos p1 to p14 -->
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/p1.jpg" alt="Corporate Partner 1" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/p2.png" alt="Corporate Partner 2" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/p3.png" alt="Corporate Partner 3" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/p4.png" alt="Corporate Partner 4" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/p5.png" alt="Corporate Partner 5" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/p6.png" alt="Corporate Partner 6" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/p7.png" alt="Corporate Partner 7" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/p8.png" alt="Corporate Partner 8" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/p9.png" alt="Corporate Partner 9" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/p10.png" alt="Corporate Partner 10" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/p12.png" alt="Corporate Partner 12" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/p13.png" alt="Corporate Partner 13" class="object-contain h-full w-full max-w-full" />
      </div>
      <div class="w-48 sm:w-56 h-28 flex items-center justify-center bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <img src="/Images/p14.png" alt="Corporate Partner 14" class="object-contain h-full w-full max-w-full" />
      </div>
    </div>
  </div>
</div>


  <style>
    /* Ultra-smooth slow motion animations */
    .animate-scroll-slow {
      animation: scroll-left 90s linear infinite;
    }
    
    .animate-scroll-slow-reverse {
      animation: scroll-right 90s linear infinite;
    }
    
    @keyframes scroll-left {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }
    
    @keyframes scroll-right {
      0% { transform: translateX(-50%); }
      100% { transform: translateX(0); }
    }
    
    /* Pause animation on hover */
    .slider-track:hover {
      animation-play-state: paused;
    }
    
    /* Responsive adjustments */
    @media (max-width: 640px) {
      .animate-scroll-slow {
        animation: scroll-left 60s linear infinite;
      }
      .animate-scroll-slow-reverse {
        animation: scroll-right 60s linear infinite;
      }
    }
  </style>
</section>



<!---Our Business Verticles--->
</script>
  <section id="businesses" class=" w-full bg-white pt-16 mb-16">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 ]">
    <div class="text-center mb-16">
      <h2 class="text-4xl md:text-5xl font-extrabold leading-tight mb-4">
        <span class="bg-clip-text text-black bg-gradient-to-r from-blue-600 to-indigo-600">
          Our <span class="text-[#FB7701] bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-200">Business</span> Verticals
        </span>
      </h2>
      <p class="text-lg text-gray-600 max-w-2xl mx-auto px-6">
       Diverse solutions under one roof - delivering excellence across industries
      </p>
    </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 px-3">
                <!-- Business 1 -->
                <div class="bg-blue-200 p-6 rounded-xl shadow-md hover:shadow-lg transition-shadow h-full flex flex-col" data-animate>
                    <div class="text-5xl mb-4">⚡</div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-900">Renewable Services</h3>
                    <p class="text-gray-700 mb-6 flex-grow">Comprehensive electrical solutions for industrial and commercial applications with certified expertise.</p>
                    <a href="https://oespak.com" class="text-blue-900 font-medium hover:underline inline-flex items-center">
                        Learn more
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                <!-- Business 2 -->
                <div class="bg-green-200 p-6 rounded-xl shadow-md hover:shadow-lg transition-shadow h-full flex flex-col" data-animate>
                    <div class="text-5xl mb-4">✈️</div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-900">Travels & Study Visa Services</h3>
                    <p class="text-gray-700 mb-6 flex-grow">Exceptional travel experiences with personalized service and global reach.</p>
                    <a href="https://ocentratravelandtourism.com" class="text-blue-900 font-medium hover:underline inline-flex items-center">
                        Learn more
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                <!-- Business 3 -->
                <div  class="bg-purple-200 p-6 rounded-xl shadow-md hover:shadow-lg transition-shadow h-full flex flex-col" data-animate>
                    <div class="text-5xl mb-4">💻</div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-900">IT Solutions</h3>
                    <p class="text-gray-700 mb-6 flex-grow">Innovative IT solutions to drive your business forward in the digital age.</p>
                    <a href="https://ocentratechnologies.com" class="text-blue-900 font-medium hover:underline inline-flex items-center">
                        Learn more
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                <!-- Business 4 -->
                <div  class="bg-yellow-100 p-6 rounded-xl shadow-md hover:shadow-lg transition-shadow h-full flex flex-col" data-animate>
                    <div class="text-5xl mb-4">🎓</div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-900">Professional Trainings</h3>
                    <p class="text-gray-700 mb-6 flex-grow">Professional development programs to enhance skills and career growth.</p>
                    <a href="https://ocentratrainingcenter.com" class="text-blue-900 font-medium hover:underline inline-flex items-center">
                        Learn more
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                <!-- Business 5 -->
                <div class="bg-red-200 p-6 rounded-xl shadow-md hover:shadow-lg transition-shadow h-full flex flex-col" data-animate>
                    <div class="text-5xl mb-4">📦</div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-900">Abdullah Traders</h3>
                    <p class="text-gray-700 mb-6 flex-grow">Quality trading and distribution services with reliable supply chains.</p>
                    <a href="https://abdullah-traders.org" class="text-blue-900 font-medium hover:underline inline-flex items-center">
                        Learn more
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

<section class="pt-24 bg-gradient-to-br from-white via-blue-50 to-white ">
  <div class="view-100 mx-auto  ">
    <div class="text-center ">
      <h2 class="text-4xl md:text-5xl font-extrabold leading-tight mb-4">
        <span class=" bg-clip-text text-black bg-gradient-to-r from-blue-600 to-purple-600">
          <span class="text-[#FB7701] bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-200">Tes</span>timonials
        </span>
      </h2>
      <p class="text-lg md:text-xl text-gray-700 max-w-3xl mx-auto py-3">
        What our clients are saying about us?
      </p>
    </div>
    <style>
        .slider-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            overflow: hidden;
            padding: 20 50px;
        }

        .slider {
            display: flex;
            transition: transform 0.5s ease-in-out;
            width: 100%;
        }

        .testimonial-card {
            flex: 0 0 calc(33.333% - 20px);
            margin: 0 10px;
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            display: block !important;
            opacity:1 !important;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .testimonial-content {
            margin-bottom: 20px;
            color: #555;
            font-style: italic;
            line-height: 1.6;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
        }

        .author-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 15px;
        }

        .author-info h4 {
            color: #333;
            margin-bottom: 5px;
        }

        .author-info p {
            color: #777;
            font-size: 14px;
        }

        .nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border: none;
            z-index: 10;
            transition: all 0.3s ease;
        }

        .nav-btn:hover {
            background: #4e54c8;
            color: white;
        }

        .prev-btn {
            left: 15px;
        }

        .next-btn {
            right: 50px;
        }

        @media (max-width: 900px) {
            .testimonial-card {
                flex: 0 0 calc(50% - 20px);
            }
        }

        @media (max-width: 600px) {
            .testimonial-card {
                flex: 0 0 100%;
            }
            .slider-container {
                padding: 0 30px;
            }
        }
    </style>
</head>
<body>
  <div
    <div class="slider-container ">
        <button class="nav-btn prev-btn">&lt;</button>
        <button class="nav-btn next-btn">&gt;</button>
        <div class="slider mb-16 ">
            <!-- Testimonial cards will be inserted here by JavaScript -->
        </div>
    </div>
  </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slider = document.querySelector('.slider');
            const prevBtn = document.querySelector('.prev-btn');
            const nextBtn = document.querySelector('.next-btn');
            
            // Testimonial data
            const testimonials = [
                {
                content: "We've used multiple Ocentra services - solar panels for our offices, staff training, and IT solutions. Their integrated approach across different business units delivers exceptional value.",
                name: "Asad Abdullah",
                role: "Marketing Director",
                img: "./Images/asad-abdullah.jpeg",
                rating: 5 // ← Add rating as a number, not HTML
               },

                {
                    content: "Got my UK study visa approved in record time thanks to Ocentra's visa consultants. They handled everything from university applications to interview preparation flawlessly.",
                    name: "Zahid Naseer",
                    role: "Software Engineer",
                    img: "./Images/zahir-naseer.jpeg"
                },
                {
                    content: "Got my UK study visa approved in record time thanks to Ocentra's visa consultants. They handled everything from university applications to interview preparation flawlessly.",
                    name: "Irfan Rasheed",
                    role: "Graphic Designer",
                    img: "./Images/irfan-rashid.jpeg"
                },
                {
                    content: "Ocentra Technologies transformed our digital infrastructure with their ERP solution. Their IT team's expertise and 24/7 support have been invaluable for our growing e-commerce business.",
                    name: "Jamshaid Ali Nasir",
                    role: "Web Developer",
                    img: "./Images/jamshaid.jpg"
                },
                {
                    content: "The digital marketing certification from Ocentra Training Center helped me land a job at a top agency. Practical curriculum and industry-experienced instructors made all the difference.",
                    name: "Muhammad Naeem",
                    role: "Business Owner",
                    img: "./Images/Muhammad-Naeem.jpeg"
                },
                {
                    content: "Incredible value for the price. The features are comprehensive and the interface is user-friendly. 10/10 would buy again.",
                    name: "Jessica Kim",
                    role: "Content Creator",
                    img: "https://randomuser.me/api/portraits/women/28.jpg"
                },
                {
                    content: "After trying several alternatives, this is by far the best option on the market. The team behind it really understands user needs.",
                    name: "Robert Taylor",
                    role: "Financial Analyst",
                    img: "https://randomuser.me/api/portraits/men/81.jpg"
                },
                {
                    content: "The customer support alone is worth it. They went above and beyond to help me get set up and answered all my questions.",
                    name: "Olivia Martinez",
                    role: "HR Manager",
                    img: "https://randomuser.me/api/portraits/women/50.jpg"
                }
            ];

            // Duplicate testimonials for infinite loop
            const duplicatedTestimonials = [...testimonials, ...testimonials];

            // Generate testimonial cards
            function generateTestimonialCards() {
                return duplicatedTestimonials.map(testimonial => `
                    <div class="testimonial-card">
                        <div class="testimonial-content">"${testimonial.content}"</div>
                        <div class="testimonial-author">
                            <img src="${testimonial.img}" alt="${testimonial.name}" class="author-img">
                            <div class="author-info">
                                <h4>${testimonial.name}</h4>
                                <p>${testimonial.role}</p>
                            </div>
                        </div>
                    </div>
                `).join('');
            }

            slider.innerHTML = generateTestimonialCards();

            const cards = document.querySelectorAll('.testimonial-card');
            const cardWidth = cards[0].offsetWidth + 20; // width + margin
            let currentPosition = 0;
            let autoScrollInterval;
            const visibleCards = 3;
            const totalCards = testimonials.length;

            

            // Set initial position
            slider.style.transform = `translateX(${currentPosition}px)`;

            // Auto-scroll function
            function startAutoScroll() {
                autoScrollInterval = setInterval(() => {
                    moveToNext();
                }, 3000);
            }

            function moveToNext() {
                currentPosition -= cardWidth;
                
                // Check if we've reached the end of original testimonials
                if (Math.abs(currentPosition) >= (totalCards - visibleCards) * cardWidth) {
                    // Wait for transition to end, then reset without animation
                    setTimeout(() => {
                        slider.style.transition = 'none';
                        currentPosition = 0;
                        slider.style.transform = `translateX(${currentPosition}px)`;
                        // Force reflow
                        void slider.offsetWidth;
                        slider.style.transition = 'transform 0.5s ease-in-out';
                    }, 500);
                }
                
                slider.style.transform = `translateX(${currentPosition}px)`;
            }

            function moveToPrev() {
                if (currentPosition >= 0) {
                    // If at start, jump to near the end (original testimonials)
                    currentPosition = -((totalCards - visibleCards) * cardWidth);
                    slider.style.transition = 'none';
                    slider.style.transform = `translateX(${currentPosition}px)`;
                    // Force reflow
                    void slider.offsetWidth;
                    slider.style.transition = 'transform 0.5s ease-in-out';
                    currentPosition += cardWidth;
                    slider.style.transform = `translateX(${currentPosition}px)`;
                } else {
                    currentPosition += cardWidth;
                    slider.style.transform = `translateX(${currentPosition}px)`;
                }
            }

            // Event listeners for buttons
            nextBtn.addEventListener('click', () => {
                clearInterval(autoScrollInterval);
                moveToNext();
                startAutoScroll();
            });

            prevBtn.addEventListener('click', () => {
                clearInterval(autoScrollInterval);
                moveToPrev();
                startAutoScroll();
            });

            // Pause auto-scroll on hover
            slider.addEventListener('mouseenter', () => {
                clearInterval(autoScrollInterval);
            });

            slider.addEventListener('mouseleave', startAutoScroll);

            // Start auto-scroll
            startAutoScroll();

            // Responsive adjustments
            function handleResize() {
                const newCardWidth = document.querySelector('.testimonial-card').offsetWidth + 20;
                if (newCardWidth !== cardWidth) {
                    cardWidth = newCardWidth;
                    slider.style.transform = `translateX(${currentPosition}px)`;
                }
            }

            

            window.addEventListener('resize', handleResize);
        });
        
    </script>


  <!-- Photo Gallery Section -->
<section class="py-16 bg-gray-50">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 ]">
    <div class="text-center mb-16">
      <h2 class="text-4xl md:text-5xl font-extrabold leading-tight mb-4">
        <span class="bg-clip-text text-black bg-gradient-to-r from-blue-600 to-indigo-600">
          Our <span class="text-[#FB7701] bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-200">Campus</span> Gallery
        </span>
      </h2>
      <p class="text-lg text-gray-600 max-w-2xl mx-auto px-6">
Explore our modern facilities and vibrant work environment

      </p>
    </div>

    <div id="gallery" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 px-6">
      <!-- Images go here -->
    </div>

    <div class="text-center mt-10">
      <button
        id="viewMoreBtn"
        class="inline-flex items-center px-4 py-2 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-900 hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-300 hover:scale-105"
      >
        View More Photos
        <svg class="ml-3 -mr-1 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
        </svg>
      </button>
    </div>
  </div>
</section>

<script>
  const images = [
    { src: '/Images/gallery-1.jpeg', alt: 'Modern office workspace', category: 'Office' },
    { src: '/Images/gallery-2.jpeg', alt: 'Modern office workspace', category: 'Office' },
    { src: '/Images/gallery-22.jpeg', alt: 'Modern office workspace', category: 'Office' },
    { src: '/Images/gallery-8.jpeg', alt: 'Modern office workspace', category: 'Office' },
    { src: '/Images/gallery-5.jpeg', alt: 'Modern office workspace', category: 'Office' },
    { src: '/Images/gallery-4.jpeg', alt: 'Modern office workspace', category: 'Office' },
    { src: '/Images/gallery-6.jpeg', alt: 'Modern office workspace', category: 'Office' },
    { src: '/Images/gallery-7.jpeg', alt: 'Modern office workspace', category: 'Office' },
    { src: '/Images/gallery-3.jpeg', alt: 'Modern office workspace', category: 'Office' },
    { src: '/Images/gallery-9.jpeg', alt: 'Modern office workspace', category: 'Office' },
    { src: '/Images/gallery-10.jpeg', alt: 'Modern office workspace', category: 'Office' },
    { src: '/Images/gallery-11.jpeg', alt: 'Modern office workspace', category: 'Office' },
    { src: '/Images/gallery-12.jpeg', alt: 'Modern office workspace', category: 'Office' },
    { src: '/Images/gallery-13.jpeg', alt: 'Modern office workspace', category: 'Office' },
    { src: '/Images/gallery-15.jpeg', alt: 'Modern office workspace', category: 'Office' },
    { src: '/Images/gallery-16.jpeg', alt: 'Modern office workspace', category: 'Office' },
    { src: '/Images/gallery-17.jpeg', alt: 'Modern office workspace', category: 'Office' },
    { src: '/Images/gallery-21.jpeg', alt: 'Modern office workspace', category: 'Office' },
    { src: '/Images/gallery-23.jpeg', alt: 'Modern office workspace', category: 'Office' },
    { src: '/Images/gallery-24.jpeg', alt: 'Modern office workspace', category: 'Office' },
    { src: '/Images/gallery-25.jpeg', alt: 'Modern office workspace', category: 'Office' },
  ];

  let showAll = false;
  const galleryEl = document.getElementById('gallery');
  const viewMoreBtn = document.getElementById('viewMoreBtn');

  function renderGallery() {
    const visibleImages = showAll ? images : images.slice(0, 5);
    galleryEl.innerHTML = visibleImages.map(image => `
      <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300">
        <div class="aspect-w-16 aspect-h-9">
          <img src="${image.src}" alt="${image.alt}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
          <div class="text-white translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
            <span class="inline-block px-3 py-1 text-xs font-semibold bg-blue-600 rounded-full mb-2">${image.category}</span>
            <p class="font-medium">${image.alt}</p>
          </div>
        </div>
      </div>
    `).join('');

    if (showAll) {
      viewMoreBtn.style.display = 'none';
    }
  }

  viewMoreBtn.addEventListener('click', () => {
    showAll = true;
    renderGallery();
  });

  renderGallery();
</script>



    <!-- CTA Section -->
    <section class="py-20  bg-[#1E3989] to-indigo-900 text-white">
        <div class="container mx-auto text-center">
            <div id="cta-content" data-animate>
                <h2 class="px-6 text-4xl md:text-5xl font-extrabold leading-tight mb-4">
                    Ready to Work<span class="text-[#FB7701] bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-200"> With Us?</span> 
                </h2>
                <p class="px-6 text-xl mb-8 max-w-2xl mx-auto">
                    Whether you need electrical solutions, travel services, IT expertise, training, or trading services, we've got you covered.
                </p>
                <div class="flex flex-wrap justify-center gap-4">
   
                                 <a
  href="mailto:info@ocentragroup.org"
  class="border-2 border-white text-white px-3 py-1 rounded-lg font-semibold text-lg hover:bg-white hover:text-blue-900 transition-colors duration-300"
>
  Get In Touch
</a>

                    <a
                        href="tel:+923111777079"
                        class="border-2 border-[#FB7701] text-white px-3 py-1 rounded-lg font-semibold text-lg bg-[#FB7701] hover:bg-white hover:text-blue-900 transition-colors duration-300"
                    >
                        Call Us Now
                    </a>
                </div>
            </div>
        </div>
    </section>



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





<script>
  // Back to Top functionality
  document.getElementById('back-to-top').addEventListener('click', () => {
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });

  // Show/hide back to top button based on scroll position
  window.addEventListener('scroll', function() {
    const backToTopButton = document.getElementById('back-to-top');
    if (window.pageYOffset > 300) {
      backToTopButton.classList.remove('opacity-0', 'invisible');
      backToTopButton.classList.add('opacity-100', 'visible');
    } else {
      backToTopButton.classList.remove('opacity-100', 'visible');
      backToTopButton.classList.add('opacity-0', 'invisible');
    }
  });
</script>

    <script>
          document.addEventListener('DOMContentLoaded', function() {
            // Initialize GSAP ScrollTrigger
            gsap.registerPlugin(ScrollTrigger);

            // Counter animation function
            function animateCounters() {
                const counters = document.querySelectorAll('.counter');
                const speed = 200; // The lower the faster
                
                counters.forEach(counter => {
                    const target = +counter.getAttribute('data-target');
                    const count = +counter.innerText.replace('+', '');
                    const increment = target / speed;
                    
                    // Only animate if not already at target
                    if (count < target) {
                        const updateCount = () => {
                            const currentCount = +counter.innerText.replace('+', '');
                            const newCount = Math.ceil(currentCount + increment);
                            
                            if (newCount < target) {
                                counter.innerText = newCount + '+';
                                setTimeout(updateCount, 1);
                            } else {
                                counter.innerText = target + '+';
                            }
                        };
                        
                        updateCount();
                    }
                });
            }

            // Set up ScrollTrigger for the stats section
            ScrollTrigger.create({
                trigger: "#stats-section",
                start: "top 70%", // When top of stats section hits 70% of viewport
                onEnter: animateCounters,
                once: true // Only trigger once
            });

            // If you want the counters to reset when scrolling back up
            // and animate again when scrolling down:
        
            ScrollTrigger.create({
                trigger: "#stats-section",
                start: "top 70%",
                end: "bottom top",
                onEnter: animateCounters,
                onEnterBack: animateCounters
            });
            
        });
        // Hero Section Animations
        document.addEventListener('DOMContentLoaded', function() {
            // Hero animations
            gsap.from("#hero-heading", {
                opacity: 0,
                y: 20,
                duration: 0.8,
                ease: "power2.out"
            });
            
          
            
            // Scroll indicator animation
            gsap.to("#scroll-indicator", {
                y: 10,
                repeat: -1,
                yoyo: true,
                duration: 2,
                ease: "sine.inOut"
            });

            // Business Showcase animations
            const businessHeader = document.querySelector('#business-header');
            const businessCards = document.querySelectorAll('[data-animate]');

            const animateOnScroll = (element) => {
                gsap.to(element, {
                    opacity: 1,
                    y: 0,
                    duration: 0.6,
                    ease: "power2.out"
                });
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        if (entry.target.id === 'business-header') {
                            animateOnScroll(entry.target);
                        } else {
                            // Stagger animation for business cards
                            gsap.to(entry.target, {
                                opacity: 1,
                                y: 0,
                                duration: 0.5,
                                delay: index * 0.1,
                                ease: "power2.out"
                            });
                        }
                    }
                });
            }, { threshold: 0.1 });

            businessCards.forEach(card => observer.observe(card));

            // CTA animation
            const ctaContent = document.querySelector('#cta-content');
            observer.observe(ctaContent);

            // Testimonial slider functionality
            const slider = document.getElementById('testimonial-slider');
            const prevBtn = document.getElementById('testimonial-prev');
            const nextBtn = document.getElementById('testimonial-next');
            const dots = document.querySelectorAll('.dot-indicator');
            let tx = 0;

            const slideForward = () => {
                if (tx > -50) tx -= 25;
                slider.style.transform = `translateX(${tx}%)`;
                updateDots();
            };

            const slideBackward = () => {
                if (tx < 0) tx += 25;
                slider.style.transform = `translateX(${tx}%)`;
                updateDots();
            };

            const updateDots = () => {
                dots.forEach((dot, index) => {
                    if (tx === -25 * index) {
                        dot.classList.add('bg-blue-600', 'w-6');
                        dot.classList.remove('bg-gray-300');
                    } else {
                        dot.classList.remove('bg-blue-600', 'w-6');
                        dot.classList.add('bg-gray-300');
                    }
                });
            };

            prevBtn.addEventListener('click', slideBackward);
            nextBtn.addEventListener('click', slideForward);

            dots.forEach(dot => {
                dot.addEventListener('click', () => {
                    tx = -25 * parseInt(dot.dataset.slide);
                    slider.style.transform = `translateX(${tx}%)`;
                    updateDots();
                });
            });
        });        
    </script>
<script>
  // Wait for DOM to be fully loaded
  document.addEventListener('DOMContentLoaded', function() {
    // Smooth scroll function
    function smoothScroll(targetId) {
      const target = document.querySelector(targetId);
      if (target) {
        const offset = 80; // Adjust this if you have a fixed header
        const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - offset;
        
        window.scrollTo({
          top: targetPosition,
          behavior: 'smooth'
        });
      }
    }

    // Scroll down button
    const scrollDownBtn = document.getElementById('scroll-down-btn');
    if (scrollDownBtn) {
      scrollDownBtn.addEventListener('click', function(e) {
        e.preventDefault();
        smoothScroll(this.getAttribute('href'));
      });
    }

    // Explore Our Businesses button
    const exploreBtn = document.querySelector('a[href="#programs"]:not(#scroll-down-btn)');
    if (exploreBtn) {
      exploreBtn.addEventListener('click', function(e) {
        e.preventDefault();
        smoothScroll(this.getAttribute('href'));
      });
    }
  });
</script>
    <?php include('./components/footer.php')?>
</body>
</html>