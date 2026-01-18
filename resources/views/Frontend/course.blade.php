@extends('Frontend.layouts.main')

@section('main-container')


 
 <!-- Course Banner Section -->
<section class="course-section-banner">
  <div class="course-section-banner-content">
    <h1>Course</h1>
    <a href="index.html"><span class="blur-text">Home</span> / Course</a>
  </div>
</section>

<!-- What We Offer Section -->
<section class="custom-body">
  <div class="section-intro">
    <h2>What we offer</h2>
    <h1>Our Platform</h1>
    <p>Explore how Avalance can help you to assess security controls continuously.</p>
  </div>

  

  <div class="course-layout-wrapper">
    <!-- Left Side Image -->
    <div class="course-image">
      <img src="{{asset('public/Frontend-asset/asset/image/course/course.png')}}" alt="Platform Image" />
    </div>

    <!-- Right Side Cards -->
    <div class="course-container">
      <div class="course-card active" onclick="activateCard(this)">
        <span class="course-number">01.</span>
        <div class="course-title">MERN Stack</div>
        <p class="course-description">Blocks infected website tracking programs and annoying elements.</p>
      </div>

      <div class="course-card" onclick="activateCard(this)">
        <span class="course-number">02.</span>
        <div class="course-title">PHP</div>
        <p class="course-description">Server-side scripting language for dynamic websites.</p>
      </div>

      <div class="course-card" onclick="activateCard(this)">
        <span class="course-number">03.</span>
        <div class="course-title">Java</div>
        <p class="course-description">Object-oriented language used in web and mobile apps.</p>
      </div>

      <div class="course-card" onclick="activateCard(this)">
        <span class="course-number">04.</span>
        <div class="course-title">Node.js</div>
        <p class="course-description">JavaScript runtime built on Chrome's V8 engine.</p>
      </div>

      <div class="course-card" onclick="activateCard(this)">
        <span class="course-number">05.</span>
        <div class="course-title">Python</div>
        <p class="course-description">Popular language for web and data development.</p>
      </div>
    </div>
  </div>
</section>



<section class="programming-section">
  <div class="programming-content">
    <h2>What you will get</h2>
    <p>Take your Courses to the next level with <strong>09</strong> accessible premium extensions & different features</p>

    <div class="programming-grid">
      <div class="programming-card light-blue">
        <img src="https://cdn-icons-png.flaticon.com/512/733/733593.png" alt="HubSpot" />
        <h3>Hubspot Contacts Sync</h3>
        <p>Transfer contacts information between MailChimp</p>
        <a href="#" class="programming-btn">Learn More</a>
      </div>

      <div class="programming-card light-yellow">
        <img src="https://cdn-icons-png.flaticon.com/512/5968/5968847.png" alt="Mailchimp" />
        <h3>Mailchimp Contacts Sync</h3>
        <p>Transfer contacts information between MailChimp</p>
        <a href="#" class="programming-btn">Learn More</a>
      </div>

      <div class="programming-card light-pink">
        <img src="https://cdn-icons-png.flaticon.com/512/873/873107.png" alt="Salesforce" />
        <h3>Salesforce Contacts Sync</h3>
        <p>Transfer contacts information between MailChimp</p>
        <a href="#" class="programming-btn">Learn More</a>
      </div>

      <div class="programming-card light-green">
        <img src="https://cdn-icons-png.flaticon.com/512/873/873120.png" alt="Zendesk" />
        <h3>Zendesk Integration</h3>
        <p>Transfer contacts information between MailChimp</p>
        <a href="#" class="programming-btn">Learn More</a>
      </div>
    </div>
  </div>
</section>




<!-- Popular Courses Section with SVG Light Effect -->
<section class="popular-courses-section">
  
  <!-- Reflecting Light SVG -->
  <svg class="reflect-light" viewBox="0 0 800 400">
    <defs>
      <linearGradient id="lightGradient" x1="0" y1="0" x2="1" y2="1">
        <stop offset="0%" stop-color="#ffffff" stop-opacity="0.4" />
        <stop offset="100%" stop-color="#ffffff" stop-opacity="0" />
      </linearGradient>
    </defs>
    <rect width="800" height="400" fill="url(#lightGradient)">
      <animate attributeName="x" from="-800" to="800" dur="10s" repeatCount="indefinite" />
    </rect>
  </svg>

  <div class="popular-courses-content">
    <h2>Popular Courses</h2>
    <p>Explore the top courses most in demand</p>

    <div class="popular-courses-grid">
      <div class="popular-card">
        <div class="course-icon">
          <img src="https://cdn-icons-png.flaticon.com/512/919/919831.png" alt="MERN Stack" />
        </div>
        <div class="course-info">
          <h3>MERN Stack</h3>
          <p>Blocks infected website tracking programs and annoying ads.</p>
          <a href="{{ url('/mernstack') }}" class="learn-more-btn">Learn More</a>
        </div>
      </div>
      <div class="popular-card">
        <div class="course-icon">
          <img src="https://cdn-icons-png.flaticon.com/512/5968/5968332.png" alt="PHP" />
        </div>
        <div class="course-info">
          <h3>PHP</h3>
          <p>Server-side scripting made simple and powerful.</p>
          <a href="{{ url('/php') }}" class="learn-more-btn">Learn More</a>
        </div>
      </div>
      <div class="popular-card">
        <div class="course-icon">
          <img src="https://cdn-icons-png.flaticon.com/512/226/226777.png" alt="Java" />
        </div>
        <div class="course-info">
          <h3>Java</h3>
          <p>Object-oriented programming for scalable applications.</p>
          <a href="{{ url('/java') }}" class="learn-more-btn">Learn More</a>
        </div>
      </div>
      <div class="popular-card">
        <div class="course-icon">
          <img src="https://cdn-icons-png.flaticon.com/512/919/919825.png" alt="NodeJS" />
        </div>
        <div class="course-info">
          <h3>NodeJS</h3>
          <p>Fast backend development with JavaScript runtime.</p>
          <a href="{{ url('/nodejs') }}" class="learn-more-btn">Learn More</a>
        </div>
      </div>
      <div class="popular-card">
        <div class="course-icon">
          <img src="https://cdn-icons-png.flaticon.com/512/5968/5968350.png" alt="Python" />
        </div>
        <div class="course-info">
          <h3>Python</h3>
          <p>High-level programming with clear and powerful syntax.</p>
          <a href="{{ url('/python') }}" class="learn-more-btn">Learn More</a>
        </div>
      </div>
      <div class="popular-card">
        <div class="course-icon">
          <img src="https://cdn-icons-png.flaticon.com/512/732/732212.png" alt="MEAN Stack" />
        </div>
        <div class="course-info">
          <h3>MEAN Stack</h3>
          <p>Full-stack JavaScript with MongoDB, Express, Angular & Node.</p>
          <a href="{{ url('/meanstack') }}" class="learn-more-btn">Learn More</a>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
 