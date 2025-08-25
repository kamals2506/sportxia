<!DOCTYPE html>
<html lang="en">
<head>
  <!-- META -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sportaxia - Stylish Website</title>

  <!-- CSS LINKS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- CUSTOM CSS -->
     <style>
          body { 
              color:#000; 
              margin:0; 
              padding:0;
              font-family: 'Segoe UI', sans-serif; 
              width: 100%;
              overflow-x: hidden; 
          }

          /* Top bar and Navbar positioning for all devices */
          .top-bar { 
              background:#0d6efd; 
              color:#fff; 
              font-size:14px; 
              padding:5px 0; 
              transition: all 0.4s ease; 
              position: fixed;
              top: 0;
              left: 0;
              width: 100%;
              z-index: 1040;
              display: flex; /* Use flexbox for better alignment */
              align-items: center;
          }

          .top-bar a { 
              color:#fff; 
              margin:0 6px; 
          }

          .top-bar.hide { 
              transform: translateY(-100%); 
              opacity:0; 
          }

          .navbar {
          
              transition: all 0.4s ease;
              z-index: 1050;
          }

          .navbar.scrolled {
              top: 0; 
          }
          
          /* New: Hide the top bar and adjust navbar position on small screens */
          @media (max-width: 768px) {
              .top-bar {
                  display: none; /* Hide the top bar on small devices */
              }
              .navbar {
                  top: 0 !important; /* Move navbar to the top */
              }
              .content-sections {
                  padding-top: 60px; /* Smaller padding for smaller nav */
              }
              .flip-card-inner {
                  height: 200px; /* Make flip cards a little smaller on mobile */
              }
          }

          .navbar-nav .nav-link {
              position: relative;
              color: #000;
              transition: all 0.3s ease;
          }

          .navbar-nav .nav-link.active,
          .navbar-nav .nav-link:hover {
              color: #007bff;
          }

          .navbar-nav .nav-link.active::after,
          .navbar-nav .nav-link:hover::after {
              content: '';
              position: absolute;
              left: 0;
              bottom: -5px;
              width: 100%;
              height: 2px;
              background-color: #007bff;
          }
          
          /* Content Padding */
          .content-sections {
              padding-top: 80px; 
          }

          /* Slider */
          .slider img { height:85vh; object-fit:cover; }
          .slider-caption { position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); color:#fff; text-align:center; }
          .slider-caption h1 { font-size:3rem; font-weight:700; text-shadow:0 2px 6px rgba(0,0,0,0.6); }
          .slider-caption p { font-size:1.2rem; }

          @media (max-width: 768px) {
              .slider-caption h1 { font-size:2rem; }
              .slider-caption p { font-size:1rem; }
          }

          /* Flip cards */
          .flip-card { perspective:1000px; }
          .flip-card-inner { position:relative; width:100%; height:250px; text-align:center; transition:transform 0.8s; transform-style:preserve-3d; }
          .flip-card:hover .flip-card-inner { transform: rotateY(180deg); }
          .flip-card-front, .flip-card-back { position:absolute; width:100%; height:100%; backface-visibility:hidden; border-radius:10px; overflow:hidden; }
          .flip-card-front img { width:100%; height:100%; object-fit:cover; }
          .flip-card-back { background:#0d6efd; color:#fff; transform:rotateY(180deg); display:flex; flex-direction:column; align-items:center; justify-content:center; padding:15px; }

          /* Clients Section */
          #clients-section { background: #f8f9fa; }
          .client-slider { overflow: hidden; max-width: 100%; position: relative; }
          .client-track { display: flex; width: calc(200px * 16); animation: scrollClients 25s linear infinite; }
          .client-logo { flex: 0 0 200px; display: flex; justify-content: center; align-items: center; padding: 15px; }
          .client-logo img { max-height: 70px; max-width: 100%; object-fit: contain; transition: transform 0.3s ease; }
          .client-logo img:hover { transform: scale(1.1); }
          @keyframes scrollClients { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }

          /* Parallax section */
          .parallax-section {
              background: url('./images/bgimg.jpg') no-repeat center center fixed;
              background-size: cover;
              height: 60vh;
              position: relative;
          }
          .parallax-section h2 { font-size: 3rem; font-weight: 700; text-shadow: 0 2px 8px rgba(0,0,0,0.6); }
          .parallax-section p { font-size: 1.2rem; text-shadow: 0 2px 8px rgba(0,0,0,0.6); }

          @media (max-width: 768px) {
              .parallax-section { background-attachment: scroll; } /* Disable fixed background on mobile for better performance */
          }
      
          .animate-heading, .animate-sub { opacity:0; transform: translateY(30px); transition: all 1s ease; }
          .animate-heading.show, .animate-sub.show { opacity:1; transform: translateY(0); }
  .service-card {
    transition: all 0.3s ease;
    border-radius: 12px;
  }
  .service-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.15);
  }
  .service-icon {
    font-size: 40px;
    color: #0d6efd;
    transition: color 0.3s ease;
  }
  .service-card:hover .service-icon {
    color: #ff5722; /* hover color */
  }
  /* Why Choose Us Cards */
      .why-card {
        text-align: center;
        padding: 30px;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background-color: #fff;
      }
      .why-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
      }
      .why-card .icon {
        font-size: 3rem;
        color: #007bff;
        margin-bottom: 20px;
      }
        @keyframes scroll {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
      }
      .animate-scroll {
        display: flex;
        width: max-content;
        animation: scroll 20s linear infinite;
      }
      .perspective {
      perspective: 1000px;
    }
    .preserve-3d {
      transform-style: preserve-3d;
    }
    .rotate-y-180 {
      transform: rotateY(180deg);
    }
     /* Navbar Links */
  #menu a {
    position: relative;
    color: #000;
    text-decoration: none;
    padding: 5px 0;
    transition: all 0.3s ease;
  }

  /* Active Link */
  #menu a.active {
    color: #007bff;
  }

  #menu a.active::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: -3px;
    width: 100%;
    height: 2px;
    background-color: #007bff;
  }

      </style>
