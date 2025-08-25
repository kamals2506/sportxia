 <?php include 'layout/header.php'; ?>
<div class="content-sections">
  <!-- Hero Section -->
  <section class="hero-gallery bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-16 text-center">
    <h1 class="text-4xl md:text-5xl font-bold">Our Gallery</h1>
  </section>

  <!-- Gallery Section -->
  <section id="gallery" class="py-12 bg-gray-100">
    <div class="max-w-6xl mx-auto px-4">
      <h2 class="text-3xl font-bold text-center mb-10 text-gray-800">Featured Projects</h2>

      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
        <!-- Gallery Item -->
        <div class="group relative cursor-pointer" onclick="openModal('images/slide1.jpg')">
          <img src="images/slide1.jpg" alt="Project Image 1"
            class="rounded-lg shadow-md w-full h-48 object-cover transform group-hover:scale-105 transition duration-300">
        </div>

        <div class="group relative cursor-pointer" onclick="openModal('images/slide2.jpg')">
          <img src="images/slide2.jpg" alt="Project Image 2"
            class="rounded-lg shadow-md w-full h-48 object-cover transform group-hover:scale-105 transition duration-300">
        </div>

        <div class="group relative cursor-pointer" onclick="openModal('images/slide3.jpg')">
          <img src="images/slide3.jpg" alt="Project Image 3"
            class="rounded-lg shadow-md w-full h-48 object-cover transform group-hover:scale-105 transition duration-300">
        </div>

        <div class="group relative cursor-pointer" onclick="openModal('images/slide4.jpg')">
          <img src="images/slide4.jpg" alt="Project Image 4"
            class="rounded-lg shadow-md w-full h-48 object-cover transform group-hover:scale-105 transition duration-300">
        </div>

        <div class="group relative cursor-pointer" onclick="openModal('images/slide5.jpg')">
          <img src="images/slide5.jpg" alt="Project Image 5"
            class="rounded-lg shadow-md w-full h-48 object-cover transform group-hover:scale-105 transition duration-300">
        </div>

        <div class="group relative cursor-pointer" onclick="openModal('images/slide1.jpg')">
          <img src="images/slide1.jpg" alt="Project Image 6"
            class="rounded-lg shadow-md w-full h-48 object-cover transform group-hover:scale-105 transition duration-300">
        </div>

        <div class="group relative cursor-pointer" onclick="openModal('images/slide4.jpg')">
          <img src="images/slide4.jpg" alt="Project Image 7"
            class="rounded-lg shadow-md w-full h-48 object-cover transform group-hover:scale-105 transition duration-300">
        </div>

        <div class="group relative cursor-pointer" onclick="openModal('images/slide5.jpg')">
          <img src="images/slide5.jpg" alt="Project Image 8"
            class="rounded-lg shadow-md w-full h-48 object-cover transform group-hover:scale-105 transition duration-300">
        </div>
      </div>
    </div>
  </section>

  <!-- Modal -->
  <div id="imageModal"
    class="fixed inset-0 hidden items-center justify-center bg-black bg-opacity-75 z-50">
    <div class="bg-white rounded-lg shadow-lg max-w-3xl w-full p-4 relative">
      <button onclick="closeModal()" class="absolute top-3 right-3 text-gray-600 hover:text-red-500 text-2xl">&times;</button>
      <div class="text-center">
        <img id="modalImage" src="" alt="Full-size project image" class="mx-auto max-h-[80vh] rounded-lg">
      </div>
    </div>
  </div>

  <!-- Contact Section -->
  <section id="contact" class="py-12 bg-white">
    <div class="max-w-4xl mx-auto text-center px-4">
      <h2 class="text-3xl font-bold text-gray-800 mb-6">Contact Us</h2>
      <p class="text-lg text-gray-600 mb-2">📍 Pune, India</p>
      <p class="text-lg text-gray-600 mb-2">📧 info@example.com</p>
      <p class="text-lg text-gray-600">📞 +91 98765 43210</p>
    </div>
  </section>
</div>

<!-- JS for Modal -->
<script>
  function openModal(imgSrc) {
    document.getElementById("modalImage").src = imgSrc;
    document.getElementById("imageModal").classList.remove("hidden");
    document.getElementById("imageModal").classList.add("flex");
  }

  function closeModal() {
    document.getElementById("imageModal").classList.add("hidden");
    document.getElementById("imageModal").classList.remove("flex");
  }
</script>

<?php include 'layout/footer.php'; ?>