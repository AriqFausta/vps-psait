@extends('admin.layout')

@section('title', 'Messages')
@section('page_title', 'Messages & Inquiries')
@section('breadcrumb', 'Messages')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">All Messages</div>
        <div class="inbox-actions">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="unread">Unread</button>
            <button class="filter-btn" data-filter="read">Read</button>
        </div>
    </div>
    <div class="card-body">
        <div id="messagesList">
            <div class="loading-state">Loading...</div>
        </div>
    </div>
</div>
@endsection

@section('extra_css')
<style>
.inbox-actions { display: flex; gap: 0.6rem; align-items: center; }
.filter-btn {
    padding: 0.4rem 0.9rem;
    border-radius: 100px;
    font-size: 0.78rem;
    border: 1px solid var(--gray-border);
    background: var(--white);
    cursor: pointer;
    font-family: "DM Sans", sans-serif;
    transition: all 0.15s;
}
.filter-btn:hover, .filter-btn.active {
    background: var(--black);
    color: var(--white);
    border-color: var(--black);
}
.msg-item {
    display: flex;
    gap: 1rem;
    align-items: flex-start;
    padding: 1rem 1.8rem;
    border-bottom: 1px solid var(--gray-border);
    transition: background 0.15s;
    cursor: pointer;
}
.msg-item:hover { background: var(--gray-bg); }
.msg-item.unread { background: rgba(0, 0, 0, 0.015); }
.msg-avatar {
    width: 40px;
    height: 40px;
    border-radius: 4px;
    background: var(--gray-dark);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--accent);
    flex-shrink: 0;
}
.msg-body { flex: 1; min-width: 0; }
.msg-from { font-size: 0.9rem; font-weight: 500; color: var(--black); }
.msg-email { font-size: 0.78rem; color: var(--gray-light); }
.msg-preview {
    font-size: 0.82rem;
    color: var(--gray-mid);
    margin-top: 0.25rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.msg-time { font-size: 0.72rem; color: var(--gray-light); white-space: nowrap; }
.msg-actions {
    display: flex;
    gap: 0.5rem;
}
.msg-actions button {
    padding: 0.4rem 0.8rem;
    border-radius: 4px;
    border: 1px solid var(--gray-border);
    background: var(--white);
    cursor: pointer;
    font-size: 0.78rem;
    transition: all 0.15s;
}
.msg-actions button:hover {
    background: var(--black);
    color: var(--white);
    border-color: var(--black);
}
</style>
@endsection

@section('extra_js')
<script type="module">
    import { showToast, apiGet, apiDelete } from "{{ asset('js/admin.js') }}";

    let allMessages = [];
    let filteredMessages = [];
    let currentFilter = 'all';

    async function loadMessages() {
        try {
            allMessages = await apiGet("/contact");
            filterMessages('all');
        } catch (e) {
            showToast("Could not load messages", "error");
        }
    }

    function filterMessages(filter) {
        currentFilter = filter;
        if (filter === 'all') {
            filteredMessages = allMessages;
        } else if (filter === 'unread') {
            filteredMessages = allMessages.filter(m => !m.read);
        } else if (filter === 'read') {
            filteredMessages = allMessages.filter(m => m.read);
        }
        renderMessages();
        updateFilterButtons();
    }

    function renderMessages() {
        const list = document.getElementById("messagesList");
        if (!filteredMessages.length) {
            list.innerHTML = `<div class="loading-state">No messages</div>`;
            return;
        }
        list.innerHTML = filteredMessages.map(m => `
            <div class="msg-item ${!m.read ? 'unread' : ''}">
                <div class="msg-avatar">${m.name?.charAt(0) || '?'}</div>
                <div class="msg-body">
                    <div class="msg-from">${m.name || 'Unknown'}</div>
                    <div class="msg-email">${m.email || ''}</div>
                    <div class="msg-preview">${m.message || ''}</div>
                </div>
                <div class="flex-align-end">
                    <div class="msg-time">${formatDate(m.created_at)}</div>
                    <div class="msg-actions">
                        <button onclick="deleteMessage(${m.id})">Delete</button>
                    </div>
                </div>
            </div>
        `).join("");
    }

    function updateFilterButtons() {
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.filter === currentFilter);
        });
    }

    function formatDate(date) {
        return new Date(date).toLocaleDateString('id-ID');
    }

    window.deleteMessage = async (id) => {
        if (!confirm("Delete this message?")) return;
        try {
            await apiDelete(`/contact/${id}`);
            allMessages = allMessages.filter(m => m.id !== id);
            filterMessages(currentFilter);
            showToast("Message deleted");
        } catch (e) {
            showToast("Failed to delete message", "error");
        }
    };

    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', () => filterMessages(btn.dataset.filter));
    });

    loadMessages();
</script>
@endsection
