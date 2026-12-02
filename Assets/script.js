document.addEventListener("DOMContentLoaded", () => {
  // Mobile navigation
  const navToggle = document.querySelector(".nav-toggle");
  const mainNav = document.querySelector(".main-nav");
  if (navToggle && mainNav) {
    navToggle.addEventListener("click", () => mainNav.classList.toggle("open"));
  }

  // Existing confirmation prompts and booking date helpers
  document.querySelectorAll("[data-confirm]").forEach((element) => {
    element.addEventListener("click", (event) => {
      if (!window.confirm(element.getAttribute("data-confirm"))) event.preventDefault();
    });
  });
  const startDate = document.querySelector('input[name="start_date"]');
  const endDate = document.querySelector('input[name="end_date"]');
  if (startDate && endDate) {
    startDate.addEventListener("change", () => {
      endDate.min = startDate.value;
      if (endDate.value && endDate.value < startDate.value) endDate.value = startDate.value;
    });
  }

  const modals = {
    login: document.getElementById("login-modal"),
    register: document.getElementById("register-modal"),
  };
  const modalInstances = {};
  Object.keys(modals).forEach((type) => {
    if (modals[type] && window.bootstrap) {
      modalInstances[type] = window.bootstrap.Modal.getOrCreateInstance(modals[type]);
      modals[type].addEventListener("shown.bs.modal", () => {
        const firstInput = modals[type].querySelector('input:not([type="hidden"])');
        if (firstInput) firstInput.focus();
      });
    }
  });
  let lastFocusedElement = null;
  let switchingAuthModal = false;

  Object.values(modals).forEach((modal) => {
    if (!modal) return;
    modal.addEventListener("hidden.bs.modal", () => {
      if (!switchingAuthModal && lastFocusedElement && document.contains(lastFocusedElement)) {
        lastFocusedElement.focus();
      }
    });
  });

  function showAuthModal(type, trigger = document.activeElement) {
    const modal = modals[type];
    const instance = modalInstances[type];
    if (!modal || !instance) return;

    const currentType = Object.keys(modals).find((key) => modals[key] && modals[key].classList.contains("show"));
    if (!currentType) lastFocusedElement = trigger;
    if (currentType && currentType !== type) {
      switchingAuthModal = true;
      modals[currentType].addEventListener("hidden.bs.modal", () => {
        switchingAuthModal = false;
        instance.show(trigger);
      }, { once: true });
      modalInstances[currentType].hide();
      return;
    }
    instance.show(trigger);
  }

  // Login/Register links open Bootstrap modals; their URLs remain a fallback.
  document.querySelectorAll("[data-open-auth]").forEach((link) => {
    link.addEventListener("click", (event) => {
      if (!window.bootstrap) return;
      event.preventDefault();
      showAuthModal(link.dataset.openAuth, link);
    });
  });

  function showMessages(container, messages, className = "alert-error") {
    container.replaceChildren();
    messages.forEach((message) => {
      const item = document.createElement("div");
      item.className = `alert ${className}`;
      item.textContent = message;
      container.appendChild(item);
    });
  }

  function addNavLink(parent, label, url, className = "") {
    const link = document.createElement("a");
    link.textContent = label;
    link.href = url;
    if (className) link.className = className;
    parent.appendChild(link);
  }

  function updateHeaderAfterLogin(result) {
    const accountNav = document.getElementById("account-nav");
    if (!accountNav) return;
    const base = result.base_url || "/LensLease";
    accountNav.replaceChildren();

    const welcome = document.createElement("span");
    welcome.className = "welcome-message";
    welcome.textContent = `Welcome, ${result.username}!`;
    accountNav.appendChild(welcome);

    if (result.role === "admin") {
      addNavLink(accountNav, "Admin Dashboard", `${base}/Admin/dashboard.php`);
    } else {
      addNavLink(accountNav, "Wishlist", `${base}/User/wishlist.php`);
      addNavLink(accountNav, "My Bookings", `${base}/User/mybookings.php`);
      addNavLink(accountNav, "Profile", `${base}/User/profile.php`);
    }

    // Logout returns to the page the visitor was viewing.
    const returnPath = window.location.pathname + window.location.search;
    addNavLink(accountNav, "Logout", `${base}/User/logout.php?return=${encodeURIComponent(returnPath)}`, "nav-button");
  }

  // Submit both authentication forms in the background; do not navigate/reload.
  document.querySelectorAll("[data-auth-form]").forEach((form) => {
    form.addEventListener("submit", async (event) => {
      event.preventDefault();
      if (!form.reportValidity()) return;

      const kind = form.dataset.authForm;
      const modalDialog = form.closest(".auth-modal-dialog");
      const feedback = modalDialog.querySelector(".auth-modal-errors");
      const submitButton = form.querySelector('button[type="submit"]');
      feedback.replaceChildren();
      submitButton.disabled = true;
      const originalText = submitButton.textContent;
      submitButton.textContent = kind === "login" ? "Logging in..." : "Creating account...";

      try {
        const response = await fetch(form.action, {
          method: "POST",
          body: new FormData(form),
          headers: { "X-Requested-With": "XMLHttpRequest", "Accept": "application/json" },
          credentials: "same-origin",
        });
        const result = await response.json();

        if (!response.ok || !result.success) {
          showMessages(feedback, result.errors || ["Unable to complete the request. Please try again."]);
          return;
        }

        if (kind === "login") {
          // Refresh all CSRF fields because the PHP session token changes at login.
          document.querySelectorAll('input[name="csrf_token"]').forEach((input) => {
            if (result.csrf_token) input.value = result.csrf_token;
          });
          updateHeaderAfterLogin(result);
          form.reset();
          modalInstances.login.hide();
        } else {
          const registeredUsername = result.username || form.querySelector('[name="username"]').value;
          form.reset();
          showAuthModal("login", lastFocusedElement);
          const loginIdentifier = document.getElementById("login-identifier");
          if (loginIdentifier) loginIdentifier.value = registeredUsername;
          const loginFeedback = modals.login.querySelector(".auth-modal-errors");
          showMessages(loginFeedback, ["Your account has been created. Please log in."], "alert-success");
        }
      } catch (error) {
        showMessages(feedback, ["The server did not return a valid response. Check that Laragon Apache and MySQL are running, then try again."]);
      } finally {
        submitButton.disabled = false;
        submitButton.textContent = originalText;
      }
    });
  });
});
