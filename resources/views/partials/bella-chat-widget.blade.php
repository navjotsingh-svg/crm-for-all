@php
    $bellaName = config('bella.name', 'Bella');
    $bellaTagline = config('bella.tagline', 'Your CRM intelligence assistant');
    $bellaSuggestions = config('bella.suggestions', []);
    $bellaHistory = session('bella_history', []);
    $bellaHasAi = (bool) config('services.openai.key');
@endphp

<div id="bellaChatDrawer" class="crm-bella-drawer" aria-hidden="true">
    <div class="crm-bella-drawer-backdrop js-bella-drawer-close" tabindex="-1"></div>
    <aside class="crm-bella-drawer-panel" role="dialog" aria-labelledby="bellaDrawerTitle">
        <div class="crm-bella-drawer-head">
            <div class="d-flex align-items-center gap-2">
                <div class="crm-bella-drawer-avatar"><i class="fas fa-robot"></i></div>
                <div>
                    <h2 id="bellaDrawerTitle" class="crm-bella-drawer-title">Ask {{ $bellaName }}</h2>
                    <p class="crm-bella-drawer-sub mb-0">{{ $bellaTagline }}{{ $bellaHasAi ? ' · AI enabled' : '' }}</p>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="crm-bella-drawer-clear" id="bellaClearBtn" title="Clear chat"><i class="fas fa-trash-alt"></i></button>
                <button type="button" class="crm-bella-drawer-close js-bella-drawer-close" aria-label="Close"><i class="fas fa-times"></i></button>
            </div>
        </div>

        <div class="crm-bella-suggestions-wrap">
            <span class="crm-bella-suggestions-label">Quick questions</span>
            <div class="crm-bella-suggestions" id="bellaSuggestions">
                @foreach($bellaSuggestions as $suggestion)
                <button type="button" class="crm-bella-chip" data-suggestion="{{ $suggestion }}">{{ $suggestion }}</button>
                @endforeach
            </div>
        </div>

        <div class="crm-bella-messages" id="bellaMessages">
            <div class="bella-msg assistant">
                <div class="bella-mini-avatar"><i class="fas fa-magic"></i></div>
                <div>
                    <div class="bella-msg-bubble">
                        Hi! I'm {{ $bellaName }}. Ask about leads, team activity, follow-ups, reception, or reports — I'll share live stats and quick links.
                    </div>
                </div>
            </div>
            @foreach($bellaHistory as $item)
            <div class="bella-msg {{ $item['role'] === 'user' ? 'user' : 'assistant' }}">
                @if($item['role'] !== 'user')
                <div class="bella-mini-avatar"><i class="fas fa-magic"></i></div>
                @endif
                <div>
                    <div class="bella-msg-bubble">{{ $item['content'] }}</div>
                    @if(!empty($item['stats']))
                    <div class="bella-stats">
                        @foreach($item['stats'] as $stat)
                        <div class="bella-stat {{ $stat['tone'] ?? '' }}">
                            <span>{{ $stat['label'] }}</span>
                            <strong>{{ $stat['value'] }}</strong>
                        </div>
                        @endforeach
                    </div>
                    @endif
                    @if(!empty($item['links']))
                    <div class="bella-links">
                        @foreach($item['links'] as $link)
                        <a href="{{ $link['url'] }}" class="bella-link">
                            @if(!empty($link['icon']))<i class="{{ $link['icon'] }}"></i>@endif
                            {{ $link['label'] }}
                        </a>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <div class="crm-bella-compose">
            <form id="bellaForm">
                <textarea id="bellaInput" rows="1" placeholder="Ask {{ $bellaName }}…" maxlength="2000"></textarea>
                <button type="submit" class="crm-bella-send" id="bellaSendBtn" title="Send"><i class="fas fa-paper-plane"></i></button>
            </form>
        </div>
    </aside>
</div>

