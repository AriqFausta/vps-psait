console.log("ABOUT PAGE JS LOADED");

import { initReveal, loadSettings, setupMenuToggle } from "./common.js";
import { getAbout, getSkills } from "./api.js";
import { STORAGE_URL } from "./config/env.js";

/* LOAD ABOUT DATA */
async function loadAbout() {
  try {
    const data = await getAbout();
    if (!data?.length) {
      console.warn("No about data found");
      return;
    }
    const about = data[0];

    // Update section title
    const sectionTitle = document.querySelector("#about .section-title");
    if (sectionTitle && about.title) sectionTitle.textContent = about.title;

    // Update paragraphs
    const paragraphs = document.querySelectorAll("#aboutContent p");
    if (paragraphs[0] && about.description1) paragraphs[0].textContent = about.description1;
    if (paragraphs[1] && about.description2) paragraphs[1].textContent = about.description2;

    // Update years of excellence number
    const aboutNum = document.getElementById("aboutNum");
    if (aboutNum && about.years_excellence) aboutNum.textContent = about.years_excellence;

    // Update label
    const aboutLabel = document.getElementById("aboutLabel");
    if (aboutLabel && about.badge_label) aboutLabel.textContent = about.badge_label;

    // Update about image
    const aboutBoxBig = document.querySelector(".about-box-big");
    if (aboutBoxBig && about.image) {
      aboutBoxBig.style.backgroundImage = `url('${STORAGE_URL}/${about.image}')`;
      aboutBoxBig.style.backgroundSize = "cover";
      aboutBoxBig.style.backgroundPosition = "center";
      aboutBoxBig.style.backgroundRepeat = "no-repeat";
    }

    console.log("About data loaded successfully");
  } catch (error) {
    console.warn("About data error:", error);
  }
}

/* LOAD SKILLS DATA */
async function loadSkills() {
  try {
    const skills = await getSkills();
    if (!skills?.length) {
      console.warn("No skills data found");
      return;
    }
    const container = document.querySelector(".about-pills");
    if (!container) {
      console.warn("Skills container not found");
      return;
    }
    
    container.innerHTML = "";
    skills.forEach((skill) => {
      const el = document.createElement("span");
      el.className = "pill";
      el.textContent = skill.name;
      container.appendChild(el);
    });

    console.log("Skills loaded successfully");
  } catch (error) {
    console.warn("Skills error:", error);
  }
}

/* INIT */
async function init() {
  console.log("INIT START");
  setupMenuToggle();
  await Promise.allSettled([loadSettings(), loadAbout(), loadSkills()]);
  initReveal();
  console.log("INIT DONE");
}

// Load on page ready
if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", init);
} else {
  init();
}