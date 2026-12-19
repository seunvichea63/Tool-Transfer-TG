<!DOCTYPE html>
<html lang="km">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tools Transfer Member</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Kantumruy+Pro:wght@400;500;600;700&family=Noto+Sans+Khmer:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{
  /* default = Blue Light */
  --bg:#f1f5f9; --card:#fff; --card2:#f8fafc; --border:#e2e8f0; --border2:#cbd5e1;
  --blue:#3b82f6; --blue-d:#2563eb; --blue-l:#eff6ff;
  --green:#22c55e; --green-d:#16a34a; --green-l:#f0fdf4;
  --red:#ef4444; --red-d:#dc2626; --red-l:#fef2f2;
  --amber:#f59e0b; --amber-l:#fffbeb;
  --text:#0f172a; --text2:#475569; --text3:#94a3b8;
  --r:12px;--r-s:8px;--r-xs:6px;
  --shadow:0 1px 3px rgba(0,0,0,.06),0 4px 16px rgba(0,0,0,.04);
  --shadow-lg:0 8px 32px rgba(0,0,0,.1);
}
/* ===== ACCENT THEMES (light) ===== */
[data-accent="purple"]{--blue:#8b5cf6;--blue-d:#7c3aed;--blue-l:#f5f3ff}
[data-accent="emerald"]{--blue:#10b981;--blue-d:#059669;--blue-l:#ecfdf5}
[data-accent="rose"]{--blue:#f43f5e;--blue-d:#e11d48;--blue-l:#fff1f3}
[data-accent="orange"]{--blue:#f97316;--blue-d:#ea580c;--blue-l:#fff7ed}
/* ===== DARK MODE ===== */
[data-mode="dark"]{
  --bg:#0b1120; --card:#151c2c; --card2:#1c2536; --border:#283449; --border2:#3a475f;
  --blue-l:#1e293b;
  --green-l:#0f2417; --red-l:#2a1416; --amber-l:#2a2010;
  --text:#f1f5f9; --text2:#cbd5e1; --text3:#94a3b8;
  --shadow:0 1px 3px rgba(0,0,0,.4),0 4px 16px rgba(0,0,0,.3);
  --shadow-lg:0 8px 32px rgba(0,0,0,.5);
}
[data-mode="dark"][data-accent="purple"]{--blue-l:#241a3a}
[data-mode="dark"][data-accent="emerald"]{--blue-l:#0d2a20}
[data-mode="dark"][data-accent="rose"]{--blue-l:#2e1620}
[data-mode="dark"][data-accent="orange"]{--blue-l:#2e1d0f}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Plus Jakarta Sans','Kantumruy Pro','Noto Sans Khmer',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;font-size:14px;line-height:1.65;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;text-rendering:optimizeLegibility}
/* Khmer text: needs slightly looser line spacing to render diacritics cleanly */
.km{font-family:'Kantumruy Pro','Noto Sans Khmer',sans-serif;line-height:1.8}
::-webkit-scrollbar{width:5px;height:5px}::-webkit-scrollbar-track{background:transparent}::-webkit-scrollbar-thumb{background:var(--border2);border-radius:99px}

/* TOPBAR */
.topbar{background:var(--card);border-bottom:1px solid var(--border);height:56px;display:grid;grid-template-columns:1fr auto 1fr;align-items:center;padding:0 20px;gap:12px;position:sticky;top:0;z-index:100;box-shadow:0 1px 0 var(--border)}
.topbar-logo{font-weight:800;font-size:16px;color:var(--blue-d);display:flex;align-items:center;gap:8px;letter-spacing:-.3px;justify-content:center;grid-column:2}
.topbar-logo-badge{background:var(--blue-d);color:#fff;font-size:10px;font-weight:700;padding:2px 7px;border-radius:99px;letter-spacing:.3px}
.topbar-right{grid-column:3;justify-self:end;display:flex;align-items:center;gap:8px}
.api-pill{display:flex;align-items:center;gap:6px;padding:5px 12px;background:var(--card2);border:1px solid var(--border);border-radius:99px;font-size:12px;color:var(--text3)}
.theme-swatches{display:flex;gap:5px;align-items:center}
.swatch{width:18px;height:18px;border-radius:50%;border:2px solid var(--card);box-shadow:0 0 0 1px var(--border);cursor:pointer;padding:0;transition:.15s}
.swatch:hover{transform:scale(1.18)}
.swatch.sel{box-shadow:0 0 0 2px var(--blue-d);transform:scale(1.1)}
.mode-toggle{width:34px;height:34px;border-radius:50%;border:1px solid var(--border);background:var(--card2);cursor:pointer;font-size:15px;display:flex;align-items:center;justify-content:center;transition:.15s}
.mode-toggle:hover{background:var(--bg);transform:scale(1.06)}
/* License overlay */
.lic-overlay{position:fixed;inset:0;background:rgba(8,13,24,.78);backdrop-filter:blur(6px);z-index:9999;display:flex;align-items:center;justify-content:center;padding:20px}
.lic-card{background:var(--card);border:1px solid var(--border);border-radius:18px;max-width:460px;width:100%;padding:34px 30px;box-shadow:var(--shadow-lg);text-align:center}
.lic-card h2{font-size:20px;margin-bottom:6px;color:var(--text)}
.lic-card p{color:var(--text2);font-size:13px;margin-bottom:18px}
.lic-hwid{background:var(--card2);border:1px dashed var(--border2);border-radius:10px;padding:12px;font-family:'JetBrains Mono',monospace;font-size:14px;color:var(--blue-d);margin:14px 0;cursor:pointer;word-break:break-all}
.lic-input{width:100%;padding:13px 14px;border:1.5px solid var(--border2);border-radius:10px;font-family:'JetBrains Mono',monospace;font-size:13px;background:var(--card2);color:var(--text);margin-bottom:12px;text-align:center;letter-spacing:.5px}
.lic-input:focus{outline:none;border-color:var(--blue-d)}
.lic-badge{display:inline-flex;align-items:center;gap:6px;padding:4px 12px;border-radius:99px;font-size:12px;font-weight:600;margin-left:8px}
.lic-badge.ok{background:var(--green-l);color:var(--green-d)}
.lic-badge.warn{background:var(--amber-l);color:var(--amber)}
.api-dot{width:6px;height:6px;border-radius:50%;background:var(--text3);transition:.3s}
.api-dot.on{background:var(--green);box-shadow:0 0 0 3px rgba(34,197,94,.2)}

/* LAYOUT */
.layout{display:grid;grid-template-columns:260px 1fr;min-height:calc(100vh - 56px)}
@media(max-width:720px){.layout{grid-template-columns:1fr}}

/* SIDEBAR */
.sidebar{background:var(--card);border-right:1px solid var(--border);padding:16px;display:flex;flex-direction:column;gap:8px;position:sticky;top:56px;height:calc(100vh - 56px);overflow-y:auto}
.nav-label{font-size:10px;font-weight:700;color:var(--text3);text-transform:uppercase;letter-spacing:.8px;padding:8px 8px 4px}
.nav-btn{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:var(--r-s);font-size:13px;font-weight:600;color:var(--text2);cursor:pointer;transition:.15s;border:none;background:transparent;width:100%;text-align:left;font-family:'Plus Jakarta Sans','Kantumruy Pro','Noto Sans Khmer',sans-serif;position:relative}
.nav-btn:hover{background:var(--bg);color:var(--text)}
.nav-btn.active{background:var(--blue-l);color:var(--blue-d)}
.nav-btn .nav-icon{width:30px;height:30px;border-radius:var(--r-xs);display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;background:var(--bg)}
.nav-btn.active .nav-icon{background:var(--blue-d);color:#fff}
.nav-badge{margin-left:auto;background:var(--blue-d);color:#fff;font-size:10px;font-weight:700;padding:2px 7px;border-radius:99px;min-width:20px;text-align:center}
.sidebar-divider{height:1px;background:var(--border);margin:4px 0}

/* MAIN */
.main{padding:20px;display:flex;flex-direction:column;gap:16px;overflow-y:auto}
.page{display:none;flex-direction:column;gap:16px}
.page.active{display:flex;animation:fadeIn .2s ease}
@keyframes fadeIn{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:none}}

/* CARDS */
.card{background:var(--card);border:1px solid var(--border);border-radius:var(--r);padding:20px;box-shadow:var(--shadow)}
.card-hdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;padding-bottom:14px;border-bottom:1px solid var(--border)}
.card-title{display:flex;align-items:center;gap:10px;font-weight:700;font-size:14px}
.card-icon{width:32px;height:32px;border-radius:var(--r-xs);background:var(--blue-l);color:var(--blue-d);display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0}
.card-sub{font-size:12px;color:var(--text3);font-weight:400;margin-top:1px}

/* BUTTONS */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:9px 18px;border-radius:var(--r-s);font-family:'Plus Jakarta Sans','Kantumruy Pro','Noto Sans Khmer',sans-serif;font-size:13px;font-weight:700;cursor:pointer;border:none;transition:.15s;white-space:nowrap;text-decoration:none}
.btn:hover{filter:brightness(.95);transform:translateY(-1px)}
.btn:active{transform:translateY(0)}
.btn:disabled{opacity:.5;cursor:not-allowed;transform:none!important;filter:none!important}
.btn-primary{background:var(--blue-d);color:#fff;box-shadow:0 2px 8px rgba(37,99,235,.25)}
.btn-primary:hover{background:var(--blue);box-shadow:0 4px 16px rgba(37,99,235,.35)}
.btn-green{background:var(--green-d);color:#fff;box-shadow:0 2px 8px rgba(22,163,74,.25)}
.btn-green:hover{background:var(--green)}
.btn-red{background:var(--red-d);color:#fff}
.btn-red:hover{background:var(--red)}
.btn-ghost{background:transparent;color:var(--text2);border:1.5px solid var(--border2)}
.btn-ghost:hover{border-color:var(--blue);color:var(--blue-d);background:var(--blue-l)}
.btn-sm{padding:6px 12px;font-size:12px;border-radius:var(--r-xs)}
.btn-xs{padding:4px 10px;font-size:11px;border-radius:var(--r-xs)}
.btn-full{width:100%}
.spin{display:inline-block;width:13px;height:13px;border:2px solid rgba(255,255,255,.35);border-top-color:#fff;border-radius:50%;animation:sp .7s linear infinite}
@keyframes sp{to{transform:rotate(360deg)}}

/* FORM */
.fg{display:flex;flex-direction:column;gap:5px;margin-bottom:12px}
.fg:last-child{margin-bottom:0}
label{font-size:12px;font-weight:700;color:var(--text2)}
.req{color:var(--red);font-size:10px;margin-left:2px}
input[type=text],input[type=number],input[type=password],input[type=tel],select,textarea{
  width:100%;padding:9px 12px;border:1.5px solid var(--border);border-radius:var(--r-s);
  font-family:'Plus Jakarta Sans','Kantumruy Pro','Noto Sans Khmer',sans-serif;font-size:13px;color:var(--text);
  background:var(--card2);outline:none;transition:.15s}
input:focus,select:focus,textarea:focus{border-color:var(--blue);background:#fff;box-shadow:0 0 0 3px rgba(59,130,246,.1)}
.mono{font-family:'JetBrains Mono','Kantumruy Pro',monospace;font-size:12px}
.hint{font-size:11px;color:var(--text3);margin-top:2px}
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.span2{grid-column:span 2}
@media(max-width:480px){.grid2{grid-template-columns:1fr}.span2{grid-column:span 1}}

/* ALERTS */
.alert{padding:10px 14px;border-radius:var(--r-s);font-size:13px;display:flex;align-items:flex-start;gap:8px;margin-bottom:12px;line-height:1.5}
.alert-info{background:var(--blue-l);color:#1e40af;border:1px solid #bfdbfe}
.alert-green{background:var(--green-l);color:#15803d;border:1px solid #bbf7d0}
.alert-amber{background:var(--amber-l);color:#b45309;border:1px solid #fde68a}
.alert-red{background:var(--red-l);color:#b91c1c;border:1px solid #fecaca}

/* BADGES */
.badge{display:inline-flex;align-items:center;padding:2px 8px;border-radius:99px;font-size:11px;font-weight:700;gap:4px}
.badge-blue{background:var(--blue-l);color:var(--blue-d)}
.badge-green{background:var(--green-l);color:var(--green-d)}
.badge-red{background:var(--red-l);color:var(--red-d)}
.badge-amber{background:var(--amber-l);color:#b45309}
.badge-gray{background:var(--bg);color:var(--text3);border:1px solid var(--border)}

/* ACCOUNT CARDS */

.acc-grid{
  display:flex;flex-direction:column;gap:6px;
  max-height:480px;
  overflow-y:auto;
  scroll-behavior:smooth;
  padding-right:6px;
}
.acc-grid::-webkit-scrollbar{width:8px}
.acc-grid::-webkit-scrollbar-track{background:var(--card2);border-radius:99px;margin:4px 0}
.acc-grid::-webkit-scrollbar-thumb{background:var(--border2);border-radius:99px;transition:background .2s}
.acc-grid::-webkit-scrollbar-thumb:hover{background:var(--text3)}
.acc-grid{scrollbar-width:thin;scrollbar-color:var(--border2) var(--card2)}
.acc-card{display:flex;align-items:center;gap:10px;padding:10px 12px;background:var(--card2);border:1.5px solid var(--border);border-radius:var(--r-s);cursor:pointer;transition:.15s;user-select:none;position:relative}
.acc-card:hover{border-color:var(--border2);background:#fff}
.acc-card.selected{border-color:var(--blue);background:var(--blue-l)}
.acc-card.flooded{border-color:var(--amber);background:var(--amber-l);opacity:.8}
.acc-card.expired{opacity:.6}
.acc-avatar{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--blue-d),#60a5fa);color:#fff;font-size:12px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-family:'JetBrains Mono','Kantumruy Pro',monospace}
.acc-info{flex:1;min-width:0}
.acc-phone{font-size:13px;font-weight:700;font-family:'JetBrains Mono','Kantumruy Pro',monospace;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.acc-meta{font-size:11px;color:var(--text3);display:flex;align-items:center;gap:6px;margin-top:2px}
.acc-dot{width:5px;height:5px;border-radius:50%;background:var(--text3)}
.acc-dot.on{background:var(--green);box-shadow:0 0 0 2px rgba(34,197,94,.2)}
.acc-dot.flood{background:var(--amber)}
.acc-actions{display:flex;gap:4px;flex-shrink:0;opacity:0;transition:.15s}
.acc-card:hover .acc-actions{opacity:1}
.acc-order{position:absolute;top:-6px;left:-6px;width:18px;height:18px;background:var(--blue-d);color:#fff;border-radius:50%;font-size:10px;font-weight:700;display:flex;align-items:center;justify-content:center;box-shadow:0 1px 4px rgba(0,0,0,.2)}

/* API PROFILES */
#api-profiles-list{
  max-height:390px;
  overflow-y:auto;
  scroll-behavior:smooth;
  padding-right:6px;
}
#api-profiles-list::-webkit-scrollbar{width:8px}
#api-profiles-list::-webkit-scrollbar-track{background:var(--card2);border-radius:99px;margin:4px 0}
#api-profiles-list::-webkit-scrollbar-thumb{background:var(--border2);border-radius:99px;transition:background .2s}
#api-profiles-list::-webkit-scrollbar-thumb:hover{background:var(--text3)}
#api-profiles-list{scrollbar-width:thin;scrollbar-color:var(--border2) var(--card2)}
.api-profile-item{display:flex;align-items:center;gap:10px;padding:10px 12px;background:var(--card2);border:1.5px solid var(--border);border-radius:var(--r-s);cursor:pointer;transition:.15s;margin-bottom:6px}
.api-profile-item:hover{border-color:var(--blue);background:var(--blue-l)}
.api-profile-icon{width:32px;height:32px;border-radius:var(--r-xs);background:var(--blue-l);color:var(--blue-d);display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0}
.api-profile-info{flex:1;min-width:0}
.api-profile-name{font-size:13px;font-weight:700}
.api-profile-detail{font-size:11px;color:var(--text3);font-family:'JetBrains Mono','Kantumruy Pro',monospace;margin-top:1px}

/* MEMBER TABLE */
.tbl-wrap{border:1px solid var(--border);border-radius:var(--r-s);overflow:hidden}
.tbl-scroll{max-height:340px;overflow-y:auto}
table{width:100%;border-collapse:collapse}
thead th{background:var(--card2);padding:9px 12px;font-size:11px;font-weight:700;text-align:left;color:var(--text2);text-transform:uppercase;letter-spacing:.5px;position:sticky;top:0;border-bottom:1px solid var(--border)}
tbody tr{border-bottom:1px solid var(--border);transition:.1s}
tbody tr:last-child{border-bottom:none}
tbody tr:hover{background:var(--card2)}
tbody tr.selected-row{background:#eff6ff}
td{padding:8px 12px;font-size:13px}
.m-av{width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--blue-d),#60a5fa);color:#fff;font-size:12px;font-weight:700;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:.15s;overflow:hidden;flex-shrink:0}
.m-av:hover{transform:scale(1.12);box-shadow:0 0 0 3px rgba(59,130,246,.25)}
.m-av img{width:100%;height:100%;object-fit:cover}

/* SEARCH BAR */
.search-bar{position:relative;margin-bottom:10px}
.search-bar input{padding-left:34px;background:#fff}
.search-bar::before{content:"🔍";position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:13px;pointer-events:none}

/* RANGE SLIDERS */
.ranges-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:14px}
.range-card{background:var(--card2);border:1px solid var(--border);border-radius:var(--r-s);padding:12px}
.range-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:6px}
.range-lbl{font-size:11px;font-weight:700;color:var(--text2)}
.range-val{font-family:'JetBrains Mono','Kantumruy Pro',monospace;font-size:17px;font-weight:700;color:var(--blue-d)}
input[type=range]{width:100%;accent-color:var(--blue-d);height:3px;background:var(--border);border:none;border-radius:4px;cursor:pointer;padding:0;margin:0}
.range-desc{font-size:10px;color:var(--text3);margin-top:5px}

/* PROGRESS */
.prog-card{background:var(--card2);border:1px solid var(--border);border-radius:var(--r-s);padding:16px;margin-bottom:14px}
.prog-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px}
.prog-status{font-size:13px;font-weight:700}
.prog-pct{font-size:26px;font-weight:800;color:var(--blue-d);font-family:'JetBrains Mono','Kantumruy Pro',monospace}
.prog-bar-bg{height:8px;background:var(--border);border-radius:99px;overflow:hidden;margin-bottom:14px}
.prog-bar{height:100%;background:linear-gradient(90deg,var(--blue-d) 0%,#60a5fa 100%);border-radius:99px;transition:width .6s cubic-bezier(.4,0,.2,1);width:0}
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:8px}
.stat-box{text-align:center;background:var(--card);border:1px solid var(--border);border-radius:var(--r-s);padding:10px 6px}
.stat-val{font-size:22px;font-weight:800;font-family:'JetBrains Mono','Kantumruy Pro',monospace}
.stat-lbl{font-size:10px;color:var(--text3);text-transform:uppercase;letter-spacing:.5px;margin-top:2px}

/* ACCOUNT POOL ROW */
.pool-row{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:12px}
.pool-box{display:flex;align-items:center;gap:8px;padding:10px 12px;border-radius:var(--r-s);border:1px solid;font-size:12px}
.pool-box.active-pool{background:var(--green-l);border-color:#bbf7d0;color:var(--green-d)}
.pool-box.flood-pool{background:var(--amber-l);border-color:#fde68a;color:#b45309}
.pool-icon{font-size:16px}
.pool-info{flex:1}
.pool-count{font-size:18px;font-weight:800;font-family:'JetBrains Mono','Kantumruy Pro',monospace}
.pool-desc{font-size:10px;opacity:.7;margin-top:1px}

/* LOG BOX */
.log-box{background:#f8fafc;border:1px solid var(--border);border-radius:var(--r-s);height:180px;overflow-y:auto;padding:10px;font-family:'JetBrains Mono','Kantumruy Pro',monospace;font-size:11.5px}
.log-row{display:flex;gap:8px;padding:2px 0;line-height:1.5}
.log-t{color:var(--text3);flex-shrink:0;min-width:52px}
.log-m{flex:1;word-break:break-all}
.log-row.warning .log-m{color:var(--amber)}
.log-row.error .log-m{color:var(--red-d);font-weight:600}

/* FLOOD POOL DETAIL */
.flood-detail{background:var(--amber-l);border:1px solid #fde68a;border-radius:var(--r-s);padding:10px 12px;margin-bottom:12px;font-size:12px;animation:fadeIn .2s ease}
.flood-detail-title{font-weight:700;color:#b45309;margin-bottom:6px;display:flex;align-items:center;gap:6px}
.flood-acc-row{display:flex;align-items:center;gap:8px;padding:4px 0;color:#b45309;font-family:'JetBrains Mono','Kantumruy Pro',monospace;font-size:11px;border-bottom:1px solid #fde68a}
.flood-acc-row:last-child{border-bottom:none}

/* QUEUE DISPLAY */
.queue-display{display:flex;flex-direction:column;gap:6px;margin-bottom:14px}
.queue-row{display:flex;align-items:center;gap:10px;padding:8px 12px;border:1.5px solid var(--border);border-radius:var(--r-s);font-size:13px;background:var(--card2);transition:.15s;cursor:pointer}
.queue-row:hover{border-color:var(--blue);background:var(--blue-l)}
.queue-row.in-queue{border-color:var(--blue);background:var(--blue-l)}
.queue-num{width:22px;height:22px;border-radius:50%;background:var(--blue-d);color:#fff;font-size:10px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.queue-num.inactive{background:var(--border2);color:var(--text3)}
/* Custom Scrollbar for Queue Display */
#queueDisplay {
  max-height: 320px;
  overflow-y: auto;
  scroll-behavior: smooth;
  padding-right: 4px;
}

#queueDisplay::-webkit-scrollbar {
  width: 8px;
}

#queueDisplay::-webkit-scrollbar-track {
  background: var(--card2);
  border-radius: 99px;
  margin: 4px 0;
}

#queueDisplay::-webkit-scrollbar-thumb {
  background: var(--border2);
  border-radius: 99px;
  transition: background .2s;
}

#queueDisplay::-webkit-scrollbar-thumb:hover {
  background: var(--text3);
}

/* Firefox */
#queueDisplay {
  scrollbar-width: thin;
  scrollbar-color: var(--border2) var(--card2);
}

/* PROFILE MODAL */
.modal-bg{display:none;position:fixed;inset:0;background:rgba(15,23,42,.5);z-index:999;align-items:center;justify-content:center;backdrop-filter:blur(2px)}
.modal-bg.open{display:flex;animation:fadeBg .2s ease}
@keyframes fadeBg{from{opacity:0}to{opacity:1}}
.modal{background:var(--card);border-radius:16px;padding:24px;width:300px;box-shadow:var(--shadow-lg);text-align:center;position:relative;animation:modalIn .2s cubic-bezier(.34,1.56,.64,1)}
@keyframes modalIn{from{transform:scale(.85);opacity:0}to{transform:scale(1);opacity:1}}
.modal-x{position:absolute;top:10px;right:10px;width:26px;height:26px;border-radius:50%;border:none;background:var(--card2);cursor:pointer;font-size:14px;display:flex;align-items:center;justify-content:center;color:var(--text3);transition:.15s}
.modal-x:hover{background:var(--border);color:var(--text)}
.m-big-av{width:76px;height:76px;border-radius:50%;background:linear-gradient(135deg,var(--blue-d),#60a5fa);color:#fff;font-size:26px;font-weight:700;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;overflow:hidden;border:3px solid var(--border)}
.m-big-av img{width:100%;height:100%;object-fit:cover}
.m-modal-name{font-size:16px;font-weight:800;margin-bottom:3px}
.m-modal-uname{font-size:12px;color:var(--blue-d);font-family:'JetBrains Mono','Kantumruy Pro',monospace;margin-bottom:12px}
.m-info-table{background:var(--card2);border-radius:var(--r-s);padding:10px;text-align:left}
.m-info-row{display:flex;justify-content:space-between;padding:4px 0;border-bottom:1px solid var(--border);font-size:12px}
.m-info-row:last-child{border-bottom:none}
.m-info-lbl{color:var(--text3)}
.m-info-val{font-family:'JetBrains Mono','Kantumruy Pro',monospace;color:var(--text);font-size:11px}

/* TOAST */
.toast-wrap{position:fixed;bottom:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:8px;pointer-events:none}
.toast-item{padding:11px 16px;border-radius:var(--r-s);font-size:13px;font-weight:600;max-width:300px;box-shadow:var(--shadow-lg);pointer-events:all;animation:toastIn .25s cubic-bezier(.34,1.56,.64,1);display:flex;align-items:center;gap:8px}
@keyframes toastIn{from{transform:translateX(120%);opacity:0}to{transform:none;opacity:1}}
@keyframes toastOut{to{transform:translateX(120%);opacity:0}}
.toast-info{background:#1e40af;color:#fff}
.toast-success{background:var(--green-d);color:#fff}
.toast-error{background:var(--red-d);color:#fff}
.toast-warning{background:#b45309;color:#fff}

/* OTP BIG INPUT */
.otp-big{font-size:28px;letter-spacing:12px;text-align:center;font-family:'JetBrains Mono','Kantumruy Pro',monospace;font-weight:700;padding:14px}

/* STOP BUTTON */
.stop-btn-wrap{display:flex;justify-content:flex-end;margin-bottom:12px;gap:8px}
.stop-btn{background:var(--red-d);color:#fff;border:none;padding:10px 20px;border-radius:var(--r-s);font-family:'Plus Jakarta Sans','Kantumruy Pro','Noto Sans Khmer',sans-serif;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:8px;transition:.15s;box-shadow:0 2px 8px rgba(220,38,38,.3)}
.stop-btn:hover{background:var(--red);transform:translateY(-1px)}
.stop-btn:disabled{opacity:.5;cursor:not-allowed;transform:none}
.pause-btn{background:var(--amber);color:#fff;border:none;padding:10px 20px;border-radius:var(--r-s);font-family:'Plus Jakarta Sans','Kantumruy Pro','Noto Sans Khmer',sans-serif;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:8px;transition:.15s;box-shadow:0 2px 8px rgba(245,158,11,.3)}
.pause-btn:hover{background:#d97706;transform:translateY(-1px)}
.pause-btn:disabled{opacity:.5;cursor:not-allowed;transform:none}
.continue-btn{background:var(--green-d);color:#fff;border:none;padding:10px 20px;border-radius:var(--r-s);font-family:'Plus Jakarta Sans','Kantumruy Pro','Noto Sans Khmer',sans-serif;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:8px;transition:.15s;box-shadow:0 2px 8px rgba(22,163,74,.3)}
.continue-btn:hover{background:var(--green);transform:translateY(-1px)}
.continue-btn:disabled{opacity:.5;cursor:not-allowed;transform:none}
.btn-group{display:flex;gap:8px}

/* EMPTY STATE */
.empty-state{text-align:center;padding:32px 20px;color:var(--text3)}
.empty-icon{font-size:36px;margin-bottom:10px}
.empty-title{font-size:14px;font-weight:600;color:var(--text2);margin-bottom:4px}
.empty-desc{font-size:12px}

/* DIVIDER */
.divider{height:1px;background:var(--border);margin:16px 0}

/* SECTION HEADER */
.sec-hdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px}
.sec-title{font-size:12px;font-weight:700;color:var(--text2);text-transform:uppercase;letter-spacing:.5px}

/* =========================================
   SPLASH SCREEN (LOADING)
   ========================================= */
.splash-screen {
  position: fixed;
  inset: 0;
  background: radial-gradient(circle at center, #0a192f 0%, #020c1b 100%);
  z-index: 999999;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: opacity 0.5s ease, visibility 0.5s ease;
}
.splash-content {
  text-align: center;
  max-width: 650px;
  padding: 20px;
}
.splash-logo {
  width: 140px;
  height: auto;
  border-radius: 50%;
  box-shadow: 0 0 30px rgba(59, 130, 246, 0.3);
  margin-bottom: 25px;
  animation: pulseGlow 2s infinite alternate;
}
@keyframes pulseGlow {
  from { box-shadow: 0 0 15px rgba(59, 130, 246, 0.2); transform: scale(1); }
  to { box-shadow: 0 0 40px rgba(59, 130, 246, 0.5); transform: scale(1.03); }
}
.splash-title {
  color: #ffffff;
  font-size: 26px;
  font-weight: 800;
  margin-bottom: 15px;
  letter-spacing: 0.5px;
}
.splash-subtitle {
  color: #94a3b8;
  font-size: 13px;
  line-height: 1.7;
  margin-bottom: 40px;
  padding: 0 15px;
}
.splash-progress-container {
  width: 100%;
  max-width: 400px;
  height: 6px;
  background: rgba(255,255,255,0.1);
  border-radius: 99px;
  margin: 0 auto 15px auto;
  overflow: hidden;
}
.splash-progress-bar {
  height: 100%;
  width: 0%;
  background: linear-gradient(90deg, #3b82f6, #60a5fa);
  border-radius: 99px;
  box-shadow: 0 0 10px rgba(59,130,246,0.5);
  transition: width 0.1s linear;
}
.splash-loading-text {
  color: #64748b;
  font-size: 12px;
  margin-bottom: 25px;
  font-family: 'JetBrains Mono', monospace;
}
.splash-version {
  display: inline-block;
  padding: 5px 16px;
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 99px;
  color: #64748b;
  font-size: 11px;
  background: rgba(255,255,255,0.05);
}
</style>
</head>
<body>

<!-- SPLASH SCREEN OVERLAY -->
<div id="splashScreen" class="splash-screen">
  <div class="splash-content">
    <img src="assets/Logo Tool.png" alt="Logo" class="splash-logo">
    <div class="splash-title">Tool Transfer Member</div>
    
    <!-- អត្ថបទ Disclaimer របស់អ្នក -->
    <div class="splash-subtitle">
      Tools នេះត្រូវបានបង្កើតឡើងសម្រាប់ជួយសម្រួលដល់ការផ្ទេរសមាជិក Telegram Group ដោយស្វ័យប្រវត្តិ! ការប្រើប្រាស់ Tool នេះដើម្បីទាញយក និងបញ្ជូនសមាជិកក្នុងចំនួនច្រើនលើសលប់ អាចប្រឈមនឹងការត្រូវ Telegram កំណត់សិទ្ធិ ឬបិទគណនី (Spam Limit / Banned)។ អ្នកអភិវឌ្ឍន៍មិនទទួលខុសត្រូវរាល់ការខូចខាតគណនីរបស់អ្នកឡើយ។ <b>សូមកំណត់ Batch Size, Limit និង Delay ឱ្យបានសមស្របដើម្បីសុវត្ថិភាព!</b>
    </div>

    <!-- របាដំណើរការ (Progress Bar) -->
    <div class="splash-progress-container">
      <div id="splashProgressBar" class="splash-progress-bar"></div>
    </div>
    <div id="splashProgressText" class="splash-loading-text">Loading... 0%</div>
    
    <div class="splash-version">v3.0.0</div>
  </div>
</div>

<!-- LICENSE OVERLAY (shown until activated) -->
<div class="lic-overlay" id="licOverlay" style="display:none">
  <div class="lic-card">
    <div style="font-size:38px;margin-bottom:6px">🔐</div>
    <h2>Activate License</h2>
    <p>បញ្ចូល License key ដើម្បីប្រើ Tool។ ផ្ញើ HWID ខាងក្រោមទៅអ្នកលក់ ដើម្បីទទួល key។</p>
    <div style="font-size:11px;color:var(--text3);text-align:left;margin-bottom:4px">HWID របស់ម៉ាស៊ីនអ្នក (ចុចដើម្បី copy):</div>
    <div class="lic-hwid" id="licHwid" onclick="copyHwid()">...</div>
    <input type="text" class="lic-input" id="licKey" placeholder="បញ្ចូល License key នៅទីនេះ">
    <button class="btn btn-primary btn-full" onclick="activateLicense()" id="btnActivate">✔️ Activate</button>
    <div id="licMsg" style="margin-top:12px;font-size:13px;min-height:18px"></div>
  </div>
</div>

<!-- TOPBAR -->
<div class="topbar">
  <div></div>
  <div class="topbar-logo">
    <img src="assets/Logo Tool.png" alt="Logo" style="height:34px;width:auto;border-radius:6px">
    <span>TOOL-TRANSFER-Member</span> <!--<span class="topbar-logo-badge">PRO</span> -->
  </div>
  <div class="topbar-right">
    <div class="api-pill">
      <div class="api-dot" id="apiDot"></div>
      <span id="apiStatus">Checking...</span>
    </div>
    <!-- Accent theme swatches -->
    <div class="theme-swatches" id="themeSwatches">
      <button class="swatch" data-set="blue"    style="background:#2563eb" title="Blue"    onclick="setAccent('blue')"></button>
      <button class="swatch" data-set="purple"  style="background:#7c3aed" title="Purple"  onclick="setAccent('purple')"></button>
      <button class="swatch" data-set="emerald" style="background:#059669" title="Emerald" onclick="setAccent('emerald')"></button>
      <button class="swatch" data-set="rose"    style="background:#e11d48" title="Rose"    onclick="setAccent('rose')"></button>
      <button class="swatch" data-set="orange"  style="background:#ea580c" title="Orange"  onclick="setAccent('orange')"></button>
    </div>
    <!-- Light/Dark toggle -->
    <button class="mode-toggle" id="modeToggle" onclick="toggleMode()" title="Light/Dark">🌙</button>
  </div>
</div>

<!-- LAYOUT -->
<div class="layout">

  <!-- SIDEBAR -->
  <div class="sidebar">
    <div class="nav-label">Menu</div>
    <button class="nav-btn active" id="nav-accounts" onclick="showPage('accounts')">
      <div class="nav-icon">👥</div>
      <span>គណនី</span>
      <span class="nav-badge" id="acc-badge">0</span>
    </button>
    <button class="nav-btn" id="nav-fetch" onclick="showPage('fetch')">
      <div class="nav-icon">🔍</div>
      <span>ស្វែងរកសមាជិក</span>
    </button>
    <button class="nav-btn" id="nav-transfer" onclick="showPage('transfer')">
      <div class="nav-icon">⚡️</div>
      <span>ទាញសមាជិក</span>
    </button>
    <button class="nav-btn" id="nav-logs" onclick="showPage('logs')">
      <div class="nav-icon">📊</div>
      <span>ប្រវត្តិ</span>
    </button>
    <div class="sidebar-divider"></div>
    <div class="nav-label">Quick Info</div>
    <div style="padding:8px 10px;background:var(--bg);border-radius:var(--r-s);font-size:12px;color:var(--text3)">
      <div style="margin-bottom:4px">ចំនួនសមាជិក: <strong id="sidebar-sel" style="color:var(--text)">0</strong> members</div>
      <div style="margin-bottom:4px">ចំនួនគណនី: <strong id="sidebar-queue" style="color:var(--text)">0</strong> accounts</div>
      <div>Active job: <strong id="sidebar-job" style="color:var(--blue-d)">—</strong></div>
    </div>
  </div>

  <!-- MAIN -->
  <div class="main">

    <!-- ══ ACCOUNTS PAGE ══ -->
    <div class="page active" id="page-accounts">

      <!-- API PROFILES -->
      <div class="card">
        <div class="card-hdr">
          <div class="card-title"><div class="card-icon">🔑</div><div><div>API Profiles</div><div class="card-sub">Save APIs — ប្រើបានច្រើន numbers</div></div></div>
          <button class="btn btn-ghost btn-sm" onclick="toggleSaveApi()">➕ Save API ថ្មី</button>
        </div>

        <div id="api-profiles-list"></div>

        <!-- SAVE NEW API FORM -->
        <div id="save-api-form" style="display:none;background:var(--card2);border:1px solid var(--border);border-radius:var(--r-s);padding:14px;margin-top:8px">
          <div style="font-size:12px;font-weight:700;color:var(--text2);margin-bottom:10px">💾 Save API Profile ថ្មី</div>
          <div class="grid2">
            <div class="fg"><label>Profile Name</label><input type="text" id="newApiName" placeholder="ឧ. Main Account, Account A..."></div>
            <div class="fg"><label>API ID <span class="req">*</span></label><input type="text" id="newApiId" class="mono" placeholder="12345678"></div>
            <div class="fg span2"><label>API Hash <span class="req">*</span></label><input type="text" id="newApiHash" class="mono" placeholder="abcdef1234567890..."></div>
          </div>
          <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:4px">
            <button class="btn btn-ghost btn-sm" onclick="toggleSaveApi()">បោះបង់</button>
            <button class="btn btn-primary btn-sm" onclick="saveApiProfile()">💾 Save</button>
          </div>
        </div>
      </div>

      <!-- ADD ACCOUNT -->
      <div class="card">
        <div class="card-hdr">
          <div class="card-title"><div class="card-icon">➕</div><div><div>Add Account</div><div class="card-sub">Login ជាមួយ Phone Number</div></div></div>
        </div>

        <div id="add-acc-step1">
          <div class="alert alert-green" style="margin-bottom:14px">
            ⚡ <b>Auto API Mode</b> — គ្រាន់តែដាក់ Phone Number → API នឹង Auto-generate ដោយខ្លួនឯង (មិនចាំបាច់ចូល my.telegram.org)
          </div>

          <div class="fg span2"><label>Phone Number <span class="req">*</span></label>
            <input type="tel" id="phone" class="mono" placeholder="+855...........">
            <span class="hint">ប្រើ Country code | API ID & Hash នឹងផ្ដល់ដោយស្វ័យប្រវត្តិ</span>
          </div>

          <!-- Manual API (optional, collapsed by default) -->
          <div style="margin:6px 0 10px">
            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:12px;color:var(--text2)">
              <input type="checkbox" id="manualApiToggle" onchange="toggleManualApi()" style="width:auto;margin:0">
              ⚙️ ប្រើ API ផ្ទាល់ខ្លួន (Manual) — Optional
            </label>
          </div>

          <div id="manual-api-box" style="display:none">
            <div class="fg"><label>ជ្រើស API Profile</label>
              <select id="apiProfileSel" onchange="fillApi()">
                <option value="">-- ជ្រើស API Profile --</option>
              </select>
            </div>
            <div class="grid2">
              <div class="fg"><label>API ID</label><input type="text" id="apiId" class="mono" placeholder="Auto..."></div>
              <div class="fg"><label>API Hash</label><input type="text" id="apiHash" class="mono" placeholder="Auto..."></div>
            </div>
          </div>

          <button class="btn btn-primary btn-full" onclick="sendOTP()" id="btnOTP" style="margin-top:4px">📱 ផ្ញើ OTP</button>
        </div>

        <div id="add-acc-step2" style="display:none">
          <div class="alert alert-green" style="margin-bottom:14px">📲 OTP Code បានផ្ញើទៅ Telegram App!</div>
          <div class="fg"><label>OTP Code</label><input type="text" id="otpCode" class="otp-big" placeholder="·····" maxlength="6"></div>
          <div class="fg" id="g2fa-wrap" style="display:none"><label>2FA Password</label><input type="password" id="twoFA" placeholder="Two-step password..."></div>
          <div style="display:flex;gap:8px">
            <button class="btn btn-ghost" onclick="backToStep1()" style="flex:1">← ត្រឡប់</button>
            <button class="btn btn-primary" onclick="verifyOTP()" id="btnVerify" style="flex:2">✅ Verify Login</button>
          </div>
        </div>
      </div>

      <!-- ACCOUNTS LIST -->
      <div class="card">
        <div class="card-hdr">
          <div class="card-title"><div class="card-icon">👥</div><div><div>All Accounts</div><div class="card-sub" id="acc-list-sub">0 accounts</div></div></div>
          <button class="btn btn-ghost btn-sm" onclick="connectAll()" id="btnConnectAll">⚡ Connect All</button>
          <button class="btn btn-ghost btn-sm" onclick="diagnoseAccounts()" id="btnDiagnose" title="ឆែកមូលហេតុ Connect មិនបាន"> ♻️ពិនិត្យAPI </button>
        </div>
        <div id="accList" class="acc-grid">
          <div class="empty-state"><div class="empty-icon">👤</div><div class="empty-title">មិនទាន់មាន Account</div><div class="empty-desc">Add account ខាងលើ</div></div>
        </div>
      </div>
    </div>

    <!-- ══ FETCH PAGE ══ -->
    <div class="page" id="page-fetch">
      <div class="card">
        <div class="card-hdr">
          <div class="card-title"><div class="card-icon">🔍</div><div><div>ស្វែងរកសមាជិក</div><div class="card-sub">Source Group</div></div></div>
        </div>
        <div class="fg"><label>ជ្រើស Account ដើម្បីស្វែងរកសមាជិក <span class="req">*</span></label>
          <select id="fetchAccSel"><option value="">-- ជ្រើស Account (Connected) --</option></select>
        </div>
        <div class="fg"><label>Group Link<span class="req">*</span></label>
          <input type="text" id="srcLink" class="mono" placeholder="https://t.me/groupname">
        </div>
        <div class="fg"><label>ចំនួនសមាជិកដែលចង់ទាញ</label>
          <input type="number" id="fetchLimit" value="200" min="1" max="5000">
          <span class="hint">ណែនាំ: 200-500 / ០ = ទាំងអស់</span>
        </div>

        <div class="fg">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
            <input type="checkbox" id="fetchIncremental" checked style="width:auto;margin:0">
             ជ្រើសរើសយកតែសមាជិកថ្មីៗ (មិនយកសមាជិកដដែលដែលធ្លាប់ទាញ)
          </label>
          <span class="hint">ស្វែងរកសមាជិករួចម្ដង! ចុចម្ដងទៀតនឹងទទួលបានសមាជិកថ្មីៗទៀត</span>
        </div>

        <div class="fg">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
            <input type="checkbox" id="fetchUsernameOnly" style="width:auto;margin:0">
             ជ្រើសយកតែសមាជិកដែលមាន @username (Add ជោគជ័យខ្ពស់)
          </label>
        </div>

        <div style="display:flex;gap:8px">
          <button class="btn btn-primary" onclick="fetchMembers()" id="btnFetch" style="flex:3">🔍 ចាប់ផ្ដើមស្វែងរកសមាជិក</button>
          <button class="btn btn-ghost btn-sm" onclick="resetFetchHistory()" id="btnResetHist" style="flex:1" title="Reset history">♻️ Reset</button>
        </div>
      </div>

      <!-- MEMBERS RESULT -->
      <div class="card" id="membersCard" style="display:none">
        <div class="card-hdr">
          <div class="card-title">
            <div class="card-icon">👥</div>
            <div>
              <div>Members <span id="mTotalBadge" class="badge badge-blue">0</span></div>
              <div class="card-sub" id="mGroupTitle"></div>
            </div>
          </div>
          <div style="display:flex;gap:6px;flex-wrap:wrap">
            <button class="btn btn-ghost btn-sm" onclick="selAll()">☑ ទាំងអស់</button>
            <button class="btn btn-ghost btn-sm" onclick="deselAll()">☐ None</button>
            <button class="btn btn-ghost btn-sm" onclick="exportCSV()">📥 CSV</button>
          </div>
        </div>

        <div class="search-bar"><input type="text" id="mSearch" placeholder="ស្វែងរក ឈ្មោះ ឬ username..." oninput="filterMembers()"></div>

        <div class="tbl-wrap"><div class="tbl-scroll">
          <table>
            <thead><tr>
              <th style="width:36px"><input type="checkbox" id="chkAll" onchange="toggleAll(this)"></th>
              <th style="width:42px"></th>
              <th>ឈ្មោះ</th>
              <th>Username</th>
              <th>ID</th>
            </tr></thead>
            <tbody id="mTable"></tbody>
          </table>
        </div></div>

        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px;flex-wrap:wrap;gap:8px">
          <span style="font-size:13px;color:var(--text2)">បានជ្រើស: <strong id="selCount">0</strong> នាក់</span>
          <button class="btn btn-primary btn-sm" onclick="goTransfer()">បន្តទៅទាញសមាជិក</button>
        </div>
      </div>
    </div>

    <!-- ══ TRANSFER PAGE ══ -->
    <div class="page" id="page-transfer">

      <div class="card">
        <div class="card-hdr">
          <div class="card-title"><div class="card-icon">👥</div><div><div>ចំនួនគណនី</div><div class="card-sub">ជ្រើសរើសតាមលំដាប់គណនី</div></div></div>
          <button class="btn btn-ghost btn-sm" onclick="queueSelectAll()">☑ ទាំងអស់</button>
        </div>
        <div class="alert alert-info" style="margin-bottom:12px">🔄 Tool នឹង Auto-Switch Account ដោយស្វ័យប្រវត្តិ — នៅពេលទាញដល់ Limit របស់គណនី</div>
        <div id="queueDisplay" class="queue-display"></div>
      </div>

      <div class="card">
        <div class="card-hdr">
          <div class="card-title"><div class="card-icon">⚙️</div><div><div>Transfer Settings</div></div></div>
        </div>
        <div class="fg"><label>Target Group<span class="req">*</span></label>
          <input type="text" id="targetLink" class="mono" placeholder="https://t.me/newgroup">
        </div>
        <div class="ranges-grid">
          <div class="range-card">
            <div class="range-top"><span class="range-lbl">Batch Size</span><span class="range-val" id="bv">5</span></div>
            <input type="range" id="batchSize" min="1" max="15" value="5" oninput="syncRange()">
            <div class="range-desc">Members/batch — តូច = សុវត្ថិភាព</div>
          </div>
          <div class="range-card">
            <div class="range-top"><span class="range-lbl">Delay (វិ)</span><span class="range-val" id="dv">60</span></div>
            <input type="range" id="delaySec" min="10" max="120" value="60" oninput="syncRange()">
            <div class="range-desc">រវាង batch — ច្រើន = ការពារ flood</div>
          </div>
          <div class="range-card">
            <div class="range-top"><span class="range-lbl">Limit/Account</span><span class="range-val" id="lv">5</span></div>
            <input type="range" id="limitAcc" min="5" max="100" step="5" value="5" oninput="syncRange()">
            <div class="range-desc">Switch account ពេលដល់ limit</div>
          </div>
        </div>
        <div class="fg" style="margin-top:10px">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
            <input type="checkbox" id="transferAutoJoin" checked style="width:auto;margin:0" onchange="toggleJoinDelay()">
            🔗 Auto-Join Source Group — Account ទាំងអស់ join source group មុន Add (ណែនាំ)
          </label>
          <span class="hint">ដើម្បីធ្វើឱ្យការទាញសមាជិកដែលគ្មាន @username បានជោគជ័យ</span>
        </div>
        <div class="fg" style="margin-top:10px">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
            <input type="checkbox" id="transferAutoJoinTarget" checked style="width:auto;margin:0" onchange="toggleJoinDelay()">
            🎯 Auto-Join Target Group — Account ទាំងអស់ join target group មុន Add (ណែនាំ)
          </label>
          <span class="hint">Account ត្រូវនៅក្នុង target group ទើបទាញបានជោគជ័យ</span>
        </div>
        <div class="card-inner" id="joinDelayBox" style="margin-top:8px;padding:12px;border:1px solid var(--border,#e5e7eb);border-radius:10px">
          <div class="range-top"><span class="range-lbl">⏱️ Join Delay (វិ) — រង់ចាំរវាង account join នីមួយៗ</span><span class="range-val" id="jdv">10</span></div>
          <input type="range" id="joinDelay" min="0" max="120" step="1" value="10" oninput="syncRange()">
          <span class="hint">ខ្ពស់ = សុវត្ថិភាព (កាត់បន្ថយ join-flood/freeze) | ណែនាំ 10-30វិ បើ account ច្រើន</span>
        </div>
        <div class="fg" style="margin-top:10px">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
            <input type="checkbox" id="transferUsernameOnly" style="width:auto;margin:0">
            🏷️ Add តែ Member ដែលមាន @username (skip អ្នកគ្មាន username)
          </label>
          <span class="hint">បង្កើនអត្រាជោគជ័យ — បើ NOT FOUND ច្រើន សូមបើក option នេះ</span>
        </div>
        <div class="alert alert-amber" id="transferSummary">ជ្រើស Members & Accounts ជាមុន</div>
        <div style="display:flex;gap:8px;justify-content:flex-end">
          <button class="btn btn-ghost" onclick="showPage('fetch')">← ត្រឡប់</button>
          <button class="btn btn-green" onclick="startTransfer()" id="btnStart">⚡️ចាប់ផ្ដើមទាញ</button>
        </div>
      </div>

      <!-- PROGRESS SECTION -->
      <div class="card" id="progressSection" style="display:none">
        <div class="card-hdr">
          <div class="card-title"><div class="card-icon">📊</div><div><div id="progLabel">Progress</div><div class="card-sub" id="progJobId"></div></div></div>
          <div class="btn-group">
            <button class="pause-btn" id="btnPause" onclick="pauseTransfer()">⏸ Pause</button>
            <button class="continue-btn" id="btnContinue" onclick="continueTransfer()" style="display:none">▶ Continue</button>
            <button class="stop-btn" id="btnStop" onclick="stopTransfer()">⛔ Stop</button>
          </div>
        </div>

        <div id="pausedNotice" style="display:none" class="alert alert-amber">
          ⏸ <strong>Transfer Paused.</strong> អ្នកអាច Connect Account ថ្មីបន្ថែម ឬ Restart Account ដែលត្រូវ Disconnect រួចចុច <strong>Continue</strong> ដើម្បីបន្ត — Tool នឹង <strong>បន្តពី member ដែលឈប់</strong> មិនចាប់ផ្ដើមថ្មីទេ។
        </div>

        <div class="pool-row">
          <div class="pool-box active-pool">
            <div class="pool-icon">🟢</div>
            <div class="pool-info">
              <div class="pool-count" id="activePoolCount">0</div>
              <div class="pool-desc">Active accounts</div>
            </div>
            <div style="font-size:11px;font-weight:700" id="currAccName">—</div>
          </div>
          <div class="pool-box flood-pool">
            <div class="pool-icon">⏳</div>
            <div class="pool-info">
              <div class="pool-count" id="floodPoolCount">0</div>
              <div class="pool-desc">Flood pool — auto restore</div>
            </div>
          </div>
        </div>

        <div id="floodDetail" style="display:none" class="flood-detail">
          <div class="flood-detail-title">⏳ Accounts waiting for flood reset</div>
          <div id="floodDetailList"></div>
        </div>

        <div class="prog-card">
          <div class="prog-top">
            <span class="prog-status" id="progStatus">កំពុងដំណើរការ...</span>
            <span class="prog-pct" id="progPct">0%</span>
          </div>
          <div class="prog-bar-bg"><div class="prog-bar" id="progBar"></div></div>
          <div class="stats-grid">
            <div class="stat-box"><div class="stat-val" style="color:var(--blue-d)" id="stTotal">0</div><div class="stat-lbl">ទាំងអស់</div></div>
            <div class="stat-box"><div class="stat-val" style="color:var(--green-d)" id="stSuccess">0</div><div class="stat-lbl">✅ Added</div></div>
            <div class="stat-box"><div class="stat-val" style="color:var(--red-d)" id="stFailed">0</div><div class="stat-lbl">❌ Failed</div></div>
            <div class="stat-box"><div class="stat-val" style="color:var(--amber)" id="stSkipped">0</div><div class="stat-lbl">⏭ Skip</div></div>
          </div>
        </div>

        <div class="log-box" id="logBox"></div>
      </div>
    </div>

    <!-- ══ LOGS PAGE ══ -->
    <div class="page" id="page-logs">
      <div class="card">
        <div class="card-hdr">
          <div class="card-title"><div class="card-icon">📊</div><div><div>History & Logs</div></div></div>
          <button class="btn btn-ghost btn-sm" onclick="loadHistory()">🔄 Refresh</button>
        </div>
        <div id="historyList">
          <div class="empty-state"><div class="empty-icon">📭</div><div class="empty-title">No history yet</div></div>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- PROFILE MODAL -->
<div class="modal-bg" id="profileModal" onclick="if(event.target===this)closeModal()">
  <div class="modal">
    <button class="modal-x" onclick="closeModal()">✕</button>
    <div class="m-big-av" id="mBigAv"></div>
    <div class="m-modal-name" id="mModalName"></div>
    <div class="m-modal-uname" id="mModalUname"></div>
    <div class="m-info-table">
      <div class="m-info-row"><span class="m-info-lbl">User ID</span><span class="m-info-val" id="mModalId">—</span></div>
      <div class="m-info-row"><span class="m-info-lbl">Phone</span><span class="m-info-val" id="mModalPhone">—</span></div>
    </div>
    <div style="margin-top:12px">
      <button class="btn btn-primary btn-full btn-sm" id="mModalSelBtn" onclick="toggleMemberModal()">☑ ជ្រើស Member</button>
    </div>
  </div>
</div>

<!-- TOASTS -->
<div class="toast-wrap" id="toastWrap"></div>

<script>
// API on same origin (FastAPI serves both frontend + API on :8000).
// Falls back to localhost:8000 if opened directly as a file.
const API=(location.protocol==='file:'||!location.port)?'http://localhost:8000':location.origin;
let allAccounts=[], selectedAccounts=[], allMembers=[], membersData=[];
let selectedMemberIds=new Set(), currentJobId=null, pollTimer=null, currentModalId=null;
let sessionId=null;

// ══ UTILS ══════════════════════════════════════════════
const $=id=>document.getElementById(id);

function showPage(name){
  document.querySelectorAll('.page').forEach(p=>p.classList.remove('active'));
  document.querySelectorAll('.nav-btn').forEach(b=>b.classList.remove('active'));
  $('page-'+name).classList.add('active');
  $('nav-'+name).classList.add('active');
  if(name==='fetch') populateFetchSel();
  if(name==='transfer'){renderQueueDisplay();syncRange();updateTransferSummary();}
  if(name==='logs') loadHistory();
}

function toast(msg,type='info'){
  const wrap=$('toastWrap');
  const el=document.createElement('div');
  el.className=`toast-item toast-${type}`;
  el.textContent=msg;
  wrap.appendChild(el);
  setTimeout(()=>{el.style.animation='toastOut .3s ease forwards';setTimeout(()=>el.remove(),300)},3200);
}

function setBtn(id,loading,txt=''){
  const b=$(id);if(!b)return;
  b.disabled=loading;
  if(loading){b._orig=b.innerHTML;b.innerHTML=`<span class="spin"></span> ${txt}`;}
  else b.innerHTML=b._orig||txt||b.innerHTML;
}

// ══ API STATUS ══════════════════════════════════════════
async function checkAPI(){
  try{
    const r=await fetch(API+'/health');const d=await r.json();
    if(d.status==='ok'){$('apiDot').classList.add('on');$('apiStatus').textContent='API Online';}
  }catch{$('apiStatus').textContent='API Offline';}
}
checkAPI();setInterval(checkAPI,15000);

// ══ THEME (accent + light/dark) ════════════════════════════
function setAccent(name){
  document.documentElement.setAttribute('data-accent',name);
  localStorage.setItem('tg_accent',name);
  document.querySelectorAll('.swatch').forEach(s=>s.classList.toggle('sel',s.dataset.set===name));
}
function setMode(mode){
  document.documentElement.setAttribute('data-mode',mode);
  localStorage.setItem('tg_mode',mode);
  if($('modeToggle'))$('modeToggle').textContent = mode==='dark'?'☀️':'🌙';
}
function toggleMode(){
  const cur=document.documentElement.getAttribute('data-mode')||'light';
  setMode(cur==='dark'?'light':'dark');
}
// init theme from storage
(function initTheme(){
  setAccent(localStorage.getItem('tg_accent')||'blue');
  setMode(localStorage.getItem('tg_mode')||'light');
})();

// ══ LICENSE ════════════════════════════════════════════════
let LICENSE_OK=false;
async function checkLicense(){
  try{
    const r=await fetch(API+'/license/status');
    const d=await r.json();
    if($('licHwid'))$('licHwid').textContent=d.hwid||'unknown';
    if(d.valid){
      LICENSE_OK=true;
      $('licOverlay').style.display='none';
      // show small badge in topbar
      if(d.days_left!==null&&d.days_left!==undefined){
        $('apiStatus').textContent='API Online · License '+d.days_left+'d';
      }
      return true;
    }else{
      LICENSE_OK=false;
      $('licOverlay').style.display='flex';
      if(d.reason&&$('licMsg'))$('licMsg').innerHTML='<span style="color:var(--amber)">'+d.reason+'</span>';
      return false;
    }
  }catch(e){
    // API offline — show overlay so user knows
    $('licOverlay').style.display='flex';
    if($('licMsg'))$('licMsg').innerHTML='<span style="color:var(--red-d)">API Offline — បើក app ឡើងវិញ</span>';
    return false;
  }
}
async function activateLicense(){
  const key=$('licKey').value.trim();
  if(!key){$('licMsg').innerHTML='<span style="color:var(--red-d)">សូមបញ្ចូល key</span>';return;}
  setBtn('btnActivate',true,'...');
  try{
    const r=await fetch(API+'/license/activate',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({key})});
    const d=await r.json();if(!r.ok)throw new Error(d.detail);
    $('licMsg').innerHTML='<span style="color:var(--green-d)">✔️ Activated! ('+(d.expiry||'')+')</span>';
    LICENSE_OK=true;
    setTimeout(()=>{$('licOverlay').style.display='none';location.reload();},900);
  }catch(e){$('licMsg').innerHTML='<span style="color:var(--red-d)">❌ '+e.message+'</span>';}
  finally{setBtn('btnActivate',false,'✔️ Activate');}
}
function copyHwid(){
  const t=$('licHwid').textContent;
  navigator.clipboard?.writeText(t);
  toast('HWID copied','success');
}
checkLicense();

// ══ API PROFILES ════════════════════════════════════════
function getProfiles(){try{return JSON.parse(localStorage.getItem('tg_profiles')||'[]');}catch{return[];}}
function saveProfiles(p){localStorage.setItem('tg_profiles',JSON.stringify(p));}

function renderApiProfiles(){
  const profiles=getProfiles();
  const list=$('api-profiles-list');
  const sel=$('apiProfileSel');
  sel.innerHTML='<option value="">-- ជ្រើស API Profile --</option>';
  if(!profiles.length){
    list.innerHTML='<div class="empty-state" style="padding:16px"><div class="empty-icon">🔑</div><div class="empty-title">គ្មាន API Profile</div><div class="empty-desc">ចុច "Save API ថ្មី" ខាងលើ</div></div>';
    return;
  }
  list.innerHTML=profiles.map((p,i)=>`
    <div class="api-profile-item" onclick="useProfile(${i})">
      <div class="api-profile-icon">🔑</div>
      <div class="api-profile-info">
        <div class="api-profile-name">${p.name}</div>
        <div class="api-profile-detail">ID: ${p.api_id} | Hash: ${p.api_hash.slice(0,10)}...</div>
      </div>
      <button class="btn btn-primary btn-xs" onclick="event.stopPropagation();useProfile(${i})">ប្រើ</button>
      <button class="btn btn-ghost btn-xs" onclick="event.stopPropagation();deleteProfile(${i})" style="color:var(--red-d);border-color:var(--red-l)">🗑</button>
    </div>`).join('');
  profiles.forEach((p,i)=>sel.innerHTML+=`<option value="${i}">${p.name} (${p.api_id})</option>`);
}

function toggleSaveApi(){
  const f=$('save-api-form');
  f.style.display=f.style.display==='none'?'block':'none';
}

function saveApiProfile(){
  const name=$('newApiName').value.trim();
  const api_id=$('newApiId').value.trim();
  const api_hash=$('newApiHash').value.trim();
  if(!name||!api_id||!api_hash){toast('សូមបំពេញ Name, API ID, Hash!','error');return;}
  const p=getProfiles();p.push({name,api_id,api_hash});saveProfiles(p);
  $('newApiName').value='';$('newApiId').value='';$('newApiHash').value='';
  toggleSaveApi();renderApiProfiles();toast('✔️ Saved: '+name,'success');
}

function deleteProfile(i){
  if(!confirm('លុប Profile នេះ?'))return;
  const p=getProfiles();p.splice(i,1);saveProfiles(p);renderApiProfiles();toast('🗑 Deleted','warning');
}

function useProfile(i){
  const p=getProfiles()[i];if(!p)return;
  $('apiId').value=p.api_id;$('apiHash').value=p.api_hash;
  $('apiProfileSel').value=i;
  $('phone').focus();toast('✔️ '+p.name+' selected','success');
}

function fillApi(){
  const i=parseInt($('apiProfileSel').value);if(isNaN(i))return;useProfile(i);
}

function toggleManualApi(){
  $('manual-api-box').style.display = $('manualApiToggle').checked ? 'block' : 'none';
}

// ══ AUTH ════════════════════════════════════════════════
async function sendOTP(){
  const phone=$('phone').value.trim();
  if(!phone){toast('សូមដាក់ Phone Number!','error');return;}
  // Auto mode: api_id/api_hash optional. Backend assigns if blank.
  const body={phone};
  const api_id=parseInt($('apiId').value.trim());
  const api_hash=$('apiHash').value.trim();
  if(api_id&&api_hash){body.api_id=api_id;body.api_hash=api_hash;}
  setBtn('btnOTP',true,'Sending...');
  try{
    const r=await fetch(API+'/auth/start',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(body)});
    const d=await r.json();if(!r.ok)throw new Error(d.detail);
    sessionId=d.session_id;
    $('add-acc-step1').style.display='none';
    $('add-acc-step2').style.display='block';
    $('otpCode').focus();
    toast('📱 OTP sent!'+(d.api_id?' (API auto: '+d.api_id+')':''),'success');
  }catch(e){toast('❌ '+e.message,'error');}
  finally{setBtn('btnOTP',false,'📱 ផ្ញើ OTP');}
}

function backToStep1(){
  $('add-acc-step1').style.display='block';
  $('add-acc-step2').style.display='none';
  $('otpCode').value='';$('twoFA').value='';
}

async function verifyOTP(){
  const code=$('otpCode').value.trim();
  const password=$('twoFA').value.trim();
  if(!code){toast('OTP Code?','error');return;}
  setBtn('btnVerify',true,'Verifying...');
  try{
    const r=await fetch(API+'/auth/verify',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({session_id:sessionId,code,password:password||null})});
    const d=await r.json();
    if(!r.ok){
      if(d.detail&&(d.detail.toLowerCase().includes('two')||d.detail.toLowerCase().includes('password'))){
        $('g2fa-wrap').style.display='block';$('twoFA').focus();
        toast('🔐 Enter 2FA Password below!','warning');
        setBtn('btnVerify',false,'✔️ Verify Login');return;
      }
      throw new Error(d.detail);
    }
    toast('✔️ Login Success!','success');
    backToStep1();$('phone').value='';
    await loadAccounts();
  }catch(e){toast('❌ '+e.message,'error');}
  finally{setBtn('btnVerify',false,'✔️ Verify Login');}
}

// ══ ACCOUNTS ════════════════════════════════════════════
async function loadAccounts(){
  try{
    const r=await fetch(API+'/accounts');
    const d=await r.json();
    allAccounts=d.accounts;
    renderAccounts();
    populateFetchSel();
    renderQueueDisplay();
  }catch(e){console.error(e);}
}

function renderAccounts(){
  const el=$('accList');
  $('acc-badge').textContent=allAccounts.length;
  $('acc-list-sub').textContent=allAccounts.length+' accounts saved';
  $('sidebar-queue').textContent=selectedAccounts.length;
  if(!allAccounts.length){
    el.innerHTML='<div class="empty-state"><div class="empty-icon">👤</div><div class="empty-title">គ្មាន Account</div><div class="empty-desc">Add account ខាングです</div></div>';
    return;
  }
  el.innerHTML=allAccounts.map(a=>{
    const init=(a.phone||'?').replace(/\D/g,'').slice(-2)||'?';
    const isSel=selectedAccounts.includes(a.session_id);
    const statusDot=a.connected?'on':'';
    const statusTxt=a.connected?'Connected':'Saved (not connected)';
    const qIdx=selectedAccounts.indexOf(a.session_id);
    return `<div class="acc-card ${isSel?'selected':''} ${!a.has_session?'expired':''}" onclick="toggleAcc('${a.session_id}')">
      ${isSel?`<div class="acc-order">${qIdx+1}</div>`:''}
      <div class="acc-avatar">${init}</div>
      <div class="acc-info">
        <div class="acc-phone">${a.phone||'Unknown'}</div>
        <div class="acc-meta"><div class="acc-dot ${statusDot}"></div><span>${statusTxt}</span></div>
      </div>
      <div class="acc-actions" onclick="event.stopPropagation()">
        ${!a.connected&&a.has_session?`<button class="btn btn-ghost btn-xs" onclick="connectSaved('${a.session_id}')">⚡</button>`:''}
        <button class="btn btn-ghost btn-xs" onclick="deleteAcc('${a.session_id}')" style="color:var(--red-d);border-color:transparent">🗑</button>
      </div>
    </div>`;
  }).join('');
}

function toggleAcc(sid){
  const i=selectedAccounts.indexOf(sid);
  if(i>-1)selectedAccounts.splice(i,1);else selectedAccounts.push(sid);
  renderAccounts();renderQueueDisplay();updateTransferSummary();
  $('sidebar-queue').textContent=selectedAccounts.length;
}

async function connectAll(){
  setBtn('btnConnectAll',true,'Connecting...');
  try{
    const r=await fetch(API+'/accounts/connect-all',{method:'POST'});
    const d=await r.json();
    const ok=d.results.filter(x=>['connected','already_connected'].includes(x.status)).length;
    const failed=d.results.length-ok;
    toast(`⚡ Connected ${ok}/${d.results.length}`+(failed?` | បរាជ័យ ${failed}`:''),failed?'warning':'success');
    if(failed&&d.summary){
      const s=d.summary;
      const parts=[];
      if(s.api_mismatch)parts.push(`API ខុស: ${s.api_mismatch}`);
      if(s.expired)parts.push(`Expired: ${s.expired}`);
      if(s.banned)parts.push(`Banned: ${s.banned}`);
      if(s.locked)parts.push(`Locked: ${s.locked}`);
      if(s.network)parts.push(`Network: ${s.network}`);
      if(s.other)parts.push(`ផ្សេង: ${s.other}`);
      if(parts.length)setTimeout(()=>toast('⚠️ '+parts.join(' | '),'warning'),800);
    }
    await loadAccounts();
  }catch(e){toast('❌ '+e.message,'error');}
  finally{setBtn('btnConnectAll',false,'⚡ Connect All');}
}

async function diagnoseAccounts(){
  setBtn('btnDiagnose',true,'ឆែក...');
  try{
    const r=await fetch(API+'/accounts/diagnose',{method:'POST'});
    const d=await r.json();if(!r.ok)throw new Error(d.detail);
    const lines=d.report.map(x=>`${x.ok?'✔️':'❌'} ${x.phone} — ${x.reason}`).join('\n');
    alert(`🔍​ ពិនិត្យគណនី(ល្អ ${d.ok}/${d.total}, បរាជ័យ ${d.failed})\n\n${lines}`);
    toast(`🔍 ល្អ ${d.ok}/${d.total}`,d.failed?'warning':'success');
  }catch(e){toast('❌ '+e.message,'error');}
  finally{setBtn('btnDiagnose',false,'🔍 Diagnose');}
}

async function connectSaved(sid){
  try{
    const r=await fetch(API+'/auth/connect-saved',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({session_id:sid})});
    const d=await r.json();if(!r.ok)throw new Error(d.detail);
    toast('✔️ Connected: '+d.phone,'success');await loadAccounts();
  }catch(e){toast('❌ '+e.message,'error');}
}

async function deleteAcc(sid){
  if(!confirm('លុប Account នេះ?'))return;
  selectedAccounts=selectedAccounts.filter(s=>s!==sid);
  try{
    await fetch(API+'/auth/delete',{method:'DELETE',headers:{'Content-Type':'application/json'},body:JSON.stringify({session_id:sid})});
    toast('🗑 Deleted','warning');await loadAccounts();
  }catch(e){toast('❌ '+e.message,'error');}
}

// ══ FETCH ═══════════════════════════════════════════════
function populateFetchSel(){
  const sel=$('fetchAccSel');
  sel.innerHTML='<option value="">-- ជ្រើស Account --</option>';
  allAccounts.filter(a=>a.connected).forEach(a=>{
    sel.innerHTML+=`<option value="${a.session_id}">${a.phone}</option>`;
  });
}

async function fetchMembers(){
  const sid=$('fetchAccSel').value;
  const link=$('srcLink').value.trim();
  const limit=parseInt($('fetchLimit').value)||300;
  const incremental=$('fetchIncremental').checked;
  const username_only=$('fetchUsernameOnly').checked;
  if(!sid){toast('ជ្រើស Account ជាមុន!','error');return;}
  if(!link){toast('បញ្ចូល Group Link!','error');return;}
  setBtn('btnFetch',true,'ទាញ...');
  try{
    const r=await fetch(API+'/members/fetch',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({session_id:sid,source_link:link,limit,incremental,username_only})});
    const d=await r.json();if(!r.ok)throw new Error(d.detail);
    membersData=allMembers=d.members;
    $('mTotalBadge').textContent=d.total;
    $('mGroupTitle').textContent=d.group_title+(d.kind?' ('+d.kind+')':'');
    renderMemberTable(d.members);
    $('membersCard').style.display='block';
    let msg=`✔️ ទាញបាន ${d.total} នាក់`;
    if(incremental&&d.skipped_already_fetched>0) msg+=` (រំលង ${d.skipped_already_fetched} ដែលធ្លាប់ទាញ)`;
    if(username_only&&d.skipped_no_username>0) msg+=` | គ្មាន @username: ${d.skipped_no_username}`;
    toast(msg,'success');
    if(d.total===0) toast('⚠️ គ្មាន member ថ្មីទេ — សាកល្បង Reset history ឬ Group ផ្សេង','warning');
  }catch(e){toast('❌ '+e.message,'error');}
  finally{setBtn('btnFetch',false,'🔍 ចាប់ផ្ដើម ទាញ Members');}
}

async function resetFetchHistory(){
  const link=$('srcLink').value.trim();
  if(!link){toast('បញ្ចូល Group Link ជាមុន!','error');return;}
  if(!confirm('Reset history នៃ Group នេះ? ការទាញលើកក្រោយនឹងចាប់ផ្ដើមពីដើមវិញ។'))return;
  setBtn('btnResetHist',true,'...');
  try{
    const r=await fetch(API+'/members/reset-history',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({source_link:link})});
    const d=await r.json();if(!r.ok)throw new Error(d.detail);
    toast('♻️ Reset history រួចរាល់!','success');
  }catch(e){toast('❌ '+e.message,'error');}
  finally{setBtn('btnResetHist',false,'♻️ Reset');}
}

function renderMemberTable(members){
  $('mTable').innerHTML=members.map((m,i)=>{
    const init=(m.first_name||m.username||'?')[0].toUpperCase();
    const name=[m.first_name,m.last_name].filter(Boolean).join(' ')||'Unknown';
    const av=m.photo?`<img src="${m.photo}">`:`${init}`;
    const chk=selectedMemberIds.has(m.id)?'checked':'';
    return `<tr class="${selectedMemberIds.has(m.id)?'selected-row':''}">
      <td><input type="checkbox" class="mchk" value="${m.id}" ${chk} onchange="toggleMember('${m.id}',this)"></td>
      <td><div class="m-av" onclick="openProfile(${i})">${av}</div></td>
      <td><span style="font-weight:600;cursor:pointer" onclick="openProfile(${i})">${name}</span></td>
      <td><span style="font-family:'JetBrains Mono','Kantumruy Pro',monospace;font-size:11px;color:var(--text3)">${m.username?'@'+m.username:'—'}</span></td>
      <td><span style="font-family:'JetBrains Mono','Kantumruy Pro',monospace;font-size:10px;color:var(--text3)">${m.id}</span></td>
    </tr>`;
  }).join('');
}

function filterMembers(){
  const q=$('mSearch').value.toLowerCase();
  const filtered=allMembers.filter(m=>{
    const name=([m.first_name,m.last_name,m.username].join(' ')).toLowerCase();
    return name.includes(q);
  });
  renderMemberTable(filtered);
}

function toggleMember(id,chk){
  if(chk.checked)selectedMemberIds.add(id);else selectedMemberIds.delete(id);
  updateSelCount();
  const row=chk.closest('tr');
  if(row)row.className=chk.checked?'selected-row':'';
}

function updateSelCount(){
  $('selCount').textContent=selectedMemberIds.size;
  $('sidebar-sel').textContent=selectedMemberIds.size;
  updateTransferSummary();
}

function selAll(){allMembers.forEach(m=>selectedMemberIds.add(m.id));renderMemberTable(allMembers);updateSelCount();}
function deselAll(){selectedMemberIds.clear();renderMemberTable(allMembers);updateSelCount();}
function toggleAll(c){c.checked?selAll():deselAll();}

async function exportCSV(){
  const sid=$('fetchAccSel').value;const link=$('srcLink').value.trim();
  if(!sid||!link){toast('ជ្រើស Account & Link!','error');return;}
  try{
    const r=await fetch(API+'/members/export',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({session_id:sid,source_link:link,limit:parseInt($('fetchLimit').value)||300})});
    const d=await r.json();if(!r.ok)throw new Error(d.detail);
    window.open(API+'/download/'+d.filename,'_blank');
    toast(`📥 Export ${d.total} members`,'success');
  }catch(e){toast('❌ '+e.message,'error');}
}

function goTransfer(){
  if(selectedMemberIds.size===0){toast('ជ្រើស Members ជាមុន!','error');return;}
  showPage('transfer');
}

// ══ TRANSFER ════════════════════════════════════════════
function renderQueueDisplay(){
  const el=$('queueDisplay');
  const connected=allAccounts.filter(a=>a.connected);
  if(!connected.length){
    el.innerHTML='<div class="empty-state" style="padding:16px"><div class="empty-icon">👤</div><div class="empty-title">Connect Accounts ជាមុន</div></div>';
    return;
  }
  el.innerHTML=connected.map(a=>{
    const qIdx=selectedAccounts.indexOf(a.session_id);
    const inQueue=qIdx>-1;
    const init=(a.phone||'?').replace(/\D/g,'').slice(-2)||'?';
    return `<div class="queue-row ${inQueue?'in-queue':''}" onclick="toggleAcc('${a.session_id}')">
      <div class="queue-num ${inQueue?'':'inactive'}">${inQueue?qIdx+1:'—'}</div>
      <div class="acc-avatar" style="width:28px;height:28px;font-size:10px">${init}</div>
      <div style="flex:1;font-size:13px;font-weight:600;font-family:'JetBrains Mono','Kantumruy Pro',monospace">${a.phone}</div>
      <span class="badge ${inQueue?'badge-blue':'badge-gray'}">${inQueue?'#'+(qIdx+1)+' in queue':'+ Add'}</span>
    </div>`;
  }).join('');
}

function queueSelectAll(){
  selectedAccounts=allAccounts.filter(a=>a.connected).map(a=>a.session_id);
  renderAccounts();renderQueueDisplay();updateTransferSummary();
}

function syncRange(){
  $('bv').textContent=$('batchSize').value;
  $('dv').textContent=$('delaySec').value;
  $('lv').textContent=$('limitAcc').value;
  if($('joinDelay'))$('jdv').textContent=$('joinDelay').value;
  updateTransferSummary();
}

function toggleJoinDelay(){
  const on=($('transferAutoJoin')?.checked)||($('transferAutoJoinTarget')?.checked);
  if($('joinDelayBox')) $('joinDelayBox').style.display = on ? 'block' : 'none';
}

function updateTransferSummary(){
  const sel=selectedMemberIds.size;
  const accs=selectedAccounts.length;
  const lim=parseInt($('limitAcc')?.value||30);
  const total_cap=accs*lim;
  if(sel===0||accs===0){
    $('transferSummary').className='alert alert-amber';
    $('transferSummary').innerHTML=`⚠️ ជ្រើស Members & Accounts ជាមុន`;
    return;
  }
  $('transferSummary').className='alert alert-green';
  $('transferSummary').innerHTML=`✔️ <strong>${sel}</strong> members | <strong>${accs}</strong> accounts | Capacity: <strong>${total_cap}</strong> | Delay: <strong>${$('delaySec')?.value||45}s</strong>`;
}

async function startTransfer(){
  const target=$('targetLink').value.trim();
  if(!target){toast('បញ្ចូល Target Group!','error');return;}
  if(selectedAccounts.length===0){toast('ជ្រើស Accounts!','error');return;}
  if(selectedMemberIds.size===0){toast('ជ្រើស Members!','error');return;}

  const memberObjs=Array.from(selectedMemberIds).map(id=>{
    const m=membersData.find(x=>x.id===id);
    return m?{id:m.id,username:m.username||'',first_name:m.first_name||''}:{id,username:'',first_name:''};
  });

  setBtn('btnStart',true,'Starting...');
  try{
    const r=await fetch(API+'/transfer/start',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({
      session_ids:selectedAccounts,
      source_link:$('srcLink').value.trim()||'',
      target_link:target,
      members:memberObjs,
      batch_size:parseInt($('batchSize').value),
      delay_seconds:parseInt($('delaySec').value),
      limit_per_account:parseInt($('limitAcc').value),
      username_only:$('transferUsernameOnly')?.checked||false,
      auto_join:$('transferAutoJoin')?.checked!==false,
      auto_join_target:$('transferAutoJoinTarget')?.checked!==false,
      join_delay:parseInt($('joinDelay')?.value||10),
    })});
    const d=await r.json();if(!r.ok)throw new Error(d.detail);
    currentJobId=d.job_id;
    $('sidebar-job').textContent=d.job_id;
    // Reset UI
    $('progBar').style.width='0%';$('progPct').textContent='0%';
    $('stTotal').textContent=memberObjs.length;
    $('stSuccess').textContent='0';$('stFailed').textContent='0';$('stSkipped').textContent='0';
    $('progStatus').textContent='⏳ ចាប់ផ្ដើម...';
    $('progLabel').textContent='Progress';
    $('progJobId').textContent='Job: '+d.job_id;
    $('currAccName').textContent='—';
    $('activePoolCount').textContent=selectedAccounts.length;
    $('floodPoolCount').textContent='0';
    $('floodDetail').style.display='none';
    $('logBox').innerHTML='';
    $('btnStop').disabled=false;
    $('btnPause').disabled=false;$('btnPause').style.display='flex';
    $('btnContinue').style.display='none';
    $('pausedNotice').style.display='none';
    $('progressSection').style.display='block';
    startPolling();
    toast('⚡️ Transfer Started! Job: '+d.job_id,'success');
  }catch(e){toast('❌ '+e.message,'error');}
  finally{setBtn('btnStart',false,'⚡️ ចាប់ផ្ដើម Transfer');}
}

async function stopTransfer(){
  if(!currentJobId)return;
  if(!confirm('Stop ទាំងស្រុង? Job នេះនឹងបញ្ចប់ — មិនអាច Continue បានទេ!'))return;
  try{
    await fetch(API+'/transfer/stop',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({job_id:currentJobId})});
    toast('⛔ Stop requested...','warning');
    $('btnStop').disabled=true;$('btnPause').disabled=true;
  }catch(e){toast('❌ '+e.message,'error');}
}

async function pauseTransfer(){
  if(!currentJobId)return;
  try{
    await fetch(API+'/transfer/pause',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({job_id:currentJobId})});
    toast('⏸ Pause requested... កំពុងបញ្ចប់ member ដែលកំពុង process','warning');
    $('btnPause').disabled=true;
  }catch(e){toast('❌ '+e.message,'error');}
}

async function continueTransfer(){
  if(!currentJobId)return;
  setBtn('btnContinue',true,'Resuming...');
  try{
    // Send currently selected/connected accounts so newly connected ones get picked up
    const connectedNow = allAccounts.filter(a=>a.connected).map(a=>a.session_id);
    const r=await fetch(API+'/transfer/continue',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({job_id:currentJobId, session_ids: connectedNow})});
    const d=await r.json();if(!r.ok)throw new Error(d.detail);
    toast(`▶ Resumed! ${d.remaining} members remaining`,'success');
    $('btnPause').disabled=false;$('btnPause').style.display='flex';
    $('btnContinue').style.display='none';
    $('btnStop').disabled=false;
    $('pausedNotice').style.display='none';
    startPolling();
  }catch(e){toast('❌ '+e.message,'error');}
  finally{setBtn('btnContinue',false,'▶ Continue');}
}

function startPolling(){
  if(pollTimer)clearInterval(pollTimer);
  pollTimer=setInterval(pollStatus,2000);
}

async function pollStatus(){
  if(!currentJobId)return;
  try{
    const r=await fetch(API+'/transfer/status/'+currentJobId);
    const job=await r.json();
    const pct=job.total>0?Math.round((job.done/job.total)*100):0;
    $('progBar').style.width=pct+'%';$('progPct').textContent=pct+'%';
    $('stTotal').textContent=job.total||0;
    $('stSuccess').textContent=job.success||0;
    $('stFailed').textContent=job.failed||0;
    $('stSkipped').textContent=job.skipped||0;
    // Account pools
    const active=job.active_accounts||[];
    const flooded=job.flooded_accounts||[];
    $('activePoolCount').textContent=active.length;
    $('floodPoolCount').textContent=flooded.length;
    // Current account
    if(job.current_account){
      const acc=allAccounts.find(a=>a.session_id===job.current_account);
      $('currAccName').textContent=acc?.phone||job.current_account;
    }
    // Flood detail
    if(flooded.length>0){
      $('floodDetail').style.display='block';
      $('floodDetailList').innerHTML=flooded.map(sid=>{
        const acc=allAccounts.find(a=>a.session_id===sid);
        return `<div class="flood-acc-row">⏳ ${acc?.phone||sid} — waiting for reset...</div>`;
      }).join('');
    }else{$('floodDetail').style.display='none';}
    // Status
    const sm={
      running:'⏳ កំពុងដំណើរការ...',completed:'✔️ Transfer Done!',
      stopped:'⛔ Stopped by user',stopped_flood:'🚫 All accounts flooded',
      error:'❌ Error occurred',paused_batch:'⏸ Batch delay...',
      paused_all_flooded:'⏳ All accounts flooded — Waiting for restore...',
      paused_floodwait:'⏳ FloodWait → Switched!',paused_peerflood:'⏳ PeerFlood → Switched!',
      paused:'⏸ Paused — Press Continue to resume',
      pausing:'⏸ Pausing...',stopping:'⛔ Stopping...',
    };
    $('progStatus').textContent=sm[job.status]||job.status;
    $('progLabel').textContent=job.status==='completed'?'✔️ Done! ['+currentJobId+']':'Progress ['+currentJobId+']';
    // Logs
    const lb=$('logBox');
    lb.innerHTML=(job.logs||[]).slice(-80).map(l=>`<div class="log-row ${l.level}"><span class="log-t">${l.time}</span><span class="log-m">${l.msg}</span></div>`).join('');
    lb.scrollTop=lb.scrollHeight;
    // PAUSED state - show Continue button, hide Pause
    if(job.status==='paused'){
      clearInterval(pollTimer);
      $('btnPause').style.display='none';
      $('btnContinue').style.display='flex';
      $('btnStop').disabled=false;
      $('pausedNotice').style.display='block';
      toast('⏸ Transfer paused. Connect accounts and press Continue.','warning');
    }
    // End (final states)
    else if(['completed','stopped','stopped_flood','error'].includes(job.status)){
      clearInterval(pollTimer);
      $('btnStop').disabled=true;$('btnPause').disabled=true;
      $('btnContinue').style.display='none';
      if(job.status==='completed')toast(`🎉 Done! ✔️${job.success} ❌${job.failed} ⏭${job.skipped}`,'success');
      if(job.status==='stopped')toast('⛔ Transfer stopped.','warning');
      if(job.status==='stopped_flood')toast('🚫 All accounts flooded/unavailable. Try again later.','error');
    }
  }catch(e){console.error(e);}
}

// ══ PROFILE MODAL ════════════════════════════════════════
function openProfile(i){
  const m=membersData[i];if(!m)return;
  currentModalId=m.id;
  const name=[m.first_name,m.last_name].filter(Boolean).join(' ')||'Unknown';
  const init=(m.first_name||m.username||'?')[0].toUpperCase();
  $('mBigAv').innerHTML=m.photo?`<img src="${m.photo}">`:`${init}`;
  $('mModalName').textContent=name;
  $('mModalUname').textContent=m.username?'@'+m.username:'No username';
  $('mModalId').textContent=m.id;$('mModalPhone').textContent=m.phone||'—';
  const sel=selectedMemberIds.has(m.id);
  const btn=$('mModalSelBtn');
  btn.textContent=sel?'✔️ Selected — Click to remove':'☑ Select this member';
  btn.style.background=sel?'var(--green-d)':'';
  $('profileModal').classList.add('open');
}
function closeModal(){$('profileModal').classList.remove('open');}
function toggleMemberModal(){
  if(!currentModalId)return;
  if(selectedMemberIds.has(currentModalId))selectedMemberIds.delete(currentModalId);
  else selectedMemberIds.add(currentModalId);
  updateSelCount();renderMemberTable(allMembers);
  openProfile(membersData.findIndex(m=>m.id===currentModalId));
}

// ══ HISTORY ══════════════════════════════════════════════
async function loadHistory(){
  try{
    const r=await fetch(API+'/transfer/history');
    const d=await r.json();
    const el=$('historyList');
    if(!d.jobs.length){el.innerHTML='<div class="empty-state"><div class="empty-icon">📭</div><div class="empty-title">No history</div></div>';return;}
    const badges={completed:'badge-green',stopped:'badge-amber',error:'badge-red',running:'badge-blue'};
    el.innerHTML=[...d.jobs].reverse().map(j=>`
      <div style="border:1px solid var(--border);border-radius:var(--r-s);padding:12px;margin-bottom:8px;transition:.15s" onmouseenter="this.style.borderColor='var(--blue)'" onmouseleave="this.style.borderColor='var(--border)'">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
          <span style="font-family:'JetBrains Mono','Kantumruy Pro',monospace;font-size:13px;font-weight:700">Job: ${j.job_id}</span>
          <span class="badge ${badges[j.status]||'badge-gray'}">${j.status}</span>
        </div>
        <div style="display:flex;gap:14px;font-size:12px;flex-wrap:wrap;color:var(--text2)">
          <span>📅 ${(j.started_at||'').slice(0,16)}</span>
          <span>👥 ${j.total}</span>
          <span style="color:var(--green-d)">✔️ ${j.success}</span>
          <span style="color:var(--red-d)">❌ ${j.failed}</span>
          <span style="color:var(--amber)">⏭ ${j.skipped||0}</span>
        </div>
      </div>`).join('');
  }catch(e){console.error(e);}
}

// ══ INIT ═════════════════════════════════════════════════
renderApiProfiles();
loadAccounts();
syncRange();

// ══ SPLASH SCREEN LOGIC ═════════════════════════════════
document.addEventListener("DOMContentLoaded", () => {
  let progress = 0;
  const progressBar = document.getElementById('splashProgressBar');
  const progressText = document.getElementById('splashProgressText');
  const splashScreen = document.getElementById('splashScreen');

  // កំណត់ល្បឿន Loading ទីនេះ (50ms = លឿនគួរសម)
  const loadingInterval = setInterval(() => {
    // បូកភាគរយចន្លោះពី 1 ទៅ 5% ម្ដងៗ
    progress += Math.floor(Math.random() * 5) + 1; 
    
    if (progress >= 100) {
      progress = 100;
      clearInterval(loadingInterval);
      
      // រង់ចាំកន្លះវិនាទីនៅ 100% មុននឹងបិទផ្ទាំង
      setTimeout(() => {
        splashScreen.style.opacity = '0';
        splashScreen.style.visibility = 'hidden';
        
        // លុបវាចេញពី HTML ទាំងស្រុងក្រោយវាលាក់បាត់ (ជួយសម្រាល Memory)
        setTimeout(() => splashScreen.remove(), 500);
      },  1000); 
    }
    
    progressBar.style.width = progress + '%';
    progressText.textContent = `Loading... ${progress}%`;
  }, 100); 
});
</script>
</body>
</html>
