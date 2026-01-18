
document
.getElementById("menu-toggle")
.addEventListener("click", function () {
  document.getElementById("sidebar").style.left = "0";
});
document
.getElementById("close-sidebar")
.addEventListener("click", function () {
  document.getElementById("sidebar").style.left = "-250px";
});

document
.getElementById("course-toggle")
.addEventListener("click", function (e) {
  e.preventDefault();
  let submenu = this.nextElementSibling;
  submenu.style.display =
    submenu.style.display === "block" ? "none" : "block";
});

document.addEventListener("DOMContentLoaded", function () {
let dropdownToggles = document.querySelectorAll("course-toggle");

dropdownToggles.forEach(function (toggle) {
  let dropdownMenu = toggle.nextElementSibling;

  toggle.addEventListener("click", function (e) {
    e.preventDefault();





    // Close all other dropdowns
    document.querySelectorAll(".dropdown-menu").forEach((menu) => {
      if (menu !== dropdownMenu) {
        menu.classList.remove("show-dropdown");
      }
    });

    // Toggle the clicked dropdown
    dropdownMenu.classList.toggle("show-dropdown");
  });

  // Close dropdown if clicked outside
  document.addEventListener("click", function (e) {
    if (
      !toggle.contains(e.target) &&
      !dropdownMenu.contains(e.target)
    ) {
      dropdownMenu.classList.remove("show-dropdown");
    }
  });
});
});

// Wait for the DOM to load
document.addEventListener("DOMContentLoaded", function () {
  // Get all dropdown toggle elements
  const dropdownToggles = document.querySelectorAll(".dropdown-toggle");

  dropdownToggles.forEach(function (toggle) {
    const dropdownMenu = toggle.nextElementSibling; // Assuming <ul> is the next element after <a> (the dropdown menu)

    // Toggle dropdown on click
    toggle.addEventListener("click", function (e) {
      e.preventDefault(); // Prevent default action

      // Close all other dropdowns
      document.querySelectorAll(".dropdown-menu").forEach((menu) => {
        if (menu !== dropdownMenu) {
          menu.classList.remove("show-dropdown");
        }
      });

      // Toggle the clicked dropdown
      dropdownMenu.classList.toggle("show-dropdown");
    });

    // Close dropdown if clicked outside
    document.addEventListener("click", function (e) {
      if (!toggle.contains(e.target) && !dropdownMenu.contains(e.target)) {
        dropdownMenu.classList.remove("show-dropdown");
      }
    });
  });
});











// scroll to top button

const scrollToTopBtn = document.getElementById("scrollToTop");
        
window.onscroll = function () {
    if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
        scrollToTopBtn.style.display = "flex";
    } else {
        scrollToTopBtn.style.display = "none";
    }
};

function scrollToTop() {
    window.scrollTo({ top: 0, behavior: "smooth" });
}


  const cursor = document.querySelector('.custom-cursor');

  document.addEventListener('mousemove', (e) => {
    cursor.style.transform = `translate(${e.clientX - 15}px, ${e.clientY - 15}px)`;
  });


  

  // counter 

  const counters = document.querySelectorAll('.counter-number');

  counters.forEach(counter => {
    const updateCount = () => {
      const target = +counter.getAttribute('data-target');
      const current = +counter.innerText.replace(/\D/g, '');
      const increment = Math.ceil(target / 100);

      if (current < target) {
        counter.innerText = `${current + increment}${counter.innerText.includes('%') ? '%' : '+'}`;
        setTimeout(updateCount, 20);
      } else {
        counter.innerText = `${target}${counter.innerText.includes('%') ? '%' : '+'}`;
      }
    };

    updateCount();
  });


