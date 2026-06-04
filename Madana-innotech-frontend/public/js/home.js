console.log("HOME JS LOADED");

import { initReveal, setupMenuToggle } from "./common.js";
import { getHero, getAbout, getSkills, getServices, getTechnologies, getPortfolio, getContactInfo, getSettings, sendContact } from "./api.js";
import { STORAGE_URL } from "./config/env.js";

/* HERO */
async function loadHero() {
  try {
    const data = await getHero();
    if (!data?.length) return;
    const hero = data[0];
    const title = document.querySelector(".hero h2");
    if (title && hero.title) title.innerHTML = hero.title;
    const desc = document.querySelector(".hero p");
    if (desc && hero.description) desc.textContent = hero.description;
    const tag = document.getElementById("heroTag");
    if (tag && hero.tagline) tag.textContent = hero.tagline;
    const years = document.getElementById("yearsExp");
    if (years && hero.years_experience) years.textContent = hero.years_experience;
    const projects = document.getElementById("projectsDone");
    if (projects && hero.projects_done) projects.textContent = hero.projects_done;
    const clients = document.getElementById("clientSat");
    if (clients && hero.client_satisfaction) clients.textContent = hero.client_satisfaction;
  } catch (error) {
    console.warn("Hero error:", error);
  }
}

/* ABOUT */
async function loadAbout() {
  try {
    const data = await getAbout();
    if (!data?.length) return;
    const about = data[0];

    // Tambahkan ini untuk section title
    const sectionTitle = document.querySelector("#about .section-title");
    if (sectionTitle && about.title) sectionTitle.textContent = about.title;

    const p1 = document.querySelectorAll("#aboutContent p")[0];
    if (p1 && about.description1) p1.textContent = about.description1;

    const p2 = document.querySelectorAll("#aboutContent p")[1];
    if (p2 && about.description2) p2.textContent = about.description2;

    const aboutNum = document.getElementById("aboutNum");
    if (aboutNum && about.years_excellence) aboutNum.textContent = about.years_excellence;

    // Update about image
    const aboutBoxBig = document.querySelector(".about-box-big");
    if (aboutBoxBig && about.image) {
      aboutBoxBig.style.backgroundImage = `url('${STORAGE_URL}/${about.image}')`;
      aboutBoxBig.style.backgroundSize = "cover";
      aboutBoxBig.style.backgroundPosition = "center";
      aboutBoxBig.style.backgroundRepeat = "no-repeat";
    }
  } catch (error) {
    console.warn("About error:", error);
  }
}

/* SKILLS */
async function loadSkills() {
  try {
    const skills = await getSkills();
    if (!skills?.length) return;
    const container = document.querySelector(".about-pills");
    if (!container) return;
    container.innerHTML = "";
    skills.forEach((skill) => {
      const el = document.createElement("span");
      el.className = "pill";
      el.textContent = skill.name;
      container.appendChild(el);
    });
  } catch (error) {
    console.warn("Skills error:", error);
  }
}

/* SERVICES */
async function loadServices() {
  try {
    const services = await getServices();
    if (!services?.length) return;
    const container = document.getElementById("servicesContent");
    if (!container) return;
    container.innerHTML = services
      .slice(0,6)
      .map(
        (s, i) => `
        <div class="service-card reveal">
          <div class="service-num">0${i + 1}</div>
          <h3>${s.name}</h3>
          <p>${s.description}</p>
        </div>
      `,
      )
      .join("");
  } catch (error) {
    console.warn("Services error:", error);
  }
}

/* TECHNOLOGIES */
async function loadTechnologies() {
  try {
    const categories = await getTechnologies();
    if (!categories?.length) return;
    const container = document.getElementById("technologiesContent");
    if (!container) return;
    container.innerHTML = categories
      .map(
        (cat, i) => `
        <div class="technology-card reveal">
          <div class="tech-category-num">0${i + 1}</div>
          <h3 class="tech-category-title">${cat.name}</h3>
          <div class="tech-pills">
            ${cat.technologies.map(tech => `
              <span class="tech-pill">${tech.name}</span>
            `).join("")}
          </div>
        </div>
      `,
      )
      .join("");
  } catch (error) {
    console.warn("Technologies error:", error);
  }
}

