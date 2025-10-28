const menuToggle = document.getElementById("menu-toggle");
const navLinks = document.getElementById("nav-links");
const themeToggle = document.getElementById("theme-toggle");
const body = document.body;

menuToggle.addEventListener("click", () => {
  navLinks.classList.toggle("show");
});

themeToggle.addEventListener("click", () => {
  body.classList.toggle("light");
  body.classList.toggle("dark");

  themeToggle.textContent = body.classList.contains("light") ? "☀️" : "🌙";
});



// Carousel functionality
const carousel = document.getElementById("carousel");
const slides = carousel.querySelectorAll(".movie-card");
const dotsContainer = document.getElementById("carousel-dots");
const prevBtn = document.getElementById("prevBtn");
const nextBtn = document.getElementById("nextBtn");

let currentIndex = 0;
let interval;

// Creează punctele (dots)
slides.forEach((_, index) => {
  const dot = document.createElement("button");
  if (index === 0) dot.classList.add("active");
  dot.addEventListener("click", () => {
    showSlide(index);
    resetInterval();
  });
  dotsContainer.appendChild(dot);
});

function showSlide(index) {
  slides.forEach((slide, i) => {
    slide.classList.toggle("active", i === index);
    dotsContainer.children[i].classList.toggle("active", i === index);
  });
  currentIndex = index;
}

function nextSlide() {
  const nextIndex = (currentIndex + 1) % slides.length;
  showSlide(nextIndex);
}

function prevSlide() {
  const prevIndex = (currentIndex - 1 + slides.length) % slides.length;
  showSlide(prevIndex);
}

function startInterval() {
  interval = setInterval(nextSlide, 5000);
}

function resetInterval() {
  clearInterval(interval);
  startInterval();
}

nextBtn.addEventListener("click", () => {
  nextSlide();
  resetInterval();
});

prevBtn.addEventListener("click", () => {
  prevSlide();
  resetInterval();
});

startInterval();


// Login/Logout functionality

const loginBtn = document.querySelector(".login-btn");

function updateLoginButton() {
  if (localStorage.getItem("loggedIn") === "true") {
    loginBtn.textContent = "Logout";
    loginBtn.classList.add("logout-btn");
    loginBtn.classList.remove("login-btn");
  } else {
    loginBtn.textContent = "Login";
    loginBtn.classList.add("login-btn");
    loginBtn.classList.remove("logout-btn");
  }
}

if (loginBtn) {
  updateLoginButton();

  loginBtn.addEventListener("click", () => {
    if (localStorage.getItem("loggedIn") === "true") {
      // Logout
      fetch("logout.php")
        .then(() => {
          localStorage.removeItem("loggedIn");
          updateLoginButton();
          window.location.href = "index.html";
        });
    } else {
      // Login
      window.location.href = "login.html";
    }
  });
}

// Add to watchlist functionality

const movieCards = document.querySelectorAll('.movie-card, .movie-card1, .movie-card2, .movie-card3');

movieCards.forEach(card => {
  card.addEventListener('click', function() {
  const movieId = this.id;

  if (!movieId) {
      console.error('Movie ID not found on card:', this);
      alert('Could not add to watchlist. Movie ID is missing.');
      return;
  }

  fetch('php/check_session.php')
  .then(response => response.json())
  .then(data => {
      if (data.loggedIn) {
        fetch('php/add_to_watchlist.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `movie_id=${encodeURIComponent(movieId)}`
        })
        .then(response => response.json())
        .then(watchlistData => {
            if (watchlistData.success) {
                alert(watchlistData.message);
            } else {
                alert('Error: ' + watchlistData.message);
            }
        })
        .catch(error => {
            console.error('Error adding to watchlist:', error);
            alert('An error occurred while adding to watchlist.');
        });
      } else {
          window.location.href = 'login.html';
      }
    })
    .catch(error => {
        console.error('Error checking session:', error);
        alert('An error occurred while checking login status.');
      });
    });
});

// See description functionality

function goToFilms() {
  window.location.href = "descriptions.php";
}
