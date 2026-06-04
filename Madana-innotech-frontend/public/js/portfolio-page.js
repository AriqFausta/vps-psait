console.log("PORTFOLIO PAGE JS LOADED");

import { initReveal, loadSettings, setupMenuToggle } from "./common.js";
import { getPortfolio } from "./api.js";
import { STORAGE_URL } from "./config/env.js";

const ITEMS_PER_PAGE = 6;
let allPortfolio = [];
let currentPage = 1;

/* LOAD PORTFOLIO DATA */
async function loadPortfolio() {
  try {
    allPortfolio = await getPortfolio();
    if (!allPortfolio?.length) {
      console.warn("No portfolio data found");
      return;
    }
    renderPortfolio(currentPage);
    renderPagination();
    console.log("Portfolio loaded successfully");
  } catch (error) {
    console.warn("Portfolio error:", error);
  }
}

/* RENDER PORTFOLIO */
function renderPortfolio(page) {
  const container = document.getElementById("portfolioContent");
  if (!container) return;

  const start = (page - 1) * ITEMS_PER_PAGE;
  const end = start + ITEMS_PER_PAGE;
  const portfolioOnPage = allPortfolio.slice(start, end);
  const letters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";

  container.innerHTML = portfolioOnPage
    .map(
      (p, i) => `
      <a href="/portfolio/${p.id}" class="portfolio-card reveal" style="text-decoration: none; color: inherit;">
        <div class="portfolio-img" style="${p.portfolio_image ? `background-image: url('${STORAGE_URL}/${p.portfolio_image}'); background-size: cover; background-position: center;` : ''}">
          ${!p.portfolio_image ? `<div class="proj-letter">${letters[start + i]}</div>` : ''}
        </div>
        <div class="portfolio-body">
          <div class="portfolio-cat">${p.category}</div>
          <h3>${p.title}</h3>
          <p>${p.description}</p>
        </div>
      </a>
    `,
    )
    .join("");

  initReveal();
}

/* RENDER PAGINATION */
function renderPagination() {
  const container = document.getElementById("pagination");
  if (!container) return;

  const totalPages = Math.ceil(allPortfolio.length / ITEMS_PER_PAGE);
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
  renderPortfolio(page);
  renderPagination();
  window.scrollTo(0, 0);
}

// Expose to global scope
window.goToPage = goToPage;
window.goToPage = goToPage;

/* INIT */
async function init() {
  console.log("INIT START");
  setupMenuToggle();
  await Promise.allSettled([loadSettings(), loadPortfolio()]);
  console.log("INIT DONE");
}

// Load on page ready
if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", init);
} else {
  init();
}
