<!-- Chatbot Widget Floating Button -->
<div id="chatbot-widget">
    <!-- Chat Button (Quả cầu năng lượng) -->
    <button id="chat-toggle-btn" class="aurora-btn" title="Mở chatbot gợi ý sách">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
        </svg>
    </button>

    <!-- Chat Window -->
    <div id="chat-window">
        <!-- Header -->
        <div class="chat-header">
            <div class="header-info">
                <div class="avatar-ring">
                    <div class="avatar">🤖</div>
                </div>
                <div class="header-text">
                    <h3>Booky-kun</h3>
                    <p><span class="online-dot"></span> Trợ lý AI thư viện</p>
                </div>
            </div>
            <button id="chat-close-btn" title="Đóng">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" 
                          d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" 
                          clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>

        <!-- Messages Container -->
        <div id="chat-messages">
            <!-- Tin nhắn sẽ được tạo bằng JS -->
        </div>

        <!-- Loading Indicator -->
        <div id="chat-loading" class="hidden">
            <div class="loading-dots">
                <div></div><div></div><div></div>
            </div>
        </div>

        <!-- Quick Suggestions -->
        <div id="chat-suggestions">
            <div class="suggestions-grid">
                <button class="quick-suggest" data-query="Sách phát triển bản thân">✨ Phát triển bản thân</button>
                <button class="quick-suggest" data-query="Sách trinh thám hấp dẫn">🔍 Trinh thám</button>
                <button class="quick-suggest" data-query="Sách khoa học tư duy">🧠 Khoa học tư duy</button>
                <button class="quick-suggest" data-query="Sách lịch sử thú vị">📖 Lịch sử nhân loại</button>
            </div>
        </div>

        <!-- Input Container (Floating Pill) -->
        <div class="chat-input-area">
            <div class="input-wrapper">
                <input id="chat-input" type="text" placeholder="Hỏi Booky cuốn sách bạn muốn..." autocomplete="off">
                <button id="chat-send-btn" title="Gửi">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5.951-2.975 5.951 2.975a1 1 0 001.169-1.409l-7-14z"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    /* ================= TỔNG QUAN WIDGET ================= */
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        /* Bảng màu Cao cấp */
        --aurora-1: #4f46e5;
        --aurora-2: #ec4899;
        --aurora-3: #f59e0b;
        --bg-glass: rgba(255, 255, 255, 0.85);
        --text-dark: #0f172a;
        --text-gray: #64748b;
    }

    #chatbot-widget {
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 99999; /* ĐÃ FIX: Đảm bảo luôn nằm trên cùng mọi thứ */
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    }

    /* ================= NÚT BẬT/TẮT CHAT (QUẢ CẦU AURORA) ================= */
    #chat-toggle-btn {
        width: 65px;
        height: 65px;
        background: linear-gradient(45deg, var(--aurora-1), var(--aurora-2), var(--aurora-3), var(--aurora-1));
        background-size: 300% 300%;
        color: white;
        border-radius: 50%;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 25px rgba(236, 72, 153, 0.4);
        position: relative;
        z-index: 100000;
        animation: aurora-flow 6s ease infinite;
        transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    
    #chat-toggle-btn::before {
        content: '';
        position: absolute;
        inset: -4px;
        border-radius: 50%;
        background: inherit;
        filter: blur(12px);
        opacity: 0.6;
        z-index: -1;
        transition: opacity 0.3s;
    }

    #chat-toggle-btn svg { width: 30px; height: 30px; }
    #chat-toggle-btn:hover {
        transform: scale(1.1) translateY(-4px);
    }
    #chat-toggle-btn:hover::before { opacity: 0.9; }

    @keyframes aurora-flow {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    /* ================= CỬA SỔ CHAT (PREMIUM GLASS) ================= */
    #chat-window {
        position: absolute;
        bottom: 95px;
        right: 0;
        width: 420px;
        height: 680px;
        
        /* ĐÃ FIX: Chừa khoảng trống 220px phía trên để không đụng Navbar */
        max-height: calc(100vh - 220px); 
        
        background: var(--bg-glass);
        backdrop-filter: blur(25px) saturate(180%);
        -webkit-backdrop-filter: blur(25px) saturate(180%);
        border-radius: 28px;
        box-shadow: 
            0 25px 50px -12px rgba(0, 0, 0, 0.15),
            0 0 0 1px rgba(255,255,255,0.6) inset;
        display: none;
        flex-direction: column;
        overflow: hidden;
        z-index: 99999;
        transform-origin: bottom right;
        animation: scale-up 0.4s cubic-bezier(0.2, 0.8, 0.2, 1);
    }

    @keyframes scale-up {
        from { opacity: 0; transform: scale(0.9) translateY(20px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }

    /* ================= HEADER ================= */
    .chat-header {
        background: transparent;
        padding: 24px 24px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
    }
    .header-info { display: flex; align-items: center; gap: 14px; }
    
    .avatar-ring {
        padding: 3px;
        background: linear-gradient(135deg, var(--aurora-1), var(--aurora-2));
        border-radius: 50%;
    }
    .avatar {
        font-size: 22px;
        background: white;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .header-text h3 { margin: 0; font-size: 1.15rem; font-weight: 800; color: var(--text-dark); letter-spacing: -0.5px; }
    .header-text p { margin: 4px 0 0 0; font-size: 0.85rem; color: var(--text-gray); font-weight: 500; display: flex; align-items: center; gap: 6px; }
    
    .online-dot {
        width: 8px; height: 8px;
        background: #10b981;
        border-radius: 50%;
        box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
    }

    #chat-close-btn {
        background: white;
        border: 1px solid #e2e8f0;
        color: var(--text-gray);
        cursor: pointer;
        padding: 8px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }
    #chat-close-btn svg { width: 18px; height: 18px; }
    #chat-close-btn:hover { background: #f8fafc; color: var(--text-dark); transform: rotate(90deg) scale(1.1); }

    /* ================= KHU VỰC TIN NHẮN ================= */
    #chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 10px 24px 24px;
        display: flex;
        flex-direction: column;
        gap: 18px;
        scroll-behavior: smooth;
    }
    
    /* Thanh cuộn tàng hình */
    #chat-messages::-webkit-scrollbar { width: 4px; }
    #chat-messages::-webkit-scrollbar-track { background: transparent; }
    #chat-messages::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.1); border-radius: 10px; }

    /* Bong bóng Chat 3D */
    .msg-row { display: flex; width: 100%; margin-bottom: 4px; animation: slideIn 0.3s ease forwards; }
    .msg-row.bot { justify-content: flex-start; }
    .msg-row.user { justify-content: flex-end; }
    
    @keyframes slideIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .chat-bubble {
        padding: 14px 20px;
        border-radius: 24px;
        max-width: 85%;
        font-size: 0.95rem;
        line-height: 1.6;
        word-wrap: break-word;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    }
    
    .chat-bubble.bot {
        background: white;
        color: var(--text-dark);
        border-bottom-left-radius: 6px;
        border: 1px solid rgba(0,0,0,0.04);
    }
    
    .chat-bubble.user {
        background: var(--text-dark); /* Nền đen nhám cực ngầu */
        color: white;
        border-bottom-right-radius: 6px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.2);
    }
    
    .chat-bubble a { color: var(--aurora-1); text-decoration: none; font-weight: 700; transition: color 0.2s; }
    .chat-bubble a:hover { color: var(--aurora-2); text-decoration: underline; }
    .chat-bubble.user a { color: #cbd5e1; }

    /* ================= ĐANG TẢI (LOADING) ================= */
    #chat-loading { padding: 0 24px 16px; display: flex; flex-shrink: 0; }
    #chat-loading.hidden { display: none !important; }
    .loading-dots {
        display: inline-flex;
        gap: 6px;
        background: white;
        padding: 16px 20px;
        border-radius: 20px;
        border-bottom-left-radius: 6px;
        border: 1px solid rgba(0,0,0,0.04);
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    }
    .loading-dots div {
        width: 8px; height: 8px;
        background: var(--aurora-2);
        border-radius: 50%;
        animation: pulse-dot 1.4s infinite ease-in-out both;
    }
    .loading-dots div:nth-child(1) { animation-delay: -0.32s; }
    .loading-dots div:nth-child(2) { animation-delay: -0.16s; }
    
    @keyframes pulse-dot {
        0%, 80%, 100% { transform: scale(0.6); opacity: 0.4; }
        40% { transform: scale(1); opacity: 1; }
    }

    /* ================= GỢI Ý NHANH ================= */
    #chat-suggestions {
        padding: 0 24px 16px;
        flex-shrink: 0;
    }
    .suggestions-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .quick-suggest {
        background: rgba(255,255,255,0.7);
        color: var(--text-dark);
        border: 1px solid rgba(0,0,0,0.06);
        border-radius: 100px;
        padding: 8px 14px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        backdrop-filter: blur(10px);
    }
    .quick-suggest:hover {
        background: white;
        color: var(--aurora-1);
        border-color: var(--aurora-1);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.1);
    }

    /* ================= THANH NHẬP LIỆU LƠ LỬNG ================= */
    .chat-input-area {
        padding: 0 24px 24px;
        flex-shrink: 0;
    }
    .input-wrapper {
        background: white;
        border-radius: 100px;
        padding: 8px 8px 8px 20px;
        display: flex;
        gap: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        border: 1px solid rgba(0,0,0,0.04);
        transition: box-shadow 0.3s;
    }
    .input-wrapper:focus-within {
        box-shadow: 0 8px 30px rgba(79, 70, 229, 0.15);
        border-color: rgba(79, 70, 229, 0.3);
    }
    
    #chat-input {
        flex: 1;
        border: none;
        background: transparent;
        font-size: 0.95rem;
        outline: none;
        color: var(--text-dark);
    }
    #chat-input::placeholder { color: #94a3b8; }
    
    #chat-send-btn {
        background: var(--text-dark);
        color: white;
        border: none;
        border-radius: 50%;
        width: 44px;
        height: 44px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }
    #chat-send-btn svg { width: 20px; height: 20px; transform: translateX(-1px) translateY(1px); }
    #chat-send-btn:hover { background: var(--aurora-1); transform: scale(1.05); }
    #chat-send-btn:active { transform: scale(0.95); }

    /* ================= MOBILE RESPONSIVE ================= */
    @media (max-width: 576px) {
        #chatbot-widget { bottom: 20px; right: 20px; }
        #chat-toggle-btn { width: 60px; height: 60px; }
        
        #chat-window {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            width: 100vw; height: 100dvh;
            max-height: 100dvh; /* Trên điện thoại thì full màn hình luôn, ko bị trừ 220px nữa */
            border-radius: 0;
            border: none;
            z-index: 100000;
        }
        
        .chat-header {
            padding: 16px;
            padding-top: calc(16px + env(safe-area-inset-top, 0px));
            background: rgba(255,255,255,0.9);
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        
        .chat-input-area {
            padding: 12px 16px;
            padding-bottom: calc(12px + env(safe-area-inset-bottom, 0px));
            background: rgba(255,255,255,0.9);
        }
        
        .input-wrapper { box-shadow: 0 -4px 20px rgba(0,0,0,0.05); }
    }
