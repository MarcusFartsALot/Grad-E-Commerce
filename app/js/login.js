document.addEventListener("DOMContentLoaded", () => {
  const formPopup = document.querySelector(".form-popup");
  const signupLink = document.getElementById("signup-link");
  const loginLink = document.getElementById("login-link");
  const closeBtn = formPopup.querySelector(".close-btn");

  // Switch to signup
  if (signupLink) {
    signupLink.addEventListener("click", (e) => {
      e.preventDefault();
      formPopup.classList.add("show-signup");
    });
  }

  // Switch back to login
  if (loginLink) {
    loginLink.addEventListener("click", (e) => {
      e.preventDefault();
      formPopup.classList.remove("show-signup");
    });
  }

  // Close popup (optional)
  if (closeBtn) {
    closeBtn.addEventListener("click", () => {
      formPopup.classList.remove("show-signup");
      document.body.classList.remove("show-popup");
    });
  }
});