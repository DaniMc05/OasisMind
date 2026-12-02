window.addEventListener("scroll", () => {
  const header = document.getElementById("main-header");
  const heroWordmark = document.getElementById("hero-wordmark-img");

  if (window.scrollY > 60) {
    header.classList.add("scrolled");
    if (heroWordmark) {
      heroWordmark.style.opacity = "0";
      heroWordmark.style.transform = "translateY(-30px) scale(0.95)";
    }
  } else {
    header.classList.remove("scrolled");
    if (heroWordmark) {
      heroWordmark.style.opacity = "1";
      heroWordmark.style.transform = "translateY(0) scale(1)";
    }
  }
});

function togglePassword(inputId, iconElement) {
  const input = document.getElementById(inputId);
  const eyeOpen = `<svg viewBox="0 0 24 24" width="22" height="22" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>`;
  const eyeClosed = `<svg viewBox="0 0 24 24" width="22" height="22" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>`;

  if (input.type === "password") {
    input.type = "text";
    iconElement.innerHTML = eyeClosed;
  } else {
    input.type = "password";
    iconElement.innerHTML = eyeOpen;
  }
}