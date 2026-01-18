@extends('Frontend.layouts.main')

@section('main-container')

<!-- blog banner section -->
<section>
  <div class="blog-banner">
    <div class="blog-banner-text">
      <h1>Read our Blogs</h1>
      <a href="index.html"><span class="blur-text">Home</span> / Blog Grid Classic</a>
    </div>
  </div>
</section>



<section class="nblog-image-row">
  <div class="nblog-image-container">
    <img src="{{asset('public/Frontend-asset/asset/image/blogs/data science.jpg')}}" alt="Image 1" />
    <div class="nblog-image-title">DATA SCIENCE</div>
  </div>
  <div class="nblog-image-container">
    <img src="{{asset('public/Frontend-asset/asset/image/blogs/summer.jpg')}}" alt="Image 2" />
    <div class="nblog-image-title">SUMMER TRAINING</div>
  </div>
  <div class="nblog-image-container">
    <img src="{{asset('public/Frontend-asset/asset/image/blogs/web development.jpg')}}" alt="Image 3" />
    <div class="nblog-image-title">DEVELOPMENT</div>
  </div>
  <div class="nblog-image-container">
    <img src="{{asset('public/Frontend-asset/asset/image/blogs/managment.jpg')}}" alt="Image 4" />
    <div class="nblog-image-title">MANAGEMENT</div>
  </div>
  <div class="nblog-image-container">
    <img src="{{asset('public/Frontend-asset/asset/image/blogs/al &ml.jpg')}}" alt="Image 5" />
    <div class="nblog-image-title">AI & ML</div>
  </div>
</section>


<div class="card-section">
  <div class="card">
    <span class="corner-arrow">➔</span>
    <img src="{{asset('public/Frontend-asset/asset/image/blogs/data science.jpg')}}" alt="Card Image 1" />
    <div class="card-content">
      <span>DATA SCIENCE</span>
    </div>
    <h3 style="color: rgb(248, 247, 245);">Diverse Programming Languages for Data Science</h3>
  </div>

  <div class="card">
    <span class="corner-arrow">➔</span>
    <img src="{{asset('public/Frontend-asset/asset/image/blogs/summer.jpg')}}" alt="Card Image 2" />
    <div class="card-content">
      <span>SUMMER TRAINING</span>
    </div>
     <h3>Explore Career-Oriented Summer Training Programs</h3>
  </div>

  <div class="card">
    <span class="corner-arrow">➔</span>
    <img src="{{asset('public/Frontend-asset/asset/image/blogs/web development.jpg')}}" alt="Card Image 3" />
    <div class="card-content">
      <span>WEB DEVELOPMENT</span>
    </div>
        <h3>Modern Web Development Trends in 2025</h3>
  </div>
</div>




<section class="nblog-training-section">
  

  <div class="nblog-training-container">
    <!-- Left: Blog-style Content -->
    <div class="nblog-left-content">
      <div class="nblog-post-card">
        <h2>Top Difference Between C and C++ Programming [New Guide 2025]</h2>
        <p class="nblog-meta">By admin / Uncategorized / February 4, 2025 / 9 min read</p>
        <p>Discover the key differences between C and C++ programming in this comprehensive 2025 guide...</p>
        <a href="#" class="nblog-read-more">Read More</a>
      </div>

      <div class="nblog-post-card">
        <h2>Guide to Data Warehouse: Meaning | Types | Tools | Examples</h2>
        <p class="nblog-meta">By admin / Uncategorized / February 3, 2025 / 9 min read</p>
        <p>Learn everything about data warehouses. From definitions to tools and real-world examples...</p>
        <a href="#" class="nblog-read-more">Read More</a>
      </div>

      <div class="nblog-post-card">
        <h2>Complete Guide to Wireless Network Security – Tips to Protect Your Data</h2>
        <p class="nblog-meta">By admin / Uncategorized / February 1, 2025 / 11 min read</p>
        <p>Learn essential tips to safeguard your wireless network from cyber threats...</p>
        <a href="#" class="nblog-read-more">Read More</a>
      </div>
    </div>

    <!-- Right: Image and Recent Posts -->
    <div class="nblog-right-content">
      <div class="nblog-training-box">
        <h3>MEAN STACK Training April 2025</h3>
        <img src="image/mern.png" alt="Mean Stack Training" />
        <button class="nblog-enroll-btn">Enroll Now</button>
      </div>

      <div class="nblog-recent-posts">
        <h3>Recent Posts</h3>
        <ul>
          <li>Electronic vs Electrical Engineering: A Comparison</li>
          <li>Top Applications of Machine Learning in Healthcare</li>
          <li>Top Difference Between C and C++ Programming</li>
          <li>Guide to Data Warehouse</li>
          <li>Guide to Wireless Network Security</li>
        </ul>
      </div>
    </div>
  </div>

 
</section>

 
@endsection