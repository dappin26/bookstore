<!-- Chat Widget CSS -->
<style>
    .chat-widget-btn {
        position: fixed;
        bottom: 100px;
        right: 30px;
        background: linear-gradient(135deg, var(--primary-color, #1e3c72) 0%, #2a5298 100%);
        color: white;
        border-radius: 50px;
        padding: 12px 24px;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        font-size: 16px;
        font-weight: 600;
        box-shadow: 0 8px 25px rgba(30, 60, 114, 0.4);
        cursor: pointer;
        z-index: 1000;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        border: 2px solid rgba(255, 255, 255, 0.1);
    }

    .chat-widget-btn i {
        font-size: 20px;
    }

    .chat-widget-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(30, 60, 114, 0.6);
    }

    .chat-box {
        position: fixed;
        bottom: 160px;
        right: 30px;
        width: 360px;
        max-width: calc(100vw - 60px);
        background: white;
        border-radius: 16px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        display: flex;
        flex-direction: column;
        z-index: 1000;
        overflow: hidden;
        opacity: 0;
        visibility: hidden;
        transform: translateY(30px) scale(0.95);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform-origin: bottom right;
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .chat-box.active {
        opacity: 1;
        visibility: visible;
        transform: translateY(0) scale(1);
    }

    .chat-header {
        background: linear-gradient(135deg, var(--primary-color, #1e3c72) 0%, #2a5298 100%);
        color: white;
        padding: 18px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .chat-header-title {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .chat-header-title i {
        font-size: 1.5rem;
    }

    .chat-close {
        cursor: pointer;
        font-size: 20px;
        opacity: 0.8;
        transition: opacity 0.2s;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
    }

    .chat-close:hover {
        opacity: 1;
        background: rgba(255, 255, 255, 0.2);
    }

    .chat-body::-webkit-scrollbar {
        width: 6px;
    }

    .chat-body::-webkit-scrollbar-track {
        background: transparent;
    }

    .chat-body::-webkit-scrollbar-thumb {
        background: rgba(0, 0, 0, 0.1);
        border-radius: 10px;
    }

    .chat-body {
        height: 380px;
        background-color: #f8f9fa;
        padding: 20px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .msg-bubble {
        max-width: 85%;
        padding: 12px 18px;
        border-radius: 20px;
        font-size: 14.5px;
        line-height: 1.5;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        word-wrap: break-word;
    }

    .msg-me {
        background: linear-gradient(135deg, var(--primary-color, #1e3c72) 0%, #2a5298 100%);
        color: white;
        align-self: flex-end;
        border-bottom-right-radius: 4px;
    }

    .msg-admin {
        background-color: white;
        color: #333;
        align-self: flex-start;
        border-bottom-left-radius: 4px;
        border: 1px solid #f0f0f0;
    }

    .chat-footer {
        padding: 15px 20px;
        background: white;
        border-top: 1px solid rgba(0, 0, 0, 0.05);
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .chat-input {
        flex: 1;
        padding: 12px 18px;
        border: 1px solid #e1e4e8;
        background: #f8f9fa;
        border-radius: 25px;
        outline: none;
        font-size: 14px;
        transition: all 0.3s;
    }

    .chat-input:focus {
        border-color: var(--primary-color, #1e3c72);
        background: white;
        box-shadow: 0 0 0 3px rgba(30, 60, 114, 0.1);
    }

    .chat-send-btn {
        background: var(--primary-color, #1e3c72);
        color: white;
        border: none;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 16px;
        transition: all 0.2s;
        box-shadow: 0 2px 8px rgba(30, 60, 114, 0.3);
    }

    .chat-send-btn:hover {
        transform: scale(1.05);
        background: #2a5298;
    }
</style>

<!-- Tombol Chat Bawah -->
<button class="chat-widget-btn" id="chatOpenBtn">
    <i class="fas fa-headset"></i> CS & Bantuan
</button>

<!-- Kotak Chat -->
<div class="chat-box" id="chatBox">
    <div class="chat-header">
        <div class="chat-header-title">
            <i class="fas fa-headset"></i>
            <div>
                <div style="font-weight: 600; font-size: 1.1rem; line-height: 1;">Live Chat</div>
                <div style="font-size: 0.75rem; font-weight: normal; opacity: 0.8; margin-top: 4px;">Kami siap membantu Anda</div>
            </div>
        </div>
        <div class="chat-close" id="chatCloseBtn">
            <i class="fas fa-times"></i>
        </div>
    </div>
    <div class="chat-body" id="chatBody">
        <div style="text-align: center; color: #999; font-size: 12px; margin-bottom: 15px; padding: 10px; background: rgba(0,0,0,0.03); border-radius: 20px;">
            <i class="fas fa-lock" style="font-size: 10px; margin-right: 5px;"></i> Obrolan ini aman
        </div>
        <!-- Pesan akan dimuat di sini -->
    </div>
    <form class="chat-footer" id="chatForm">
        <input type="text" class="chat-input" id="chatInput" placeholder="Ketik pesan di sini..." required autocomplete="off">
        <button type="submit" class="chat-send-btn" title="Kirim">
            <i class="fas fa-paper-plane"></i>
        </button>
    </form>
</div>

<!-- Chat Logic -->
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const chatOpenBtn = document.getElementById("chatOpenBtn");
        const chatCloseBtn = document.getElementById("chatCloseBtn");
        const chatBox = document.getElementById("chatBox");
        const chatBody = document.getElementById("chatBody");
        const chatForm = document.getElementById("chatForm");
        const chatInput = document.getElementById("chatInput");

        const CSRF_TOKEN = "{{ csrf_token() }}";
        let fetchInterval = null;
        let lastMessageCount = 0;

        // Buka chat box
        chatOpenBtn.addEventListener("click", () => {
            chatBox.classList.add("active");
            fetchMessages();
            // Start polling (3 detik)
            fetchInterval = setInterval(fetchMessages, 3000);
            setTimeout(() => {
                chatBody.scrollTop = chatBody.scrollHeight;
            }, 100);
        });

        // Tutup chat box
        chatCloseBtn.addEventListener("click", () => {
            chatBox.classList.remove("active");
            clearInterval(fetchInterval); // Hentikan polling
        });

        // Fetch pesan dari server
        async function fetchMessages() {
            try {
                const res = await fetch("/pelanggan/chat/messages");
                if (!res.ok) return;
                const messages = await res.json();

                // Jika tidak ada pesan baru / perubahan jumlah, skip render ulang
                if (messages.length === lastMessageCount) return;
                lastMessageCount = messages.length;

                renderMessages(messages);
            } catch (error) {
                console.error("Gagal load chat:", error);
            }
        }

        // Render Array Pesan ke DOM
        function renderMessages(messages) {
            // Bersihkan kecuali div info aman
            chatBody.innerHTML = '<div style="text-align: center; color: #999; font-size: 12px; margin-bottom: 15px; padding: 10px; background: rgba(0,0,0,0.03); border-radius: 20px;"><i class="fas fa-lock" style="font-size: 10px; margin-right: 5px;"></i> Obrolan ini aman</div>';

            const currentUserId = "{{ Auth::guard('pengguna')->id() ?? 'null' }}";

            messages.forEach(msg => {
                const isMe = (msg.pengirim_id == currentUserId);
                const div = document.createElement("div");
                div.className = "msg-bubble " + (isMe ? "msg-me" : "msg-admin");
                div.textContent = msg.pesan;
                chatBody.appendChild(div);
            });

            // Auto-scroll kebawah
            chatBody.scrollTop = chatBody.scrollHeight;
        }

        // Kirim Pesan
        chatForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            const pesan = chatInput.value.trim();
            if (!pesan) return;

            // Optimistic update
            const div = document.createElement("div");
            div.className = "msg-bubble msg-me";
            div.style.opacity = "0.7";
            div.textContent = pesan;
            chatBody.appendChild(div);
            chatBody.scrollTop = chatBody.scrollHeight;

            chatInput.value = "";

            try {
                const res = await fetch("/pelanggan/chat/send", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": CSRF_TOKEN
                    },
                    body: JSON.stringify({
                        pesan: pesan
                    })
                });

                if (res.ok) {
                    div.style.opacity = "1";
                    // paksa fetch segera
                    fetchMessages();
                } else {
                    div.style.color = "red";
                    div.textContent = "[Gagal terkirim] " + pesan;
                }
            } catch (error) {
                console.error("Gagal kirim chat:", error);
                div.style.color = "red";
            }
        });
    });
</script>