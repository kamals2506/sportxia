   <?php include 'layout/header.php'; ?>
   <style>
@keyframes fadeInUp {
  0% { opacity: 0; transform: translateY(30px); }
  100% { opacity: 1; transform: translateY(0); }
}
.animate-fadeInUp {
  animation: fadeInUp 1.5s ease-out forwards;
}
</style>
   <div class="content-sections">
       <section id="home" class="h-screen w-full relative">
  <div class="swiper h-full">
    
    <!-- Wrapper -->
    <div class="swiper-wrapper">
      
      <!-- Slide 1 -->
      <div class="swiper-slide relative">
        <img src="./images/slide1.jpg" class="w-full h-screen object-cover" />
        <div class="absolute inset-0 bg-black/40 flex flex-col items-center justify-center text-center text-white">
          <h1 class="text-4xl md:text-6xl font-bold mb-4">Heading One</h1>
          <p class="text-lg md:text-2xl">Subheading text goes here</p>
        </div>
      </div>

      <!-- Slide 2 -->
      <div class="swiper-slide relative">
        <img src="./images/slide2.jpg" class="w-full h-screen object-cover" />
        <div class="absolute inset-0 bg-black/40 flex flex-col items-center justify-center text-center text-white">
          <h1 class="text-4xl md:text-6xl font-bold mb-4">Heading Two</h1>
          <p class="text-lg md:text-2xl">Another caption here</p>
        </div>
      </div>

      <!-- Slide 3 -->
      <div class="swiper-slide relative">
        <img src="./images/slide3.jpg" class="w-full h-screen object-cover" />
        <div class="absolute inset-0 bg-black/40 flex flex-col items-center justify-center text-center text-white">
          <h1 class="text-4xl md:text-6xl font-bold mb-4">Heading Three</h1>
          <p class="text-lg md:text-2xl">Subheading text goes here</p>
        </div>
      </div>

      <!-- Slide 4 -->
      <div class="swiper-slide relative">
        <img src="./images/slide4.jpg" class="w-full h-screen object-cover" />
        <div class="absolute inset-0 bg-black/40 flex flex-col items-center justify-center text-center text-white">
          <h1 class="text-4xl md:text-6xl font-bold mb-4">Heading Four</h1>
          <p class="text-lg md:text-2xl">Another caption here</p>
        </div>
      </div>
    </div>

    <!-- Navigation Arrows -->
    <div class="swiper-button-next !text-white"></div>
    <div class="swiper-button-prev !text-white"></div>

    <!-- Pagination Dots -->
    <div class="swiper-pagination"></div>
  </div>
</section>
    
       <section id="about" class="py-16 bg-gradient-to-r from-blue-50 to-indigo-100">
  <div class="container mx-auto px-6 flex flex-col md:flex-row items-center gap-10">
    
    <!-- Image -->
<div class="md:w-1/2 flex justify-center relative group">
  <img src="./images/slide2.jpg" 
       alt="About Us" 
       class="w-full h-auto object-cover rounded-2xl shadow-xl transform transition duration-500 group-hover:scale-105 group-hover:shadow-2xl">
  
  <!-- Badge -->
  <span class="absolute -bottom-4 -right-4 bg-indigo-600 text-white text-sm px-2 py-2 rounded-lg shadow-md">
    Since 2005
  </span>
</div>


    <!-- Content -->
    <div class="md:w-1/2 text-center md:text-left">
      <h2 class="text-4xl font-extrabold text-gray-800 mb-4 relative inline-block">
        About <span class="text-indigo-600">Us</span>
        <span class="absolute left-0 bottom-0 w-16 h-1 bg-indigo-500 rounded-full"></span>
      </h2>
      <p class="text-gray-600 text-lg leading-relaxed mb-6">
        We specialize in creating world-class sports infrastructure with a commitment 
        to quality, durability, and innovation. From <span class="font-semibold text-indigo-600">turf installation</span> 
        to complete <span class="font-semibold text-indigo-600">facility management</span>, our expert team ensures 
        unmatched excellence for every project.
      </p>
      <a href="services.php" 
         class="inline-block px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 hover:shadow-xl transition duration-300">
        Explore Our Services
      </a>
    </div>
    
  </div>
