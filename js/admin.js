/**
 * ADMIN.JS - Admin Dashboard JavaScript
 */

document.addEventListener("DOMContentLoaded", function () {
  // Initialize admin components
  initializeAdmin();
});

/**
 * Initialize admin components
 */
function initializeAdmin() {
  setupSidebarToggle();
  setupTableActions();
  setupFormValidation();
  setupSearch();
  setupDeleteConfirmation();
}

/**
 * Toggle sidebar on mobile
 * NOTE: Sidebar toggle is handled in admin/includes/navbar.php
 * to avoid double event listeners. This function is a no-op stub.
 */
function setupSidebarToggle() {
  // Handled by navbar.php inline script
}

/**
 * Setup table actions (edit, delete, etc)
 */
function setupTableActions() {
  const deleteButtons = document.querySelectorAll('[data-action="delete"]');

  deleteButtons.forEach((button) => {
    button.addEventListener("click", function (e) {
      e.preventDefault();
      const itemName = this.dataset.itemName || "item";

      if (confirm(`Apakah Anda yakin ingin menghapus ${itemName}?`)) {
        // Submit the form or redirect
        if (this.dataset.url) {
          window.location.href = this.dataset.url;
        }
      }
    });
  });
}

/**
 * Setup admin form validation
 */
function setupFormValidation() {
  const forms = document.querySelectorAll(".admin-form");

  forms.forEach((form) => {
    form.addEventListener("submit", function (e) {
      if (!this.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
      }
      this.classList.add("was-validated");
    });
  });
}

/**
 * Setup search functionality
 */
function setupSearch() {
  const searchInput = document.querySelector("[data-search]");
  const searchableItems = document.querySelectorAll("[data-searchable]");

  if (!searchInput || searchableItems.length === 0) return;

  searchInput.addEventListener(
    "input",
    debounce(function () {
      const query = this.value.toLowerCase();

      searchableItems.forEach((item) => {
        const text = item.textContent.toLowerCase();
        item.style.display = text.includes(query) ? "" : "none";
      });
    }, 300),
  );
}

/**
 * Setup delete confirmation
 */
function setupDeleteConfirmation() {
  const deleteButtons = document.querySelectorAll("[data-confirm-delete]");

  deleteButtons.forEach((button) => {
    button.addEventListener("click", function (e) {
      const message = this.dataset.confirmDelete || "Apakah Anda yakin?";

      if (!confirm(message)) {
        e.preventDefault();
      }
    });
  });
}

/**
 * Export table to CSV
 */
function exportTableToCSV(tableId, filename = "export.csv") {
  const table = document.getElementById(tableId);
  if (!table) return;

  let csv = [];
  const rows = table.querySelectorAll("tr");

  rows.forEach((row) => {
    const cols = row.querySelectorAll("td, th");
    const csvRow = [];

    cols.forEach((col) => {
      csvRow.push('"' + col.textContent.trim() + '"');
    });

    csv.push(csvRow.join(","));
  });

  downloadCSV(csv.join("\n"), filename);
}

/**
 * Download CSV file
 */
function downloadCSV(csv, filename) {
  const csvFile = new Blob([csv], { type: "text/csv" });
  const downloadLink = document.createElement("a");
  downloadLink.href = URL.createObjectURL(csvFile);
  downloadLink.download = filename;
  document.body.appendChild(downloadLink);
  downloadLink.click();
  document.body.removeChild(downloadLink);
}

/**
 * Debounce function
 */
function debounce(func, delay = 500) {
  let timeoutId;
  return function (...args) {
    clearTimeout(timeoutId);
    timeoutId = setTimeout(() => func.apply(this, args), delay);
  };
}

/**
 * Pagination helper
 */
function goToPage(page) {
  const url = new URL(window.location);
  url.searchParams.set("page", page);
  window.location.href = url.toString();
}

/**
 * Sort table column
 */
function sortTableColumn(columnIndex) {
  const table = event.target.closest("table");
  if (!table) return;

  const tbody = table.querySelector("tbody");
  const rows = Array.from(tbody.querySelectorAll("tr"));

  rows.sort((a, b) => {
    const aValue = a.cells[columnIndex].textContent.trim();
    const bValue = b.cells[columnIndex].textContent.trim();

    // Try numeric sort
    const aNum = parseFloat(aValue);
    const bNum = parseFloat(bValue);

    if (!isNaN(aNum) && !isNaN(bNum)) {
      return aNum - bNum;
    }

    // Fallback to string sort
    return aValue.localeCompare(bValue);
  });

  tbody.innerHTML = "";
  rows.forEach((row) => tbody.appendChild(row));
}

/**
 * Show loading state
 */
function showLoading(element) {
  if (typeof element === "string") {
    element = document.querySelector(element);
  }
  element.classList.add("loading");
  element.disabled = true;
}

/**
 * Hide loading state
 */
function hideLoading(element) {
  if (typeof element === "string") {
    element = document.querySelector(element);
  }
  element.classList.remove("loading");
  element.disabled = false;
}

/**
 * Initialize chart (placeholder for chart library integration)
 */
function initializeChart(elementId, data, type = "line") {
  // Placeholder for chart.js or similar library
  console.log("Chart initialized:", { elementId, data, type });
}
