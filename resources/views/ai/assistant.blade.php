@extends('layouts.app')
@section('title', 'Aria — AI Assistant')

@push('styles')
<style>
  :root {
    --brand: #0f4c81; --brand-light: #1a6bb5; --brand-dark: #0a3660;
    --accent: #00c896; --accent-light: #00e6b0;
    --surface: #fff; --surface2: #f7f9fc;
    --border: rgba(15,76,129,0.1);
    --text1: #0d1b2a; --text2: #4a6380; --text3: #8fa4bc;
  }

  .chat-wrap {
    display: grid;
    grid-template-columns: 280px 1fr;
    height: calc(100vh - 108px);
    min-height: 500px;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 12px 48px rgba(15,76,129,0.14);
    border: 1px solid var(--border);
  }

  @media (max-width: 767px) {
    .chat-wrap { grid-template-columns: 1fr; }
    .c-sidebar  { display: none; }
  }

  /* ── SIDEBAR ── */
  .c-sidebar {
    background: linear-gradient(180deg, var(--brand-dark) 0%, var(--brand) 65%, var(--brand-light) 100%);
    display: flex;
    flex-direction: column;
    overflow-y: auto;
    overflow-x: hidden;
  }
  .c-sidebar::-webkit-scrollbar { width: 3px; }
  .c-sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 3px; }

  .cs-brand {
    padding: 22px 18px 16px;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    display: flex; align-items: center; gap: 10px;
    flex-shrink: 0;
  }
  .cs-brand-icon {
    width: 38px; height: 38px; border-radius: 10px;
    background: linear-gradient(135deg, var(--accent), var(--accent-light));
    display: flex; align-items: center; justify-content: center; font-size: 20px;
    box-shadow: 0 4px 14px rgba(0,200,150,0.4);
    flex-shrink: 0;
  }
  .cs-brand-name {
    font-family: 'Syne', sans-serif; font-size: 17px; font-weight: 800; color: #fff;
  }
  .cs-brand-name span { color: rgba(255,255,255,0.45); font-weight: 400; }

  .cs-section {
    padding: 14px 18px 6px;
    font-size: 10px; font-weight: 700; letter-spacing: 1.5px;
    color: rgba(255,255,255,0.35); text-transform: uppercase;
    flex-shrink: 0;
  }

  .stats-mini {
    padding: 0 10px;
    display: grid; grid-template-columns: 1fr 1fr; gap: 6px;
    flex-shrink: 0;
  }
  .sm-tile {
    background: rgba(255,255,255,0.07);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 10px; padding: 10px 12px; cursor: default;
    transition: background 0.2s;
  }
  .sm-tile:hover { background: rgba(255,255,255,0.1); }
  .sm-label { font-size: 10px; color: rgba(255,255,255,0.5); margin-bottom: 4px; }
  .sm-val   { font-family: 'Syne', sans-serif; font-size: 20px; font-weight: 700; color: #fff; line-height: 1; }
  .sm-badge {
    display: inline-block; margin-top: 4px; padding: 2px 7px;
    border-radius: 20px; font-size: 10px; font-weight: 600;
  }
  .bg-green  { background: rgba(0,200,150,0.2);  color: #00e6b0; }
  .bg-yellow { background: rgba(255,196,0,0.2);  color: #ffc400; }
  .bg-red    { background: rgba(255,80,80,0.2);   color: #ff6b6b; }

  .cat-list {
    padding: 0 8px;
    display: flex; flex-direction: column; gap: 2px;
    flex-shrink: 0;
  }
  .cat-link {
    display: flex; align-items: center; gap: 9px;
    padding: 9px 12px; border-radius: 10px;
    color: rgba(255,255,255,0.6); font-size: 13px;
    text-decoration: none; cursor: pointer;
    transition: all 0.18s; user-select: none;
  }
  .cat-link:hover { background: rgba(255,255,255,0.09); color: #fff; }
  .cat-link .cnt {
    margin-left: auto; font-size: 10px;
    background: rgba(255,255,255,0.1);
    padding: 2px 8px; border-radius: 10px;
    color: rgba(255,255,255,0.45);
  }

  .pulse-dot {
    width: 8px; height: 8px; border-radius: 50%;
    background: var(--accent);
    animation: pulse 2s infinite;
    flex-shrink: 0;
  }
  @keyframes pulse {
    0%,100% { box-shadow: 0 0 0 0 rgba(0,200,150,.6); }
    50%      { box-shadow: 0 0 0 7px rgba(0,200,150,0); }
  }

  .ai-live {
    margin: auto 10px 14px;
    background: rgba(0,200,150,0.12);
    border: 1px solid rgba(0,200,150,0.2);
    border-radius: 10px; padding: 10px 12px;
    display: flex; align-items: center; gap: 9px;
    flex-shrink: 0;
  }

  /* ── MAIN PANEL ── */
  .c-main { display: flex; flex-direction: column; background: var(--surface); overflow: hidden; }

  .c-header {
    padding: 14px 20px;
    border-bottom: 1px solid var(--border);
    display: flex; align-items: center; justify-content: space-between;
    flex-shrink: 0;
    background: var(--surface);
  }
  .c-header-left { display: flex; align-items: center; gap: 11px; }
  .aria-av {
    width: 44px; height: 44px; border-radius: 13px;
    background: linear-gradient(135deg, var(--brand), var(--accent));
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; position: relative; flex-shrink: 0;
  }
  .aria-dot {
    position: absolute; bottom: -2px; right: -2px;
    width: 12px; height: 12px; border-radius: 50%;
    background: var(--accent); border: 2px solid var(--surface);
  }
  .aria-name { font-family: 'Syne', sans-serif; font-size: 15px; font-weight: 700; color: var(--text1); }
  .aria-sub  { font-size: 11px; color: var(--text3); margin-top: 1px; }

  /* ── MESSAGES ── */
  .c-messages {
    flex: 1; overflow-y: auto; padding: 20px;
    background: var(--surface2);
    display: flex; flex-direction: column; gap: 14px;
  }
  .c-messages::-webkit-scrollbar { width: 4px; }
  .c-messages::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }

  /* Welcome box */
  .welcome-box {
    background: var(--surface); border: 1px solid var(--border);
    border-radius: 18px; padding: 28px 24px; text-align: center;
    animation: fadeUp 0.4s ease both;
  }
  .welcome-box h3 {
    font-family: 'Syne', sans-serif; font-size: 19px; font-weight: 800;
    color: var(--text1); margin: 10px 0 8px;
  }
  .welcome-box p {
    font-size: 13.5px; color: var(--text2); line-height: 1.65;
    max-width: 400px; margin: 0 auto 18px;
  }
  .chips { display: flex; flex-wrap: wrap; gap: 8px; justify-content: center; }
  .chip {
    background: var(--surface2); border: 1.5px solid var(--border);
    border-radius: 20px; padding: 8px 15px;
    font-size: 12.5px; color: var(--text2);
    cursor: pointer; transition: all 0.18s; user-select: none;
  }
  .chip:hover {
    background: rgba(15,76,129,0.07);
    color: var(--brand); border-color: rgba(15,76,129,0.25);
    transform: translateY(-1px);
  }

  /* Message rows */
  .msg-row { display: flex; gap: 9px; align-items: flex-start; }
  .msg-row.user { flex-direction: row-reverse; }

  .msg-av {
    width: 32px; height: 32px; border-radius: 9px;
    flex-shrink: 0; display: flex;
    align-items: center; justify-content: center;
    font-size: 17px;
    background: linear-gradient(135deg, var(--brand), var(--accent));
  }
  .msg-av.user {
    background: linear-gradient(135deg, #e8f0fe, #c5d8ff);
    font-size: 12px; font-weight: 700; color: var(--brand);
  }

  .msg-bub {
    max-width: 72%;
    padding: 11px 15px;
    border-radius: 16px;
    font-size: 14px; line-height: 1.65;
    word-break: break-word;
  }
  .msg-bub.ai {
    background: var(--surface);
    border: 1px solid var(--border);
    color: var(--text1);
    border-top-left-radius: 4px;
  }
  .msg-bub.user {
    background: linear-gradient(135deg, var(--brand), var(--brand-light));
    color: #fff;
    border-top-right-radius: 4px;
  }
  .msg-time { font-size: 10px; color: var(--text3); margin-top: 4px; padding: 0 3px; }
  .msg-row.user .msg-time { text-align: right; }

  /* Product cards inside messages */
  .prod-card {
    margin-top: 10px; background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: 11px; padding: 11px;
    display: flex; align-items: center; gap: 11px;
  }
  .prod-icon {
    width: 44px; height: 44px; border-radius: 9px;
    background: linear-gradient(135deg, #e8f0fe, #c5d8ff);
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; flex-shrink: 0;
  }
  .prod-name  { font-size: 13px; font-weight: 600; color: var(--text1); }
  .prod-meta  { font-size: 11px; color: var(--text3); margin-top: 1px; }
  .prod-price {
    font-size: 15px; font-weight: 700; color: var(--brand);
    font-family: 'Syne', sans-serif; margin-left: auto; flex-shrink: 0;
  }
  .spill {
    display: inline-flex; align-items: center; gap: 3px;
    padding: 2px 8px; border-radius: 20px;
    font-size: 10px; font-weight: 600; margin-top: 3px;
  }
  .s-in  { background: rgba(0,200,150,0.1);  color: #00876a; }
  .s-low { background: rgba(245,158,11,0.15); color: #8a5c00; }
  .s-out { background: rgba(220,38,38,0.1);   color: #b91c1c; }

  /* Typing indicator */
  #typingRow { display: flex; gap: 9px; align-items: flex-end; }
  .t-bub {
    background: var(--surface); border: 1px solid var(--border);
    border-radius: 16px; border-bottom-left-radius: 4px;
    padding: 13px 17px;
    display: flex; gap: 5px; align-items: center;
  }
  .t-dot {
    width: 6px; height: 6px; border-radius: 50%;
    background: var(--text3);
    animation: td 1.4s infinite ease-in-out;
  }
  .t-dot:nth-child(2) { animation-delay: 0.2s; }
  .t-dot:nth-child(3) { animation-delay: 0.4s; }
  @keyframes td { 0%,60%,100% { transform: translateY(0); } 30% { transform: translateY(-8px); } }

  /* Input area */
  .c-input-area {
    padding: 14px 20px;
    border-top: 1px solid var(--border);
    background: var(--surface);
    flex-shrink: 0;
  }
  .c-input-box {
    display: flex; align-items: flex-end; gap: 9px;
    background: var(--surface2);
    border: 1.5px solid var(--border);
    border-radius: 14px; padding: 9px 12px;
    transition: border-color 0.2s, background 0.2s;
  }
  .c-input-box:focus-within {
    border-color: var(--brand);
    background: var(--surface);
    box-shadow: 0 0 0 3px rgba(15,76,129,0.07);
  }
  #msgInput {
    flex: 1; border: none; background: none;
    resize: none; outline: none;
    font-family: 'DM Sans', sans-serif; font-size: 14px; color: var(--text1);
    min-height: 24px; max-height: 100px; line-height: 1.5; padding: 2px 0;
  }
  #msgInput::placeholder { color: var(--text3); }
  .send-btn {
    width: 38px; height: 38px; border: none; border-radius: 11px;
    flex-shrink: 0;
    background: linear-gradient(135deg, var(--brand), var(--brand-light));
    color: #fff; font-size: 15px;
    cursor: pointer; transition: all 0.2s;
    box-shadow: 0 4px 12px rgba(15,76,129,.3);
    display: flex; align-items: center; justify-content: center;
  }
  .send-btn:hover   { transform: scale(1.05); box-shadow: 0 6px 18px rgba(15,76,129,.4); }
  .send-btn:active  { transform: scale(0.96); }
  .send-btn:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }
  .c-hint {
    font-size: 11px; color: var(--text3); text-align: center;
    margin-top: 7px; display: flex; align-items: center;
    justify-content: center; gap: 5px;
  }

  /* Animations */
  .fade-up { animation: fadeUp 0.32s ease both; }
  @keyframes fadeUp { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; } }
</style>
@endpush

@section('content')
<div class="chat-wrap">

  {{-- SIDEBAR --}}
  <aside class="c-sidebar" aria-label="Inventory overview">
    <div class="cs-brand">
      <div class="cs-brand-icon">📦</div>
      <div class="cs-brand-name">Stock<span>Sense</span></div>
    </div>

    <div class="cs-section">Inventory Overview</div>
    <div class="stats-mini">
      <div class="sm-tile" style="grid-column:span 2;">
        <div class="sm-label">Total Products</div>
        <div class="sm-val">{{ number_format($stats['total_products']) }}</div>
        <div class="sm-badge bg-green">All items</div>
      </div>
      <div class="sm-tile">
        <div class="sm-label">In Stock</div>
        <div class="sm-val">{{ number_format($stats['in_stock']) }}</div>
        <div class="sm-badge bg-green">Good</div>
      </div>
      <div class="sm-tile">
        <div class="sm-label">Low Stock</div>
        <div class="sm-val">{{ number_format($stats['low_stock']) }}</div>
        <div class="sm-badge bg-yellow">Alert</div>
      </div>
      <div class="sm-tile" style="grid-column:span 2;">
        <div class="sm-label">Out of Stock</div>
        <div class="sm-val">{{ number_format($stats['out_of_stock']) }}</div>
        <div class="sm-badge bg-red">Urgent</div>
      </div>
    </div>

    @if ($categories->isNotEmpty())
    <div class="cs-section" style="margin-top:10px;">Browse by Category</div>
    <nav class="cat-list" aria-label="Product categories">
      @foreach ($categories as $cat)
      <div class="cat-link" onclick="quickAsk('Show me {{ e($cat->name) }} products')" role="button" tabindex="0"
           onkeypress="if(event.key==='Enter')quickAsk('Show me {{ e($cat->name) }} products')">
        <span>{{ $cat->icon }}</span>
        <span>{{ $cat->name }}</span>
        <span class="cnt">{{ $cat->products_count }}</span>
      </div>
      @endforeach
    </nav>
    @endif

    <div class="ai-live" style="margin-top: auto;">
      <div class="pulse-dot"></div>
      <div>
        <div style="font-size:12px;color:rgba(255,255,255,0.85);font-weight:600;">Aria is online</div>
        <div style="font-size:10px;color:rgba(255,255,255,0.4);">Always polite · Always helpful</div>
      </div>
    </div>
  </aside>

  {{-- CHAT PANEL --}}
  <div class="c-main" role="main">
    <div class="c-header">
      <div class="c-header-left">
        <div class="aria-av" aria-hidden="true">🤖<div class="aria-dot"></div></div>
        <div>
          <div class="aria-name">Aria — Inventory AI</div>
          <div class="aria-sub">Groq AI · Infinitely patient · Always helpful</div>
        </div>
      </div>
      <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-primary" style="border-radius:9px;font-size:12px;border-color:var(--border);color:var(--brand);">
        <i class="bi bi-box-seam me-1"></i> View Inventory
      </a>
    </div>

    <div class="c-messages" id="chatMessages" aria-live="polite" aria-label="Conversation">
      <div class="welcome-box" id="welcomeBox">
        <div style="font-size:38px;">👋</div>
        <h3>Hi! I'm Aria, your Inventory Assistant</h3>
        <p>Ask me anything about products, stock levels, or restocking. I'm always calm, always helpful — no matter what the situation is. Try me! 😊</p>
        <div class="chips">
          <div class="chip" onclick="quickAsk('What products are low on stock right now?')">⚠️ Low stock alerts</div>
          <div class="chip" onclick="quickAsk('Which products are completely out of stock?')">🚫 Out of stock items</div>
          <div class="chip" onclick="quickAsk('Give me a full inventory health summary')">📊 Inventory health</div>
          <div class="chip" onclick="quickAsk('How do I place a restock order for low stock items?')">🔄 Restock guidance</div>
          <div class="chip" onclick="quickAsk('What are the most urgent items I should reorder first?')">🚨 Urgent reorders</div>
          <div class="chip" onclick="quickAsk('THIS IS USELESS! WHERE IS MY STUFF??? I NEED IT NOW!!!')" title="See how Aria handles rude messages calmly">😤 Test angry customer</div>
        </div>
      </div>
    </div>

    <div class="c-input-area">
      <div class="c-input-box">
        <textarea id="msgInput"
          placeholder="Ask about any product, stock level, or order..."
          rows="1"
          aria-label="Message Aria"
          onkeydown="handleKey(event)"
          oninput="autoGrow(this)"></textarea>
        <button class="send-btn" id="sendBtn" onclick="sendMsg()" title="Send message" aria-label="Send">
          <i class="bi bi-send-fill"></i>
        </button>
      </div>
      <div class="c-hint">
        <i class="bi bi-shield-check" style="color:var(--accent);"></i>
        Powered by Groq AI · Aria is infinitely patient
      </div>
    </div>
  </div>

</div>
@endsection

@push('scripts')
<script>
const CSRF     = document.querySelector('meta[name="csrf-token"]').content;
const CHAT_URL = @json(route('ai.chat'));
let   history  = [];
let   busy     = false;
const box      = document.getElementById('chatMessages');
const inp      = document.getElementById('msgInput');
const sendBtn  = document.getElementById('sendBtn');

function ts() {
  return new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
}

function escapeHtml(str) {
  return str
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

function appendMsg(role, text, products = []) {
  document.getElementById('welcomeBox')?.remove();
  const isUser = role === 'user';

  let cards = '';
  if (products.length) {
    cards = products.map(p => {
      const sc = p.stock_status === 'In Stock'
        ? 's-in'
        : (p.stock_status === 'Low Stock' ? 's-low' : 's-out');
      return `<div class="prod-card">
        <div class="prod-icon">📦</div>
        <div style="flex:1;min-width:0;">
          <div class="prod-name">${escapeHtml(p.name)}</div>
          <div class="prod-meta">${escapeHtml(p.sku)} · ${escapeHtml(p.category ?? '')}</div>
          <span class="spill ${sc}">${escapeHtml(p.stock_status)} · ${p.stock} units</span>
        </div>
        <div class="prod-price">$${escapeHtml(String(p.price))}</div>
      </div>`;
    }).join('');
  }

  const safeText = escapeHtml(text).replace(/\n/g, '<br>');

  box.insertAdjacentHTML('beforeend', `
    <div class="msg-row ${isUser ? 'user' : ''} fade-up" role="article" aria-label="${isUser ? 'You' : 'Aria'}">
      <div class="msg-av ${isUser ? 'user' : ''}" aria-hidden="true">${isUser ? 'You' : '🤖'}</div>
      <div style="max-width:73%;">
        <div class="msg-bub ${isUser ? 'user' : 'ai'}">${safeText}${cards}</div>
        <div class="msg-time">${ts()}</div>
      </div>
    </div>`);

  box.scrollTop = box.scrollHeight;
}

function showTyping() {
  box.insertAdjacentHTML('beforeend', `
    <div id="typingRow" class="fade-up" role="status" aria-label="Aria is typing">
      <div class="msg-av" aria-hidden="true">🤖</div>
      <div class="t-bub">
        <div class="t-dot"></div>
        <div class="t-dot"></div>
        <div class="t-dot"></div>
      </div>
    </div>`);
  box.scrollTop = box.scrollHeight;
}

async function sendMsg() {
  const text = inp.value.trim();
  if (!text || busy) return;

  busy = true;
  sendBtn.disabled = true;

  appendMsg('user', text);
  history.push({ role: 'user', content: text });

  inp.value = '';
  inp.style.height = 'auto';

  showTyping();

  try {
    const res = await fetch(CHAT_URL, {
      method:  'POST',
      headers: {
        'Content-Type':  'application/json',
        'X-CSRF-TOKEN':  CSRF,
        'Accept':        'application/json',
      },
      body: JSON.stringify({
        message: text,
        history: history.slice(-10),
      }),
    });

    document.getElementById('typingRow')?.remove();

    if (!res.ok) {
      throw new Error('HTTP ' + res.status);
    }

    const data  = await res.json();
    const reply = data.reply ?? "Sorry — something went wrong. Please try again!";

    history.push({ role: 'assistant', content: reply });
    appendMsg('ai', reply, data.products ?? []);

  } catch (err) {
    document.getElementById('typingRow')?.remove();
    appendMsg('ai', "I'm sorry — I ran into a brief technical issue. Please try again in a moment! 😊");
    console.error('Chat error:', err);
  }

  busy = false;
  sendBtn.disabled = false;
  inp.focus();
}

function quickAsk(text) {
  inp.value = text;
  sendMsg();
}

function handleKey(e) {
  if (e.key === 'Enter' && !e.shiftKey) {
    e.preventDefault();
    sendMsg();
  }
}

function autoGrow(el) {
  el.style.height = 'auto';
  el.style.height = Math.min(el.scrollHeight, 100) + 'px';
}
</script>
@endpush
