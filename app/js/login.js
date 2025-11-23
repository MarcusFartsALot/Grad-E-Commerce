document.addEventListener("DOMContentLoaded", () => {
  const formPopup = document.querySelector(".login-form");
  const signupLink = document.getElementById("signup-link");
  const loginLink = document.getElementById("login-link");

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
});