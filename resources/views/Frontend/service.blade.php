
@extends('Frontend.layouts.main')

@section('main-container')


<section class="section-banner">
  <div class="section-banner-content">
    <!-- <h1>Services</h1> -->
   <a href="{{ url('/') }}"><span class="blur-text">Home</span> / Services</a>

  </div>
   <svg class="service-ban" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 200" preserveAspectRatio="none">
    <path fill="#ffffff" fill-opacity="1"
      d="M0,100 C180,150 360,50 540,100 C720,150 900,50 1080,100 C1260,150 1440,100 1440,100 L1440,0 L0,0 Z" />
  </svg>
</section>


<section class="training-section">
   

  <h2 class="training-title">SERVICE CATEGORIES</h2>

  <div class="training-cards">
    <div class="training-card" data-aos="fade-up">
      <i class="fab fa-react"></i>
      <h3>MERN Stack</h3>
      <p class="desc">Build powerful web apps using MongoDB, Express, React, and Node.js.</p>
    </div>

    <div class="training-card" data-aos="fade-up">
      <i class="fab fa-angular"></i>
      <h3>MEAN Stack</h3>
      <p class="desc">Create scalable applications with Angular, Node.js, Express, and MongoDB.</p>
    </div>

    <div class="training-card" data-aos="fade-up">
      <i class="fab fa-python"></i>
      <h3>Python</h3>
      <p class="desc">Perfect for backend, automation, data science, and AI projects.</p>
    </div>

    <div class="training-card" data-aos="fade-up">
      <i class="fab fa-java"></i>
      <h3>Java</h3>
      <p class="desc">Ideal for enterprise systems and Android development.</p>
    </div>

    <div class="training-card" data-aos="fade-up">
      <i class="fab fa-php"></i>
      <h3>PHP</h3>
      <p class="desc">Build dynamic websites with this widely-used open-source language.</p>
    </div>

    <div class="training-card" data-aos="fade-up">
      <i class="fab fa-node-js"></i>
      <h3>Node.js</h3>
      <p class="desc">Build fast server-side applications using JavaScript runtime.</p>
    </div>
  </div>

  <!-- Bottom SVG -->
  <svg class="svg-bottom" viewBox="0 0 1440 200" preserveAspectRatio="none">
    <path fill="#11286d"
      d="M0,160 C120,140 240,100 360,120 C480,140 600,200 720,180 C840,160 960,100 1080,120 C1200,140 1320,180 1440,160 L1440,200 L0,200 Z" />
  </svg>
</section>




<section class="services-overview-section">

  <svg class="svg-top-divider" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 200" preserveAspectRatio="none">
  <path fill="#ffffff" fill-opacity="1"
    d="M0,100 C180,150 360,50 540,100 C720,150 900,50 1080,100 C1260,150 1440,100 1440,100 L1440,0 L0,0 Z" />
</svg>


  <!-- FULL PAGE CENTERED HEADING -->
  <h2 class="overview-heading">Service Overview</h2>

<div class="container">
    <!-- LEFT TEXT CONTENT -->
    <div class="left-content-services">
      <h2>Empowering Innovation & Excellence</h2>
      <div class="feature-box">
        <h3>Going Beyond the Usual</h3>
        <ul>
          <li><strong>Product Quality:</strong> Seamless synchronization across all your devices in real-time.</li>
          <li><strong>On-Demand Design:</strong> Upload and manage images, videos, PDFs, and audio files.</li>
          <li><strong>Choice of Service:</strong> Tailor services to fit your exact business needs.</li>
        </ul>
      </div>
      <div class="challenge-box">
        <h3>The Challenge</h3>
        <p>
          Organizations struggle with fragmented processes and scaling.
          Our CoE model provides a unified strategy combining innovation with agility and structure.
        </p>
      </div>
    </div>

    <!-- RIGHT IMAGE CONTENT -->
    <div class="right-image">
      <img src="{{asset('public/Frontend-asset/asset/image/services/image.jpg')}}" alt="Innovation Illustration" />
    </div>
  </div>


 <svg class="svg-bottom-divider" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 200" preserveAspectRatio="none">
  <path fill="#ffffff" fill-opacity="1"
    d="M0,100 C180,50 360,150 540,100 C720,50 900,150 1080,100 C1260,50 1440,100 1440,100 L1440,200 L0,200 Z" />
