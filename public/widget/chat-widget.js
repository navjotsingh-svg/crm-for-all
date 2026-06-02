(function () {

    // CONFIG (can be dynamic later)
    const API_URL = "https://chat.thegirafe.com/chat";
    const COMPANY_ID = "__COMPANY_ID__";
    const WEBSITE_ID = "__WEBSITE_ID__";

    // Session handling
    let sessionId = localStorage.getItem("chat_session_id");
    if (!sessionId) {
        sessionId = 'sess_' + Math.random().toString(36).substring(2);
        localStorage.setItem("chat_session_id", sessionId);
    }

    // Create widget HTML
    const widget = document.createElement("div");
    widget.innerHTML = `
        <div id="chat-widget" style="
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 320px;
            font-family: Arial;
            box-shadow: 0 0 10px rgba(0,0,0,.2);
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
        ">
            <div style="background:#4f46e5;color:#fff;padding:10px;">
                Chat Support
            </div>

            <div id="chat-messages" style="
                height: 280px;
                overflow-y: auto;
                padding: 10px;
                background:#f9f9f9;
            "></div>

            <div style="display:flex;border-top:1px solid #ddd;">
                <input id="chat-input" type="text" placeholder="Type message..."
                    style="flex:1;border:none;padding:10px;outline:none;">
                <button id="chat-send" style="
                    background:#4f46e5;
                    color:#fff;
                    border:none;
                    padding:10px 15px;
                    cursor:pointer;
                ">Send</button>
            </div>
        </div>
    `;

    document.body.appendChild(widget);

    const messagesBox = document.getElementById("chat-messages");
    const input = document.getElementById("chat-input");
    const sendBtn = document.getElementById("chat-send");

    function addMessage(text, sender = "bot") {
        const div = document.createElement("div");
        div.style.margin = "8px 0";
        div.style.textAlign = sender === "user" ? "right" : "left";
        div.innerHTML = `
            <span style="
                display:inline-block;
                padding:8px 12px;
                border-radius:15px;
                background:${sender === "user" ? "#4f46e5" : "#e5e7eb"};
                color:${sender === "user" ? "#fff" : "#000"};
                max-width: 80%;
            ">${text}</span>
        `;
        messagesBox.appendChild(div);
        messagesBox.scrollTop = messagesBox.scrollHeight;
    }

    sendBtn.onclick = sendMessage;
    input.addEventListener("keypress", e => {
        if (e.key === "Enter") sendMessage();
    });

    function sendMessage() {
        const message = input.value.trim();
        if (!message) return;

        addMessage(message, "user");
        input.value = "";

        fetch(API_URL, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json"
            },
            body: JSON.stringify({
                website_id: WEBSITE_ID,
                session_id: sessionId,
                message: message
            })
        })
        .then(res => res.json())
        .then(data => {
            addMessage(data.reply || "Sorry, I didn’t understand.");
        })
        .catch(() => {
            addMessage("Server error. Try again later.");
        });
    }

    // Default welcome message
    addMessage("Hi 👋 How can I help you today?");

})();