/* PORTFOLIO */
async function loadPortfolio() {
  try {
    const portfolio = await getPortfolio();
    if (!portfolio?.length) return;
    const container = document.getElementById("portfolioContent");
    if (!container) return;
    const letters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    container.innerHTML = portfolio
      .slice(0, 6)
      .map(
        (p, i) => `
        <div class="portfolio-card reveal">
          <div class="portfolio-img">
            <div class="proj-letter">${letters[i]}</div>
          </div>
          <div class="portfolio-body">
            <div class="portfolio-cat">${p.category}</div>
            <h3>${p.title}</h3>
            <p>${p.description}</p>
          </div>
        </div>
      `,
      )
      .join("");
  } catch (error) {
    console.warn("Portfolio error:", error);
  }
}

/* CONTACT INFO */
async function loadContactInfo() {
  try {
    const data = await getContactInfo();
    if (!data) return;
    const address = document.getElementById("officeAddress");
    if (address && data.address) address.textContent = data.address;
    const email = document.getElementById("contactEmail");
    if (email && data.email) email.textContent = data.email;
    const phone = document.getElementById("contactPhone");
    if (phone && data.phone) phone.textContent = data.phone;
  } catch (error) {
    console.warn("Contact error:", error);
  }
}

/* SETTINGS */
async function loadSettings() {
  try {
    const settings = await getSettings();
    if (!settings) return;
    if (settings.site_title) document.title = settings.site_title;
    const navLogo = document.getElementById("navLogo");
    if (navLogo && settings.logo_text && !navLogo.querySelector("img")) navLogo.innerHTML = settings.logo_text;
    const footerLogo = document.getElementById("footerLogo");
    if (footerLogo && settings.logo_text) footerLogo.textContent = settings.logo_text;
    const footerCopy = document.getElementById("footerCopy");
    if (footerCopy && settings.footer_text) footerCopy.innerHTML = settings.footer_text;
  } catch (error) {
    console.warn("Settings error:", error);
  }
}

/* CONTACT FORM */
function initContactForm() {
  const btn = document.getElementById("submitBtn");
  if (!btn) return;
  btn.addEventListener("click", async () => {
    const name = document.getElementById("name").value;
    const email = document.getElementById("email").value;
    const message = document.getElementById("message").value;
    const msg = document.getElementById("contactMessage");
    try {
      const res = await sendContact({ name, email, message });
      if (res?.success) {
        msg.innerHTML = "<p>Message sent successfully</p>";
      } else {
        msg.innerHTML = "<p>Failed to send message</p>";
      }
    } catch (error) {
      msg.innerHTML = "<p>Failed to send message</p>";
      console.warn("Send contact error:", error);
    }
  });
}

/* INIT */
async function init() {
  console.log("INIT START");
  setupMenuToggle();
  await Promise.allSettled([loadSettings(), loadHero(), loadAbout(), loadSkills(), loadServices(), loadTechnologies(), loadPortfolio(), loadContactInfo()]);
  initContactForm();
  initReveal();
  console.log("INIT DONE");
}

// Toggle menu visibility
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

// Close menu when clicking on nav links
function closeMenuOnNavClick() {
  const navLinks = document.getElementById("navLinks");
  const hamburger = document.getElementById("hamburger");
  if (navLinks && window.getComputedStyle(document.querySelector(".hamburger")).display !== "none") {
    navLinks.classList.remove("open");
    if (hamburger) hamburger.classList.remove("open");
  }
}

// Expose to global scope
window.toggleMenu = toggleMenu;

// Add event listeners to nav links to close menu
function initNavLinkListeners() {
  const navLinks = document.getElementById("navLinks");
  if (navLinks) {
    navLinks.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", closeMenuOnNavClick);
    });
  }
}

function finalInit() {
  init();
  initNavLinkListeners();
}

document.addEventListener("DOMContentLoaded", finalInit);
