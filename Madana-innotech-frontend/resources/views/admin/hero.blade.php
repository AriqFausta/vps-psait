@extends('admin.layout')

@section('title', 'Hero Section')
@section('page_title', 'Hero Section')
@section('breadcrumb', 'Hero')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">Hero Content</div>
        <span class="text-muted text-sm">Displayed on homepage banner</span>
    </div>
    <div class="card-body">
        <div class="form-grid">
            <div class="field-group">
                <label>Headline Title</label>
                <input type="text" id="heroTitle" placeholder="e.g. We Build Digital Experiences" />
            </div>
            <div class="field-group">
                <label>Description</label>
                <textarea id="heroDescription" placeholder="Short subtitle paragraph..."></textarea>
            </div>
            <div class="field-group">
                <label>Tagline</label>
                <input type="text" id="heroTagline" placeholder="e.g. Est. 2015 · Jakarta, Indonesia" />
            </div>
        </div>

        <hr class="divider" />
        <div class="text-xs text-muted mb-1">Hero Statistics</div>
        <div class="form-grid form-grid-2">
            <div class="field-group"><label>Years Experience</label><input type="text" id="stat1val" placeholder="10+" /></div>
            <div class="field-group"><label>Projects Done</label><input type="text" id="stat2val" placeholder="200+" /></div>
            <div class="field-group"><label>Client Satisfaction</label><input type="text" id="stat3val" placeholder="98%" /></div>
        </div>

        <div class="form-actions">
            <button class="btn btn-dark" id="saveBtn">Save Changes</button>
            <button class="btn btn-outline" id="resetBtn">Reset</button>
        </div>
    </div>
</div>
@endsection

@section('extra_js')
<script type="module">
    import { showToast, apiGet, apiPut } from "{{ asset('js/admin.js') }}";

    let original = {};
    let heroId = null;

    const rules = {
        heroTitle: { minLength: 5, maxLength: 60, hint: "5–60 karakter" },
        heroDescription: { minLength: 20, maxLength: 160, hint: "20–160 karakter" },
        heroTagline: { maxLength: 50, hint: "Maks 50 karakter" },
        stat1val: { pattern: /^\d{1,3}\+?$/, hint: "Format: angka dengan +. Contoh: 10+" },
        stat2val: { pattern: /^\d{1,4}\+?$/, hint: "Format: angka dengan +. Contoh: 200+" },
        stat3val: { pattern: /^\d{1,3}%$/, hint: "Format: angka%. Contoh: 98%" }
    };

    async function loadData() {
        try {
            const response = await apiGet("/home");
            const data = Array.isArray(response) ? response[0] : response;
            if (data) {
                heroId = data.id;
                document.getElementById("heroTitle").value = data.title || "";
                document.getElementById("heroDescription").value = data.description || "";
                document.getElementById("heroTagline").value = data.tagline || "";
                document.getElementById("stat1val").value = data.years_experience || "";
                document.getElementById("stat2val").value = data.projects_done || "";
                document.getElementById("stat3val").value = data.client_satisfaction || "";
                original = data;
            }
        } catch (e) {
            showToast("Could not load hero data", "error");
        }
    }

    function validate() {
        let valid = true;
        return valid;
    }

    document.getElementById("saveBtn").addEventListener("click", async () => {
        if (!validate()) return;
        try {
            const data = {
                title: document.getElementById("heroTitle").value,
                description: document.getElementById("heroDescription").value,
                tagline: document.getElementById("heroTagline").value,
                years_experience: document.getElementById("stat1val").value,
                projects_done: document.getElementById("stat2val").value,
                client_satisfaction: document.getElementById("stat3val").value
            };
            await apiPut(`/home/${heroId}`, data);
            showToast("Hero section updated successfully");
            original = data;
        } catch (e) {
            showToast("Failed to save hero section", "error");
        }
    });

    document.getElementById("resetBtn").addEventListener("click", () => {
        document.getElementById("heroTitle").value = original.title || "";
        document.getElementById("heroDescription").value = original.description || "";
        document.getElementById("heroTagline").value = original.tagline || "";
        document.getElementById("stat1val").value = original.years_experience || "";
        document.getElementById("stat2val").value = original.projects_done || "";
        document.getElementById("stat3val").value = original.client_satisfaction || "";
        showToast("Form reset");
    });

    loadData();
</script>
@endsection
