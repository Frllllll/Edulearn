/* EduLearn — Frontend Interactions (No Backend Dependency) */
document.addEventListener("DOMContentLoaded", () => {
  // 1. Mobile Navigation Toggle (Landing Page & Student Header)
  const navToggle = document.getElementById("navToggle");
  const mainNav = document.getElementById("mainNav");
  if (navToggle && mainNav) {
    navToggle.addEventListener("click", () => {
      const isOpen = mainNav.classList.toggle("open");
      navToggle.setAttribute("aria-expanded", String(isOpen));
    });
  }

  // 2. Teacher Sidebar Toggle (Mobile)
  const sidebarToggle = document.getElementById("sidebarToggle");
  const sidebar = document.getElementById("teacherSidebar");
  const backdrop = document.getElementById("sidebarBackdrop");
  if (sidebarToggle && sidebar) {
    const closeSidebar = () => {
      sidebar.classList.remove("open");
      if (backdrop) backdrop.classList.remove("show");
      sidebarToggle.setAttribute("aria-expanded", "false");
    };
    sidebarToggle.addEventListener("click", () => {
      const isOpen = sidebar.classList.toggle("open");
      if (backdrop) backdrop.classList.toggle("show", isOpen);
      sidebarToggle.setAttribute("aria-expanded", String(isOpen));
    });
    if (backdrop) backdrop.addEventListener("click", closeSidebar);
  }

  // 3. Login Page Role Preview Router (Frontend Only)
  const loginForm = document.getElementById("loginForm");
  if (loginForm) {
    loginForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const roleSelect = document.getElementById("role");
      const role = roleSelect ? roleSelect.value : "siswa";
      if (role === "pengajar") {
        window.location.href = "index.php?page=pengajar/dashboard";
      } else {
        window.location.href = "index.php?page=siswa/dashboard";
      }
    });
  }

  // 4. Category / Status Filter Tabs (Landing, Materi, Tugas)
  const filterGroups = document.querySelectorAll("[data-filter-group]");
  filterGroups.forEach((group) => {
    const targetSelector = group.getAttribute("data-filter-group");
    const items = document.querySelectorAll(targetSelector);
    const buttons = group.querySelectorAll("[data-filter]");
    buttons.forEach((btn) => {
      btn.addEventListener("click", () => {
        buttons.forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");
        const val = btn.getAttribute("data-filter");
        items.forEach((item) => {
          const cat = item.getAttribute("data-category");
          item.style.display = val === "all" || cat === val ? "" : "none";
        });
      });
    });
  });

  // 5. Live Search Filter (Tables & Cards)
  document.querySelectorAll("[data-search-target]").forEach((input) => {
    const target = input.getAttribute("data-search-target");
    input.addEventListener("input", () => {
      const q = input.value.trim().toLowerCase();
      document.querySelectorAll(target).forEach((el) => {
        const text = el.textContent.toLowerCase();
        el.style.display = text.includes(q) ? "" : "none";
      });
    });
  });

  // 6. File Upload Zone Preview
  document.querySelectorAll(".upload-zone").forEach((zone) => {
    const input = zone.querySelector('input[type="file"]');
    const label = zone.querySelector(".upload-filename");
    if (!input) return;
    zone.addEventListener("click", () => input.click());
    input.addEventListener("change", () => {
      if (input.files && input.files.length > 0 && label) {
        label.textContent = "File dipilih: " + input.files[0].name;
      }
    });
  });

  // 7. Frontend Demo Form Submit Feedback (Toast)
  const showToast = (msg) => {
    let toast = document.getElementById("eduToast");
    if (!toast) {
      toast = document.createElement("div");
      toast.id = "eduToast";
      toast.className = "toast";
      toast.setAttribute("role", "status");
      document.body.appendChild(toast);
    }
    toast.textContent = msg;
    toast.classList.add("show");
    clearTimeout(toast._timer);
    toast._timer = setTimeout(() => toast.classList.remove("show"), 2800);
  };

  document.querySelectorAll("form[data-demo-submit]").forEach((form) => {
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      const msg =
        form.getAttribute("data-demo-submit") ||
        "Perubahan berhasil disimpan (Mode Frontend).";
      showToast(msg);
    });
  });

  document.querySelectorAll("[data-demo-action]").forEach((btn) => {
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      showToast(btn.getAttribute("data-demo-action"));
    });
  });
});
