(() => {
  const doc = document.documentElement;
  const themeToggle = document.getElementById("theme-toggle");
  const themeToggleLabel = document.getElementById("theme-toggle-label");
  const openButtons = document.querySelectorAll("[data-modal]");
  const closeButtons = document.querySelectorAll("[data-close-modal]");
  const modalViewImage = document.getElementById("modal-view-image");

  function getTheme() {
    return doc.getAttribute("data-theme") === "dark" ? "dark" : "light";
  }

  function applyTheme(theme) {
    doc.setAttribute("data-theme", theme);
    try {
      localStorage.setItem("site-theme", theme);
    } catch (error) {
      // no-op: localStorage can be unavailable in strict contexts
    }
    if (themeToggleLabel) {
      const isRu = document.documentElement.lang === "ru";
      themeToggleLabel.textContent =
        theme === "dark"
          ? isRu
            ? "Тема: тёмная"
            : "Theme: dark"
          : isRu
          ? "Тема: светлая"
          : "Theme: light";
    }
  }

  if (themeToggle) {
    applyTheme(getTheme());
    themeToggle.addEventListener("click", () => {
      applyTheme(getTheme() === "dark" ? "light" : "dark");
    });
  }

  function closeAll() {
    document.querySelectorAll(".modal.is-open").forEach((modal) => {
      modal.classList.remove("is-open");
      modal.setAttribute("aria-hidden", "true");
    });
    document.body.style.overflow = "";
  }

  function openModalById(id) {
    const modal = document.getElementById(id);
    if (!modal) {
      return;
    }
    closeAll();
    modal.classList.add("is-open");
    modal.setAttribute("aria-hidden", "false");
    document.body.style.overflow = "hidden";
  }

  openButtons.forEach((button) => {
    button.addEventListener("click", () => {
      const target = button.getAttribute("data-modal");
      if (!target) {
        return;
      }

      if (target === "modal-view" && modalViewImage) {
        const image = button.getAttribute("data-image");
        if (image) {
          modalViewImage.src = image;
          modalViewImage.alt = "Case preview";
        }
      }

      openModalById(target);
    });
  });

  closeButtons.forEach((button) => {
    button.addEventListener("click", closeAll);
  });

  document.querySelectorAll(".modal").forEach((modal) => {
    modal.addEventListener("click", (event) => {
      if (event.target === modal) {
        closeAll();
      }
    });
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") {
      closeAll();
    }
  });
})();
