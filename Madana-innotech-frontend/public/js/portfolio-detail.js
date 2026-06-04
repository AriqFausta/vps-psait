console.log("PORTFOLIO DETAIL JS LOADED");

import { initReveal, loadSettings, setupMenuToggle } from "./common.js";
import { getPortfolioById } from "./api.js";
import { STORAGE_URL } from "./config/env.js";

// Get portfolio ID from URL
const portfolioId = window.location.pathname.split('/portfolio/')[1];
let currentPortfolio = null;

/* LOAD PORTFOLIO DETAIL */
async function loadPortfolioDetail() {
  try {
    if (!portfolioId) {
      console.error("Portfolio ID not found in URL");
      showError("Portfolio ID not found");
      return;
    }
    
    console.log("Loading portfolio with ID:", portfolioId);
    currentPortfolio = await getPortfolioById(portfolioId);
    console.log("Portfolio loaded:", currentPortfolio);
    
    renderPortfolioDetail();
  } catch (error) {
    console.error("Portfolio detail error:", error);
    showError("Failed to load portfolio details");
  }
}

function showError(message) {
  const heroTitle = document.getElementById("heroTitle");
  const heroDesc = document.getElementById("heroDescription");
  if (heroTitle) heroTitle.textContent = "Portfolio Not Found";
  if (heroDesc) heroDesc.textContent = message;
}

/* RENDER PORTFOLIO DETAIL */
function renderPortfolioDetail() {
  const p = currentPortfolio;
  
  if (!p) {
    console.error("No portfolio data to render");
    return;
  }

  // Set page title
  document.title = `${p.title} — Madana Innotech`;

  // Hero section
  const heroLabel = document.getElementById("heroLabel");
  const heroTitle = document.getElementById("heroTitle");
  const heroDesc = document.getElementById("heroDescription");
  
  if (heroLabel) heroLabel.textContent = p.category || "PROJECT";
  if (heroTitle) heroTitle.textContent = p.title;
  if (heroDesc) heroDesc.textContent = p.description;

  // Hero Image
  const heroImage = document.getElementById("heroImage");
  if (heroImage && p.portfolio_image) {
    heroImage.style.backgroundImage = `url('${STORAGE_URL}/${p.portfolio_image}')`;  
    heroImage.style.backgroundSize = "cover";
    heroImage.style.backgroundPosition = "center";
    heroImage.innerHTML = ""; // Clear the SVG placeholder
  }

  // Metrics
  const metConv = document.getElementById("metricConversion");
  const metCheckout = document.getElementById("metricCheckout");
  const metDuration = document.getElementById("metricDuration");
  
  if (metConv) metConv.textContent = p.conversion_improvement || "—";
  if (metCheckout) metCheckout.textContent = p.checkout_time_reduction || "—";
  if (metDuration) metDuration.textContent = p.project_duration_metric || "—";

  // Overview
  const overviewTitle = document.getElementById("overviewTitle");
  const overviewText = document.getElementById("overviewText");
  
  if (overviewTitle) overviewTitle.textContent = p.overview_title || `From ${p.category || "Concept"} to Excellence`;
  if (overviewText) overviewText.textContent = p.overview || p.description;

  // Project Info
  const infoClient = document.getElementById("infoClient");
  const infoYear = document.getElementById("infoYear");
  const infoScope = document.getElementById("infoScope");
  const infoIndustry = document.getElementById("infoIndustry");
  const infoDuration = document.getElementById("infoDuration");
  
  if (infoClient) infoClient.textContent = p.client_name || "—";
  if (infoYear) infoYear.textContent = p.year || "—";
  if (infoScope) infoScope.textContent = p.scope || "—";
  if (infoIndustry) infoIndustry.textContent = p.industry || "—";
  if (infoDuration) infoDuration.textContent = p.duration || "—";

  // Deliverables/Services
  renderServices(p.deliverables);

  // Initialize animations
  try {
    initReveal();
  } catch (e) {
    console.log("initReveal not available");
  }
}

/* RENDER SERVICES/DELIVERABLES */
function renderServices(deliverables) {
  const container = document.getElementById("deliverablesGrid");
  if (!container) return;
  
  // Parse if string
  let items = deliverables;
  if (typeof deliverables === 'string') {
    try {
      items = JSON.parse(deliverables);
    } catch (e) {
      console.error("Failed to parse deliverables JSON:", e);
      items = [];
    }
  }
  
  if (!items || !Array.isArray(items) || items.length === 0) {
    container.innerHTML = '<div style="grid-column: 1/-1; text-align: center; color: rgba(255,255,255,0.5);">No services listed</div>';
    return;
  }

  container.innerHTML = items.map((item, idx) => `
    <div class="service-card reveal" data-number="0${idx + 1}">
      <div class="service-number">0${idx + 1}</div>
      <h3 class="service-title">${item.title || 'Service ' + (idx + 1)}</h3>
      <p class="service-desc">${item.description || ''}</p>
    </div>
  `).join("");
}

/* INITIALIZE */
document.addEventListener('DOMContentLoaded', () => {
  loadSettings();
  setupMenuToggle();
  loadPortfolioDetail();
});
