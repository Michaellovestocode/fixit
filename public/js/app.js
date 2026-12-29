/*
 * Site behaviour. Plain JavaScript, no build step.
 *
 *  - Navbar: scrolled state, mobile menu, highlight of the section in view
 *  - Projects: filter by type
 *  - Enquiry form: modes, validation, JSON submit, success and error states
 *  - Enquiry buttons: scroll to the form and preselect mode / service
 */
(() => {
  "use strict";

  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));
  const prefersReducedMotion = () => window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* ------------------------------------------------------------------ */
  /* Navbar                                                              */
  /* ------------------------------------------------------------------ */
  function initNavbar() {
    const header = $("[data-navbar]");
    if (!header) return;

    const toggle = $("[data-nav-toggle]", header);
    const panel = $("[data-nav-panel]", header);
    const announcement = $(".home-announcement");
    const isHome = document.body.dataset.page === "home";

    // Homepage section id -> nav item that should light up while it is in view
    const spy = [
      ["capabilities", "capabilities"],
      ["about", "about"],
      ["projects", "projects"],
      ["contact", "contact"],
    ];

    function setOpen(open) {
      toggle.setAttribute("aria-expanded", String(open));
      toggle.setAttribute("aria-label", open ? "Close menu" : "Open menu");
      header.dataset.open = String(open);
      panel.hidden = !open;
      document.body.style.overflow = open ? "hidden" : "";
    }

    function onScroll() {
      header.dataset.scrolled = String(window.scrollY > (announcement?.offsetHeight || 0));
      if (!isHome) return;

      let current = "top";
      for (const [sectionId, navId] of spy) {
        const section = document.getElementById(sectionId);
        if (section && section.getBoundingClientRect().top <= 140) current = navId;
      }
      $$("[data-nav]", header).forEach((link) => {
        if (link.dataset.nav === current) link.setAttribute("aria-current", "true");
        else link.removeAttribute("aria-current");
      });
    }

    toggle.addEventListener("click", () => setOpen(panel.hidden));
    $$("a", panel).forEach((link) => link.addEventListener("click", () => setOpen(false)));

    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && !panel.hidden) {
        setOpen(false);
        toggle.focus();
      }
    });

    window.addEventListener("resize", () => {
      if (window.innerWidth > 960 && !panel.hidden) setOpen(false);
    });

    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
  }

  /* ------------------------------------------------------------------ */
  /* Projects filter                                                     */
  /* ------------------------------------------------------------------ */
  function initProjectFilter() {
    const root = $("[data-projects]");
    if (!root) return;

    const buttons = $$("[data-filter]", root);
    const items = $$("[data-category]", root);
    const status = $("[data-filter-status]", root);

    buttons.forEach((button) => {
      button.addEventListener("click", () => {
        const filter = button.dataset.filter;
        let shown = 0;

        buttons.forEach((b) => b.setAttribute("aria-pressed", String(b === button)));
        items.forEach((item) => {
          const show = filter === "All" || item.dataset.category === filter;
          item.hidden = !show;
          if (show) shown += 1;
        });

        if (status) status.textContent = `Showing ${shown} ${shown === 1 ? "project" : "projects"}`;
      });
    });
  }

  function initProjectCarousel() {
    const root = $("[data-project-carousel]");
    if (!root) return;

    const step = () => Math.max(root.clientWidth * 0.82, 280);
    const behavior = () => prefersReducedMotion() ? "auto" : "smooth";
    const previous = $("[data-project-prev]");
    const next = $("[data-project-next]");
    previous?.addEventListener("click", () => root.scrollBy({ left: -step(), behavior: behavior() }));
    next?.addEventListener("click", () => root.scrollBy({ left: step(), behavior: behavior() }));
  }

  function initHomeKeyword() {
    const keyword = $("[data-home-keyword]");
    const rail = $(".hero-visual");
    const motionPreference = window.matchMedia("(prefers-reduced-motion: reduce)");

    if (rail) {
      const syncRailKeyboardAccess = () => {
        if (motionPreference.matches) rail.setAttribute("tabindex", "0");
        else rail.removeAttribute("tabindex");
      };
      syncRailKeyboardAccess();
      motionPreference.addEventListener("change", syncRailKeyboardAccess);
    }

    if (!keyword || motionPreference.matches) return;

    const words = ["Repair", "Build", "Automate"];
    let index = 0;
    window.setInterval(() => {
      if (document.hidden || prefersReducedMotion()) return;
      index = (index + 1) % words.length;
      keyword.textContent = words[index];
    }, 2400);
  }

  /* ------------------------------------------------------------------ */
  /* Enquiry form                                                        */
  /* ------------------------------------------------------------------ */
  function initEnquiryForm() {
    const root = $("[data-enquiry-root]");
    if (!root) return null;

    const main = $("[data-enquiry-main]", root);
    const success = $("[data-enquiry-success]", root);
    const successToast = $("[data-success-toast]", root);
    const toastTitle = $("[data-toast-title]", successToast);
    const form = $("[data-enquiry-form]", root);
    const title = $("[data-form-title]", root);
    const alertBox = $("[data-form-alert]", root);
    const alertText = $("[data-alert-text]", root);
    const submit = $("[data-submit]", root);
    const submitIdle = $("[data-submit-idle]", root);
    const submitBusy = $("[data-submit-busy]", root);
    const submitLabel = $("[data-submit-label]", root);
    const message = form.elements.namedItem("message");
    const radios = $$('input[name="mode"]', form);
    const quoteFields = $$("[data-quote-only]", form);
    const repairFields = $$("[data-repair-only]", form);

    // Field order = order used to focus the first problem
    const order = ["name", "email", "phone", "service", "device_type", "device_model", "message", "budget", "timeline"];
    const control = (name) => form.elements.namedItem(name);

    let mode = "enquiry";
    let sending = false;
    let successToastTimeout;

    function updateFormCopy() {
      const quote = mode === "quote";
      const repair = control("service").value === "computer-repair-it-support";
      const enquiryLabel = $('input[name="mode"][value="enquiry"] + span', form);
      title.textContent = quote ? "Request a quote" : repair ? "Request a computer repair" : "Send us a message";
      submitLabel.textContent = quote ? "Request my quote" : repair ? "Send repair request" : "Send message";
      enquiryLabel.textContent = repair ? "Repair request" : "General enquiry";
      message.placeholder = quote
        ? message.dataset.placeholderQuote
        : repair
          ? message.dataset.placeholderRepair
          : message.dataset.placeholderEnquiry;
    }

    function syncRepairFields() {
      const repair = control("service").value === "computer-repair-it-support";
      repairFields.forEach((box) => {
        const field = $("input, select, textarea", box);
        box.hidden = !repair;
        field.disabled = !repair;
        field.required = repair && field.name === "device_type";
        if (!repair) {
          field.value = "";
          setError(field.name, "");
        }
      });
      updateFormCopy();
    }

    /* ---- errors ---- */
    function setError(name, text) {
      const box = $(`[data-field="${name}"]`, form);
      const field = control(name);
      if (!box || !field) return;
      const error = $("[data-error]", box);
      const errorText = $("[data-error-text]", box);

      if (text) {
        errorText.textContent = text;
        error.hidden = false;
        field.setAttribute("aria-invalid", "true");
        field.setAttribute("aria-describedby", error.id);
      } else {
        errorText.textContent = "";
        error.hidden = true;
        field.removeAttribute("aria-invalid");
        field.removeAttribute("aria-describedby");
      }
    }

    const clearErrors = () => order.forEach((name) => setError(name, ""));

    function showAlert(text) {
      alertText.textContent = text;
      alertBox.hidden = false;
    }

    const hideAlert = () => {
      alertBox.hidden = true;
      alertText.textContent = "";
    };

    /* ---- mode and preselection ---- */
    function setMode(next) {
      mode = next === "quote" ? "quote" : "enquiry";
      const quote = mode === "quote";

      radios.forEach((radio) => {
        radio.checked = radio.value === mode;
      });
      updateFormCopy();

      quoteFields.forEach((box) => {
        const select = $("select", box);
        box.hidden = !quote;
        select.disabled = !quote;
        if (!quote) {
          select.value = "";
          setError(select.name, "");
        }
      });
    }

    function setService(slug) {
      const select = control("service");
      if (slug && Array.from(select.options).some((option) => option.value === slug)) {
        select.value = slug;
        setError("service", "");
        syncRepairFields();
      }
    }

    /* ---- validation (mirrors App\Http\Requests\EnquiryRequest) ---- */
    const EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    const PHONE = /^\+?[\d\s().-]{7,20}$/;
    const CONTROL_CHARS = /[\u0000-\u001F\u007F]/;

    function values() {
      const read = (name) => (control(name) ? control(name).value.trim() : "");
      return {
        name: read("name"),
        email: read("email"),
        phone: read("phone"),
        service: read("service"),
        device_type: read("device_type"),
        device_model: read("device_model"),
        message: read("message"),
        budget: read("budget"),
        timeline: read("timeline"),
      };
    }

    function validate(v) {
      const errors = {};

      if (v.name.length < 2) errors.name = "Enter your full name.";
      else if (v.name.length > 100 || CONTROL_CHARS.test(v.name)) errors.name = "Enter your name using up to 100 characters.";

      if (!v.email) errors.email = "Enter your email address.";
      else if (v.email.length > 254 || !EMAIL.test(v.email)) errors.email = "Enter a valid email address, like name@example.com.";

      if (v.phone && !PHONE.test(v.phone)) {
        errors.phone = "Enter a valid phone number, including the country code if outside the US.";
      }

      if (!v.service) errors.service = "Choose the service you need.";
      if (v.service === "computer-repair-it-support" && !v.device_type) {
        errors.device_type = "Choose the type of device you need help with.";
      }
      if (v.device_model.length > 100 || CONTROL_CHARS.test(v.device_model)) {
        errors.device_model = "Enter a make and model using up to 100 characters.";
      }

      if (v.message.length < 15) errors.message = "Tell us a little more about what you need (at least 15 characters).";
      else if (v.message.length > 3000) errors.message = "Keep your message under 3,000 characters.";

      return errors;
    }

    function showErrors(errors) {
      clearErrors();
      Object.entries(errors).forEach(([name, text]) => {
        if (order.includes(name)) setError(name, Array.isArray(text) ? text[0] : String(text));
      });
      const first = order.find((name) => errors[name]);
      if (first) control(first).focus();
    }

    /* ---- sending ---- */
    function setSending(state) {
      sending = state;
      submit.disabled = state;
      submit.setAttribute("aria-busy", String(state));
      submitIdle.hidden = state;
      submitBusy.hidden = !state;
    }

    function successTitle(sentMode, sentService) {
      return sentMode === "quote"
        ? "Quote request sent"
        : sentService === "computer-repair-it-support"
          ? "Repair request sent"
          : "Message sent";
    }

    function showSuccess(email, sentMode, sentService) {
      $("[data-success-title]", success).textContent = successTitle(sentMode, sentService);
      $("[data-success-email]", success).textContent = email;

      form.reset();
      syncRepairFields();
      setMode("enquiry");
      clearErrors();
      hideAlert();

      main.hidden = true;
      success.hidden = false;
      success.focus();
    }

    function showSuccessToast(sentMode, sentService) {
      toastTitle.textContent = successTitle(sentMode, sentService);
      successToast.hidden = false;
      window.clearTimeout(successToastTimeout);
      successToastTimeout = window.setTimeout(() => {
        successToast.hidden = true;
      }, 7000);
    }

    function showForm() {
      success.hidden = true;
      main.hidden = false;
    }

    form.addEventListener("submit", async (event) => {
      event.preventDefault();
      if (sending) return;

      hideAlert();
      const v = values();
      const errors = validate(v);
      if (Object.keys(errors).length > 0) {
        showErrors(errors);
        return;
      }
      clearErrors();

      const sentMode = mode;
      const payload = { ...v, mode: sentMode, website: form.elements.namedItem("website").value };
      if (v.service !== "computer-repair-it-support") {
        delete payload.device_type;
        delete payload.device_model;
      }
      if (sentMode !== "quote") {
        delete payload.budget;
        delete payload.timeline;
      }

      setSending(true);
      const controller = new AbortController();
      const requestTimeout = window.setTimeout(() => controller.abort(), 30000);
      try {
        const response = await fetch(form.action, {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            Accept: "application/json",
            "X-Requested-With": "XMLHttpRequest",
          },
          body: JSON.stringify(payload),
          signal: controller.signal,
        });
        const body = await response.json().catch(() => ({}));

        if (response.ok && body.ok === true) {
          showSuccess(v.email, sentMode, v.service);
          showSuccessToast(sentMode, v.service);
        } else if (response.status === 422 && body.errors) {
          showErrors(body.errors);
        } else {
          showAlert(body.message || "Something went wrong while sending your message. Please try again.");
        }
      } catch (error) {
        showAlert(error.name === "AbortError"
          ? "Sending took too long. Check your inbox before trying again, as your message may still have been sent."
          : "We couldn't reach the server. Check your connection and try again.");
      } finally {
        window.clearTimeout(requestTimeout);
        setSending(false);
      }
    });

    // Clear a field's error as soon as the visitor edits it
    const onEdit = (event) => {
      const name = event.target && event.target.name;
      if (order.includes(name)) setError(name, "");
    };
    form.addEventListener("input", onEdit);
    form.addEventListener("change", (event) => {
      onEdit(event);
      if (event.target?.name === "service") syncRepairFields();
    });

    syncRepairFields();

    radios.forEach((radio) => radio.addEventListener("change", () => setMode(radio.value)));
    $("[data-toast-dismiss]", successToast).addEventListener("click", () => {
      successToast.hidden = true;
      window.clearTimeout(successToastTimeout);
    });
    $("[data-send-another]", root).addEventListener("click", () => {
      showForm();
      title.focus({ preventScroll: true });
    });

    /** Scroll to the form and preselect the mode and/or service. */
    function open({ mode: nextMode, service, instant = false } = {}) {
      showForm();
      if (nextMode) setMode(nextMode);
      if (service) setService(service);

      const target = document.getElementById("contact");
      target.scrollIntoView({ behavior: instant || prefersReducedMotion() ? "auto" : "smooth", block: "start" });
      window.history.replaceState(null, "", `${window.location.pathname}#contact`);
      title.focus({ preventScroll: true });
    }

    return { open };
  }

  /* ------------------------------------------------------------------ */
  /* Enquiry buttons ("Get a Quote", "Enquire now", ...)                 */
  /* ------------------------------------------------------------------ */
  function initEnquiryLinks(enquiry) {
    if (!enquiry) return; // page has no form (e.g. 404): the link navigates to the homepage form

    document.addEventListener("click", (event) => {
      const link = event.target.closest("[data-enquiry]");
      if (!link || event.defaultPrevented) return;
      if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

      event.preventDefault();
      enquiry.open({ mode: link.dataset.mode, service: link.dataset.service });
    });

    // Arriving from another page with ?mode=quote&service=slug
    const params = new URLSearchParams(window.location.search);
    if (params.has("mode") || params.has("service")) {
      enquiry.open({
        mode: params.get("mode") === "quote" ? "quote" : "enquiry",
        service: params.get("service"),
        instant: true,
      });
    }
  }

  initNavbar();
  initProjectFilter();
  initProjectCarousel();
  initHomeKeyword();
  initEnquiryLinks(initEnquiryForm());
})();
