@extends('admin.layout')

@section('title', 'Technologies')
@section('page_title', 'Technologies')
@section('breadcrumb', 'Technologies')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">Technology Categories</div>
        <button class="btn btn-dark btn-sm" id="addCategoryTrigger" data-modal-open="categoryModal">+ Add Category</button>
    </div>
    <div class="card-body">
        <div id="categoriesList">
            <div class="loading-state">Loading...</div>
        </div>
        <button class="add-btn" id="addCategoryTrigger2">+ Add New Category</button>
    </div>
</div>

<!-- Category Modal -->
<div class="modal" id="categoryModal">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title" id="categoryModalTitle">Add Category</div>
            <button class="modal-close" data-modal-close="categoryModal">x</button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="categoryId" />
            <div class="form-grid">
                <div class="field-group">
                    <label>Category Name</label>
                    <input type="text" id="categoryName" placeholder="e.g. Frontend" maxlength="50" />
                    <div class="char-counter" id="categoryNameCounter"></div>
                    <div class="field-hint">3–50 characters.</div>
                </div>
                <div class="field-group">
                    <label>Description</label>
                    <textarea id="categoryDesc" placeholder="Brief description..."></textarea>
                    <div class="char-counter" id="categoryDescCounter"></div>
                    <div class="field-hint">10–200 characters.</div>
                </div>
                <div class="field-group">
                    <label>Order</label>
                    <input type="number" id="categoryOrder" placeholder="0" min="0" />
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" data-modal-close="categoryModal">Cancel</button>
            <button class="btn btn-dark" id="saveCategoryBtn">Save Category</button>
        </div>
    </div>
</div>

<!-- Technology Modal -->
<div class="modal" id="technologyModal">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title" id="technologyModalTitle">Add Technology</div>
            <button class="modal-close" data-modal-close="technologyModal">x</button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="technologyId" />
            <input type="hidden" id="technologyCategoryId" />
            <div class="form-grid">
                <div class="field-group">
                    <label>Technology Name</label>
                    <input type="text" id="technologyName" placeholder="e.g. React" maxlength="50" />
                    <div class="char-counter" id="technologyNameCounter"></div>
                    <div class="field-hint">3–50 characters.</div>
                </div>
                <div class="field-group">
                    <label>Icon (Font Awesome class)</label>
                    <input type="text" id="technologyIcon" placeholder="e.g. react (for fab fa-react)" maxlength="50" />
                    <div class="field-hint">Leave blank for no icon.</div>
                </div>
                <div class="field-group">
                    <label>Order</label>
                    <input type="number" id="technologyOrder" placeholder="0" min="0" />
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" data-modal-close="technologyModal">Cancel</button>
            <button class="btn btn-dark" id="saveTechnologyBtn">Save Technology</button>
        </div>
    </div>
</div>
@endsection

