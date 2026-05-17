// Chatbot Logic
class LibraryBot {
    constructor() {
        this.toggleBtn = document.getElementById('chatbot-toggle');
        this.closeBtn = document.getElementById('chatbot-close');
        this.window = document.getElementById('chatbot-window');
        this.messagesContainer = document.getElementById('chatbot-messages');
        this.input = document.getElementById('chatbot-input');
        this.sendBtn = document.getElementById('chatbot-send');
        this.suggestionsContainer = document.querySelector('.chatbot-suggestions');

        // If old chatbot elements don't exist, return early
        if (!this.toggleBtn || !this.closeBtn || !this.window) {
            console.log('⚠️ Old chatbot elements not found - using new chatbot widget');
            return;
        }

        this.isOpen = false;
        this.conversationHistory = [];

        this.init();
    }

    init() {
        // Event listeners
        if (this.toggleBtn) this.toggleBtn.addEventListener('click', () => this.toggleChat());
        if (this.closeBtn) this.closeBtn.addEventListener('click', () => this.closeChat());
        if (this.sendBtn) this.sendBtn.addEventListener('click', () => this.sendMessage());
        if (this.input) this.input.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') this.sendMessage();
        });

        // Suggestion buttons
        document.querySelectorAll('.suggestion-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const suggestion = e.currentTarget.dataset.suggestion;
                if (this.input) this.input.value = suggestion;
                this.sendMessage();
            });
        });
    }

    toggleChat() {
        this.isOpen ? this.closeChat() : this.openChat();
    }

    openChat() {
        this.isOpen = true;
        this.window.classList.add('active');
        this.toggleBtn.classList.add('active');
        this.input.focus();
        // Remove badge
        const badge = this.toggleBtn.querySelector('.badge');
        if (badge) badge.style.display = 'none';
    }

    closeChat() {
        this.isOpen = false;
        this.window.classList.remove('active');
        this.toggleBtn.classList.remove('active');
    }

    async sendMessage() {
        const message = this.input.value.trim();
        if (!message) return;

        // Add user message
        this.addMessage(message, 'user');
        this.input.value = '';

        // Show loading indicator
        this.showLoadingIndicator();

        // Process user message
        const response = await this.processMessage(message);

        // Remove loading indicator and show response
        this.removeLoadingIndicator();
        this.addMessage(response, 'bot');
    }

    addMessage(content, type) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `chat-message ${type}-message`;

        const avatar = document.createElement('div');
        avatar.className = 'message-avatar';
        avatar.innerHTML = type === 'bot' ? '<i class="fas fa-robot"></i>' : '<i class="fas fa-user"></i>';

        const contentDiv = document.createElement('div');
        contentDiv.className = 'message-content';
        contentDiv.innerHTML = content;

        messageDiv.appendChild(avatar);
        messageDiv.appendChild(contentDiv);

        this.messagesContainer.appendChild(messageDiv);
        this.messagesContainer.scrollTop = this.messagesContainer.scrollHeight;

        this.conversationHistory.push({ type, content });
    }

    showLoadingIndicator() {
        const messageDiv = document.createElement('div');
        messageDiv.className = 'chat-message bot-message';
        messageDiv.id = 'loading-message';

        const avatar = document.createElement('div');
        avatar.className = 'message-avatar';
        avatar.innerHTML = '<i class="fas fa-robot"></i>';

        const contentDiv = document.createElement('div');
        contentDiv.className = 'message-content';
        contentDiv.innerHTML = '<div class="loading-indicator"><span></span><span></span><span></span></div>';

        messageDiv.appendChild(avatar);
        messageDiv.appendChild(contentDiv);

        this.messagesContainer.appendChild(messageDiv);
        this.messagesContainer.scrollTop = this.messagesContainer.scrollHeight;
    }

    removeLoadingIndicator() {
        const loadingMsg = document.getElementById('loading-message');
        if (loadingMsg) loadingMsg.remove();
    }

    async processMessage(message) {
        const lowerMessage = message.toLowerCase();

        // FAQ responses
        const faqResponses = {
            chào: 'Xin chào! 👋 Tôi có thể giúp bạn tìm kiếm sách yêu thích. Hãy nói tên sách, tác giả hoặc thể loại bạn muốn tìm!',
            'cảm ơn': 'Không có gì! 😊 Tôi luôn sẵn sàng giúp bạn tìm kiếm sách hay.',
            'giờ': 'Giờ hiện tại là ' + new Date().toLocaleTimeString('vi-VN'),
            'thời gian': 'Bây giờ là ' + new Date().toLocaleTimeString('vi-VN'),
            'tìm sách': 'Bạn có thể nhập tên sách, tác giả hoặc thể loại. Ví dụ: "Những người giỏi đều có kỉ luật", "Sách về lập trình", v.v.',
            'đặc điểm': 'The Library là một nền tảng mua sách trực tuyến tuyệt vời với hàng ngàn cuốn sách từ các tác giả nổi tiếng.',
            'giá': 'Giá cả sách rất cạnh tranh. Hãy tìm kiếm cuốn sách bạn muốn để xem chi tiết giá!',
            'giao hàng': 'Chúng tôi hỗ trợ giao hàng toàn quốc. Bạn sẽ nhận được thông tin chi tiết khi đặt hàng.',
            'trợ giúp': 'Tôi có thể giúp bạn: 1️⃣ Tìm kiếm sách 2️⃣ Trả lời câu hỏi thường gặp 3️⃣ Cung cấp thông tin về sách. Hãy hỏi tôi!',
        };

        // Check FAQ
        for (let key in faqResponses) {
            if (lowerMessage.includes(key)) {
                return faqResponses[key];
            }
        }

        // Search for books
        return await this.searchBooks(message);
    }

    async searchBooks(query) {
        try {
            const response = await fetch(`/api/search-suggestions?q=${encodeURIComponent(query)}`);
            const books = await response.json();

            if (!books || books.length === 0) {
                return `😔 Không tìm thấy sách nào về "<strong>${query}</strong>". Hãy thử tìm kiếm với từ khóa khác!`;
            }

            // Limit to 3 results
            const results = books.slice(0, 3);
            let html = `✨ <strong>Tôi tìm thấy ${books.length} kết quả!</strong> Dưới đây là 3 cuốn phổ biến nhất:<br><br>`;

            results.forEach((book, index) => {
                const price = book.price ? new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(book.price) : 'Liên hệ';
                html += `
                    <div class="book-result">
                        <div class="book-result-title">${index + 1}. ${book.title}</div>
                        <div class="book-result-author">👤 ${book.author}</div>
                        <div class="book-result-price">💰 ${price}</div>
                        <a href="/book/${book.id}" class="book-result-btn">Xem chi tiết</a>
                    </div>
                `;
            });

            html += `<br><small>📌 Nhấp vào "Xem chi tiết" để xem thêm thông tin về sách hoặc <a href="/?keyword=${encodeURIComponent(query)}" target="_blank" style="color: #b48e4b;">xem tất cả kết quả</a></small>`;

            return html;
        } catch (error) {
            console.error('Search error:', error);
            return '❌ Có lỗi xảy ra. Vui lòng thử lại sau!';
        }
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    new LibraryBot();
});
