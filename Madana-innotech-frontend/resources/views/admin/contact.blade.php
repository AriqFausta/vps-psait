@extends('admin.layout')

@section('title', 'Contact Info')
@section('page_title', 'Contact Information')
@section('breadcrumb', 'Contact Info')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">Contact Information</div>
        <span class="text-muted text-sm">Company contact details</span>
    </div>
    <div class="card-body">
        <div class="form-grid">
            <div class="field-group">
                <label>Phone</label>
                <input type="text" id="phone" placeholder="+62 xxx xxxx xxxx" />
            </div>
            <div class="field-group">
                <label>Email</label>
                <input type="email" id="email" placeholder="contact@company.com" />
            </div>
            <div class="field-group">
                <label>Address</label>
                <input type="text" id="address" placeholder="Full address" />
            </div>
            <div class="field-group">
                <label>City, Country</label>
                <input type="text" id="city" placeholder="Jakarta, Indonesia" />
            </div>
            <div class="field-group">
                <label>Office Hours</label>
                <input type="text" id="hours" placeholder="Mon-Fri, 09:00-17:00 WIB" />
            </div>
        </div>

        <hr class="divider" />
        <div class="text-xs text-muted mb-1">Social Media</div>
        <div class="form-grid">
            <div class="field-group">
                <label>LinkedIn</label>
                <input type="text" id="linkedin" placeholder="https://linkedin.com/company/..." />
            </div>
            <div class="field-group">
                <label>Instagram</label>
                <input type="text" id="instagram" placeholder="https://instagram.com/..." />
            </div>
            <div class="field-group">
                <label>Twitter</label>
                <input type="text" id="twitter" placeholder="https://twitter.com/..." />
            </div>
            <div class="field-group">
                <label>Facebook</label>
                <input type="text" id="facebook" placeholder="https://facebook.com/..." />
            </div>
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

    async function loadData() {
        try {
            const data = await apiGet("/contact-info");
            if (data) {
                document.getElementById("phone").value = data.phone || "";
                document.getElementById("email").value = data.email || "";
                document.getElementById("address").value = data.address || "";
                document.getElementById("city").value = data.city || "";
                document.getElementById("hours").value = data.office_hours || "";
                document.getElementById("linkedin").value = data.linkedin || "";
                document.getElementById("instagram").value = data.instagram || "";
                document.getElementById("twitter").value = data.twitter || "";
                document.getElementById("facebook").value = data.facebook || "";
                original = data;
            }
        } catch (e) {
            console.log("Loading with defaults");
        }
    }

    document.getElementById("saveBtn").addEventListener("click", async () => {
        try {
            const data = {
                phone: document.getElementById("phone").value,
                email: document.getElementById("email").value,
                address: document.getElementById("address").value,
                city: document.getElementById("city").value,
                office_hours: document.getElementById("hours").value,
                linkedin: document.getElementById("linkedin").value,
                instagram: document.getElementById("instagram").value,
                twitter: document.getElementById("twitter").value,
                facebook: document.getElementById("facebook").value
            };
            await apiPut("/contact-info", data);
            showToast("Contact information updated successfully");
            original = data;
        } catch (e) {
            showToast("Failed to save contact information", "error");
        }
    });

    document.getElementById("resetBtn").addEventListener("click", () => {
        document.getElementById("phone").value = original.phone || "";
        document.getElementById("email").value = original.email || "";
        document.getElementById("address").value = original.address || "";
        document.getElementById("city").value = original.city || "";
        document.getElementById("hours").value = original.office_hours || "";
        document.getElementById("linkedin").value = original.linkedin || "";
        document.getElementById("instagram").value = original.instagram || "";
        document.getElementById("twitter").value = original.twitter || "";
        document.getElementById("facebook").value = original.facebook || "";
        showToast("Form reset");
    });

    loadData();
</script>
@endsection
