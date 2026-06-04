@extends('admin.layout')

@section('title', 'About')
@section('page_title', 'About Section')
@section('breadcrumb', 'About')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">About Content</div>
        <span class="text-muted text-sm">Company information and description</span>
    </div>
    <div class="card-body">
        <div class="form-grid">
            <div class="field-group">
                <label>Section Title</label>
                <input type="text" id="title" placeholder="Driven by Craft, Defined by Results" />
            </div>
            <div class="field-group">
                <label>Description 1</label>
                <textarea id="description1" placeholder="Paragraf pertama tentang perusahaan..."></textarea>
            </div>
            <div class="field-group">
                <label>Description 2</label>
                <textarea id="description2" placeholder="Paragraf kedua tentang tim atau pendekatan..."></textarea>
            </div>
            <div class="form-grid form-grid-2">
                <div class="field-group">
                    <label>Years of Excellence</label>
                    <input type="text" id="years_excellence" placeholder="10+" />
                </div>
                <div class="field-group">
                    <label>Badge Label</label>
                    <input type="text" id="badge_label" placeholder="Years of Excellence" />
                </div>
            </div>

            <!-- Image Upload Section -->
            <div style="margin-top: 2rem; padding-top: 1rem; border-top: 2px solid var(--gray-border);">
                <h4 style="margin-bottom: 1rem; font-weight: 700;">About Box Image</h4>
                <div class="field-group" style="margin-bottom: 1rem;">
                    <label>Upload Image</label>
                    <input type="file" id="imageInput" accept="image/jpeg,image/png,image/jpg,image/gif" />
                    <small style="color: var(--gray-light); display: block; margin-top: 0.5rem;">Max 5MB. Formats: JPG, PNG, GIF</small>
                </div>

                <!-- Image Preview -->
                <div style="margin-top: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Current Image Preview</label>
                    <div id="imagePreview" style="border: 2px dashed var(--gray-border); border-radius: 6px; padding: 1rem; text-align: center; min-height: 200px; display: flex; align-items: center; justify-content: center;">
                        <div class="text-muted">No image uploaded yet</div>
                    </div>
                    <button class="btn btn-outline btn-sm" id="removeImageBtn" style="margin-top: 0.5rem; display: none;">Remove Image</button>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button class="btn btn-dark" id="saveBtn">Save Changes</button>
            <button class="btn btn-outline" id="resetBtn">Reset</button>
        </div>
    </div>
</div>

<!-- Skills Section -->
<div class="card mt-3">
    <div class="card-header">
        <div class="card-title">Skills & Expertise</div>
        <button class="btn btn-sm btn-dark" id="addSkillBtn">+ Add Skill</button>
    </div>
    <div class="card-body">
        <div id="skillsList"></div>
    </div>
</div>

<!-- Add/Edit Skill Modal -->
<div class="modal" id="skillModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title" id="skillModalTitle">Add Skill</h3>
            <button class="modal-close" data-modal-close="skillModal">×</button>
        </div>
        <div class="modal-body">
            <div class="field-group">
                <label>Skill Name</label>
                <input type="text" id="skillName" placeholder="e.g. Web Development" />
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" data-modal-close="skillModal">Cancel</button>
            <button class="btn btn-dark" id="skillSaveBtn">Save Skill</button>
        </div>
    </div>
</div>
@endsection

