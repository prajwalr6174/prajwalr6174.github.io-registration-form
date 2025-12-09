$(function () {
  const $body = $("body");
  const THEME_KEY = "registration-theme";

  // ---------- THEME TOGGLE ----------
  function applyStoredTheme() {
    const stored = localStorage.getItem(THEME_KEY);
    if (stored === "dark") {
      $body.addClass("dark-theme");
    } else {
      $body.removeClass("dark-theme");
    }
  }

  applyStoredTheme();

  $("#themeToggle").on("click", function () {
    $body.toggleClass("dark-theme");
    const isDark = $body.hasClass("dark-theme");
    localStorage.setItem(THEME_KEY, isDark ? "dark" : "light");
  });

  // ---------- CUSTOM CURSOR DOT ----------
  const cursorDot = document.getElementById("cursor-dot");
  document.addEventListener("mousemove", (e) => {
    const x = e.clientX;
    const y = e.clientY;
    cursorDot.style.transform = `translate(${x}px, ${y}px)`;
  });

  // Enlarge cursor slightly over buttons/inputs
  $(document).on("mouseenter", "button, input, select, textarea, a", function () {
    cursorDot.style.width = "22px";
    cursorDot.style.height = "22px";
  });

  $(document).on("mouseleave", "button, input, select, textarea, a", function () {
    cursorDot.style.width = "18px";
    cursorDot.style.height = "18px";
  });

  // ---------- SECTION REVEAL ON SCROLL ----------
  const sections = document.querySelectorAll(".form-section");

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("in-view");
        }
      });
    },
    { threshold: 0.15 }
  );

  sections.forEach((sec) => observer.observe(sec));

  // ---------- SIMPLE SUBMIT MESSAGE ----------
  $("#regForm").on("submit", function (e) {
    $("#msg").text("Submitting your application... ✨");
    // Add submitted class to body to show light background / confirmation styles
    document.body.classList.add("submitted");
    // briefly strengthen cursor glow
    cursorDot.style.background = "rgba(79,70,229,0.95)";
    setTimeout(() => { cursorDot.style.background = getComputedStyle(document.documentElement).getPropertyValue("--cursor-color") || "rgba(99,102,241,0.85)"; }, 1200);
    // Let form submit normally to PHP
    return true;
  });
});
