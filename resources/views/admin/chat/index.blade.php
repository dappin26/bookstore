@extends('admin.layout')

@section('title', 'Pesan Masuk (Live Chat)')

@section('styles')
<style>
    /* Styling for Admin Chat Dashboard */
    .chat-container {
        display: flex;
        height: 75vh;
        min-height: 500px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        overflow: hidden;
        border: 1px solid #e5e7eb;
    }

    /* Sidebar area */
    .chat-sidebar {
        width: 320px;
        border-right: 1px solid #e5e7eb;
        background: #fdfdfd;
        display: flex;
        flex-direction: column;
    }

    .chat-sidebar-header {
        padding: 20px;
        background: white;
        border-bottom: 1px solid #e5e7eb;
        font-weight: 600;
        font-size: 1.1rem;
        color: #1f2937;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .chat-sidebar-header i {
        color: var(--primary-color, #1e3c72);
        font-size: 1.3rem;
    }

    .chat-list {
        flex: 1;
        overflow-y: auto;
    }

    .chat-list::-webkit-scrollbar {
        width: 5px;
    }

    .chat-list::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }

    .chat-item {
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: all 0.2s ease;
    }

    .chat-item:hover {
        background: #f8fafc;
    }

    .chat-item.active {
        background: #eff6ff;
        border-left: 4px solid var(--primary-color, #1e3c72);
    }

    .chat-item-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-color, #1e3c72) 0%, #2a5298 100%);
        color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: bold;
        font-size: 1.2rem;
        box-shadow: 0 2px 4px rgba(30, 60, 114, 0.2);
    }

    .chat-item-info {
        flex: 1;
        overflow: hidden;
    }

    .chat-item-name {
        font-weight: 600;
        color: #1f2937;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-bottom: 2px;
    }

    .chat-item-role {
        font-size: 12px;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* Main chat area */
    .chat-main {
        flex: 1;
        display: flex;
        flex-direction: column;
        background: white;
        position: relative;
    }

    .chat-main-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e5e7eb;
        font-weight: 600;
        font-size: 1.1rem;
        color: #1f2937;
        background: #fff;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .chat-main-header i {
        color: var(--primary-color, #1e3c72);
        font-size: 1.5rem;
    }

    .chat-messages {
        flex: 1;
        padding: 24px;
        overflow-y: auto;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .chat-messages::-webkit-scrollbar {
        width: 6px;
    }

    .chat-messages::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }

    .msg-bubble {
        max-width: 65%;
        padding: 12px 16px;
        border-radius: 16px;
        font-size: 14.5px;
        line-height: 1.5;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        word-wrap: break-word;
    }

    .msg-admin {
        background: linear-gradient(135deg, var(--primary-color, #1e3c72) 0%, #2a5298 100%);
        color: white;
        align-self: flex-end;
        border-bottom-right-radius: 4px;
    }

    .msg-user {
        background-color: white;
        color: #334155;
        align-self: flex-start;
        border-bottom-left-radius: 4px;
        border: 1px solid #e2e8f0;
    }

    .chat-input-area {
        padding: 20px 24px;
        border-top: 1px solid #e5e7eb;
        background: white;
        display: flex;
        gap: 16px;
        align-items: center;
    }

    .chat-input {
        flex: 1;
        padding: 14px 20px;
        border: 1px solid #cbd5e1;
        border-radius: 30px;
        outline: none;
        font-size: 15px;
        background: #f8fafc;
        transition: all 0.2s;
    }

    .chat-input:focus {
        border-color: var(--primary-color, #1e3c72);
        background: white;
        box-shadow: 0 0 0 3px rgba(30, 60, 114, 0.1);
    }

    .btn-send {
        background: var(--primary-color, #1e3c72);
        color: white;
        border: none;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 18px;
        transition: all 0.2s;
        box-shadow: 0 2px 4px rgba(30, 60, 114, 0.2);
    }

    .btn-send:hover {
        transform: scale(1.05);
        background: #2a5298;
    }

    .empty-state {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        background: #f8fafc;
        color: #64748b;
        text-align: center;
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 20px;
        color: #cbd5e1;
    }

    .empty-state h3 {
        font-weight: 500;
        color: #475569;
        margin: 0;
    }

    .empty-state p {
        margin-top: 8px;
        font-size: 0.95rem;
    }
</style>
@endsection

@section('content')
<div class="chat-container">
    <!-- Sidebar Daftar Chat -->
    <div class="chat-sidebar">
        <div class="chat-sidebar-header">
            <i class="fas fa-inbox"></i> Pesan Masuk
        </div>
        <div class="chat-list" id="chatList">
            @forelse($pelanggans as $p)
            <div class="chat-item" id="user-{{ $p->id_pengguna }}" onclick="openChat(this.getAttribute('data-id'), this.getAttribute('data-name'))" data-id="{{ $p->id_pengguna }}" data-name="{{ $p->nama }}">
                <div class="chat-item-avatar">
                    {{ strtoupper(substr($p->nama, 0, 1)) }}
                </div>
                <div class="chat-item-info">
                    <div class="chat-item-name">{{ $p->nama }}</div>
                    <div class="chat-item-role"><i class="fas fa-user-tag" style="font-size:10px;"></i> Pelanggan</div>
                </div>
            </div>
            @empty
            <div style="padding: 30px 20px; text-align: center; color: #94a3b8; font-size: 14px;">
                <i class="fas fa-envelope-open" style="font-size: 2rem; margin-bottom: 10px; display: block; color: #cbd5e1;"></i>
                Belum ada riwayat pesan dari pelanggan.
            </div>
            @endforelse
        </div>
    </div>

    <!-- Area Utama Chat -->
    <div class="chat-main" id="chatMain" style="display:none;">
        <div class="chat-main-header" id="chatTitle">
            <!-- Nama pelanggan muncul via JS -->
        </div>

        <div class="chat-messages" id="chatMessages">
            <!-- Pesan dimuat di sini -->
        </div>

        <form class="chat-input-area" id="chatForm">
            <input type="hidden" id="activeUserId">
            <input type="text" class="chat-input" id="chatInput" placeholder="Ketik balasan untuk pelanggan..." autocomplete="off">
            <button type="submit" class="btn-send" title="Kirim Pesan">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
    </div>

    <!-- State Kosong -->
    <div class="empty-state" id="emptyState">
        <i class="fas fa-comments"></i>
        <h3>Mulai Obrolan</h3>
        <p>Pilih pesan dari daftar di sebelah kiri untuk membaca dan membalas obrolan.</p>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let activeUserId = null;
    let chatInterval = null;
    let lastMessageCount = 0;

    // Fallback if Auth ID is somehow missing
    const currentAdminId = "{{ Auth::guard('pengguna')->id() ?? Auth::id() ?? 0 }}";

    function openChat(userId, userName) {
        document.getElementById('emptyState').style.display = 'none';
        document.getElementById('chatMain').style.display = 'flex';

        document.getElementById('chatTitle').innerHTML = `<i class="fas fa-user-circle"></i> Chat dengan ${userName}`;
        document.getElementById('activeUserId').value = userId;

        // Reset state
        activeUserId = userId;
        lastMessageCount = 0;

        // Setup Active Class on Sidebar
        document.querySelectorAll('.chat-item').forEach(el => el.classList.remove('active'));
        const activeItem = document.getElementById('user-' + userId);
        if (activeItem) activeItem.classList.add('active');

        // Initial Loading View
        document.getElementById('chatMessages').innerHTML = '<div style="flex:1; display:flex; justify-content:center; align-items:center; color:#94a3b8; font-size: 14px;"><i class="fas fa-circle-notch fa-spin" style="margin-right:8px;"></i> Memuat pesan...</div>';

        if (chatInterval) clearInterval(chatInterval);

        fetchAdminMessages();
        chatInterval = setInterval(fetchAdminMessages, 3000);
    }

    function fetchAdminMessages() {
        if (!activeUserId) return;

        fetch(`/chat/${activeUserId}`)
            .then(res => {
                if (!res.ok) throw new Error('Network response was not ok');
                return res.json();
            })
            .then(data => {
                if (data.length !== lastMessageCount) {
                    renderMessages(data);
                    lastMessageCount = data.length;
                }
            })
            .catch(err => {
                console.error("Gagal memuat pesan:", err);
            });
    }

    function renderMessages(messages) {
        const chatBox = document.getElementById('chatMessages');
        let html = '<div style="text-align: center; color: #94a3b8; font-size: 12px; margin-bottom: 20px; padding: 8px 16px; background: #f1f5f9; border-radius: 20px; align-self: center;"><i class="fas fa-lock" style="font-size: 10px; margin-right: 5px;"></i> Obrolan dilindungi dengan enkripsi ujung-ke-ujung (E2EE) simulasi.</div>';

        if (messages.length === 0) {
            html += '<div style="flex:1; display:flex; justify-content:center; align-items:center; color:#94a3b8; font-size: 14px;">Belum ada pesan. Sapa pelanggan sekarang!</div>';
        } else {
            messages.forEach(msg => {
                const isAdmin = (msg.pengirim_id == currentAdminId);
                html += `
                    <div class="msg-bubble ${isAdmin ? 'msg-admin' : 'msg-user'}">
                        ${msg.pesan}
                    </div>
                `;
            });
        }

        chatBox.innerHTML = html;
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    // Submit handler
    document.getElementById('chatForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const chatInput = document.getElementById('chatInput');
        const pesan = chatInput.value.trim();
        const userId = document.getElementById('activeUserId').value;

        if (!pesan || !userId) return;

        chatInput.value = '';

        // Optimistic UI updates
        const chatBox = document.getElementById('chatMessages');

        // Remove 'no messages' text if present
        if (lastMessageCount === 0) {
            chatBox.innerHTML = '<div style="text-align: center; color: #94a3b8; font-size: 12px; margin-bottom: 20px; padding: 8px 16px; background: #f1f5f9; border-radius: 20px; align-self: center;"><i class="fas fa-lock" style="font-size: 10px; margin-right: 5px;"></i> Obrolan dilindungi dengan enkripsi ujung-ke-ujung (E2EE) simulasi.</div>';
        }

        chatBox.innerHTML += `<div class="msg-bubble msg-admin" style="opacity: 0.7;">${pesan}</div>`;
        chatBox.scrollTop = chatBox.scrollHeight;
        lastMessageCount++; // increment manually locally

        fetch(`/chat/${userId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    pesan: pesan
                })
            })
            .then(res => {
                if (!res.ok) throw new Error('Gagal mengirim');
                return res.json();
            })
            .then(data => {
                fetchAdminMessages(); // Sync real data immediately
            })
            .catch(err => {
                console.error("Gagal kirim pesan", err);
                chatBox.innerHTML += `<div class="msg-bubble msg-admin" style="background:#ef4444; color:white;">[Gagal Terkirim] ${pesan}</div>`;
            });
    });
</script>
@endsection

