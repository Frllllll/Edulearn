/* =========================================================
   EduLearn — Landing Page Interactions (Frontend Only)
   No backend calls, no tilt, no parallax, no scroll-jacking.
   ========================================================= */
document.addEventListener("DOMContentLoaded", () => {
  // 1. Mobile Navigation Toggle
  const navToggle = document.getElementById("navToggle");
  const mainNav = document.getElementById("mainNav");
  if (navToggle && mainNav) {
    const closeNav = () => {
      mainNav.classList.remove("open");
      navToggle.setAttribute("aria-expanded", "false");
    };

    navToggle.addEventListener("click", () => {
      const isOpen = mainNav.classList.toggle("open");
      navToggle.setAttribute("aria-expanded", String(isOpen));
    });

    mainNav.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", () => {
        if (window.matchMedia("(max-width: 991px)").matches) {
          closeNav();
        }
      });
    });

    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && mainNav.classList.contains("open")) {
        closeNav();
        navToggle.focus();
      }
    });
  }

  // 2. Portal Dropdown Toggle
  const portalDropdown = document.getElementById("portalDropdown");
  const portalTrigger = document.getElementById("portalTrigger");
  if (portalDropdown && portalTrigger) {
    portalTrigger.addEventListener("click", (e) => {
      e.stopPropagation();
      const isOpen = portalDropdown.classList.toggle("open");
      portalTrigger.setAttribute("aria-expanded", String(isOpen));
    });

    document.addEventListener("click", (e) => {
      if (!portalDropdown.contains(e.target)) {
        portalDropdown.classList.remove("open");
        portalTrigger.setAttribute("aria-expanded", "false");
      }
    });

    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && portalDropdown.classList.contains("open")) {
        portalDropdown.classList.remove("open");
        portalTrigger.setAttribute("aria-expanded", "false");
        portalTrigger.focus();
      }
    });
  }

  // 3. Header Search Drawer + Live Filter (Fitur Kami & FAQ)
  const searchToggle = document.getElementById("searchToggle");
  const searchDrawer = document.getElementById("searchDrawer");
  const searchForm = document.getElementById("landingSearchForm");
  const searchInput = document.getElementById("landingSearchInput");
  const searchItems = Array.from(document.querySelectorAll("[data-search-item]"));
  const searchEmptyNote = document.getElementById("searchEmptyNote");

  const applySearchFilter = () => {
    const query = searchInput ? searchInput.value.trim().toLowerCase() : "";
    let visibleCount = 0;

    searchItems.forEach((item) => {
      const text = item.textContent.toLowerCase();
      const show = !query || text.includes(query);
      item.hidden = !show;
      if (show) visibleCount++;
    });

    if (searchEmptyNote) {
      searchEmptyNote.classList.toggle("show", Boolean(query) && visibleCount === 0);
    }
  };

  if (searchToggle && searchDrawer) {
    searchToggle.addEventListener("click", () => {
      const isOpen = searchDrawer.classList.toggle("open");
      searchToggle.setAttribute("aria-expanded", String(isOpen));
      if (isOpen && searchInput) {
        searchInput.focus();
      }
    });
  }

  if (searchForm && searchInput) {
    searchInput.addEventListener("input", applySearchFilter);
    searchForm.addEventListener("submit", (e) => {
      e.preventDefault();
      applySearchFilter();
      const target = searchItems.find((el) => !el.hidden);
      if (target) {
        target.scrollIntoView({ behavior: "smooth", block: "center" });
      }
    });
  }

  document.querySelectorAll("[data-reset-search]").forEach((el) => {
    el.addEventListener("click", () => {
      if (searchInput) searchInput.value = "";
      applySearchFilter();
    });
  });

  // 4. FAQ Accordion
  const faqItems = Array.from(document.querySelectorAll("[data-faq-item]"));
  faqItems.forEach((item) => {
    const trigger = item.querySelector(".faq-trigger");
    const panel = item.querySelector(".faq-panel");
    if (!trigger || !panel) return;

    trigger.addEventListener("click", () => {
      const willOpen = !item.classList.contains("open");
      faqItems.forEach((other) => {
        other.classList.remove("open");
        const otherBtn = other.querySelector(".faq-trigger");
        if (otherBtn) otherBtn.setAttribute("aria-expanded", "false");
      });
      item.classList.toggle("open", willOpen);
      trigger.setAttribute("aria-expanded", String(willOpen));
    });
  });

  // 5. Newsletter Form Feedback (Frontend only, no backend request)
  const newsletterForm = document.getElementById("newsletterForm");
  const newsletterEmail = document.getElementById("newsletterEmail");
  const newsletterFeedback = document.getElementById("newsletterFeedback");
  if (newsletterForm && newsletterEmail && newsletterFeedback) {
    newsletterForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const value = newsletterEmail.value.trim();
      if (!value || !newsletterEmail.checkValidity()) {
        newsletterFeedback.textContent = "Mohon masukkan alamat email yang valid.";
        newsletterEmail.focus();
        return;
      }
      newsletterFeedback.textContent =
        "Terima kasih! Email " + value + " telah terdaftar untuk info terbaru EduLearn.";
      newsletterForm.reset();
    });
  }
});
