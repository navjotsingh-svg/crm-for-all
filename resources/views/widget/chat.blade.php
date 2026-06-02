(function () {

    if (document.getElementById('chat-widget')) return;

    const API_BASE_URL = 'https://chat.thegirafe.com/api';
    const websiteKey = window.CHAT_WEBSITE_KEY;

    let sessionId = null;

    /* ---------------- UI ---------------- */

    const container = document.createElement('div');
    container.id = 'chat-widget';
    container.style.cssText = `
        position:fixed;
        bottom:20px;
        right:20px;
        width:340px;
        background:#fff;
        border-radius:14px;
        box-shadow:0 15px 40px rgba(0,0,0,.2);
        font-family:Arial,sans-serif;
        z-index:99999;
        overflow:hidden;
    `;

    const header = document.createElement('div');
    header.innerHTML = '💬 Live Chat';
    header.style.cssText = `
        background:#007bff;
        color:#fff;
        padding:14px;
        font-weight:bold;
        font-size:15px;
    `;

    const body = document.createElement('div');
    body.style.cssText = `
        height:300px;
        padding:12px;
        overflow-y:auto;
        background:#f4f6f9;
        font-size:14px;
    `;

    const inputWrap = document.createElement('div');
    inputWrap.style.cssText = `
        display:flex;
        border-top:1px solid #ddd;
        background:#fff;
    `;

    const input = document.createElement('input');
    input.placeholder = 'Type a message...';
    input.style.cssText = `
        flex:1;
        padding:12px;
        border:none;
        outline:none;
        font-size:14px;
    `;

    const sendBtn = document.createElement('button');
    sendBtn.innerText = 'Send';
    sendBtn.style.cssText = `
        padding:0 18px;
        border:none;
        background:#007bff;
        color:#fff;
        cursor:pointer;
        font-weight:600;
    `;

    inputWrap.append(input, sendBtn);
    container.append(header, body, inputWrap);
    document.body.appendChild(container);

    /* ---------------- HELPERS ---------------- */

    function addMessage(text, sender = 'bot') {
        const div = document.createElement('div');
        div.style.textAlign = sender === 'user' ? 'right' : 'left';
        div.style.marginBottom = '10px';

        div.innerHTML = `
            <span style="
                display:inline-block;
                padding:8px 14px;
                border-radius:20px;
                max-width:80%;
                background:${sender === 'user' ? '#007bff' : '#e4e6eb'};
                color:${sender === 'user' ? '#fff' : '#000'};
                line-height:1.4;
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
            gap:8px;
            margin-top:10px;
        `;

        options.forEach(opt => {
            const btn = document.createElement('button');
            btn.innerText = opt.text;

            btn.style.cssText = `
                padding:6px 14px;
                border-radius:20px;
                border:1px solid #007bff;
                background:#fff;
                font-size:12px;
                cursor:pointer;
                transition:all .2s ease;
            `;

            btn.onmouseover = () => btn.style.background = '#007bff', btn.style.color = '#fff';
            btn.onmouseout = () => btn.style.background = '#fff', btn.style.color = '#000';

            btn.onclick = () => {
                wrap.remove();

                addMessage(opt.text, 'user');

                if (!opt.next_flow_id) {
                    addMessage("Thank you 🙏 Conversation completed.");
                    return;
                }

                sendFlowReply(opt.next_flow_id, opt.text);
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
        .then(res => res.json())
        .then(data => {

            sessionId = data.session_id;

            if (!sessionId) {
                addMessage('Session error 😕');
                return;
            }

            addMessage(data.question);
            renderOptions(data.options);
        })
        .catch(() => addMessage('Unable to load chat 😕'));
    }

    // For Flow buttons
    function sendFlowReply(flowId, userText) {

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
        .catch(() => addMessage('Something went wrong 😕'));
    }

    // For manual typing (ChatGPT)
    function sendManualMessage(message) {

        fetch(`${API_BASE_URL}/chat/reply`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                website_key: websiteKey,
                session_id: sessionId,
                user_message: message
            })
        })
        .then(res => res.json())
        .then(data => {
            addMessage(data.question || data.reply);
            renderOptions(data.options);
        })
        .catch(() => addMessage('AI error 😕'));
    }

    /* ---------------- EVENTS ---------------- */

    sendBtn.onclick = () => {
        const message = input.value.trim();
        if (!message) return;

        addMessage(message, 'user');
        input.value = '';

        sendManualMessage(message);
    };

    input.addEventListener('keydown', e => {
        if (e.key === 'Enter') sendBtn.click();
    });

    /* ---------------- INIT ---------------- */

    startChat();

})();