</section>

    
     <section id="services" class="py-12 bg-gray-100 text-center">
  <div class="max-w-7xl mx-auto px-6">
    <h2 class="text-3xl font-bold mb-10">Our Services</h2>
    
    <!-- Show only 4 services -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">

      <!-- Service Item -->
      <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition transform hover:-translate-y-2">
        <i class="fas fa-basketball-ball text-5xl text-indigo-600 hover:text-indigo-800 transition"></i>
        <h6 class="mt-3 font-semibold">Basketball Courts</h6>
      </div>
      
      <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition transform hover:-translate-y-2">
        <i class="fas fa-volleyball-ball text-5xl text-indigo-600 hover:text-indigo-800 transition"></i>
        <h6 class="mt-3 font-semibold">Volleyball Courts</h6>
      </div>
      
      <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition transform hover:-translate-y-2">
        <i class="fas fa-futbol text-5xl text-indigo-600 hover:text-indigo-800 transition"></i>
        <h6 class="mt-3 font-semibold">Football Grounds</h6>
      </div>
      
      <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition transform hover:-translate-y-2">
        <i class="fas fa-baseball-ball text-5xl text-indigo-600 hover:text-indigo-800 transition"></i>
        <h6 class="mt-3 font-semibold">Cricket Pitches</h6>
      </div>
      
    </div>

    <!-- View More Button -->
    <div class="mt-8">
      <a href="about.php" class="inline-block px-6 py-3 text-lg font-semibold text-white bg-indigo-600 rounded-xl shadow-md hover:bg-indigo-800 transition">
        View More Services →
      </a>
    </div>
  </div>
</section>

    
  <section id="projects" class="py-12 bg-gray-100 text-center">
  <div class="max-w-7xl mx-auto px-4">
    <h2 class="text-3xl font-bold mb-8">Our Projects</h2>

    <!-- Projects Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

      <!-- Project 1 -->
      <div class="group [perspective:1000px]">
        <div
          class="relative h-64 w-full rounded-xl shadow-lg transition-transform duration-700 [transform-style:preserve-3d] group-hover:[transform:rotateY(180deg)]">

          <!-- Front -->
          <div class="absolute inset-0">
            <img src="./images/slide2.jpg" alt="Project 1"
              class="h-full w-full object-cover rounded-xl">
          </div>

          <!-- Back -->
          <div
            class="absolute inset-0 bg-blue-600 text-white flex flex-col items-center justify-center p-4 rounded-xl [transform:rotateY(180deg)] [backface-visibility:hidden]">
            <h5 class="text-xl font-semibold mb-2">Project 1</h5>
            <p class="text-sm">Short description of project.</p>
          </div>
        </div>
      </div>

      <!-- Project 2 -->
      <div class="group [perspective:1000px]">
        <div
          class="relative h-64 w-full rounded-xl shadow-lg transition-transform duration-700 [transform-style:preserve-3d] group-hover:[transform:rotateY(180deg)]">

          <!-- Front -->
          <div class="absolute inset-0">
            <img src="./images/slide4.jpg" alt="Project 2"
              class="h-full w-full object-cover rounded-xl">
          </div>

          <!-- Back -->
          <div
            class="absolute inset-0 bg-green-600 text-white flex flex-col items-center justify-center p-4 rounded-xl [transform:rotateY(180deg)] [backface-visibility:hidden]">
            <h5 class="text-xl font-semibold mb-2">Project 2</h5>
            <p class="text-sm">Short description of project.</p>
          </div>
        </div>
      </div>

      <!-- Project 3 -->
      <div class="group [perspective:1000px]">
        <div
          class="relative h-64 w-full rounded-xl shadow-lg transition-transform duration-700 [transform-style:preserve-3d] group-hover:[transform:rotateY(180deg)]">

          <!-- Front -->
          <div class="absolute inset-0">
            <img src="./images/slide5.jpg" alt="Project 3"
              class="h-full w-full object-cover rounded-xl">
          </div>

          <!-- Back -->
          <div
            class="absolute inset-0 bg-purple-600 text-white flex flex-col items-center justify-center p-4 rounded-xl [transform:rotateY(180deg)] [backface-visibility:hidden]">
            <h5 class="text-xl font-semibold mb-2">Project 3</h5>
            <p class="text-sm">Short description of project.</p>
          </div>
        </div>
      </div>

      <!-- Project 4 -->
      <div class="group [perspective:1000px]">
        <div
          class="relative h-64 w-full rounded-xl shadow-lg transition-transform duration-700 [transform-style:preserve-3d] group-hover:[transform:rotateY(180deg)]">

          <!-- Front -->
          <div class="absolute inset-0">
            <img src="./images/slide2.jpg" alt="Project 4"
              class="h-full w-full object-cover rounded-xl">
          </div>

          <!-- Back -->
          <div
            class="absolute inset-0 bg-red-600 text-white flex flex-col items-center justify-center p-4 rounded-xl [transform:rotateY(180deg)] [backface-visibility:hidden]">
            <h5 class="text-xl font-semibold mb-2">Project 4</h5>
            <p class="text-sm">Short description of project.</p>
          </div>
        </div>
      </div>

    </div>

    <!-- Show More Button -->
    <div class="mt-10">
      <a href="project.php"
        class="inline-block px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 transition">
        Show More Projects
      </a>
    </div>
  </div>
