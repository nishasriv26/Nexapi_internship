<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexapi</title>
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <link rel="stylesheet" href="{{asset('public/Frontend-asset/asset/css/styles.css')}}">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo1">
            <a href="{{asset('/')}}"><img src="{{asset('public/Frontend-asset/asset/image/white-logo.png')}}" alt="MyLogo"></a>
        </div>
        
        <ul class="nav-links">
          <li><a href="{{ asset('/') }}">Home</a></li>
          <li><a href="{{ asset('/about') }}">About</a></li>
          <li><a href="{{ asset('/service') }}">Service</a></li>
          <li><a href="{{ asset('/course') }}">Course</a></li>
          <li><a href="{{ asset('/blog') }}">Blog</a></li>
          <li><a href="{{ asset('/team') }}">Team</a></li>
          <li><a href="{{ asset('/contact') }}">Contact</a></li>

        </ul>

        <div class="right-icons">
          <a href="login.html">
              <button class="login-btn">Sign Up Now</button>
          </a>
         
      </div>
      <i class="fas fa-bars menu-icon" id="menu-toggle"></i>

    </nav>

    <!-- Sidebar for Mobile -->
    <aside class="sidebar" id="sidebar">
        <i class="fas fa-times close-icon" id="close-sidebar"></i>
        <ul>
            <li><a href="index.html"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="about.html"><i class="fas fa-info-circle"></i> About</a></li>
            <li><a href="Service.html"><i class="fas fa-book"></i>Service </a></li>

            <li class="course-menu">
                <a href="#" id="course-toggle"><i class="fas fa-concierge-bell"></i> course <i class="fas fa-chevron-down"></i></a>
                <ul class="submenu">
                  <li><a href="mernstack.html">Mern Stack</a></li>
                  <li><a href="{{asset('/')}}">Pyhton</a></li>
                  <li><a href="{{asset('/')}}">Php</a></li>
                  <li><a href="{{asset('/')}}">Java</a></li>
                  <li><a href="{{asset('/')}}">Node js</a></li>
                </ul>
            </li>
            <li><a href="">Blog</a></li>
            <li><a href="">Team</a></li>
            <li><a href="contact.html"><i class="fas fa-envelope"></i> Contact</a></li>
            <li>
              <a href="login.html" class="login-link">
                  <button class="login-btn" style="color: #000000;"><i class="fas fa-sign-in-alt" ></i> Login</button>
              </a>
          </li>
          
        </ul>
    </aside>
