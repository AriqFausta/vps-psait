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
      <a href="/portfolio/${p.id}" class="portfolio-card reveal pagination-animate" style="text-decoration: none; color: inherit;">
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

  // Chevron icons as SVG
  const chevronLeftIcon = `
    <svg class="pagination-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
      <polyline points="15 18 9 12 15 6"></polyline>
    </svg>
  `;

  const chevronRightIcon = `
    <svg class="pagination-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
      <polyline points="9 18 15 12 9 6"></polyline>
    </svg>
  `;

  // Previous Button
  if (currentPage > 1) {
    html += `
      <button 
        onclick="goToPage(${currentPage - 1})" 
        class="pagination-btn pagination-before" 
        aria-label="Previous page"
        title="Go to previous page (Page ${currentPage - 1})"
      >
        ${chevronLeftIcon}
      </button>
    `;
  } else {
    html += `
      <button 
        disabled 
        class="pagination-btn pagination-before" 
        aria-label="Previous page (disabled)"
        aria-disabled="true"
      >
        ${chevronLeftIcon}
      </button>
    `;
  }

  // Page Numbers
  for (let i = 1; i <= totalPages; i++) {
    if (i === currentPage) {
      html += `
        <button 
          class="pagination-btn pagination-number pagination-btn-active" 
          aria-label="Current page, page ${i}" 
          aria-current="page"
          disabled
        >
          ${i}
        </button>
      `;
    } else {
      html += `
        <button 
          onclick="goToPage(${i})" 
          class="pagination-btn pagination-number" 
          aria-label="Go to page ${i}"
          title="Go to page ${i}"
        >
          ${i}
        </button>
      `;
    }
  }

  // Next Button
  if (currentPage < totalPages) {
    html += `
      <button 
        onclick="goToPage(${currentPage + 1})" 
        class="pagination-btn pagination-after" 
        aria-label="Next page"
        title="Go to next page (Page ${currentPage + 1})"
      >
        ${chevronRightIcon}
      </button>
    `;
  } else {
    html += `
      <button 
        disabled 
        class="pagination-btn pagination-after" 
        aria-label="Next page (disabled)"
        aria-disabled="true"
      >
        ${chevronRightIcon}
      </button>
    `;
  }

  container.innerHTML = html;

  // Setup keyboard navigation
  setupPaginationKeyboardNav();
}

/* SETUP KEYBOARD NAVIGATION */
function setupPaginationKeyboardNav() {
  const paginationContainer = document.getElementById("pagination");
  if (!paginationContainer) return;

  paginationContainer.addEventListener("keydown", (e) => {
    const activeButton = document.activeElement;
    
    // Arrow Left - Go to previous page
    if (e.key === "ArrowLeft") {
      e.preventDefault();
      const prevButton = paginationContainer.querySelector('.pagination-before:not(:disabled)');
      if (prevButton) {
        prevButton.click();
        setTimeout(() => prevButton.focus(), 100);
      }
    }
    
    // Arrow Right - Go to next page
    if (e.key === "ArrowRight") {
      e.preventDefault();
      const nextButton = paginationContainer.querySelector('.pagination-after:not(:disabled)');
      if (nextButton) {
        nextButton.click();
        setTimeout(() => nextButton.focus(), 100);
      }
    }
  });

  // Restore focus on the closest available button after page change
  const firstButton = paginationContainer.querySelector('.pagination-btn:not(:disabled)');
  if (firstButton && document.activeElement === document.body) {
    firstButton.focus();
  }
}

/* GO TO PAGE */
function goToPage(page) {
  const totalPages = Math.ceil(allPortfolio.length / ITEMS_PER_PAGE);
  
  // Validate page number
  if (page < 1 || page > totalPages) return;
  
  currentPage = page;
  renderPortfolio(page);
  renderPagination();
  
  // Smooth scroll to content
  const contentContainer = document.getElementById("portfolioContent");
  if (contentContainer) {
    contentContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }
}

// Expose to global scope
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