</section>


    
       <section class="relative bg-fixed bg-center bg-cover h-[400px] flex items-center justify-center" 
         style="background-image: url('./images/slide2.jpg');">
  <!-- Overlay -->
  <div class="absolute inset-0 bg-black/50"></div>

  <!-- Content -->
  <div class="relative text-center text-white px-4">
    <h2 class="text-4xl md:text-6xl font-bold animate-bounce">Building Dreams</h2>
    <p class="mt-4 text-lg md:text-xl animate-fadeInUp">
      Creating world-class sports infrastructure with passion & innovation.
    </p>
  </div>
</section>

    
    <section class="py-12">
  <div class="max-w-6xl mx-auto text-center">
    <h2 class="text-2xl font-bold mb-8">Our Partners</h2>

    <!-- Slider Container -->
    <div class="overflow-hidden relative">
      <div class="animate-scroll flex space-x-16">
        
        <!-- Logo Items -->
        <div class="w-24 h-24 flex items-center justify-center rounded-full bg-white shadow-md">
          <img src="https://dummyimage.com/100x100/000/fff&text=1" class="w-16 h-16 object-contain" alt="Logo 1">
        </div>
        <div class="w-24 h-24 flex items-center justify-center rounded-full bg-white shadow-md">
          <img src="https://dummyimage.com/100x100/222/fff&text=2" class="w-16 h-16 object-contain" alt="Logo 2">
        </div>
        <div class="w-24 h-24 flex items-center justify-center rounded-full bg-white shadow-md">
          <img src="https://dummyimage.com/100x100/444/fff&text=3" class="w-16 h-16 object-contain" alt="Logo 3">
        </div>
        <div class="w-24 h-24 flex items-center justify-center rounded-full bg-white shadow-md">
          <img src="https://dummyimage.com/100x100/666/fff&text=4" class="w-16 h-16 object-contain" alt="Logo 4">
        </div>
        <div class="w-24 h-24 flex items-center justify-center rounded-full bg-white shadow-md">
          <img src="https://dummyimage.com/100x100/888/fff&text=5" class="w-16 h-16 object-contain" alt="Logo 5">
        </div>

        <!-- Duplicate Row for Infinite Scroll -->
        <div class="w-24 h-24 flex items-center justify-center rounded-full bg-white shadow-md">
          <img src="https://dummyimage.com/100x100/000/fff&text=1" class="w-16 h-16 object-contain" alt="Logo 1">
        </div>
        <div class="w-24 h-24 flex items-center justify-center rounded-full bg-white shadow-md">
          <img src="https://dummyimage.com/100x100/222/fff&text=2" class="w-16 h-16 object-contain" alt="Logo 2">
        </div>
        <div class="w-24 h-24 flex items-center justify-center rounded-full bg-white shadow-md">
          <img src="https://dummyimage.com/100x100/444/fff&text=3" class="w-16 h-16 object-contain" alt="Logo 3">
        </div>
        <div class="w-24 h-24 flex items-center justify-center rounded-full bg-white shadow-md">
          <img src="https://dummyimage.com/100x100/666/fff&text=4" class="w-16 h-16 object-contain" alt="Logo 4">
        </div>
        <div class="w-24 h-24 flex items-center justify-center rounded-full bg-white shadow-md">
          <img src="https://dummyimage.com/100x100/888/fff&text=5" class="w-16 h-16 object-contain" alt="Logo 5">
        </div>
      </div>
    </div>
  </div>
