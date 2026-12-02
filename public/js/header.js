function toggleMobileNav(button) {
  const nav = document.getElementById("main-nav");
  const actions = document.getElementById("header-actions");
  const isOpen = nav?.classList.toggle("open");

  actions?.classList.toggle("open", Boolean(isOpen));
  button?.setAttribute("aria-expanded", isOpen ? "true" : "false");
}
