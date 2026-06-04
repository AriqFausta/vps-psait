@extends('admin.layout')

@section('title', 'Portfolio')
@section('page_title', 'Portfolio')
@section('breadcrumb', 'Portfolio')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">Portfolio Projects</div>
        <button class="btn btn-dark btn-sm" id="addProjectTrigger" data-modal-open="portfolioModal">+ Add Project</button>
    </div>
    <div class="card-body">
        <div class="portfolio-admin-grid" id="portfolioGrid">
            <div style="grid-column: 1/-1; text-align: center; padding: 2rem; color: var(--gray-light)">Loading...</div>
        </div>
    </div>
</div>

<!-- Portfolio Modal -->
<div class="modal" id="portfolioModal">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title">Add/Edit Project</div>
            <button class="modal-close" data-modal-close="portfolioModal">x</button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="portfolioId" />
            
            <!-- Basic Info -->
            <div class="divider-section">
                <h4 class="section-header">Basic Information</h4>
                <div class="form-grid">
                    <div class="field-group">
                        <label>Project Title *</label>
                        <input type="text" id="projectTitle" placeholder="Project name" />
                    </div>
                    <div class="field-group">
                        <label>Category *</label>
                        <input type="text" id="projectCategory" placeholder="e.g. Web Design" />
                    </div>
                    <div class="field-group" style="grid-column: 1 / -1;">
                        <label>Description *</label>
                        <textarea id="projectDesc" placeholder="Project description..."></textarea>
                    </div>
                </div>
            </div>

            <!-- Metrics -->
            <div class="divider-section">
                <h4 class="section-header">Project Metrics</h4>
                <div class="form-grid">
                    <div class="field-group">
                        <label>Conversion Improvement</label>
                        <input type="text" id="projectConversion" placeholder="e.g. +31%" />
                    </div>
                    <div class="field-group">
                        <label>Checkout Time Reduction</label>
                        <input type="text" id="projectCheckout" placeholder="e.g. -42%" />
                    </div>
                    <div class="field-group">
                        <label>Project Duration Metric</label>
                        <input type="text" id="projectDurationMetric" placeholder="e.g. 3 mo" />
                    </div>
                </div>
            </div>

            <!-- Project Info -->
            <div class="divider-section">
                <h4 class="section-header">Project Info</h4>
                <div class="form-grid">
                    <div class="field-group">
                        <label>Client Name</label>
                        <input type="text" id="projectClient" placeholder="Client name" />
                    </div>
                    <div class="field-group">
                        <label>Year</label>
                        <input type="text" id="projectYear" placeholder="e.g. 2025" />
                    </div>
                    <div class="field-group">
                        <label>Scope</label>
                        <input type="text" id="projectScope" placeholder="e.g. Website, UI/UX" />
                    </div>
                    <div class="field-group">
                        <label>Industry</label>
                        <input type="text" id="projectIndustry" placeholder="e.g. Fashion Retail" />
                    </div>
                    <div class="field-group">
                        <label>Duration</label>
                        <input type="text" id="projectDuration" placeholder="e.g. 12 Weeks" />
                    </div>
                </div>
            </div>

            <!-- Overview -->
            <div style="margin-bottom: 2rem; border-bottom: 2px solid var(--gray-border); padding-bottom: 1rem;">
                <h4 style="margin-bottom: 1rem; font-weight: 700;">Overview</h4>
                <div class="field-group">
                    <label>Detailed Overview</label>
                    <textarea id="projectOverview" placeholder="Detailed project overview..." style="height: 120px;"></textarea>
                </div>
            </div>

            <!-- Portfolio Image Upload -->
            <div style="margin-bottom: 2rem; border-bottom: 2px solid var(--gray-border); padding-bottom: 1rem;">
                <h4 style="margin-bottom: 1rem; font-weight: 700;">Portfolio Image</h4>
                <div class="field-group" style="margin-bottom: 1rem;">
                    <label>Upload Portfolio Image</label>
                    <input type="file" id="portfolioImageInput" accept="image/jpeg,image/png,image/jpg,image/gif" />
                    <small style="color: var(--gray-light); display: block; margin-top: 0.5rem;">Max 5MB. Formats: JPG, PNG, GIF</small>
                </div>
                <!-- Image Preview -->
                <div style="margin-top: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Current Image Preview</label>
                    <div id="portfolioImagePreview" style="border: 2px dashed var(--gray-border); border-radius: 6px; padding: 1rem; text-align: center; min-height: 150px; display: flex; align-items: center; justify-content: center;">
                        <div class="text-muted">No image uploaded</div>
                    </div>
                    <button type="button" class="btn btn-outline btn-sm" id="removePortfolioImageBtn" style="margin-top: 0.5rem; display: none;">Remove Image</button>
                </div>
            </div>

            <!-- Deliverables -->
            <div style="margin-bottom: 2rem; padding-bottom: 1rem;">
                <h4 style="margin-bottom: 1rem; font-weight: 700;">What We Delivered</h4>
                <div id="deliverablesList" style="margin-bottom: 1rem;"></div>
                <button type="button" class="btn btn-outline btn-sm" id="addDeliverableBtn" style="width: 100%; margin-top: 0.5rem;">+ Add Deliverable</button>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" data-modal-close="portfolioModal">Cancel</button>
            <button class="btn btn-dark" id="saveProjectBtn">Save Project</button>
        </div>
    </div>
