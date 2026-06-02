(function () {

    if (document.getElementById('chat-widget')) return;

    const API_BASE_URL = 'https://chat.thegirafe.com/api';
    const websiteKey = window.CHAT_WEBSITE_KEY;

    let sessionId = null;   // ✅ changed from const → let

    /* ---------------- UI ---------------- */

    const container = document.createElement('div');
    container.id = 'chat-widget';
    container.style.cssText = `
        position:fixed;
        bottom:20px;
        right:20px;
        width:320px;
        background:#fff;
        border-radius:12px;
        box-shadow:0 10px 30px rgba(0,0,0,.2);
        font-family:Arial,sans-serif;
        z-index:99999;
        overflow:hidden;
    `;

    const header = document.createElement('div');
    header.innerHTML = '💬 Chat with us';
    header.style.cssText = `
        background:#007bff;
        color:#fff;
        padding:12px;
        font-weight:bold;
    `;

    const body = document.createElement('div');
    body.style.cssText = `
        height:260px;
        padding:10px;
        overflow-y:auto;
        background:#f9f9f9;
    `;

    const inputWrap = document.createElement('div');
    inputWrap.style.cssText = `
        display:flex;
        border-top:1px solid #ddd;
    `;

    const input = document.createElement('input');
    input.placeholder = 'Type a message...';
    input.style.cssText = `
        flex:1;
        padding:10px;
        border:none;
        outline:none;
    `;

    const sendBtn = document.createElement('button');
    sendBtn.innerText = 'Send';
    sendBtn.style.cssText = `
        padding:10px 15px;
        border:none;
        background:#007bff;
        color:#fff;
        cursor:pointer;
    `;

    inputWrap.append(input, sendBtn);
    container.append(header, body, inputWrap);
    document.body.appendChild(container);

    /* ---------------- HELPERS ---------------- */

    function addMessage(text, sender = 'bot') {
        const div = document.createElement('div');
        div.style.textAlign = sender === 'user' ? 'right' : 'left';
        div.style.marginBottom = '8px';

        div.innerHTML = `
            <span style="
                display:inline-block;
                padding:8px 12px;
                border-radius:15px;
                max-width:80%;
                background:${sender === 'user' ? '#007bff' : '#eaeaea'};
                color:${sender === 'user' ? '#fff' : '#000'};
            ">${text}</span>
        `;

        body.appendChild(div);
        body.scrollTop = body.scrollHeight;
    }

    function renderOptions(options) {
        if (!options || !options.length) return;

        const wrap = document.createElement('div');
        wrap.style.cssText = `
            display:flex;
            flex-wrap:wrap;
            gap:6px;
            margin-top:10px;
        `;

        options.forEach(opt => {
            const btn = document.createElement('button');
            btn.innerText = opt.text;

            btn.style.cssText = `
                padding:6px 12px;
                border-radius:20px;
                border:1px solid #007bff;
                background:#fff;
                font-size:12px;
                cursor:pointer;
            `;

            btn.onclick = () => {
                wrap.remove();
                if (!opt.next_flow_id) {
                    addMessage("Thank you 🙏 Conversation completed.", 'bot');
                    return;
                }
                loadNext(opt.next_flow_id, opt.text);
            };

            wrap.appendChild(btn);
        });

        body.appendChild(wrap);
        body.scrollTop = body.scrollHeight;
    }

    /* ---------------- API ---------------- */

    function startChat() {
        fetch(`${API_BASE_URL}/chat/start`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ website_key: websiteKey })
        })
        .then(res => res.json())   // ✅ directly use json()
        .then(data => {

            sessionId = data.session_id;   // ✅ SAVE SESSION FROM API

            if (!sessionId) {
                console.error("Session ID not received from start API");
                addMessage('Session error 😕');
                return;
            }

            addMessage(data.question);
            renderOptions(data.options);

        })
        .catch(err => {
            console.error("Start Chat Error:", err);
            addMessage('Unable to load chat 😕');
        });
    }

    function loadNext(flowId, userText) {
        addMessage(userText, 'user');
        if (!sessionId) {
            console.error("Session ID missing in reply");
            addMessage('Session expired 😕');
            return;
        }

        fetch(`${API_BASE_URL}/chat/reply`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                website_key: websiteKey,
                session_id: sessionId,
                flow_id: flowId,
                user_message: userText
            })
        })
        .then(res => res.json())
        .then(data => {
            addMessage(data.question || data.reply);
            renderOptions(data.options);
        })
        .catch(err => {
            console.error("Reply Error:", err);
            addMessage('Something went wrong 😕');
        });
    }

    /* ---------------- EVENTS ---------------- */

    sendBtn.onclick = () => {
        if (!input.value.trim()) return;
        addMessage(input.value, 'user');
        input.value = '';
    };

    input.addEventListener('keydown', e => {
        if (e.key === 'Enter') sendBtn.click();
    });

    /* ---------------- INIT ---------------- */

    startChat();

})();