@section('extra_js')
<script type="module">
    import { initAdminPage, showToast, apiGet, apiPost, apiPut, apiDelete, openModal, closeModal } from "{{ asset('js/admin.js') }}";

    initAdminPage();

    let categories = [];
    let currentCategory = null;
    let editingCategoryId = null;
    let editingTechnologyId = null;

    function updateCounter(id, max) {
        const el = document.getElementById(id);
        const counter = document.getElementById(id + "Counter");
        if (!el || !counter) return;
        const len = el.value.length;
        counter.textContent = len + " / " + max;
        counter.style.color = len > max ? "#d32f2f" : len > max * 0.85 ? "#e6a817" : "#999";
    }

    async function loadCategories() {
        try {
            categories = await apiGet("/technologies");
            renderCategories();
        } catch (e) {
            showToast("Could not load categories", "error");
        }
    }

    function renderCategories() {
        const list = document.getElementById("categoriesList");
        if (!categories.length) {
            list.innerHTML = `<div class="loading-state">No categories yet</div>`;
            return;
        }
        list.innerHTML = categories.map(cat => `
            <div class="card mb-4">
                <div class="card-header">
                    <div style="flex: 1;">
                        <div class="list-name">${cat.name}</div>
                        <div class="list-desc">${cat.description || 'No description'}</div>
                    </div>
                    <div class="list-actions">
                        <button class="icon-btn" onclick="editCategory(${cat.id})">✏</button>
                        <button class="icon-btn del" onclick="deleteCategory(${cat.id})">✕</button>
                    </div>
                </div>
                <div class="card-body">
                    <div id="technologies-${cat.id}" class="tech-grid">
                        ${cat.technologies.map(tech => `
                            <div class="tech-item">
                                <span>${tech.name}</span>
                                <div class="flex-gap-half">
                                    <button class="icon-btn button-small" onclick="editTechnology(${cat.id}, ${tech.id})">✏</button>
                                    <button class="icon-btn del button-small" onclick="deleteTechnology(${tech.id})">✕</button>
                                </div>
                            </div>
                        `).join("")}
                    </div>
                    <button class="add-btn mt-3" onclick="showAddTechnologyModal(${cat.id})">+ Add Technology</button>
                </div>
            </div>
        `).join("");
    }

    window.editCategory = async (id) => {
        const category = categories.find(c => c.id === id);
        if (category) {
            editingCategoryId = id;
            document.getElementById("categoryId").value = id;
            document.getElementById("categoryName").value = category.name;
            document.getElementById("categoryDesc").value = category.description || "";
            document.getElementById("categoryOrder").value = category.order || 0;
            document.getElementById("categoryModalTitle").textContent = "Edit Category";
            openModal("categoryModal");
        }
    };

    window.deleteCategory = async (id) => {
        if (!confirm("Delete this category and all its technologies?")) return;
        try {
            await apiDelete(`/technologies/categories/${id}`);
            categories = categories.filter(c => c.id !== id);
            renderCategories();
            showToast("Category deleted");
        } catch (e) {
            showToast("Failed to delete category", "error");
        }
    };

    window.showAddTechnologyModal = (categoryId) => {
        editingTechnologyId = null;
        document.getElementById("technologyId").value = "";
        document.getElementById("technologyCategoryId").value = categoryId;
        document.getElementById("technologyName").value = "";
        document.getElementById("technologyIcon").value = "";
        document.getElementById("technologyOrder").value = 0;
        document.getElementById("technologyModalTitle").textContent = "Add Technology";
        openModal("technologyModal");
    };

    window.editTechnology = async (categoryId, techId) => {
        const category = categories.find(c => c.id === categoryId);
        const tech = category?.technologies.find(t => t.id === techId);
        if (tech) {
            editingTechnologyId = techId;
            document.getElementById("technologyId").value = techId;
            document.getElementById("technologyCategoryId").value = categoryId;
            document.getElementById("technologyName").value = tech.name;
            document.getElementById("technologyIcon").value = tech.icon || "";
            document.getElementById("technologyOrder").value = tech.order || 0;
            document.getElementById("technologyModalTitle").textContent = "Edit Technology";
            openModal("technologyModal");
        }
    };

    window.deleteTechnology = async (id) => {
        if (!confirm("Delete this technology?")) return;
        try {
            await apiDelete(`/technologies/${id}`);
            categories.forEach(c => {
                c.technologies = c.technologies.filter(t => t.id !== id);
            });
            renderCategories();
            showToast("Technology deleted");
        } catch (e) {
            showToast("Failed to delete technology", "error");
        }
    };

    document.getElementById("addCategoryTrigger").addEventListener("click", () => {
        editingCategoryId = null;
        document.getElementById("categoryId").value = "";
        document.getElementById("categoryName").value = "";
        document.getElementById("categoryDesc").value = "";
        document.getElementById("categoryOrder").value = 0;
        document.getElementById("categoryModalTitle").textContent = "Add Category";
        openModal("categoryModal");
    });

    document.getElementById("addCategoryTrigger2").addEventListener("click", () => {
        document.getElementById("addCategoryTrigger").click();
    });

    document.getElementById("categoryName").addEventListener("input", () => updateCounter("categoryName", 50));
    document.getElementById("categoryDesc").addEventListener("input", () => updateCounter("categoryDesc", 200));
    document.getElementById("technologyName").addEventListener("input", () => updateCounter("technologyName", 50));

    document.getElementById("saveCategoryBtn").addEventListener("click", async () => {
        const name = document.getElementById("categoryName").value.trim();
        const desc = document.getElementById("categoryDesc").value.trim();
        const order = document.getElementById("categoryOrder").value || 0;

        if (name.length < 3) {
            showToast("Category name must be at least 3 characters", "error");
            return;
        }

        try {
            if (editingCategoryId) {
                await apiPut(`/technologies/categories/${editingCategoryId}`, { name, description: desc, order: parseInt(order) });
                showToast("Category updated");
            } else {
                await apiPost("/technologies/categories", { name, description: desc, order: parseInt(order) });
                showToast("Category added");
            }
            closeModal("categoryModal");
            loadCategories();
        } catch (e) {
            showToast("Failed to save category", "error");
        }
    });

    document.getElementById("saveTechnologyBtn").addEventListener("click", async () => {
        const name = document.getElementById("technologyName").value.trim();
        const icon = document.getElementById("technologyIcon").value.trim();
        const categoryId = document.getElementById("technologyCategoryId").value;
        const order = document.getElementById("technologyOrder").value || 0;

        if (name.length < 3) {
            showToast("Technology name must be at least 3 characters", "error");
            return;
        }

        try {
            if (editingTechnologyId) {
                await apiPut(`/technologies/${editingTechnologyId}`, { 
                    technology_category_id: categoryId, 
                    name, 
                    icon: icon || null, 
                    order: parseInt(order) 
                });
                showToast("Technology updated");
            } else {
                await apiPost("/technologies", { 
                    technology_category_id: categoryId, 
                    name, 
                    icon: icon || null, 
                    order: parseInt(order) 
                });
                showToast("Technology added");
            }
            closeModal("technologyModal");
            loadCategories();
        } catch (e) {
            showToast("Failed to save technology", "error");
        }
    });

    loadCategories();
</script>
@endsection
