/**
 * MoodMate — Main Application JavaScript
 * Theme toggle, emoji selection, slider, form validation, flash auto-dismiss, hamburger menu.
 */

document.addEventListener("DOMContentLoaded", () => {
  initThemeToggle();
  initEmojiSelection();
  initIntensitySlider();
  initFlashAutoDismiss();
  initHamburgerMenu();
});

/* ========== Theme Toggle (Dark/Light Mode) ========== */
function initThemeToggle() {
  const toggle = document.getElementById("themeToggle");
  if (!toggle) return;

  const savedTheme = localStorage.getItem("moodmate-theme") || "light";
  document.documentElement.setAttribute("data-theme", savedTheme);
  updateThemeIcon(savedTheme);

  toggle.addEventListener("click", () => {
    const current = document.documentElement.getAttribute("data-theme");
    const next = current === "dark" ? "light" : "dark";
    document.documentElement.setAttribute("data-theme", next);
    localStorage.setItem("moodmate-theme", next);
    updateThemeIcon(next);
  });
}

function updateThemeIcon(theme) {
  const icon = document.querySelector(".theme-icon");
  if (icon) {
    icon.textContent = theme === "dark" ? "☀️" : "🌙";
  }
}

/* ========== Emoji Selection ========== */
function initEmojiSelection() {
  const emojiBtns = document.querySelectorAll(".emoji-btn");
  const moodInput = document.getElementById("moodLevelInput");
  const submitBtn = document.getElementById("submitMood");

  if (!emojiBtns.length || !moodInput) return;

  emojiBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      // Remove previous selection
      emojiBtns.forEach((b) => b.classList.remove("selected"));
      // Set new selection
      btn.classList.add("selected");
      moodInput.value = btn.dataset.mood;

      // Enable the submit button
      if (submitBtn) {
        submitBtn.disabled = false;
      }

      // Add a little bounce animation
      btn.style.animation = "none";
      btn.offsetHeight; // Reflow
      btn.style.animation = "";
    });
  });
}

/* ========== Intensity Slider ========== */
function initIntensitySlider() {
  const slider = document.getElementById("intensity");
  const display = document.getElementById("intensityValue");

  if (!slider || !display) return;

  slider.addEventListener("input", () => {
    display.textContent = slider.value;
  });
}

/* ========== Flash Auto-Dismiss ========== */
function initFlashAutoDismiss() {
  const flash = document.getElementById("flashMessage");
  if (!flash) return;

  setTimeout(() => {
    flash.style.transition = "opacity 0.5s ease, transform 0.5s ease";
    flash.style.opacity = "0";
    flash.style.transform = "translateX(-50%) translateY(-20px)";
    setTimeout(() => flash.remove(), 500);
  }, 4000);
}

/* ========== Hamburger Menu ========== */
function initHamburgerMenu() {
  const hamburger = document.getElementById("navHamburger");
  const navLinks = document.getElementById("navLinks");

  if (!hamburger || !navLinks) return;

  hamburger.addEventListener("click", () => {
    navLinks.classList.toggle("open");
  });

  // Close menu when clicking outside
  document.addEventListener("click", (e) => {
    if (!hamburger.contains(e.target) && !navLinks.contains(e.target)) {
      navLinks.classList.remove("open");
    }
  });
}
