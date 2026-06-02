/**
 * COMMON.JS - Shared Frontend Utilities
 * Functions yang digunakan di multiple pages
 */

import { getSettings } from "./api.js";

/**
 * Setup Menu Toggle (Hamburger)
 * Initialize click listener untuk hamburger icon
 */
export function setupMenuToggle() {
  function toggleMenu() {
    const navLinks = document.getElementById("navLinks");
    const hamburger = document.getElementById("hamburger");

    if (navLinks) {
      navLinks.classList.toggle("open");
    }

    if (hamburger) {
      hamburger.classList.toggle("open");
    }
  }

  function closeMenu() {
    const navLinks = document.getElementById("navLinks");
    const hamburger = document.getElementById("hamburger");

    if (navLinks) {
      navLinks.classList.remove("open");
    }

    if (hamburger) {
      hamburger.classList.remove("open");
    }
  }

  // Setup dengan event delegation pada document
  document.addEventListener("click", function (e) {
    const hamburger = document.getElementById("hamburger");
    const navLinks = document.getElementById("navLinks");
    
    // Jika click pada hamburger atau anaknya
    if (hamburger && (hamburger === e.target || hamburger.contains(e.target))) {
      e.preventDefault();
      e.stopPropagation();
      toggleMenu();
      return;
    }
    
    // Jika click pada nav link
    if (navLinks && navLinks.contains(e.target) && e.target.tagName === "A") {
      closeMenu();
      return;
    }
    
    // Tutup menu jika click di luar
    if (navLinks && !hamburger?.contains(e.target) && !navLinks.contains(e.target)) {
      if (navLinks.classList.contains("open")) {
        closeMenu();
      }
    }
  }, true); // Use capture phase untuk prioritas lebih tinggi

  console.log("Menu toggle setup complete");
}

/**
 * Initialize Reveal on Scroll Animation
 * Menampilkan elemen dengan class "reveal" saat di-scroll ke viewport
 */
export function initReveal() {
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("visible");
        }
      });
    },
    { threshold: 0.1 },
  );

  document.querySelectorAll(".reveal").forEach((el) => observer.observe(el));
}

/**
 * Load Settings (Footer, Company Info, etc)
 * Digunakan di semua pages untuk load footer data
 */
export async function loadSettings() {
  try {
    const settings = await getSettings();
    if (!settings) return;

    const footerLogo = document.getElementById("footerLogo");
    if (footerLogo && settings.company_short_name) {
      footerLogo.textContent = settings.company_short_name;
    }

    const footerCopy = document.getElementById("footerCopy");
    if (footerCopy && settings.footer_text) {
      footerCopy.innerHTML = settings.footer_text;
    }

    console.log("Settings loaded successfully");
  } catch (error) {
    console.warn("Settings error:", error);
  }
}

/**
 * Safe DOM Query Helper
 * Returns null jika element tidak ditemukan (no console errors)
 */
export function safeQuery(selector) {
  try {
    return document.querySelector(selector);
  } catch (error) {
    console.warn("Query error:", selector, error);
    return null;
  }
}

/**
 * Safe ID Query Helper
 * Returns null jika element tidak ditemukan
 */
export function safeQueryId(id) {
  try {
    return document.getElementById(id);
  } catch (error) {
    console.warn("ID query error:", id, error);
    return null;
  }
}

/**
 * Update Text Content Safely
 * Prevent errors jika element tidak ada
 */
export function updateTextContent(selector, content) {
  const el = safeQuery(selector);
  if (el && content) {
    el.textContent = content;
    return true;
  }
  return false;
}

/**
 * Update HTML Content Safely
 */
export function updateHtmlContent(selector, content) {
  const el = safeQuery(selector);
  if (el && content) {
    el.innerHTML = content;
    return true;
  }
  return false;
}
