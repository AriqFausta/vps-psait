@extends('admin.layout')

@section('title', 'Services')
@section('page_title', 'Services')
@section('breadcrumb', 'Services')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">Services List</div>
        <button class="btn btn-dark btn-sm" id="addServiceTrigger" data-modal-open="serviceModal">+ Add Service</button>
    </div>
    <div class="card-body">
        <div id="servicesList">
            <div class="loading-state">Loading...</div>
        </div>
        <button class="add-btn" id="addServiceTrigger2">+ Add New Service</button>
    </div>
</div>

<!-- Service Modal -->
<div class="modal" id="serviceModal">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title" id="serviceModalTitle">Add Service</div>
            <button class="modal-close" data-modal-close="serviceModal">x</button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="serviceId" />
            <div class="form-grid">
                <div class="field-group">
                    <label>Service Name</label>
                    <input type="text" id="serviceName" placeholder="e.g. Web Development" maxlength="50" />
                    <div class="char-counter" id="serviceNameCounter"></div>
                    <div class="field-hint">3–50 characters.</div>
                </div>
                <div class="field-group">
                    <label>Description</label>
                    <textarea id="serviceDesc" placeholder="Brief description of the service..."></textarea>
                    <div class="char-counter" id="serviceDescCounter"></div>
                    <div class="field-hint">10–200 characters.</div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" data-modal-close="serviceModal">Cancel</button>
            <button class="btn btn-dark" id="saveServiceBtn">Save Service</button>
        </div>
    </div>
</div>
@endsection

@section('extra_js')
<script type="module">
    import { initAdminPage, showToast, apiGet, apiPost, apiPut, apiDelete, openModal, closeModal } from "{{ asset('js/admin.js') }}";

    initAdminPage();

    let services = [];
    let editingId = null;

    function updateCounter(id, max) {
        const el = document.getElementById(id);
        const counter = document.getElementById(id + "Counter");
        if (!el || !counter) return;
        const len = el.value.length;
        counter.textContent = len + " / " + max;
        counter.style.color = len > max ? "#d32f2f" : len > max * 0.85 ? "#e6a817" : "#999";
    }

    async function loadServices() {
        try {
            services = await apiGet("/services");
            renderServices();
        } catch (e) {
            showToast("Could not load services", "error");
        }
    }

    function renderServices() {
        const list = document.getElementById("servicesList");
        if (!services.length) {
            list.innerHTML = `<div class="loading-state">No services yet</div>`;
            return;
        }
        list.innerHTML = services.map(s => `
            <div class="list-item">
                <div class="list-body">
                    <div class="list-name">${s.name}</div>
                    <div class="list-desc">${s.description}</div>
                </div>
                <div class="list-actions">
                    <button class="icon-btn" onclick="editService(${s.id})">✏</button>
                    <button class="icon-btn del" onclick="deleteService(${s.id})">✕</button>
                </div>
            </div>
        `).join("");
    }

    window.editService = async (id) => {
        const service = services.find(s => s.id === id);
        if (service) {
            editingId = id;
            document.getElementById("serviceId").value = id;
            document.getElementById("serviceName").value = service.name;
            document.getElementById("serviceDesc").value = service.description;
            document.getElementById("serviceModalTitle").textContent = "Edit Service";
            openModal("serviceModal");
        }
    };

    window.deleteService = async (id) => {
        if (!confirm("Delete this service?")) return;
        try {
            await apiDelete(`/services/${id}`);
            services = services.filter(s => s.id !== id);
            renderServices();
            showToast("Service deleted");
        } catch (e) {
            showToast("Failed to delete service", "error");
        }
    };

    document.getElementById("addServiceTrigger").addEventListener("click", () => {
        editingId = null;
        document.getElementById("serviceId").value = "";
        document.getElementById("serviceName").value = "";
        document.getElementById("serviceDesc").value = "";
        document.getElementById("serviceModalTitle").textContent = "Add Service";
        openModal("serviceModal");
    });

    document.getElementById("addServiceTrigger2").addEventListener("click", () => {
        document.getElementById("addServiceTrigger").click();
    });

    document.getElementById("serviceName").addEventListener("input", () => updateCounter("serviceName", 50));
    document.getElementById("serviceDesc").addEventListener("input", () => updateCounter("serviceDesc", 200));

    document.getElementById("saveServiceBtn").addEventListener("click", async () => {
        const name = document.getElementById("serviceName").value.trim();
        const desc = document.getElementById("serviceDesc").value.trim();

        if (name.length < 3 || desc.length < 10) {
            showToast("Please fill all fields correctly", "error");
            return;
        }

        try {
            if (editingId) {
                await apiPut(`/services/${editingId}`, { name, description: desc });
                showToast("Service updated");
            } else {
                await apiPost("/services", { name, description: desc });
                showToast("Service added");
            }
            closeModal("serviceModal");
            loadServices();
        } catch (e) {
            showToast("Failed to save service", "error");
        }
    });

    loadServices();
</script>
@endsection
