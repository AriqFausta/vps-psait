// ==================== API BASE FUNCTIONS ====================
const API_URL = "http://localhost:8001/api";

console.log("Admin API URL:", API_URL);

export async function apiGet(endpoint) {
  try {
    const url = `${API_URL}${endpoint}`;
    console.log(`[GET] ${url}`);
    const res = await fetch(url, {
      method: "GET",
      headers: { 
        "Content-Type": "application/json",
        "Accept": "application/json"
      },
    });
    
    if (!res.ok) {
      const error = await res.text();
      console.error(`API Error ${res.status}:`, error);
      throw new Error(`HTTP ${res.status}: ${res.statusText}\n${error}`);
    }
    
    const data = await res.json();
    console.log(`[GET SUCCESS] ${url}:`, data);
    return data;
  } catch (error) {
    console.error(`[GET FAILED] ${endpoint}:`, error);
    throw error;
  }
}

export async function apiPost(endpoint, data) {
  try {
    const url = `${API_URL}${endpoint}`;
    console.log(`[POST] ${url}`, data);
    const res = await fetch(url, {
      method: "POST",
      headers: { 
        "Content-Type": "application/json",
        "Accept": "application/json"
      },
      body: JSON.stringify(data),
    });
    
    if (!res.ok) {
      const error = await res.text();
      console.error(`API Error ${res.status}:`, error);
      throw new Error(`HTTP ${res.status}: ${res.statusText}\n${error}`);
    }
    
    const result = await res.json();
    console.log(`[POST SUCCESS] ${url}:`, result);
    return result;
  } catch (error) {
    console.error(`[POST FAILED] ${endpoint}:`, error);
    throw error;
  }
}

export async function apiPut(endpoint, data) {
  try {
    const url = `${API_URL}${endpoint}`;
    console.log(`[PUT] ${url}`, data);
    const res = await fetch(url, {
      method: "PUT",
      headers: { 
        "Content-Type": "application/json",
        "Accept": "application/json"
      },
      body: JSON.stringify(data),
    });
    
    if (!res.ok) {
      const error = await res.text();
      console.error(`API Error ${res.status}:`, error);
      throw new Error(`HTTP ${res.status}: ${res.statusText}\n${error}`);
    }
    
    const result = await res.json();
    console.log(`[PUT SUCCESS] ${url}:`, result);
    return result;
  } catch (error) {
    console.error(`[PUT FAILED] ${endpoint}:`, error);
    throw error;
  }
}

export async function apiDelete(endpoint) {
  try {
    const url = `${API_URL}${endpoint}`;
    console.log(`[DELETE] ${url}`);
    const res = await fetch(url, {
      method: "DELETE",
      headers: { 
        "Content-Type": "application/json",
        "Accept": "application/json"
      },
    });
    
    if (!res.ok) {
      const error = await res.text();
      console.error(`API Error ${res.status}:`, error);
      throw new Error(`HTTP ${res.status}: ${res.statusText}\n${error}`);
    }
    
    const result = await res.json();
    console.log(`[DELETE SUCCESS] ${url}:`, result);
    return result;
  } catch (error) {
    console.error(`[DELETE FAILED] ${endpoint}:`, error);
    throw error;
  }
}

// ==================== UI UTILITIES ====================
export function showToast(message, type = "success") {
  const container = document.getElementById("toastContainer");
  if (!container) return;

  const toast = document.createElement("div");
  toast.className = `toast toast-${type}`;
  toast.textContent = message;

  const bgColor = type === "error" ? "#dc3545" : type === "warning" ? "#ffc107" : "#28a745";
  const textColor = type === "warning" ? "#333" : "#fff";

  toast.style.cssText = `
    position: fixed;
    bottom: 20px;
    right: 20px;
    background-color: ${bgColor};
    color: ${textColor};
    padding: 12px 20px;
    border-radius: 4px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    z-index: 9999;
    animation: slideIn 0.3s ease-out;
  `;

  container.appendChild(toast);
  setTimeout(() => toast.remove(), 3000);
}

export function openModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.style.display = "flex";
    modal.classList.add("show");
  }
}

export function closeModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.style.display = "none";
    modal.classList.remove("show");
  }
}

// ==================== PAGE INITIALIZATION ====================
export function initAdminPage() {
  // Sidebar toggle
  const hamburgerBtn = document.getElementById("hamburgerBtn");
  const sidebar = document.getElementById("sidebar");
  const overlay = document.getElementById("overlay");

  if (hamburgerBtn && sidebar) {
    hamburgerBtn.addEventListener("click", () => {
      sidebar.classList.toggle("open");
      overlay?.classList.toggle("show");
    });

    overlay?.addEventListener("click", () => {
      sidebar.classList.remove("open");
      overlay.classList.remove("show");
    });
  }

  // Modal close on overlay click
  const modals = document.querySelectorAll(".modal");
  modals.forEach((modal) => {
    modal.addEventListener("click", (e) => {
      if (e.target === modal) {
        modal.style.display = "none";
        modal.classList.remove("show");
      }
    });

    const closeBtn = modal.querySelector(".modal-close");
    if (closeBtn) {
      closeBtn.addEventListener("click", () => {
        modal.style.display = "none";
        modal.classList.remove("show");
      });
    }
  });

  // Add CSS animation for toast if not already present
  if (!document.getElementById("toastAnimation")) {
    const style = document.createElement("style");
    style.id = "toastAnimation";
    style.textContent = `
      @keyframes slideIn {
        from {
          transform: translateX(400px);
          opacity: 0;
        }
        to {
          transform: translateX(0);
          opacity: 1;
        }
      }
    `;
    document.head.appendChild(style);
  }
}
