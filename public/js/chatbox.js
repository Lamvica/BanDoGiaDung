// Chatbox JavaScript
class Chatbox {
    constructor() {
        this.isOpen = false;
        this.currentTab = 'faq';
        this.chatId = null;
        this.init();
    }

    init() {
        this.createHTML();
        this.bindEvents();
        this.loadFAQs();
        // load existing chat id to restore history
        try {
            const savedId = localStorage.getItem('chat_id');
            if (savedId) {
                this.chatId = parseInt(savedId, 10);
                console.log('Found saved chat ID:', this.chatId);
                // Load chat history immediately when chatbox initializes
                setTimeout(() => {
                    this.loadExistingReply();
                }, 500); // Delay to ensure DOM is ready
            } else {
                console.log('No saved chat ID found');
            }
        } catch(e) {
            console.error('Error loading saved chat ID:', e);
        }
    }

    createHTML() {
        const chatboxHTML = `
            <div class="chatbox-container">
                <button class="chatbox-toggle" id="chatboxToggle">
                    <i class="fas fa-comments"></i>
                </button>
                <div class="chatbox-window" id="chatboxWindow">
                    <div class="chatbox-header">
                        <h5>Hỗ trợ khách hàng</h5>
                        <button class="chatbox-close" id="chatboxClose">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="chatbox-body">
                        <div class="chatbox-tabs">
                            <button class="chatbox-tab active" data-tab="faq">Câu hỏi thường gặp</button>
                            <button class="chatbox-tab" data-tab="message">Gửi tin nhắn</button>
                        </div>
                        <div class="chatbox-content">
                            <div class="chatbox-faq active" id="chatboxFaq">
                                <ul class="faq-list" id="faqList">
                                    <li class="faq-item">
                                        <div class="faq-question">Đang tải...</div>
                                    </li>
                                </ul>
                            </div>
                            <div class="chatbox-message" id="chatboxMessage">
                                <div class="message-status" id="messageStatus"></div>
                                <div class="message-history" id="messageHistory"></div>
                                <div class="message-form">
                                    <div class="message-input-group">
                                        <input type="text" class="message-input" id="messageInput" placeholder="Nhập tin nhắn của bạn...">
                                        <button class="message-send" id="messageSend">Gửi</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', chatboxHTML);
    }

    bindEvents() {
        // Toggle chatbox
        document.getElementById('chatboxToggle').addEventListener('click', () => {
            this.toggle();
        });

        // Close chatbox
        document.getElementById('chatboxClose').addEventListener('click', () => {
            this.close();
        });

        // Tab switching
        document.querySelectorAll('.chatbox-tab').forEach(tab => {
            tab.addEventListener('click', (e) => {
                this.switchTab(e.target.dataset.tab);
            });
        });

        // Send message
        document.getElementById('messageSend').addEventListener('click', () => {
            this.sendMessage();
        });

        // Enter key to send message
        document.getElementById('messageInput').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                this.sendMessage();
            }
        });

        // FAQ click
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('faq-question')) {
                this.toggleFAQ(e.target);
            }
        });
    }

    toggle() {
        this.isOpen = !this.isOpen;
        const window = document.getElementById('chatboxWindow');
        const toggle = document.getElementById('chatboxToggle');
        
        if (this.isOpen) {
            window.style.display = 'flex';
            toggle.classList.add('active');
            
            // Load chat history when opening chatbox if we have a chat ID
            if (this.chatId && this.currentTab === 'message') {
                console.log('Opening chatbox, loading chat history...');
                this.loadExistingReply();
            }
        } else {
            window.style.display = 'none';
            toggle.classList.remove('active');
        }
    }

    close() {
        this.isOpen = false;
        document.getElementById('chatboxWindow').style.display = 'none';
        document.getElementById('chatboxToggle').classList.remove('active');
    }

    switchTab(tab) {
        // Update tab buttons
        document.querySelectorAll('.chatbox-tab').forEach(t => t.classList.remove('active'));
        document.querySelector(`[data-tab="${tab}"]`).classList.add('active');

        // Update content
        document.querySelectorAll('.chatbox-faq, .chatbox-message').forEach(c => c.classList.remove('active'));
        document.getElementById(`chatbox${tab.charAt(0).toUpperCase() + tab.slice(1)}`).classList.add('active');

        this.currentTab = tab;

        // Load FAQs if switching to FAQ tab
        if (tab === 'faq') {
            this.loadFAQs();
        }
        
        // Load chat history if switching to message tab and we have a chat ID
        if (tab === 'message') {
            console.log('Switching to message tab...');
            if (this.chatId) {
                console.log('Loading chat history for existing chat ID:', this.chatId);
                this.loadExistingReply();
            } else {
                // Try to load from localStorage again
                const savedId = localStorage.getItem('chat_id');
                if (savedId) {
                    this.chatId = parseInt(savedId, 10);
                    console.log('Found chat ID in localStorage, loading history...');
                    this.loadExistingReply();
                } else {
                    console.log('No chat ID found, clearing message history');
                    const messageHistory = document.getElementById('messageHistory');
                    if (messageHistory) {
                        messageHistory.innerHTML = '';
                        messageHistory.classList.remove('show');
                    }
                }
            }
        }
    }

    async loadFAQs() {
        try {
            const response = await fetch('/chat/faqs');
            const faqs = await response.json();
            
            const faqList = document.getElementById('faqList');
            faqList.innerHTML = '';

            if (faqs.length === 0) {
                faqList.innerHTML = '<li class="faq-item"><div class="faq-question">Chưa có câu hỏi nào</div></li>';
                return;
            }

            faqs.forEach(faq => {
                const faqItem = document.createElement('li');
                faqItem.className = 'faq-item';
                faqItem.innerHTML = `
                    <div class="faq-question" data-faq-id="${faq.faq_id}">
                        ${faq.cau_hoi}
                    </div>
                    <div class="faq-answer" data-answer-id="${faq.faq_id}">
                        ${faq.cau_tra_loi}
                    </div>
                `;
                faqList.appendChild(faqItem);
            });
        } catch (error) {
            console.error('Error loading FAQs:', error);
            document.getElementById('faqList').innerHTML = '<li class="faq-item"><div class="faq-question">Lỗi tải câu hỏi</div></li>';
        }
    }

    toggleFAQ(questionElement) {
        const answerElement = document.querySelector(`[data-answer-id="${questionElement.dataset.faqId}"]`);
        
        // Close other open FAQs
        document.querySelectorAll('.faq-answer.show').forEach(answer => {
            if (answer !== answerElement) {
                answer.classList.remove('show');
            }
        });

        // Toggle current FAQ
        answerElement.classList.toggle('show');
    }

    async sendMessage() {
        const messageInput = document.getElementById('messageInput');
        const userName = null;
        const userEmail = null;
        const message = messageInput.value.trim();

        if (!message) {
            alert('Vui lòng nhập tin nhắn');
            return;
        }

        const sendButton = document.getElementById('messageSend');
        const originalText = sendButton.textContent;
        
        // Show loading
        sendButton.disabled = true;
        sendButton.innerHTML = '<div class="loading"></div>';

        try {
            const response = await fetch('/chat/send', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    noi_dung: message,
                    user_name: userName,
                    user_email: userEmail
                })
            });

            const result = await response.json();

            if (result.success) {
                this.chatId = result.chat_id;
                try { 
                    localStorage.setItem('chat_id', String(this.chatId));
                    console.log('Saved chat ID to localStorage:', this.chatId);
                } catch(e) {
                    console.error('Error saving chat ID to localStorage:', e);
                }
                this.showMessageStatus(result.message, 'success');
                // render my message to history immediately
                this.appendMyMessage(message);
                messageInput.value = '';
                
                // Start checking for replies
                this.startCheckingReplies();
            } else {
                this.showMessageStatus('Có lỗi xảy ra khi gửi tin nhắn', 'error');
            }
        } catch (error) {
            console.error('Error sending message:', error);
            this.showMessageStatus('Có lỗi xảy ra khi gửi tin nhắn', 'error');
        } finally {
            sendButton.disabled = false;
            sendButton.textContent = originalText;
        }
    }

    showMessageStatus(message, type) {
        const statusElement = document.getElementById('messageStatus');
        statusElement.textContent = message;
        statusElement.className = `message-status show ${type}`;
        
        setTimeout(() => {
            statusElement.classList.remove('show');
        }, 5000);
    }

    startCheckingReplies() {
        if (!this.chatId) return;

        const checkInterval = setInterval(async () => {
            try {
                const response = await fetch(`/chat/check-reply/${this.chatId}`);
                const result = await response.json();

                if (result.has_reply) {
                    this.showReply(result.reply, result.created_at);
                    clearInterval(checkInterval);
                }
            } catch (error) {
                console.error('Error checking reply:', error);
            }
        }, 5000); // Check every 5 seconds

        // Stop checking after 1 hour
        setTimeout(() => {
            clearInterval(checkInterval);
        }, 3600000);
    }

    showReply(reply, timestamp = null) {
        const messageHistory = document.getElementById('messageHistory');
        messageHistory.classList.add('show');
        
        const replyElement = document.createElement('div');
        replyElement.className = 'message-item admin';
        
        const timeDisplay = timestamp ? 
            new Date(timestamp).toLocaleString('vi-VN') : 
            new Date().toLocaleString('vi-VN');
            
        replyElement.innerHTML = `
            <div>${reply}</div>
            <div class="message-time">${timeDisplay}</div>
        `;
        
        messageHistory.appendChild(replyElement);
        messageHistory.scrollTop = messageHistory.scrollHeight;
    }

    appendMyMessage(text, timestamp = null) {
        const messageHistory = document.getElementById('messageHistory');
        messageHistory.classList.add('show');
        const me = document.createElement('div');
        me.className = 'message-item user';
        
        const timeDisplay = timestamp ? 
            new Date(timestamp).toLocaleString('vi-VN') : 
            new Date().toLocaleString('vi-VN');
            
        me.innerHTML = `
            <div>${text}</div>
            <div class="message-time">${timeDisplay}</div>
        `;
        messageHistory.appendChild(me);
    }

    async loadExistingReply() {
        if (!this.chatId) {
            console.log('No chat ID found, skipping history load');
            return;
        }
        
        console.log('Loading chat history for ID:', this.chatId);
        
        try {
            const response = await fetch(`/chat/history/${this.chatId}`);
            
            if (!response.ok) {
                console.error('HTTP error:', response.status, response.statusText);
                return;
            }
            
            const result = await response.json();
            
            if (result.error) {
                console.error('Error loading chat history:', result.error);
                return;
            }

            console.log('Chat history loaded:', result);

            // Clear existing history
            const messageHistory = document.getElementById('messageHistory');
            if (!messageHistory) {
                console.error('Message history element not found');
                return;
            }
            
            messageHistory.innerHTML = '';
            messageHistory.classList.add('show');

            // Show user's original message (always show this first)
            if (result.user_message) {
                console.log('Adding user message:', result.user_message);
                this.appendMyMessage(result.user_message, result.created_at);
            }

            // Show admin's reply if exists (show this second)
            if (result.admin_reply) {
                console.log('Adding admin reply:', result.admin_reply);
                this.showReply(result.admin_reply, result.updated_at);
            }
            
            console.log('Chat history loaded successfully');
        } catch (e) {
            console.error('Error loading chat history:', e);
        }
    }
}

// Initialize chatbox when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    // Debug localStorage
    console.log('Available localStorage keys:', Object.keys(localStorage));
    console.log('Current chat_id in localStorage:', localStorage.getItem('chat_id'));
    
    new Chatbox();
});
