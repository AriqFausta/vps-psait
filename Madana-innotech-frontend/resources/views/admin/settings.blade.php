@extends('admin.layout')

@section('title', 'Settings')
@section('page_title', 'Settings')
@section('breadcrumb', 'Settings')

@section('content')
<div class="settings-section">
    <div class="settings-section-header">
        <span class="settings-icon">⚙</span>
        <span class="settings-title">General Settings</span>
    </div>
    <div class="settings-body">
        <div class="form-grid">
            <div class="field-group">
                <label>Site Title</label>
                <input type="text" id="siteTitle" placeholder="Your website title" />
            </div>
            <div class="field-group">
                <label>Site Description</label>
                <textarea id="siteDesc" placeholder="Meta description for SEO..."></textarea>
            </div>
            <div class="field-group">
                <label>Admin Email</label>
                <input type="email" id="adminEmail" placeholder="admin@company.com" />
            </div>
        </div>
        <div class="form-divider">
            <button class="btn btn-dark" onclick="saveGeneralSettings()">Save Settings</button>
        </div>
    </div>
</div>

<div class="settings-section">
    <div class="settings-section-header">
        <span class="settings-icon">ℹ</span>
        <span class="settings-title">System Info</span>
    </div>
    <div class="settings-body">
        <div class="toggle-row">
            <div class="toggle-label">
                <div class="tl">System Version</div>
            </div>
            <div class="text-sm text-muted">v1.0</div>
        </div>
        <div class="toggle-row">
            <div class="toggle-label">
                <div class="tl">Last Updated</div>
            </div>
            <div class="text-sm text-muted">May 17, 2026</div>
        </div>
    </div>
</div>
@endsection

@section('extra_js')
<script type="module">
    import { showToast, apiGet, apiPut } from "{{ asset('js/admin.js') }}";

    async function loadSettings() {
        try {
            const settings = await apiGet("/settings");
            if (settings) {
                document.getElementById("siteTitle").value = settings.site_title || "";
                document.getElementById("siteDesc").value = settings.site_description || "";
                document.getElementById("adminEmail").value = settings.admin_email || "";
            }
        } catch (e) {
            console.log("Loading with defaults");
        }
    }

    window.saveGeneralSettings = async () => {
        try {
            const data = {
                site_title: document.getElementById("siteTitle").value,
                site_description: document.getElementById("siteDesc").value,
                admin_email: document.getElementById("adminEmail").value
            };
            await apiPut("/settings", data);
            showToast("Settings saved successfully");
        } catch (e) {
            showToast("Failed to save settings", "error");
        }
    };

    loadSettings();
</script>
@endsection
