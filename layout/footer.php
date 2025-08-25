  <footer class="bg-gray-900 text-gray-300 py-10">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-8 px-6">

      <!-- About Us -->
      <div>
        <h5 class="text-lg font-semibold text-white mb-3">About Us</h5>
        <p class="text-sm leading-relaxed">
          We provide a comprehensive range of sports infrastructure solutions.
        </p>
      </div>

      <!-- Sports Turf -->
      <div>
        <h5 class="text-lg font-semibold text-white mb-3">Sports Turf</h5>
        <ul class="space-y-2 text-sm">
          <li><a href="#" class="hover:text-blue-400 transition">Football</a></li>
          <li><a href="#" class="hover:text-blue-400 transition">Cricket</a></li>
          <li><a href="#" class="hover:text-blue-400 transition">Hockey</a></li>
          <li><a href="#" class="hover:text-blue-400 transition">Tennis</a></li>
        </ul>
      </div>

      <!-- Quick Links -->
      <div>
        <h5 class="text-lg font-semibold text-white mb-3">Quick Links</h5>
        <ul class="space-y-2 text-sm">
          <li><a href="#" class="hover:text-blue-400 transition">Home</a></li>
          <li><a href="#" class="hover:text-blue-400 transition">About</a></li>
          <li><a href="#" class="hover:text-blue-400 transition">Services</a></li>
          <li><a href="#" class="hover:text-blue-400 transition">Contact</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div>
        <h5 class="text-lg font-semibold text-white mb-3">Contact</h5>
        <p class="text-sm">📍 Pune, India</p>
        <p class="text-sm">📞 +91 98765 43210</p>
        <div class="flex space-x-4 mt-3">
          <a href="#" class="hover:text-blue-500 transition"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="hover:text-pink-500 transition"><i class="fab fa-instagram"></i></a>
        </div>
      </div>
    </div>

    <!-- Bottom Bar -->
    <div class="border-t border-gray-700 mt-8 pt-4 text-center text-sm text-gray-500">
      © 2025 Sports Company. All rights reserved.
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
      </script>
      <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
      <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
  />
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

      <script>
      

          document.addEventListener("DOMContentLoaded", function() {
              const navLinks = document.querySelectorAll('#navMenu .nav-link');
              
              navLinks.forEach(link => {
                  link.addEventListener('click', function(e) {
                      navLinks.forEach(item => {
                          item.classList.remove('active');
                      });
                      this.classList.add('active');
                  });
              });
          });

          function revealOnScroll() {
              const heading = document.querySelector('.animate-heading');
              const sub = document.querySelector('.animate-sub');
              const section = document.querySelector('.parallax-section');
              if (section) {
                  let rect = section.getBoundingClientRect();
                  if(rect.top < window.innerHeight - 100){
                      if (heading) heading.classList.add("show");
                      if (sub) sub.classList.add("show");
                  }
              }
          }
          window.addEventListener("scroll", revealOnScroll);

      </script>
      <script>
    const testimonials = document.querySelectorAll('.testimonial');
    let currentIndex = 0;

    function showSlide(index) {
      testimonials[currentIndex].classList.add('hidden');
      testimonials[index].classList.remove('hidden');
      currentIndex = index;
    }

    // Auto Slide every 4 seconds
    setInterval(() => {
      let nextIndex = (currentIndex + 1) % testimonials.length;
      showSlide(nextIndex);
    }, 4000);
  </script>
  <script>
    const swiper = new Swiper(".swiper", {
      loop: true,
      autoplay: {
        delay: 3000,
        disableOnInteraction: false,
      },
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
      effect: "fade", // or "slide", "cube", etc.
      speed: 1000,
    });
  </script>
  <script>
    // Mobile menu toggle
    const toggleBtn = document.getElementById("menu-toggle");
    const menu = document.getElementById("menu");
    toggleBtn.addEventListener("click", () => menu.classList.toggle("hidden"));

    // Hide top bar on scroll down, show on scroll up
    let lastScrollTop = 0;
    const topBar = document.getElementById("topBar");
    const navbar = document.getElementById("navbar");

    window.addEventListener("scroll", () => {
      let currentScroll = window.scrollY;

      if (currentScroll > lastScrollTop && currentScroll > 50) {
        // Scrolling down → hide top bar
        topBar.style.transform = "translateY(-100%)";
        navbar.style.top = "0px";
      } else {
        // Scrolling up → show top bar
        topBar.style.transform = "translateY(0)";
        navbar.style.top = window.innerWidth < 768 ? "0px" : "40px";
      }
      lastScrollTop = currentScroll;
    });
  </script>
  
<script>
  const menuLinks = document.querySelectorAll('#menu a');

  // Set active based on URL
  let currentPage = window.location.pathname.split("/").pop();
  if(currentPage === '' || currentPage === 'index.php') {
    currentPage = 'index.php';
  }

  menuLinks.forEach(link => {
    let linkPage = link.getAttribute('href').split("/").pop();
    if(linkPage === currentPage) {
      link.classList.add('active');
    } else {
      link.classList.remove('active');
    }

    // Click handler for persistent active
    link.addEventListener('click', function() {
      menuLinks.forEach(l => l.classList.remove('active'));
      this.classList.add('active');
    });
  });
</script>
 <?php include 'social.php'; ?>

  </body>
  </html>
