

// login btn
let loginForm = document.querySelector(".login-form");

document.querySelector("#login-btn").onclick = () => {
  loginForm.classList.toggle("active");
 
};



function loginUser() {
  let email = document.getElementById("email").value;
  let password = document.getElementById("password").value;

  fetch("login.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "email=" + email + "&password=" + password
  })
  .then(response => response.text())
  .then(data => {
      if (data === "success") {
          window.location.href = "user_dashboard.php"; // Redirect after login
      } else if (data === "wrong_password") {
          alert("Incorrect password!");
      } else if (data === "no_account") {
          alert("No account found. Please register.");
      }
  });
}





function registerUser() {
  let email = document.getElementById("register-email").value;
  let password = document.getElementById("register-password").value;

  fetch("register.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "email=" + email + "&password=" + password
  })
  .then(response => response.text())
  .then(data => {
      if (data === "success") {
          alert("Registration successful! Please login.");
          window.location.href = "index.php"; // Redirect to login page
      } else if (data === "exists") {
          alert("Account already exists.");
      } else {
          alert("Registration failed. Try again.");
      }
  });
}

// swiper for aboutus section
var swiper = new Swiper(".aboutus-slider", {
  loop: true,
  spaceBetween: 20,

  autoplay: {
    delay: 7500,
    disableOnInteraction: false,
  },
  
 
  breakpoints: {
    0: {
      slidesPerView: 1,
    },
    768: {
      slidesPerView: 2,
    },
    1020: {
      slidesPerView: 3,
    },
  },
});

//swiper for myguide section
var swiper = new Swiper(".myguide-slider", {
  loop: true,
  spaceBetween: 20,

  autoplay: {
    delay: 7500,
    disableOnInteraction: false,
  },
  
 
  breakpoints: {
    0: {
      slidesPerView: 1,
    },
    768: {
      slidesPerView: 2,
    },
    1020: {
      slidesPerView: 3,
    },
  },
});

// swiper for review section
var swiper = new Swiper(".review-slider", {
  loop: true,
  spaceBetween: 20,

  autoplay: {
    delay: 7500,
    disableOnInteraction: false,
  },
  breakpoints: {
    0: {
      slidesPerView: 1,
    },
    768: {
      slidesPerView: 2,
    },
    1020: {
      slidesPerView: 3,
    },
  },
});
