<?php include 'layout/header.php'; ?>
<div class="content-sections">

  <!-- Hero Section -->
  <section class="hero-services bg-gray-900 text-white py-16 text-center">
    <h1 class="text-4xl md:text-5xl font-bold">Our Projects</h1>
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
            <img src="./images/slide2.jpg" alt="Project 1" class="h-full w-full object-cover rounded-xl">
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
            <img src="./images/slide4.jpg" alt="Project 2" class="h-full w-full object-cover rounded-xl">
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
            <img src="./images/slide5.jpg" alt="Project 3" class="h-full w-full object-cover rounded-xl">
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
            <img src="./images/slide2.jpg" alt="Project 4" class="h-full w-full object-cover rounded-xl">
          </div>

          <!-- Back -->
          <div
            class="absolute inset-0 bg-red-600 text-white flex flex-col items-center justify-center p-4 rounded-xl [transform:rotateY(180deg)] [backface-visibility:hidden]">
            <h5 class="text-xl font-semibold mb-2">Project 4</h5>
            <p class="text-sm">Short description of project.</p>
          </div>
        </div>
      </div>

      <!-- Add more projects here as needed -->

    </div>
  </div>
</section>

<?php include 'layout/footer.php'; ?>