// Scroll to section logic testmonials
document.addEventListener("DOMContentLoaded", function () {
  // Initialize Swiper
  var swiper = new Swiper(".testimonial-swiper", {
    loop: true,
    spaceBetween: 30, // spacing between cards
    autoplay: {
      delay: 10000, // slides change every 10 seconds
      disableOnInteraction: false,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    breakpoints: {
      768: { slidesPerView: 2 },
      1024: { slidesPerView: 3 },
    },
  });
});



// Scroll to faq section in home page

document.addEventListener("DOMContentLoaded", function () {
  const faqCards = document.querySelectorAll(".faq-card");

  faqCards.forEach(card => {
    card.querySelector(".faq-question").addEventListener("click", () => {
      // Close all other cards
      faqCards.forEach(el => {
        if (el !== card) {
          el.classList.remove("active");
        }
      });

      // Toggle current card
      card.classList.toggle("active");
    });
  });
});



// Slider section logic for about page
 document.addEventListener("DOMContentLoaded", function () {
    const timeline = document.getElementById("timeline");
    const cards = document.querySelectorAll(".timeline-card");
    let index = 0;

    function scrollToCard(i) {
      const cardWidth = cards[0].offsetWidth + 30;
      timeline.scrollTo({
        left: i * cardWidth,
        behavior: "smooth"
      });
    }

    setInterval(() => {
      index = (index + 1) % cards.length;
      scrollToCard(index);
    }, 5000);
  });
  






    // Scroll animation logic
    window.addEventListener('scroll', function () {
      const section = document.getElementById('certSection');
      const position = section.getBoundingClientRect().top;
      const screenPosition = window.innerHeight / 1.3;

      if (position < screenPosition) {
        section.classList.add('visible');
      }
    });




// testmonials  slider logic

  let currentIndex = 0;
  const slides = document.getElementById("slides");
  const dots = document.querySelectorAll(".dot");
  const totalSlides = document.querySelectorAll(".testimonial-card").length;
  const cardsPerView = 1; // Show 1 card at a time
  const totalViews = Math.ceil(totalSlides / cardsPerView);

  function showSlide(index) {
    if (index >= totalViews) index = 0;
    if (index < 0) index = totalViews - 1;
    currentIndex = index;

    const offset = -index * 100;
    slides.style.transform = `translateX(${offset}%)`;

    dots.forEach(dot => dot.classList.remove("active"));
    if (dots[index]) dots[index].classList.add("active");
  }

  function currentSlide(index) {
    showSlide(index);
  }

  // Auto-slide
  setInterval(() => {
    currentIndex = (currentIndex + 1) % totalViews;
    showSlide(currentIndex);
  }, 4000); // change every 4 seconds







  // FAQ section logic





document.addEventListener("DOMContentLoaded", function () {
    const img = document.querySelector(".faq-image img");

    const observer = new IntersectionObserver(
      (entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add("animate-slide");
            observer.unobserve(entry.target); // Animate only once
          }
        });
      },
      {
        threshold: 0.5, // Trigger when 50% of the image is visible
      }
    );

    if (img) {
      observer.observe(img);
    }
  });


  const headers = document.querySelectorAll('.accordion-header');

headers.forEach(header => {
  header.addEventListener('click', () => {
    const item = header.parentElement;
    const content = item.querySelector('.accordion-content');
    const isActive = item.classList.contains('active');

    // Optional: close all others
    document.querySelectorAll('.accordion-item').forEach(i => {
      i.classList.remove('active');
      i.querySelector('.accordion-content').style.display = 'none';
    });

    if (!isActive) {
      item.classList.add('active');
      content.style.display = 'block';
    }
  });
});





































// Card slider logic
 const cards = document.getElementById("card-slider");
  const cardElements = document.querySelectorAll(".card");

  let cIndex = 0;
  const totalCards = cardElements.length;
  const intervalTime = 2000; // 2 seconds

  function goToSlide(index) {
    const cardWidth = cardElements[0].offsetWidth + 30; // adjust based on your margin/gap
    cards.style.transform = `translateX(-${cardWidth * index}px)`;
  }

  function autoSlide() {
    cIndex = (cIndex + 1) % totalCards;
    goToSlide(cIndex);
  }

  setInterval(autoSlide, intervalTime);




 AOS.init();
 