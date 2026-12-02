function switchDashboardTab(prefix, tabId, menuElement) {
  const sections = document.querySelectorAll(".dash-content-section");
  sections.forEach((section) => section.classList.remove("active"));

  const target = document.getElementById(`${prefix}-${tabId}`);
  if (target) {
    target.classList.add("active");
  }

  const menuItems = document.querySelectorAll(".sidebar-menu li");
  menuItems.forEach((item) => item.classList.remove("active"));
  if (menuElement) {
    menuElement.classList.add("active");
  } else {
    const fallback = document.querySelector(`.sidebar-menu li[data-tab="${tabId}"]`);
    if (fallback) {
      fallback.classList.add("active");
    }
  }
}

document.addEventListener("DOMContentLoaded", () => {
  const root = document.querySelector("[data-dashboard-prefix]");
  if (root) {
    const prefix = root.getAttribute("data-dashboard-prefix");
    const initialTab = root.getAttribute("data-initial-tab");
    if (initialTab) {
      switchDashboardTab(prefix, initialTab, null);
    }
  }

  const searchInput = document.querySelector(".dash-search");
  if (searchInput) {
    searchInput.addEventListener("input", (event) => {
      const term = event.target.value.trim().toLowerCase();
      document.querySelectorAll(".data-table tbody tr").forEach((row) => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(term) ? "" : "none";
      });
    });
  }
});