</div>
@endsection

@section('extra_css')
<style>
.portfolio-admin-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
}
.portfolio-admin-card {
    border: 1px solid var(--gray-border);
    border-radius: 6px;
    overflow: hidden;
    background: var(--white);
    transition: all 0.2s ease;
}
.portfolio-admin-card:hover {
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
}
.pa-thumb {
    height: 130px;
    background: var(--black);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    font-weight: 900;
    color: rgba(255, 255, 255, 0.12);
    position: relative;
}
.pa-body {
    padding: 1rem 1.1rem;
}
.pa-title {
    font-size: 0.9rem;
    font-weight: 500;
    color: var(--black);
}

.btn-sm {
    padding: 0.5rem 1rem;
    font-size: 0.85rem;
}

.modal-box {
    max-height: 90vh !important;
    overflow-y: auto !important;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.field-group {
    display: flex;
    flex-direction: column;
}

.field-group label {
    margin-bottom: 0.4rem;
    font-weight: 600;
    font-size: 0.9rem;
}

.field-group input,
.field-group textarea {
    padding: 0.6rem;
    border: 1px solid var(--gray-border);
    border-radius: 4px;
    font-size: 0.9rem;
}

.field-group textarea {
    resize: vertical;
}

.btn-outline {
    border: 1px solid var(--gray-border);
    background: transparent;
    padding: 0.6rem 1rem;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.2s ease;
    font-weight: 600;
}

.btn-outline:hover {
    background: var(--gray-light);
}

@media (max-width: 900px) {
    .portfolio-admin-grid { grid-template-columns: repeat(2, 1fr); }
    .form-grid { grid-template-columns: 1fr; }
}
@media (max-width: 600px) {
    .portfolio-admin-grid { grid-template-columns: 1fr; }
}
</style>
@endsection

@section('extra_js')
<script type="module">
    import { initAdminPage, showToast, apiGet, apiPost, apiPut, apiDelete, openModal, closeModal } from "{{ asset('js/admin.js') }}";

    initAdminPage();

    let portfolio = [];
    let editingId = null;
    let currentDeliverables = [];
    let selectedPortfolioImageFile = null;

    async function loadPortfolio() {
        try {
            portfolio = await apiGet("/portfolio");
            renderPortfolio();
        } catch (e) {
            showToast("Could not load portfolio", "error");
        }
    }

    function displayPortfolioImagePreview(imagePath) {
        const previewDiv = document.getElementById("portfolioImagePreview");
        const removeBtn = document.getElementById("removePortfolioImageBtn");
        
        previewDiv.innerHTML = `<img src="${imagePath}" style="max-width: 100%; max-height: 200px; border-radius: 4px;" />`;
        removeBtn.style.display = "inline-block";
    }

    // Portfolio image input handler
    document.getElementById("portfolioImageInput").addEventListener("change", (e) => {
        const file = e.target.files[0];
        if (file) {
            selectedPortfolioImageFile = file;
            const reader = new FileReader();
            reader.onload = (event) => {
                displayPortfolioImagePreview(event.target.result);
            };
            reader.readAsDataURL(file);
        }
    });

    // Remove portfolio image button handler
    document.getElementById("removePortfolioImageBtn").addEventListener("click", () => {
        selectedPortfolioImageFile = null;
        document.getElementById("portfolioImageInput").value = "";
        document.getElementById("portfolioImagePreview").innerHTML = '<div class="text-muted">No image uploaded</div>';
        document.getElementById("removePortfolioImageBtn").style.display = "none";
    });

    function renderPortfolio() {
        const grid = document.getElementById("portfolioGrid");
        if (!portfolio.length) {
            grid.innerHTML = `<div style="grid-column: 1/-1; text-align: center; padding: 2rem; color: var(--gray-light)">No projects yet</div>`;
            return;
        }
        grid.innerHTML = portfolio.map(p => `
            <div class="portfolio-admin-card">
                <div class="pa-thumb" style="background: ${p.portfolio_image ? '#ddd' : 'var(--black)'};">
                    ${p.portfolio_image 
                        ? `<img src="${window.APP_CONFIG?.STORAGE_URL || 'http://localhost:8001/storage'}/${p.portfolio_image}" style="width: 100%; height: 100%; object-fit: cover;" />`
                        : `<div>${p.title?.charAt(0) || "?"}</div>`
                    }
                </div>
                <div class="pa-body">
                    <div style="font-size: 0.68rem; color: var(--gray-light); text-transform: uppercase; margin-bottom: 0.3rem">${p.category || "Uncategorized"}</div>
                    <div class="pa-title">${p.title}</div>
                    <div style="margin-top: 0.5rem; display: flex; gap: 0.3rem;">
                        <button class="icon-btn" onclick="editProject(${p.id})">✏</button>
                        <button class="icon-btn del" onclick="deleteProject(${p.id})">✕</button>
                    </div>
                </div>
            </div>
        `).join("");
    }

    function renderDeliverables() {
        const container = document.getElementById("deliverablesList");
        if (!currentDeliverables.length) {
            container.innerHTML = "";
            return;
        }
        
        container.innerHTML = currentDeliverables.map((d, idx) => `
            <div style="padding: 1rem; background: var(--light-bg); border-radius: 6px; margin-bottom: 0.8rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                    <label style="font-weight: 600;">Deliverable ${idx + 1}</label>
                    <button type="button" class="icon-btn del" onclick="removeDeliverable(${idx})">✕</button>
                </div>
                <input type="text" value="${d.title || ''}" placeholder="Title" 
                       onchange="updateDeliverable(${idx}, 'title', this.value)" 
                       style="width: 100%; margin-bottom: 0.5rem; padding: 0.5rem; border: 1px solid var(--gray-border); border-radius: 4px;" />
                <textarea placeholder="Description" 
                          onchange="updateDeliverable(${idx}, 'description', this.value)" 
                          style="width: 100%; height: 60px; padding: 0.5rem; border: 1px solid var(--gray-border); border-radius: 4px;">${d.description || ''}</textarea>
            </div>
        `).join("");
    }

    window.removeDeliverable = (idx) => {
        currentDeliverables.splice(idx, 1);
        renderDeliverables();
    };

    window.updateDeliverable = (idx, field, value) => {
        if (currentDeliverables[idx]) {
            currentDeliverables[idx][field] = value;
        }
    };

    window.editProject = async (id) => {
        const project = portfolio.find(p => p.id === id);
        if (project) {
            editingId = id;
            currentDeliverables = JSON.parse(JSON.stringify(project.deliverables || []));
            selectedPortfolioImageFile = null;
            
            document.getElementById("portfolioId").value = id;
            document.getElementById("projectTitle").value = project.title;
            document.getElementById("projectCategory").value = project.category || "";
            document.getElementById("projectDesc").value = project.description || "";
            
            document.getElementById("projectConversion").value = project.conversion_improvement || "";
            document.getElementById("projectCheckout").value = project.checkout_time_reduction || "";
            document.getElementById("projectDurationMetric").value = project.project_duration_metric || "";
            
            document.getElementById("projectClient").value = project.client_name || "";
            document.getElementById("projectYear").value = project.year || "";
            document.getElementById("projectScope").value = project.scope || "";
            document.getElementById("projectIndustry").value = project.industry || "";
            document.getElementById("projectDuration").value = project.duration || "";
            
            document.getElementById("projectOverview").value = project.overview || "";
            
            // Display current image if exists
            if (project.portfolio_image) {
                const imageUrl = `${window.APP_CONFIG?.STORAGE_URL || 'http://localhost:8001/storage'}/${project.portfolio_image}`;
                displayPortfolioImagePreview(imageUrl);
            } else {
                document.getElementById("portfolioImagePreview").innerHTML = '<div class="text-muted">No image uploaded</div>';
                document.getElementById("removePortfolioImageBtn").style.display = "none";
            }
            document.getElementById("portfolioImageInput").value = "";
            
            renderDeliverables();
            openModal("portfolioModal");
        }
    };

    window.deleteProject = async (id) => {
        if (!confirm("Delete this project?")) return;
        try {
            await apiDelete(`/portfolio/${id}`);
            portfolio = portfolio.filter(p => p.id !== id);
            renderPortfolio();
            showToast("Project deleted");
        } catch (e) {
            showToast("Failed to delete project", "error");
        }
    };

    document.getElementById("addProjectTrigger").addEventListener("click", () => {
        editingId = null;
        currentDeliverables = [];
        selectedPortfolioImageFile = null;
        
        document.getElementById("portfolioId").value = "";
        document.getElementById("projectTitle").value = "";
        document.getElementById("projectCategory").value = "";
        document.getElementById("projectDesc").value = "";
        
        document.getElementById("projectConversion").value = "";
        document.getElementById("projectCheckout").value = "";
        document.getElementById("projectDurationMetric").value = "";
        
        document.getElementById("projectClient").value = "";
        document.getElementById("projectYear").value = "";
        document.getElementById("projectScope").value = "";
        document.getElementById("projectIndustry").value = "";
        document.getElementById("projectDuration").value = "";
        
        document.getElementById("projectOverview").value = "";
        document.getElementById("portfolioImageInput").value = "";
        document.getElementById("portfolioImagePreview").innerHTML = '<div class="text-muted">No image uploaded</div>';
        document.getElementById("removePortfolioImageBtn").style.display = "none";
        
        renderDeliverables();
        openModal("portfolioModal");
    });

    document.getElementById("addDeliverableBtn").addEventListener("click", () => {
        currentDeliverables.push({ title: "", description: "" });
        renderDeliverables();
    });

    document.getElementById("saveProjectBtn").addEventListener("click", async () => {
        const title = document.getElementById("projectTitle").value.trim();
        const category = document.getElementById("projectCategory").value.trim();
        const desc = document.getElementById("projectDesc").value.trim();

        if (!title || !category || !desc) {
            showToast("Title, Category, and Description are required", "error");
            return;
        }

        const formData = new FormData();
        formData.append("title", title);
        formData.append("category", category);
        formData.append("description", desc);
        formData.append("conversion_improvement", document.getElementById("projectConversion").value.trim());
        formData.append("checkout_time_reduction", document.getElementById("projectCheckout").value.trim());
        formData.append("project_duration_metric", document.getElementById("projectDurationMetric").value.trim());
        formData.append("client_name", document.getElementById("projectClient").value.trim());
        formData.append("year", document.getElementById("projectYear").value.trim());
        formData.append("scope", document.getElementById("projectScope").value.trim());
        formData.append("industry", document.getElementById("projectIndustry").value.trim());
        formData.append("duration", document.getElementById("projectDuration").value.trim());
        formData.append("overview", document.getElementById("projectOverview").value.trim());
        
        if (currentDeliverables.filter(d => d.title.trim() !== "").length > 0) {
            formData.append("deliverables", JSON.stringify(currentDeliverables.filter(d => d.title.trim() !== "")));
        }
        
        if (selectedPortfolioImageFile) {
            formData.append("portfolio_image", selectedPortfolioImageFile);
        }

        try {
            const API_BASE = window.APP_CONFIG?.API_URL || 'http://localhost:8001/api';
            const url = editingId ? `${API_BASE}/portfolio/${editingId}` : `${API_BASE}/portfolio`;
            const method = editingId ? 'PUT' : 'POST';
            
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData
            });

            const result = await response.json();
            
            if (response.ok) {
                showToast(editingId ? "Project updated" : "Project added");
                closeModal("portfolioModal");
                loadPortfolio();
            } else {
                showToast(result.error || "Failed to save project", "error");
            }
        } catch (e) {
            showToast("Failed to save project: " + (e.message || ""), "error");
        }
    });

    loadPortfolio();
</script>
@endsection
