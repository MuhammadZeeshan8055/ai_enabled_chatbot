<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ShopBot — AI Product Chat</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=sora:400,500,600,700|ibm-plex-mono:400,500" rel="stylesheet" />

    <style>
        :root {
            --ink: #13262f;
            --ink-soft: #3a5560;
            --panel: #f7fbf9;
            --line: #c9ddd6;
            --accent: #0f766e;
            --accent-deep: #0b5a54;
            --bot: #dff3ee;
            --user: #13262f;
            --glow: rgba(15, 118, 110, 0.18);
            --danger: #b42318;
        }

        * { box-sizing: border-box; }

        html, body {
            height: 100%;
            overflow: hidden;
        }

        body {
            margin: 0;
            font-family: 'Sora', ui-sans-serif, system-ui, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(900px 420px at 8% -12%, rgba(15, 118, 110, 0.16), transparent 60%),
                radial-gradient(720px 380px at 100% 0%, rgba(19, 38, 47, 0.08), transparent 55%),
                linear-gradient(180deg, #f4faf8 0%, #e8f1ee 100%);
        }

        .shell {
            max-width: 1120px;
            height: 100%;
            margin: 0 auto;
            padding: 1rem 1rem 0.85rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            overflow: hidden;
        }

        .brand {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-shrink: 0;
            animation: rise 0.55s ease both;
        }

        .brand-mark {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .logo {
            width: 2.6rem;
            height: 2.6rem;
            border-radius: 0.9rem;
            background: linear-gradient(145deg, #14b8a6, #0f766e);
            box-shadow: 0 10px 24px var(--glow);
            display: grid;
            place-items: center;
            color: white;
            font-weight: 700;
        }

        .brand h1 {
            margin: 0;
            font-size: clamp(1.2rem, 2.5vw, 1.5rem);
            font-weight: 700;
            letter-spacing: -0.03em;
        }

        .brand p {
            margin: 0.2rem 0 0;
            color: var(--ink-soft);
            font-size: 0.875rem;
        }

        .brand-meta {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .mode-pill,
        .action-btn {
            font-family: 'IBM Plex Mono', ui-monospace, monospace;
            font-size: 0.72rem;
            padding: 0.45rem 0.75rem;
            border-radius: 999px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.75);
            color: var(--ink-soft);
            white-space: nowrap;
        }

        .action-btn {
            cursor: pointer;
            font-family: 'Sora', ui-sans-serif, system-ui, sans-serif;
            font-weight: 500;
            transition: border-color 0.15s ease, background 0.15s ease;
        }

        .action-btn:hover {
            border-color: var(--accent);
            background: #e7f6f2;
            color: var(--ink);
        }

        .layout {
            flex: 1;
            display: grid;
            grid-template-columns: minmax(240px, 320px) 1fr;
            gap: 1rem;
            min-height: 0;
            overflow: hidden;
            animation: rise 0.7s ease 0.08s both;
        }

        .panel {
            background: rgba(255, 255, 255, 0.72);
            border: 1px solid var(--line);
            border-radius: 1.35rem;
            overflow: hidden;
            box-shadow: 0 18px 40px rgba(19, 38, 47, 0.08);
            backdrop-filter: blur(8px);
            display: flex;
            flex-direction: column;
            min-height: 0;
            height: 100%;
        }

        .panel-header {
            padding: 0.9rem 1.15rem;
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-shrink: 0;
        }

        .panel-header h2 {
            margin: 0;
            font-size: 0.95rem;
            font-weight: 600;
        }

        .count {
            font-family: 'IBM Plex Mono', ui-monospace, monospace;
            font-size: 0.72rem;
            color: var(--ink-soft);
        }

        .catalog {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overscroll-behavior: contain;
            padding: 0.85rem;
            display: flex;
            flex-direction: column;
            gap: 0.7rem;
            scrollbar-width: thin;
            scrollbar-color: #9fc4bb transparent;
        }

        .catalog::-webkit-scrollbar,
        .messages::-webkit-scrollbar {
            width: 8px;
        }

        .catalog::-webkit-scrollbar-thumb,
        .messages::-webkit-scrollbar-thumb {
            background: #9fc4bb;
            border-radius: 999px;
        }

        .catalog::-webkit-scrollbar-track,
        .messages::-webkit-scrollbar-track {
            background: transparent;
        }

        .product-card {
            text-align: left;
            border: 1px solid var(--line);
            background: var(--panel);
            border-radius: 1rem;
            padding: 0.9rem;
            cursor: pointer;
            transition: border-color 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
        }

        .product-card:hover {
            border-color: var(--accent);
            transform: translateY(-1px);
            box-shadow: 0 8px 18px var(--glow);
        }

        .product-card strong {
            display: block;
            font-size: 0.95rem;
            margin-bottom: 0.25rem;
        }

        .product-card p {
            margin: 0 0 0.65rem;
            color: var(--ink-soft);
            font-size: 0.8rem;
            line-height: 1.45;
        }

        .product-meta {
            display: flex;
            justify-content: space-between;
            gap: 0.5rem;
            font-family: 'IBM Plex Mono', ui-monospace, monospace;
            font-size: 0.72rem;
            color: var(--accent-deep);
        }

        .empty-catalog {
            margin: auto;
            text-align: center;
            color: var(--ink-soft);
            font-size: 0.9rem;
            padding: 1.5rem;
            line-height: 1.5;
        }

        .chat {
            min-width: 0;
            min-height: 0;
        }

        .messages {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overscroll-behavior: contain;
            padding: 1.15rem;
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
            scrollbar-width: thin;
            scrollbar-color: #9fc4bb transparent;
            background:
                linear-gradient(180deg, transparent, rgba(238, 245, 243, 0.65)),
                repeating-linear-gradient(
                    -12deg,
                    transparent,
                    transparent 18px,
                    rgba(15, 118, 110, 0.025) 18px,
                    rgba(15, 118, 110, 0.025) 19px
                );
        }

        .row {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
            max-width: min(88%, 36rem);
            animation: pop 0.28s ease both;
        }

        .row.user { align-self: flex-end; align-items: flex-end; }
        .row.bot { align-self: flex-start; align-items: flex-start; }

        .label {
            font-size: 0.7rem;
            color: var(--ink-soft);
            font-weight: 500;
            padding: 0 0.2rem;
        }

        .bubble {
            padding: 0.85rem 1rem;
            border-radius: 1rem;
            line-height: 1.55;
            font-size: 0.95rem;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .row.bot .bubble {
            background: var(--bot);
            color: var(--ink);
            border-bottom-left-radius: 0.35rem;
        }

        .row.user .bubble {
            background: var(--user);
            color: #f4faf8;
            border-bottom-right-radius: 0.35rem;
        }

        .row.error .bubble {
            background: #fdecea;
            color: var(--danger);
        }

        .typing-dots {
            display: inline-flex;
            gap: 0.28rem;
            align-items: center;
            height: 1rem;
        }

        .typing-dots span {
            width: 0.38rem;
            height: 0.38rem;
            border-radius: 50%;
            background: var(--accent);
            opacity: 0.35;
            animation: blink 1s infinite ease-in-out;
        }

        .typing-dots span:nth-child(2) { animation-delay: 0.15s; }
        .typing-dots span:nth-child(3) { animation-delay: 0.3s; }

        .suggestions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            padding: 0 1.15rem 0.85rem;
            flex-shrink: 0;
        }

        .suggestions button {
            border: 1px solid var(--line);
            background: var(--panel);
            color: var(--ink);
            border-radius: 999px;
            padding: 0.45rem 0.8rem;
            font: inherit;
            font-size: 0.8rem;
            cursor: pointer;
            transition: border-color 0.15s ease, transform 0.15s ease, background 0.15s ease;
        }

        .suggestions button:hover {
            border-color: var(--accent);
            background: #e7f6f2;
            transform: translateY(-1px);
        }

        .composer {
            display: flex;
            gap: 0.65rem;
            padding: 0.9rem 1.15rem 1rem;
            border-top: 1px solid var(--line);
            background: rgba(247, 251, 249, 0.95);
            flex-shrink: 0;
        }

        .composer input {
            flex: 1;
            border: 1px solid var(--line);
            border-radius: 0.9rem;
            padding: 0.85rem 1rem;
            font: inherit;
            background: white;
            color: var(--ink);
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .composer input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--glow);
        }

        .composer button[type="submit"] {
            border: 0;
            border-radius: 0.9rem;
            padding: 0 1.2rem;
            background: linear-gradient(160deg, #14b8a6, var(--accent-deep));
            color: white;
            font: inherit;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.15s ease, filter 0.15s ease;
        }

        .composer button[type="submit"]:hover:not(:disabled) {
            transform: translateY(-1px);
            filter: brightness(1.05);
        }

        .composer button[type="submit"]:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }

        .hint {
            color: var(--ink-soft);
            font-size: 0.8rem;
            text-align: center;
            margin: 0;
            flex-shrink: 0;
            animation: rise 0.75s ease 0.16s both;
        }

        .hint code {
            font-family: 'IBM Plex Mono', ui-monospace, monospace;
            font-size: 0.75rem;
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid var(--line);
            border-radius: 0.4rem;
            padding: 0.1rem 0.35rem;
        }

        @keyframes rise {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes pop {
            from { opacity: 0; transform: translateY(6px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        @keyframes blink {
            0%, 80%, 100% { opacity: 0.25; transform: translateY(0); }
            40% { opacity: 1; transform: translateY(-2px); }
        }

        @media (max-width: 860px) {
            .layout {
                grid-template-columns: 1fr;
                grid-template-rows: minmax(160px, 32%) 1fr;
            }

            .panel.catalog-panel {
                max-height: none;
            }

            .brand {
                flex-direction: column;
                align-items: flex-start;
            }

            .brand-meta {
                justify-content: flex-start;
            }

            .brand p {
                display: none;
            }
        }

        @media (max-width: 560px) {
            .composer {
                flex-direction: column;
            }

            .composer button[type="submit"] {
                padding: 0.85rem 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="shell">
        <header class="brand">
            <div class="brand-mark">
                <div class="logo" aria-hidden="true">SB</div>
                <div>
                    <h1>ShopBot</h1>
                    <p>Learn AI chatbots with your real product catalog.</p>
                </div>
            </div>
            <div class="brand-meta">
                <div id="modePill" class="mode-pill">
                    mode: {{ $hasGroqKey ? 'groq' : 'local' }}
                </div>
                <button type="button" id="clearBtn" class="action-btn">Clear chat</button>
            </div>
        </header>

        <div class="layout">
            <aside class="panel catalog-panel" aria-label="Product catalog">
                <div class="panel-header">
                    <h2>Catalog</h2>
                    <span class="count">{{ $products->count() }} items</span>
                </div>

                <div class="catalog">
                    @forelse ($products as $product)
                        <button
                            type="button"
                            class="product-card"
                            data-prompt="Tell me about {{ $product->name }}"
                        >
                            <strong>{{ $product->name }}</strong>
                            <p>{{ \Illuminate\Support\Str::limit($product->description, 90) }}</p>
                            <div class="product-meta">
                                <span>${{ number_format((float) $product->price, 2) }}</span>
                                <span>{{ $product->stock }} in stock</span>
                            </div>
                        </button>
                    @empty
                        <div class="empty-catalog">
                            No products yet.<br>
                            Run <code>php artisan db:seed --class=ProductSeeder</code>
                        </div>
                    @endforelse
                </div>
            </aside>

            <main class="panel chat" aria-label="Product chatbot">
                <div class="panel-header">
                    <h2>Chat</h2>
                    <span class="count" id="statusText">ready</span>
                </div>

                <div id="messages" class="messages" role="log" aria-live="polite"></div>

                <div class="suggestions" id="suggestions">
                    <button type="button" data-prompt="How many products?">How many products?</button>
                    <button type="button" data-prompt="List all products">List products</button>
                    <button type="button" data-prompt="What is the total stock?">Total stock</button>
                    <button type="button" data-prompt="What is the cheapest product?">Cheapest</button>
                    <button type="button" data-prompt="What is the most expensive product?">Most expensive</button>
                </div>

                <form id="chatForm" class="composer">
                    <input
                        id="messageInput"
                        type="text"
                        name="message"
                        maxlength="1000"
                        autocomplete="off"
                        placeholder="Ask about a product..."
                        required
                    >
                    <button id="sendBtn" type="submit">Send</button>
                </form>
            </main>
        </div>

        <p class="hint">
            @if ($hasGroqKey)
                Groq ready — AI picks a tool, PHP reads the database, then you get a short answer.
            @else
                Add <code>GROQ_API_KEY</code> in <code>.env</code> to enable answers.
            @endif
        </p>
    </div>

    <script>
        const messagesEl = document.getElementById('messages');
        const form = document.getElementById('chatForm');
        const input = document.getElementById('messageInput');
        const sendBtn = document.getElementById('sendBtn');
        const clearBtn = document.getElementById('clearBtn');
        const modePill = document.getElementById('modePill');
        const statusText = document.getElementById('statusText');
        const csrf = document.querySelector('meta[name="csrf-token"]').content;
        const welcomeText = "Hi! Ask things like:\n• How many products?\n• What is the total stock?\n• What is the cheapest product?\n\nI will answer in a short sentence.";

        function appendMessage(text, role, isError = false) {
            const row = document.createElement('div');
            row.className = `row ${role}${isError ? ' error' : ''}`;

            const label = document.createElement('div');
            label.className = 'label';
            label.textContent = role === 'user' ? 'You' : 'ShopBot';

            const bubble = document.createElement('div');
            bubble.className = 'bubble';
            bubble.textContent = text;

            row.appendChild(label);
            row.appendChild(bubble);
            messagesEl.appendChild(row);
            messagesEl.scrollTop = messagesEl.scrollHeight;

            return row;
        }

        function appendTyping() {
            const row = document.createElement('div');
            row.className = 'row bot';
            row.id = 'typingRow';

            const label = document.createElement('div');
            label.className = 'label';
            label.textContent = 'ShopBot';

            const bubble = document.createElement('div');
            bubble.className = 'bubble';
            bubble.innerHTML = '<span class="typing-dots" aria-label="Thinking"><span></span><span></span><span></span></span>';

            row.appendChild(label);
            row.appendChild(bubble);
            messagesEl.appendChild(row);
            messagesEl.scrollTop = messagesEl.scrollHeight;
        }

        function removeTyping() {
            document.getElementById('typingRow')?.remove();
        }

        function resetChat() {
            messagesEl.innerHTML = '';
            appendMessage(welcomeText, 'bot');
            statusText.textContent = 'ready';
            input.focus();
        }

        async function sendMessage(message) {
            const trimmed = message.trim();
            if (!trimmed) return;

            appendMessage(trimmed, 'user');
            input.value = '';
            sendBtn.disabled = true;
            input.disabled = true;
            statusText.textContent = 'thinking…';
            appendTyping();

            try {
                const response = await fetch(@json(route('chat.ask')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ message: trimmed }),
                });

                const data = await response.json().catch(() => ({}));
                removeTyping();

                if (!response.ok) {
                    const errorMessage = data.message
                        || data.errors?.message?.[0]
                        || 'Something went wrong. Please try again.';
                    appendMessage(errorMessage, 'bot', true);
                    statusText.textContent = 'error';
                    return;
                }

                appendMessage(data.reply || 'No reply.', 'bot');
                modePill.textContent = 'mode: groq';
                statusText.textContent = 'ready';
            } catch (error) {
                removeTyping();
                appendMessage('Could not reach the server. Is php artisan serve running?', 'bot', true);
                statusText.textContent = 'offline';
            } finally {
                sendBtn.disabled = false;
                input.disabled = false;
                input.focus();
            }
        }

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            sendMessage(input.value);
        });

        clearBtn.addEventListener('click', resetChat);

        document.addEventListener('click', (event) => {
            const button = event.target.closest('[data-prompt]');
            if (!button || sendBtn.disabled) return;
            sendMessage(button.dataset.prompt);
        });

        resetChat();
    </script>
</body>
</html>