</style>

<script>
    const chatToggleBtn = document.getElementById('chat-toggle-btn');
    const chatWindow = document.getElementById('chat-window');
    const chatCloseBtn = document.getElementById('chat-close-btn');
    const chatInput = document.getElementById('chat-input');
    const chatSendBtn = document.getElementById('chat-send-btn');
    const chatMessages = document.getElementById('chat-messages');
    const chatLoading = document.getElementById('chat-loading');
    const chatSuggestions = document.getElementById('chat-suggestions');

    let conversationHistory = [];

    function initChat() {
        addWelcomeMessage();
    }

    function addWelcomeMessage() {
        if (!chatMessages) return;
        const msgRow = document.createElement('div');
        msgRow.className = 'msg-row bot';
        
        const bubble = document.createElement('div');
        bubble.className = 'chat-bubble bot';
        bubble.innerHTML = `
            👋 Xin chào! Mình là <strong>Booky-kun</strong>, trợ lý AI thư viện đây.<br><br>
            Bạn đang tìm kiếm cảm hứng từ thể loại sách nào? Cứ nhắn cho mình biết nhé! ✨
        `;
        
        msgRow.appendChild(bubble);
        chatMessages.appendChild(msgRow);
    }

    // Toggle Chat Window
    if (chatToggleBtn) {
        chatToggleBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const isHidden = chatWindow.style.display === 'none' || chatWindow.style.display === '';
            
            if (isHidden) {
                chatWindow.style.display = 'flex';
                if (window.innerWidth > 576) { chatInput.focus(); }
                chatToggleBtn.style.transform = 'scale(0) translateY(20px)'; // Ẩn nút mượt mà
                chatToggleBtn.style.opacity = '0';
            } else {
                chatWindow.style.display = 'none';
            }
        });
    }

    if (chatCloseBtn) {
        chatCloseBtn.addEventListener('click', function(e) {
            e.preventDefault();
            chatWindow.style.display = 'none';
            chatToggleBtn.style.transform = 'scale(1) translateY(0)'; // Hiện lại nút
            chatToggleBtn.style.opacity = '1';
        });
    }

    // Quick suggestions handler
    document.querySelectorAll('.quick-suggest').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const query = this.getAttribute('data-query');
            if (chatInput) {
                chatInput.value = query;
                sendMessage();
            }
        });
    });

    if (chatSendBtn) {
        chatSendBtn.addEventListener('click', (e) => { e.preventDefault(); sendMessage(); });
    }

    if (chatInput) {
        chatInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });
    }

    async function sendMessage() {
        const message = chatInput.value.trim();
        if (!message) return;

        if (chatSuggestions) chatSuggestions.style.display = 'none';

        addMessageToChat(message, 'user');
        conversationHistory.push({ role: 'user', content: message });
        chatInput.value = '';

        if (chatLoading) chatLoading.classList.remove('hidden');
        scrollToBottom();

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            const response = await fetch('/api/chatbot/message', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken || '',
                },
                body: JSON.stringify({ 
                    message,
                    history: conversationHistory
                })
            });

            const data = await response.json();
            if (chatLoading) chatLoading.classList.add('hidden');

            if (data.success) {
                addMessageToChat(data.message, 'bot', data.books || []);
                conversationHistory.push({ role: 'bot', content: data.message });
            } else {
                addMessageToChat('❌ Xin lỗi, hệ thống AI đang nghỉ giải lao chút. Thử lại sau nha!', 'bot');
            }
        } catch (error) {
            if (chatLoading) chatLoading.classList.add('hidden');
            addMessageToChat('😅 Ối, mất kết nối mạng rồi. Bạn kiểm tra lại wifi xem sao nhé!', 'bot');
        }
    }

    function addMessageToChat(message, sender, books = []) {
        if (!chatMessages) return;
        
        const msgRow = document.createElement('div');
        msgRow.className = `msg-row ${sender}`;

        const bubble = document.createElement('div');
        bubble.className = `chat-bubble ${sender}`;

        let htmlContent = escapeHtml(message);
        
        // Parse Book Links cho Bot
        if (sender === 'bot' && books.length > 0) {
            const bookMap = {};
            books.forEach(book => bookMap[book.title] = book.id);
            const bookTitlesList = Object.keys(bookMap);
            
            if (bookTitlesList.length > 0) {
                const placeholders = {};
                let placeholderIndex = 0;
                
                htmlContent = htmlContent.replace(/\*\*"([^"]+)"\*\*|\*\*'([^']+)'\*\*|"([^"]+)"|'([^']+)'|\*\*([^*]+)\*\*|\b([A-ZÀ-ỮĐ][^\r\n]*?)\b(?=\s|$)/g, (match, p1, p2, p3, p4, p5, p6) => {
                    let title = (p1 || p2 || p3 || p4 || p5 || p6).trim();
                    if (bookMap[title]) {
                        const placeholder = `__BOOK_${placeholderIndex}__`;
                        const isBold = match.startsWith('**');
                        const hasQuotes = match.includes("'") || match.includes('"');
                        let linkHtml = `<a href="/book/${bookMap[title]}">${isBold ? '<strong>' : ''}${hasQuotes ? '"' + title + '"' : title}${isBold ? '</strong>' : ''}</a>`;
                        
                        placeholders[placeholder] = linkHtml;
                        placeholderIndex++;
                        return placeholder;
                    }
                    return match;
                });
                
                if (placeholderIndex === 0) {
                    bookTitlesList.forEach(bookTitle => {
                        if (message.includes(bookTitle)) {
                            htmlContent = htmlContent.replace(
                                new RegExp(`\\b${bookTitle.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')}\\b`, 'g'),
                                `<a href="/book/${bookMap[bookTitle]}">${bookTitle}</a>`
                            );
                            placeholderIndex++;
                        }
                    });
                }
                
                Object.keys(placeholders).forEach(placeholder => {
                    htmlContent = htmlContent.replace(placeholder, placeholders[placeholder]);
                });
            }
        }
        
        htmlContent = htmlContent.replace(/\n/g, '<br>');
        bubble.innerHTML = htmlContent;
        msgRow.appendChild(bubble);
        chatMessages.appendChild(msgRow);
        
        scrollToBottom();
    }

    function scrollToBottom() {
        setTimeout(() => {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }, 50);
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initChat);
    } else {
        initChat();
    }
</script>