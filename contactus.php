 <?php include 'layout/header.php'; ?>
<div class="content-sections">

  <!-- Hero Section -->
  <section class="hero-services bg-gray-900 text-white py-16 text-center">
    <h1 class="text-4xl md:text-5xl font-bold">Contact Us</h1>
  </section>

 <div class="container mx-auto px-6 py-12">
  <!-- Row 1: Contact Details + Form -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
    
    <!-- Left Side: Contact Details -->
    <div class="bg-white shadow-lg rounded-2xl p-8">
      <h2 class="text-2xl font-bold mb-4 text-indigo-700">Contact Information</h2>
      <p class="mb-4 text-gray-600">We'd love to hear from you! Reach out to us using the details below.</p>
      <p class="mb-2"><strong>📍 Address:</strong> Pune, India</p>
      <p class="mb-2"><strong>📧 Email:</strong> info@example.com</p>
      <p class="mb-2"><strong>📞 Phone:</strong> +91 98765 43210</p>
    </div>

    <!-- Right Side: Contact Form -->
    <div class="bg-white shadow-lg rounded-2xl p-8">
      <h2 class="text-2xl font-bold mb-4 text-indigo-700">Send Us a Message</h2>
      <form class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <input type="text" placeholder="First Name" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
          <input type="text" placeholder="Last Name" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
        </div>
        <input type="email" placeholder="Email" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
        <input type="tel" placeholder="Mobile" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
        <textarea rows="4" placeholder="Your Message" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"></textarea>
        <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-lg shadow-md hover:bg-indigo-700 transition">Submit</button>
      </form>
    </div>

  </div>

  <!-- Row 2: Google Map -->
  <div class="mt-12">
    <iframe 
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3782.892522982568!2d73.856743!3d18.520430!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2c05f8b1b2b0f%3A0xdea1b8a46e5f8b44!2sPune%2C%20Maharashtra!5e0!3m2!1sen!2sin!4v1675080000000!5m2!1sen!2sin" 
      width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" 
      referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div>
</div>
</div>

<?php include 'layout/footer.php'; ?>