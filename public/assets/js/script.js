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

  // 2. Teacher & Student Sidebar Toggle (Desktop & Mobile with Smooth Animation)
  const sidebarToggle = document.getElementById("sidebarToggle");
  const sidebar = document.getElementById("teacherSidebar");
  const backdrop = document.getElementById("sidebarBackdrop");
  const shell = document.querySelector(".teacher-shell");
  if (sidebarToggle && sidebar && shell) {
    const STORAGE_KEY = "edulearn_sidebar_collapsed";
    const isMobile = () => window.matchMedia("(max-width: 960px)").matches;

    const updateAria = () => {
      const expanded = isMobile()
        ? sidebar.classList.contains("open")
        : !shell.classList.contains("sidebar-collapsed");
      sidebarToggle.setAttribute("aria-expanded", String(expanded));
      sidebarToggle.setAttribute(
        "aria-label",
        expanded ? "Sembunyikan menu sidebar" : "Tampilkan menu sidebar"
      );
      sidebarToggle.setAttribute(
        "title",
        expanded ? "Sembunyikan sidebar" : "Tampilkan sidebar"
      );
    };

    try {
      if (!isMobile() && localStorage.getItem(STORAGE_KEY) === "1") {
        shell.classList.add("no-transition");
        shell.classList.add("sidebar-collapsed");
        shell.offsetHeight;
        shell.classList.remove("no-transition");
      }
    } catch (e) {}
    updateAria();

    const closeMobileSidebar = () => {
      sidebar.classList.remove("open");
      if (backdrop) backdrop.classList.remove("show");
      updateAria();
    };

    sidebarToggle.addEventListener("click", () => {
      if (isMobile()) {
        const isOpen = sidebar.classList.toggle("open");
        if (backdrop) backdrop.classList.toggle("show", isOpen);
        updateAria();
      } else {
        const isCollapsed = shell.classList.toggle("sidebar-collapsed");
        try {
          localStorage.setItem(STORAGE_KEY, isCollapsed ? "1" : "0");
        } catch (e) {}
        updateAria();
      }
    });

    if (backdrop) backdrop.addEventListener("click", closeMobileSidebar);

    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && isMobile() && sidebar.classList.contains("open")) {
        closeMobileSidebar();
      }
    });

    window.addEventListener("resize", () => {
      if (!isMobile() && sidebar.classList.contains("open")) {
        closeMobileSidebar();
      }
      updateAria();
    });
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

  // 8. Generate / Regenerate Unique Class Code (Pengajar - tambah_mapel.php)
  const generateClassCode = () => {
    const letters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    const alphaNum = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
    let prefix = "";
    let suffix = "";
    for (let i = 0; i < 3; i++) {
      prefix += letters.charAt(Math.floor(Math.random() * letters.length));
    }
    for (let i = 0; i < 4; i++) {
      suffix += alphaNum.charAt(Math.floor(Math.random() * alphaNum.length));
    }
    return prefix + "-" + suffix;
  };

  document.querySelectorAll("[data-regenerate-code]").forEach((btn) => {
    const selector = btn.getAttribute("data-regenerate-code");
    const targetInput = selector ? document.querySelector(selector) : null;
    if (!targetInput) return;

    // Generate kode acak unik saat halaman dimuat
    targetInput.value = generateClassCode();

    btn.addEventListener("click", () => {
      const newCode = generateClassCode();
      targetInput.value = newCode;
      showToast("Kode kelas baru dibuat: " + newCode);
    });
  });

  // 9. Copy Class Code to Clipboard (Pengajar - mapel.php)
  const copyToClipboard = async (text) => {
    if (navigator.clipboard && window.isSecureContext) {
      await navigator.clipboard.writeText(text);
      return;
    }
    const helper = document.createElement("textarea");
    helper.value = text;
    helper.setAttribute("readonly", "");
    helper.style.position = "fixed";
    helper.style.opacity = "0";
    document.body.appendChild(helper);
    helper.select();
    document.execCommand("copy");
    document.body.removeChild(helper);
  };

  document.querySelectorAll("[data-copy-code]").forEach((btn) => {
    btn.addEventListener("click", async () => {
      const code = btn.getAttribute("data-copy-code");
      if (!code) return;
      try {
        await copyToClipboard(code);
        const label = btn.querySelector("span");
        const originalText = label ? label.textContent : "";
        btn.classList.add("copied");
        if (label) label.textContent = "Tersalin";
        showToast("Kode kelas berhasil disalin");
        clearTimeout(btn._copyTimer);
        btn._copyTimer = setTimeout(() => {
          btn.classList.remove("copied");
          if (label && originalText) label.textContent = originalText;
        }, 1800);
      } catch (err) {
        showToast("Gagal menyalin kode kelas.");
      }
    });
  });

  // 10. Focus & Submit Join Class Form (Siswa - mapel.php)
  const focusJoinClassBtn = document.getElementById("focusJoinClassBtn");
  const joinClassPanel = document.getElementById("joinClassPanel");
  const joinClassForm = document.getElementById("joinClassForm");
  const joinCodeInput = document.getElementById("kode_kelas_gabung");

  if (focusJoinClassBtn && joinClassPanel && joinCodeInput) {
    focusJoinClassBtn.addEventListener("click", () => {
      joinClassPanel.scrollIntoView({ behavior: "smooth", block: "center" });
      setTimeout(() => joinCodeInput.focus(), 200);
    });
  }

  if (joinCodeInput) {
    joinCodeInput.addEventListener("input", () => {
      const start = joinCodeInput.selectionStart;
      const end = joinCodeInput.selectionEnd;
      joinCodeInput.value = joinCodeInput.value.toUpperCase();
      if (typeof start === "number" && typeof end === "number") {
        joinCodeInput.setSelectionRange(start, end);
      }
    });
  }

  if (joinClassForm && joinCodeInput) {
    joinClassForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const code = joinCodeInput.value.trim().toUpperCase();
      joinCodeInput.value = code;
      if (!code) {
        showToast("Silakan masukkan kode kelas terlebih dahulu.");
        joinCodeInput.focus();
        return;
      }
      showToast(
        "Berhasil bergabung ke kelas dengan kode " + code + " (Mode Frontend)",
      );
      joinClassForm.reset();
    });
  }
});