</head>
<body>

<!-- TOP BAR -->
<div id="topBar" class="bg-gray-100 text-gray-700 text-sm py-1 px-4 fixed top-0 left-0 w-full z-50">
  <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between">
    <div>📍 Delhi, India</div>
    <div class="hidden md:block">📞 +91 98765 43210</div>
    <div class="flex space-x-3">
      <a href="#"><i class="fab fa-facebook-f"></i></a>
      <a href="#"><i class="fab fa-instagram"></i></a>
      <a href="#"><i class="fab fa-twitter"></i></a>
    </div>
  </div>
</div>

<!-- NAVBAR -->
<nav id="navbar" class="fixed top-5 left-0 w-full bg-white shadow-md z-40">
  <div class="max-w-7xl mx-auto flex items-center justify-between px-4 py-2">
    
    <!-- Logo on left -->
    <a href="#"><img src="./images/logo.png" alt="Logo" class="h-10"></a>
    
    <!-- Hamburger menu on right (small screens) -->
    <button id="menu-toggle" class="md:hidden text-2xl font-bold">☰</button>
    
    <!-- Menu links -->
    <div id="menu" class="hidden md:flex md:space-x-6 flex-col md:flex-row w-full md:w-auto mt-0 bg-white md:bg-transparent">
      <a href="index" class="nav-link p-2 md:p-0">Home</a>
      <a href="about" class="nav-link p-2 md:p-0">About Us</a>
      <a href="services" class="nav-link p-2 md:p-0">Services</a>
      <a href="advantage" class="nav-link p-2 md:p-0">Advantages</a>
      <a href="gallery" class="nav-link p-2 md:p-0">Gallery</a>
      <a href="contactus" class="nav-link p-2 md:p-0">Contact</a>
    </div>
  </div>
</nav>


