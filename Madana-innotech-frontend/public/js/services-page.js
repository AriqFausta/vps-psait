console.log("SERVICES PAGE JS LOADED");

import { initReveal, loadSettings, setupMenuToggle } from "./common.js";
import { getServices } from "./api.js";

const ITEMS_PER_PAGE = 6;
let allServices = [];
let currentPage = 1;

/* LOAD SERVICES DATA */
async function loadServices() {
  try {
    allServices = await getServices();
    if (!allServices?.length) {
      console.warn("No services data found");
      return;
    }
    renderServices(currentPage);
    renderPagination();
    console.log("Services loaded successfully");
  } catch (error) {
    console.warn("Services error:", error);
  }
}

/* RENDER SERVICES */
function renderServices(page) {
  const container = document.getElementById("servicesContent");
  if (!container) return;

  const start = (page - 1) * ITEMS_PER_PAGE;
  const end = start + ITEMS_PER_PAGE;
  const servicesOnPage = allServices.slice(start, end);

  container.innerHTML = servicesOnPage
    .map(
      (s, i) => `
      <div class="service-card reveal">
        <div class="service-num">0${start + i + 1}</div>
        <h3>${s.name}</h3>
        <p>${s.description}</p>
      </div>
    `,
    )
    .join("");

  initReveal();
}

/* RENDER PAGINATION */
function renderPagination() {
  const container = document.getElementById("pagination");
  if (!container) return;

  const totalPages = Math.ceil(allServices.length / ITEMS_PER_PAGE);
  let html = "";

  // Previous Button
  if (currentPage > 1) {
    html += `<button onclick="goToPage(${currentPage - 1})" class="pagination-before"><</button>`;
  } else {
    html += `<button onclick="goToPage(${currentPage - 1})" class="pagination-before" disabled><</button>`;
  }

  // Page Numbers
  for (let i = 1; i <= totalPages; i++) {
    if (i === currentPage) {
      html += `<button class="pagination-number-active">${i}</button>`;
    } else {
      html += `<button onclick="goToPage(${i})" class="pagination-number">${i}</button>`;
    }
  }

  // Next Button
  if (currentPage < totalPages) {
    html += `<button onclick="goToPage(${currentPage + 1})" class="pagination-after">></button>`;
  } else {
    html += `<button onclick="goToPage(${currentPage + 1})" class="pagination-after" disabled>></button>`;
  }

  container.innerHTML = html;
}

/* GO TO PAGE */
function goToPage(page) {
  currentPage = page;
  renderServices(page);
  renderPagination();
  window.scrollTo(0, 0);
}

// Expose to global scope
window.goToPage = goToPage;

/* INIT */
async function init() {
  console.log("INIT START");
  setupMenuToggle();
  await Promise.allSettled([loadSettings(), loadServices()]);
  console.log("INIT DONE");
}

// Load on page ready
if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", init);
} else {
  init();
}