<script>
(function () {
    var drawer = document.getElementById('bellaChatDrawer');
    if (!drawer) return;

    var form = document.getElementById('bellaForm');
    var input = document.getElementById('bellaInput');
    var messages = document.getElementById('bellaMessages');
    var sendBtn = document.getElementById('bellaSendBtn');
    var clearBtn = document.getElementById('bellaClearBtn');
    var askUrl = @json(route('bella.ask'));
    var clearUrl = @json(route('bella.clear'));
    var token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    var busy = false;

    function openDrawer() {
        drawer.classList.add('is-open');
        drawer.setAttribute('aria-hidden', 'false');
        document.body.classList.add('crm-bella-drawer-open');
        setTimeout(function () { input?.focus(); }, 200);
    }

    function closeDrawer() {
        drawer.classList.remove('is-open');
        drawer.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('crm-bella-drawer-open');
    }

    window.crmOpenBellaDrawer = openDrawer;
    window.crmCloseBellaDrawer = closeDrawer;

    document.getElementById('crmBellaNavBtn')?.addEventListener('click', function () {
        if (drawer.classList.contains('is-open')) closeDrawer();
        else openDrawer();
    });

    drawer.querySelectorAll('.js-bella-drawer-close').forEach(function (el) {
        el.addEventListener('click', closeDrawer);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && drawer.classList.contains('is-open')) closeDrawer();
    });

    function escapeHtml(text) {
        var div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function scrollBottom() {
        if (messages) messages.scrollTop = messages.scrollHeight;
    }

    function renderStats(stats) {
        if (!stats || !stats.length) return '';
        return '<div class="bella-stats">' + stats.map(function (s) {
            return '<div class="bella-stat ' + escapeHtml(s.tone || '') + '"><span>' + escapeHtml(s.label) + '</span><strong>' + escapeHtml(s.value) + '</strong></div>';
        }).join('') + '</div>';
    }

    function renderLinks(links) {
        if (!links || !links.length) return '';
        return '<div class="bella-links">' + links.map(function (l) {
            var icon = l.icon ? '<i class="' + escapeHtml(l.icon) + '"></i>' : '';
            return '<a href="' + escapeHtml(l.url) + '" class="bella-link">' + icon + escapeHtml(l.label) + '</a>';
        }).join('') + '</div>';
    }

    function appendMessage(role, content, stats, links) {
        var isUser = role === 'user';
        var html = '<div class="bella-msg ' + (isUser ? 'user' : 'assistant') + '">';
        if (!isUser) html += '<div class="bella-mini-avatar"><i class="fas fa-magic"></i></div>';
        html += '<div><div class="bella-msg-bubble">' + escapeHtml(content) + '</div>';
        html += renderStats(stats) + renderLinks(links) + '</div></div>';
        messages.insertAdjacentHTML('beforeend', html);
        scrollBottom();
    }

    function showTyping() {
        var el = document.createElement('div');
        el.className = 'bella-msg assistant';
        el.id = 'bellaTyping';
        el.innerHTML = '<div class="bella-mini-avatar"><i class="fas fa-magic"></i></div><div class="bella-typing"><i class="fas fa-spinner fa-spin"></i> Thinking…</div>';
        messages.appendChild(el);
        scrollBottom();
    }

    function hideTyping() {
        document.getElementById('bellaTyping')?.remove();
    }

    function sendMessage(text) {
        text = (text || '').trim();
        if (!text || busy) return;
        busy = true;
        sendBtn.disabled = true;
        appendMessage('user', text);
        input.value = '';
        showTyping();

        fetch(askUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ message: text })
        })
        .then(function (r) {
            return r.json().then(function (data) {
                if (!r.ok) throw data;
                return data;
            });
        })
        .then(function (data) {
            hideTyping();
            appendMessage('assistant', data.reply || 'Here is what I found.', data.stats || [], data.links || []);
        })
        .catch(function (err) {
            hideTyping();
            appendMessage('assistant', err?.message || 'Sorry, I could not process that. Please try again.');
        })
        .finally(function () {
            busy = false;
            sendBtn.disabled = false;
            input.focus();
        });
    }

    form?.addEventListener('submit', function (e) {
        e.preventDefault();
        sendMessage(input.value);
    });

    input?.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage(input.value);
        }
    });

    document.querySelectorAll('.crm-bella-chip').forEach(function (btn) {
        btn.addEventListener('click', function () {
            sendMessage(btn.getAttribute('data-suggestion') || '');
        });
    });

    clearBtn?.addEventListener('click', function () {
        if (!confirm('Clear this conversation?')) return;
        fetch(clearUrl, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest' }
        }).then(function () {
            messages.innerHTML = '<div class="bella-msg assistant"><div class="bella-mini-avatar"><i class="fas fa-magic"></i></div><div><div class="bella-msg-bubble">Chat cleared. What would you like to know?</div></div></div>';
        });
    });

    @if(session('open_bella'))
    openDrawer();
    @endif
})();
</script>
