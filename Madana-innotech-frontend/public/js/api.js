const API_URL = "http://localhost:8001/api";

export async function getHero() {
  const res = await fetch(`${API_URL}/home`);
  return res.json();
}

export async function getAbout() {
  const res = await fetch(`${API_URL}/about`);
  return res.json();
}

export async function getSkills() {
  try {
    const res = await fetch(`${API_URL}/about/skills`);
    return await res.json();
  } catch (e) {
    return [];
  }
}

export async function getServices() {
  const res = await fetch(`${API_URL}/services`);
  return res.json();
}

export async function getTechnologies() {
  try {
    const res = await fetch(`${API_URL}/technologies`);
    return await res.json();
  } catch (e) {
    return [];
  }
}

export async function getPortfolio() {
  const res = await fetch(`${API_URL}/portfolio`);
  return res.json();
}

export async function getPortfolioById(id) {
  const res = await fetch(`${API_URL}/portfolio/${id}`);
  return res.json();
}

export async function getContactInfo() {
  try {
    const res = await fetch(`${API_URL}/contact-info`);
    return await res.json();
  } catch (e) {
    return null;
  }
}

export async function getSettings() {
  try {
    const res = await fetch(`${API_URL}/settings`);
    return await res.json();
  } catch (e) {
    return null;
  }
}

export async function sendContact(data) {
  const res = await fetch(`${API_URL}/contact`, {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify(data),
  });

  return res.json();
}
