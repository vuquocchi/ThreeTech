<!-- Chatbot Widget UI -->
<div id="chatbot-widget">
    <div class="chatbot-window" id="chatbot-window">
        <div class="chat-header">
            <span><i class="fa fa-robot"></i> ThreeTech AI Assistant</span>
            <span id="close-chatbot" style="cursor: pointer;"><i class="fa fa-times"></i></span>
        </div>
        <div class="chat-body" id="chat-body">
            <div class="chat-message chat-bot">
                Xin chào! 👋 Mình là trợ lý AI của ThreeTech. Bạn cần hỗ trợ gì về sản phẩm hay đơn hàng hôm nay?
            </div>
        </div>
        <div class="chat-input">
            <input type="text" id="chat-input-text" placeholder="Nhập câu hỏi của bạn...">
            <button id="chat-send-btn"><i class="fa fa-paper-plane"></i></button>
        </div>
    </div>
    
    <div class="chatbot-btn" id="chatbot-btn">
        <i class="fa fa-comments"></i>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const chatBtn = document.getElementById('chatbot-btn');
        const chatWindow = document.getElementById('chatbot-window');
        const closeChat = document.getElementById('close-chatbot');
        const chatBody = document.getElementById('chat-body');
        const chatInput = document.getElementById('chat-input-text');
        const chatSendBtn = document.getElementById('chat-send-btn');

        // Toggle chat window
        chatBtn.addEventListener('click', function() {
            chatWindow.style.display = chatWindow.style.display === 'flex' ? 'none' : 'flex';
        });

        closeChat.addEventListener('click', function() {
            chatWindow.style.display = 'none';
        });

        // Function to append message (supports HTML for bot)
        function appendMessage(msg, type, isHtml = false) {
            const msgDiv = document.createElement('div');
            msgDiv.className = `chat-message ${type}`;
            if (isHtml) {
                msgDiv.innerHTML = msg;
            } else {
                msgDiv.textContent = msg;
            }
            chatBody.appendChild(msgDiv);
            chatBody.scrollTop = chatBody.scrollHeight;
            return msgDiv;
        }

        // Send message handler
        function sendMessage() {
            const msg = chatInput.value.trim();
            if(!msg) return;

            // Append User message
            appendMessage(msg, 'chat-user');
            chatInput.value = '';

            // Loading indicator
            const loadingHtml = '<i class="fa fa-spinner fa-spin"></i> Đang tìm...';
            const loadingDiv = appendMessage(loadingHtml, 'chat-bot', true);

            // Fetch from API
            const formData = new FormData();
            formData.append('message', msg);

            fetch('<?php echo base_url("Chatbot_api/ask"); ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                loadingDiv.remove();
                appendMessage(data.reply, 'chat-bot', true);
            })
            .catch(error => {
                loadingDiv.remove();
                appendMessage('Xin lỗi, đã có lỗi kết nối mạng.', 'chat-bot');
            });
        }

        chatSendBtn.addEventListener('click', sendMessage);
        chatInput.addEventListener('keypress', function(e) {
            if(e.key === 'Enter') sendMessage();
        });
    });
</script>