</section>

         <section id="why-choose-us" class="py-12">
  <div class="max-w-6xl mx-auto px-6">
    <h2 class="text-3xl font-bold text-center mb-4">Why choose Sportaxia?</h2>
    <p class="text-center text-lg text-gray-600 mb-10">
      Sportaxia is the only sports facility developer with:
    </p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      
      <!-- Card 1 -->
      <div class="bg-white p-6 rounded-2xl shadow-lg text-center hover:shadow-2xl transition duration-300">
        <div class="flex justify-center mb-4">
          <i class="fa-solid fa-users text-4xl text-indigo-600 hover:text-indigo-800 transition"></i>
        </div>
        <h5 class="text-xl font-semibold mb-2">Experienced Team</h5>
        <p class="text-gray-600">
          Experienced Promoters, Skilled workforce, and Trained Engineers.
        </p>
      </div>

      <!-- Card 2 -->
      <div class="bg-white p-6 rounded-2xl shadow-lg text-center hover:shadow-2xl transition duration-300">
        <div class="flex justify-center mb-4">
          <i class="fa-solid fa-medal text-4xl text-indigo-600 hover:text-indigo-800 transition"></i>
        </div>
        <h5 class="text-xl font-semibold mb-2">Proven Track Record</h5>
        <p class="text-gray-600">
          Over 20 Years experience with seamless execution and on-time project delivery.
        </p>
      </div>

      <!-- Card 3 -->
      <div class="bg-white p-6 rounded-2xl shadow-lg text-center hover:shadow-2xl transition duration-300">
        <div class="flex justify-center mb-4">
          <i class="fa-solid fa-handshake-angle text-4xl text-indigo-600 hover:text-indigo-800 transition"></i>
        </div>
        <h5 class="text-xl font-semibold mb-2">Commitment to Service</h5>
        <p class="text-gray-600">
          We provide excellent after-sales service to ensure your satisfaction.
        </p>
      </div>

    </div>
  </div>
</section>
    <section class="py-12">
  <div class="max-w-4xl mx-auto text-center">
    <h2 class="text-3xl font-bold mb-8">What Our Clients Say</h2>

    <div class="relative">
      <div id="testimonial-container" class="overflow-hidden">

        <!-- Slide 1 -->
        <div class="testimonial w-full">
          <img src="https://i.pravatar.cc/120?img=4" class="w-24 h-24 rounded-full mx-auto mb-4" alt="Client 1">
          <p class="text-lg italic">"Their cricket pitches are world-class. We are extremely happy."</p>
          <h6 class="font-bold mt-2">- Rajesh Kumar</h6>
        </div>

        <!-- Slide 2 -->
        <div class="testimonial hidden w-full">
          <img src="https://i.pravatar.cc/120?img=5" class="w-24 h-24 rounded-full mx-auto mb-4" alt="Client 2">
          <p class="text-lg italic">"They delivered our gym setup on time and with perfection."</p>
          <h6 class="font-bold mt-2">- Emily Watson</h6>
        </div>

        <!-- Slide 3 -->
        <div class="testimonial hidden w-full">
          <img src="https://i.pravatar.cc/120?img=6" class="w-24 h-24 rounded-full mx-auto mb-4" alt="Client 3">
          <p class="text-lg italic">"Excellent quality and professional team. Highly recommended."</p>
          <h6 class="font-bold mt-2">- Carlos Rodriguez</h6>
        </div>
      </div>

      <!-- Controls -->
      <div class="flex justify-center mt-6 space-x-4">
        <button onclick="showSlide(0)" class="w-3 h-3 bg-gray-400 rounded-full"></button>
        <button onclick="showSlide(1)" class="w-3 h-3 bg-gray-400 rounded-full"></button>
        <button onclick="showSlide(2)" class="w-3 h-3 bg-gray-400 rounded-full"></button>
      </div>
    </div>
  </div>
</section>
    
       <!-- Contact Section -->
<section id="contact" class="py-12 bg-gray-100">
  <div class="max-w-6xl mx-auto px-4">
    <div class="grid md:grid-cols-2 gap-8 items-center">
      
      <!-- Left: Contact Details -->
      <div>
        <h2 class="text-3xl font-bold text-gray-800 mb-4">Contact Us</h2>
        <p class="text-gray-600 mb-2">📍 Pune, India</p>
        <p class="text-gray-600 mb-2">📧 info@example.com</p>
        <p class="text-gray-600 mb-4">📞 +91 98765 43210</p>

        <!-- Social Icons -->
        <div class="flex space-x-4 mt-4">
          <a href="#" class="text-gray-600 hover:text-blue-500 transition"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="text-gray-600 hover:text-pink-500 transition"><i class="fab fa-instagram"></i></a>
        </div>
      </div>

      <!-- Right: Google Map -->
      <div class="rounded-lg overflow-hidden shadow-lg h-80">
        <iframe 
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3783.4083641418396!2d73.85674341489265!3d18.52043098741085!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2c06d1fdfab8f%3A0xbbb4e2d07a64f8ac!2sPune%2C%20Maharashtra!5e0!3m2!1sen!2sin!4v1692877436280!5m2!1sen!2sin" 
          width="100%" 
          height="100%" 
          style="border:0;" 
          allowfullscreen="" 
          loading="lazy">
        </iframe>
      </div>

    </div>
  </div>
</section>
<?php include 'layout/footer.php'; ?>