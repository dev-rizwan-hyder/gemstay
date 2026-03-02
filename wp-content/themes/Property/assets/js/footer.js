document.addEventListener("DOMContentLoaded", function () {
  // === Admin Login Modal ===
  const openBtn = document.getElementById("adminLoginBtn");
  const modal = document.getElementById("adminLoginModal");
  const closeBtn = document.getElementById("adminModalClose");

  if (openBtn && modal) {
    openBtn.addEventListener("click", () => {
      modal.style.display = "flex";
      modal.setAttribute("aria-hidden", "false");
      const userInput = modal.querySelector('input[name="log"]');
      if (userInput) userInput.focus();
    });
  }

  if (closeBtn && modal) {
    closeBtn.addEventListener("click", () => {
      modal.style.display = "none";
      modal.setAttribute("aria-hidden", "true");
    });
  }

  window.addEventListener("click", (e) => {
    if (modal && e.target === modal) {
      modal.style.display = "none";
      modal.setAttribute("aria-hidden", "true");
    }
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && modal && modal.style.display === "flex") {
      modal.style.display = "none";
      modal.setAttribute("aria-hidden", "true");
    }
  });

  // === Google Translate Transparency ===
  function makeGTranslateTransparent() {
    const iframe = document.querySelector(".goog-te-menu-frame");
    if (iframe) {
      try {
        const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
        if (iframeDoc) iframeDoc.body.style.background = "transparent";
      } catch (e) {}
    }

    const wrapper = document.querySelector(".gt_float_wrapper");
    if (wrapper) {
      wrapper.style.background = "transparent";
      wrapper.style.boxShadow = "none";
    }
  }

  setTimeout(makeGTranslateTransparent, 1000);
  setInterval(makeGTranslateTransparent, 1500);
});
