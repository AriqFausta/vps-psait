@extends('admin.layout')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<div class="stats-row">
    <div class="stat-card">
        <div class="stat-label">Total Messages</div>
        <div class="stat-value" id="statMessages">—</div>
        <div class="stat-change">↑ loading...</div>
        <div class="stat-icon">✦</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Services</div>
        <div class="stat-value" id="statServices">—</div>
        <div class="stat-change">Active services</div>
        <div class="stat-icon">◧</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Portfolio Items</div>
        <div class="stat-value" id="statPortfolio">—</div>
        <div class="stat-change">Published projects</div>
        <div class="stat-icon">◱</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Unread Messages</div>
        <div class="stat-value" id="statUnread">3</div>
        <div class="stat-change down">↓ Needs reply</div>
        <div class="stat-icon">◎</div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <div class="card-title">Recent Messages</div>
            <a class="card-action" href="{{ route('admin.messages') }}">View all →</a>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Message</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="recentMessages">
                <tr>
                    <td colspan="4" class="loading-state">Loading...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Quick Actions</div>
        </div>
        <div class="card-body">
            <div class="quick-actions">
                <a class="quick-btn" href="{{ route('admin.hero') }}">
                    <span class="qb-icon">◻</span>
                    <span class="qb-label">Edit Hero</span>
                    <span class="qb-sub">Headline & CTA</span>
                </a>
                <a class="quick-btn" href="{{ route('admin.services') }}">
                    <span class="qb-icon">◧</span>
                    <span class="qb-label">Add Service</span>
                    <span class="qb-sub">Service list</span>
                </a>
                <a class="quick-btn" href="{{ route('admin.portfolio') }}">
                    <span class="qb-icon">◱</span>
                    <span class="qb-label">New Project</span>
                    <span class="qb-sub">Portfolio</span>
                </a>
                <a class="quick-btn" href="{{ route('admin.settings') }}">
                    <span class="qb-icon">◉</span>
                    <span class="qb-label">Settings</span>
                    <span class="qb-sub">Site config</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extra_js')
<script type="module">
    import { showToast, apiGet } from "{{ asset('js/admin.js') }}";

    async function loadDashboard() {
        try {
            const [services, portfolio, messages] = await Promise.allSettled([
                apiGet("/services"),
                apiGet("/portfolio"),
                apiGet("/contact")
            ]);

            if (services.status === "fulfilled") {
                document.getElementById("statServices").textContent = services.value?.length ?? "—";
            }
            if (portfolio.status === "fulfilled") {
                document.getElementById("statPortfolio").textContent = portfolio.value?.length ?? "—";
            }
            if (messages.status === "fulfilled") {
                const msgs = messages.value;
                document.getElementById("statMessages").textContent = msgs?.length ?? "—";
                renderRecentMessages(msgs?.slice(0, 5) ?? []);
            }
        } catch (e) {
            showToast("Could not load dashboard data", "error");
        }
    }

    function renderRecentMessages(msgs) {
        const tbody = document.getElementById("recentMessages");
        if (!msgs.length) {
            tbody.innerHTML = `<tr><td colspan="4" class="loading-state">No messages yet</td></tr>`;
            return;
        }
        tbody.innerHTML = msgs
            .map(m => `
                <tr>
                    <td><strong>${m.name || "—"}</strong></td>
                    <td class="text-muted td-truncate">${m.email || "—"}</td>
                    <td class="text-muted td-truncate">${m.message || "—"}</td>
                    <td><span class="badge badge-new">New</span></td>
                </tr>
            `)
            .join("");
    }

    loadDashboard();
</script>
@endsection