</svg> 
</section>






<div class="data-card-wrapper">
  <!-- SVG Wave Divider Top -->
  <svg class="svg-top-divid" viewBox="0 0 1440 320" preserveAspectRatio="none">
    <path fill="#e0f7fa" fill-opacity="1"
      d="M0,128L40,128C80,128,160,128,240,117.3C320,107,400,85,480,80C560,75,640,85,720,96C800,107,880,117,960,106.7C1040,96,1120,64,1200,64C1280,64,1360,96,1400,112L1440,128L1440,0L1400,0C1360,0,1280,0,1200,0C1120,0,1040,0,960,0C880,0,800,0,720,0C640,0,560,0,480,0C400,0,320,0,240,0C160,0,80,0,40,0L0,0Z">
    </path>
  </svg>

  <!-- Content Card -->
  <div class="data-card">
    <h2>Data Analysis</h2>
   <hr class="section-divider">
    <h4>Tools & Methods</h4>
    <p>
      At the Center of Excellence, data-driven decision-making is at the core of everything we do.
      Our team leverages advanced tools and proven methodologies to extract meaningful insights,
      monitor performance, and guide strategic improvements.
    </p>
    <button class="cta-button">Work with Us</button>
  </div>
</div>


<section class="client-auto-slider">
  <h2 class="slider-heading">CLIENTS</h2>
  <p class="slider-subtitle">About Customer Stories</p>

  <div class="slider-track">
    <div class="slide">
      <img src="{{asset('public/Frontend-asset/asset/image/services/Amazon-Logo.png')}}" alt="Amazon Logo">
      <span>Amazon – E-commerce Automation</span>
    </div>
    <div class="slide">
      <img src="{{asset('public/Frontend-asset/asset/image/services/google.png')}}" alt="Google Logo">
      <span>Google – Cloud Integration</span>
    </div>
    <div class="slide">
      <img src="{{asset('public/Frontend-asset/asset/image/services/flipcart.png')}}" alt="Flipkart Logo">
      <span>Flipkart – Order Management</span>
    </div>
    <div class="slide">
      <img src="{{asset('public/Frontend-asset/asset/image/services/infosys.png')}}" alt="Infosys Logo">
      <span>Infosys – Internal Dashboard</span>
    </div>
    <div class="slide">
      <img src="{{asset('public/Frontend-asset/asset/image/services/wipro.png')}}" alt="Wipro Logo">
      <span>Wipro – HRM System</span>
    </div>
    <div class="slide">
      <img src="{{asset('public/Frontend-asset/asset/image/services/tcs.png')}}" alt="TCS Logo">
      <span>TCS – Financial Reporting Tool</span>
    </div>
    <div class="slide">
      <img src="{{asset('public/Frontend-asset/asset/image/services/zoho.jpg')}}" alt="Zoho Logo">
      <span>Zoho – CRM Customization</span>
    </div>
    <div class="slide">
      <img src="{{asset('public/Frontend-asset/asset/image/services/swiggy.png')}}" alt="Swiggy Logo">
      <span>Swiggy – Delivery Tracking</span>
    </div>

    <!-- Duplicates for seamless looping -->
    <div class="slide">
      <img src="{{asset('public/Frontend-asset/asset/image/services/Amazon-Logo.png')}}" alt="Amazon Logo">
      <span>Amazon – E-commerce Automation</span>
    </div>
    <div class="slide">
      <img src="{{asset('public/Frontend-asset/asset/image/services/google.png')}}" alt="Google Logo">
      <span>Google – Cloud Integration</span>
    </div>
  </div>
</section>

@endsection