@section('extra_js')
<script type="module">
    import { showToast, apiGet, apiPost, apiPut, apiDelete, openModal, closeModal } from "{{ asset('js/admin.js') }}";

    let original = {};
    let skills = [];
    let editingSkillId = null;
    let selectedImageFile = null;

    // ───── ABOUT SECTION ─────
    async function loadData() {
        try {
            const response = await apiGet("/about");
            const data = Array.isArray(response) ? response[0] : response;
            if (data) {
                document.getElementById("title").value = data.title || "";
                document.getElementById("description1").value = data.description1 || "";
                document.getElementById("description2").value = data.description2 || "";
                document.getElementById("years_excellence").value = data.years_excellence || "";
                document.getElementById("badge_label").value = data.badge_label || "";
                original = data;
                
                // Display current image if exists
                if (data.image) {
                    const imageUrl = `${window.APP_CONFIG?.STORAGE_URL || 'http://localhost:8001/storage'}/${data.image}`;
                    displayImagePreview(imageUrl);
                }
            }
        } catch (e) {
            console.log("Loading with defaults");
        }
    }

    function displayImagePreview(imagePath) {
        const previewDiv = document.getElementById("imagePreview");
        const removeBtn = document.getElementById("removeImageBtn");
        
        previewDiv.innerHTML = `<img src="${imagePath}" style="max-width: 100%; max-height: 300px; border-radius: 4px;" />`;
        removeBtn.style.display = "inline-block";
    }

    // Image input handler
    document.getElementById("imageInput").addEventListener("change", (e) => {
        const file = e.target.files[0];
        if (file) {
            selectedImageFile = file;
            const reader = new FileReader();
            reader.onload = (event) => {
                displayImagePreview(event.target.result);
            };
            reader.readAsDataURL(file);
        }
    });

    // Remove image button handler
    document.getElementById("removeImageBtn").addEventListener("click", () => {
        selectedImageFile = null;
        document.getElementById("imageInput").value = "";
        document.getElementById("imagePreview").innerHTML = '<div class="text-muted">No image uploaded yet</div>';
        document.getElementById("removeImageBtn").style.display = "none";
    });

    document.getElementById("saveBtn").addEventListener("click", async () => {
        try {
            const formData = new FormData();
            formData.append("title", document.getElementById("title").value);
            formData.append("description1", document.getElementById("description1").value);
            formData.append("description2", document.getElementById("description2").value);
            formData.append("years_excellence", document.getElementById("years_excellence").value);
            formData.append("badge_label", document.getElementById("badge_label").value);
            formData.append("_method", "PUT");
            
            if (selectedImageFile) {
                formData.append("image", selectedImageFile);
            }

            const API_BASE = window.APP_CONFIG?.API_URL || 'http://localhost:8001/api';
            const response = await fetch(`${API_BASE}/about/${original.id}`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData
            });

            const result = await response.json();
            
            if (response.ok) {
                showToast("About section updated successfully");
                selectedImageFile = null;
                document.getElementById("imageInput").value = "";
                await loadData();
            } else {
                showToast(result.error || "Failed to save about section", "error");
            }
        } catch (e) {
            showToast("Failed to save about section", "error");
            console.error(e);
        }
    });

    document.getElementById("resetBtn").addEventListener("click", () => {
        document.getElementById("title").value = original.title || "";
        document.getElementById("description1").value = original.description1 || "";
        document.getElementById("description2").value = original.description2 || "";
        document.getElementById("years_excellence").value = original.years_excellence || "";
        document.getElementById("badge_label").value = original.badge_label || "";
        selectedImageFile = null;
        document.getElementById("imageInput").value = "";
        if (original.image) {
            const imageUrl = `${window.APP_CONFIG?.STORAGE_URL || 'http://localhost:8001/storage'}/${original.image}`;
            displayImagePreview(imageUrl);
        }
        showToast("Form reset");
    });

    // ───── SKILLS SECTION ─────
    async function loadSkills() {
        try {
            skills = await apiGet("/about/skills");
            renderSkills();
        } catch (e) {
            showToast("Could not load skills", "error");
        }
    }

    function renderSkills() {
        const container = document.getElementById("skillsList");
        if (!skills.length) {
            container.innerHTML = '<div class="text-muted">No skills added yet. Click "Add Skill" to get started.</div>';
            return;
        }
        
        container.innerHTML = skills.map(skill => `
            <div class="skill-item">
                <span>${skill.name}</span>
                <div class="flex-gap-half">
                    <button class="btn btn-sm btn-outline edit-skill-btn" data-id="${skill.id}" data-name="${skill.name}">Edit</button>
                    <button class="btn btn-sm btn-danger delete-skill-btn" data-id="${skill.id}">Delete</button>
                </div>
            </div>
        `).join("");

        // Attach event listeners
        document.querySelectorAll('.edit-skill-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                editingSkillId = btn.dataset.id;
                document.getElementById("skillName").value = btn.dataset.name;
                document.getElementById("skillModalTitle").textContent = "Edit Skill";
                openModal("skillModal");
            });
        });

        document.querySelectorAll('.delete-skill-btn').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                if (confirm("Delete this skill?")) {
                    try {
                        await apiDelete(`/about/skills/${btn.dataset.id}`);
                        showToast("Skill deleted");
                        loadSkills();
                    } catch (e) {
                        showToast("Failed to delete skill", "error");
                    }
                }
            });
        });
    }

    document.getElementById("addSkillBtn").addEventListener("click", () => {
        editingSkillId = null;
        document.getElementById("skillName").value = "";
        document.getElementById("skillModalTitle").textContent = "Add Skill";
        openModal("skillModal");
    });

    document.getElementById("skillSaveBtn").addEventListener("click", async () => {
        const name = document.getElementById("skillName").value.trim();
        if (!name) {
            showToast("Skill name required", "error");
            return;
        }

        try {
            if (editingSkillId) {
                await apiPut(`/about/skills/${editingSkillId}`, { skill_name: name });
                showToast("Skill updated");
            } else {
                await apiPost("/about/skills", { skill_name: name });
                showToast("Skill added");
            }
            closeModal("skillModal");
            loadSkills();
        } catch (e) {
            showToast("Failed to save skill", "error");
        }
    });

    loadData();
    loadSkills();
</script>
@endsection
