<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MoneyBeing - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root{
            --ink:#0D1321;
            --ink-soft:#161D30;
            --paper:#F2F4F9;
            --surface:#FFFFFF;
            --line:#E3E7EF;
            --line-soft:#EDF0F5;
            --brand:#2F3C7E;
            --brand-strong:#232E63;
            --teal:#0F8C74;
            --teal-soft:#E3F3EF;
            --amber:#B8791A;
            --amber-soft:#FBF1DF;
            --brick:#AF3B49;
            --brick-soft:#FBEAEC;
            --text:#141926;
            --text-muted:#5C6474;
            --text-faint:#8C93A3;

            --font-display:'Space Grotesk', 'Inter', sans-serif;
            --font-body:'Inter', -apple-system, sans-serif;
            --font-mono:'IBM Plex Mono', ui-monospace, monospace;
        }

        *{ box-sizing:border-box; }

        body{
            background:var(--paper);
            font-family:var(--font-body);
            color:var(--text);
        }

        /* ============ shared ============ */
        .eyebrow{
            font-family:var(--font-mono);
            font-size:11px;
            letter-spacing:.12em;
            text-transform:uppercase;
            color:var(--text-faint);
            font-weight:500;
        }

        button:focus-visible, a:focus-visible, input:focus-visible, select:focus-visible{
            outline:2px solid var(--brand);
            outline-offset:2px;
        }

        @media (prefers-reduced-motion: reduce){
            *{ animation:none !important; transition:none !important; }
        }

        /* ============ login screen ============ */
        #login-section.d-none{ display:none; }
        #login-section{
            min-height:100vh;
            display:flex;
            width:100%;
            margin:0;
            padding:0;
            max-width:none;
        }

        .auth-story{
            flex:1 1 52%;
            background:
                radial-gradient(circle at 15% 20%, rgba(255,255,255,0.05), transparent 45%),
                linear-gradient(155deg, var(--ink) 0%, var(--brand-strong) 130%);
            color:#EEF1F8;
            padding:56px 64px;
            display:flex;
            flex-direction:column;
            justify-content:space-between;
            position:relative;
            overflow:hidden;
        }

        .auth-story::before{
            content:"";
            position:absolute;
            inset:0;
            background-image:
                linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px);
            background-size:38px 38px;
            mask-image:linear-gradient(180deg, transparent, rgba(0,0,0,.55) 45%, transparent 92%);
            pointer-events:none;
        }

        .brand-mark{
            display:inline-flex;
            align-items:center;
            gap:12px;
            position:relative;
            z-index:1;
        }
        .brand-mark .glyph{
            width:38px; height:38px;
            border-radius:10px;
            background:var(--teal);
            color:#08201B;
            font-family:var(--font-display);
            font-weight:700;
            font-size:16px;
            display:flex; align-items:center; justify-content:center;
            flex-shrink:0;
        }
        .brand-mark .wordmark{
            font-family:var(--font-display);
            font-weight:600;
            font-size:19px;
            letter-spacing:-.01em;
            color:#F5F7FC;
        }
        .brand-mark .tagline{
            font-family:var(--font-mono);
            font-size:10.5px;
            letter-spacing:.14em;
            text-transform:uppercase;
            color:rgba(238,241,248,.45);
            display:block;
            margin-top:1px;
        }

        .auth-story h1{
            font-family:var(--font-display);
            font-weight:600;
            font-size:clamp(28px, 3.4vw, 40px);
            line-height:1.18;
            letter-spacing:-.01em;
            max-width:480px;
            margin:0;
            position:relative;
            z-index:1;
        }
        .auth-story .lede{
            font-size:15px;
            line-height:1.6;
            color:rgba(238,241,248,.68);
            max-width:420px;
            margin-top:16px;
            position:relative;
            z-index:1;
        }

        .trust-row{
            display:flex;
            flex-direction:column;
            gap:14px;
            position:relative;
            z-index:1;
        }
        .trust-row .item{
            display:flex;
            align-items:flex-start;
            gap:12px;
            padding-top:14px;
            border-top:1px solid rgba(238,241,248,.12);
        }
        .trust-row .item svg{ flex-shrink:0; margin-top:2px; }
        .trust-row .item .t{
            font-size:13.5px;
            font-weight:500;
            color:#EEF1F8;
        }
        .trust-row .item .d{
            font-size:12.5px;
            color:rgba(238,241,248,.5);
            margin-top:1px;
        }

        .auth-form-side{
            flex:1 1 48%;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:40px 24px;
            background:var(--surface);
        }
        .auth-card{ width:100%; max-width:378px; }
        .auth-card .lock-glyph{
            width:40px; height:40px;
            border-radius:10px;
            background:var(--paper);
            border:1px solid var(--line);
            display:flex; align-items:center; justify-content:center;
            margin-bottom:22px;
        }
        .auth-card h4{
            font-family:var(--font-display);
            font-weight:600;
            font-size:22px;
            letter-spacing:-.01em;
            color:var(--text);
            margin-bottom:4px;
        }
        .auth-card .sub{
            font-size:13.5px;
            color:var(--text-muted);
            margin-bottom:26px;
        }

        .field-label{
            font-size:12.5px;
            font-weight:600;
            color:var(--text);
            margin-bottom:6px;
            display:block;
        }
        .form-control{
            border:1px solid var(--line);
            border-radius:9px;
            padding:10px 13px;
            font-size:14px;
            background:var(--paper);
            transition:border-color .15s, background .15s;
        }
        .form-control:focus{
            border-color:var(--brand);
            background:var(--surface);
            box-shadow:0 0 0 3px rgba(47,60,126,.10);
        }

        .btn-brand{
            background:var(--brand);
            border:1px solid var(--brand);
            color:#fff;
            font-weight:600;
            font-size:14.5px;
            border-radius:9px;
            padding:11px;
            transition:background .15s, transform .1s;
        }
        .btn-brand:hover{ background:var(--brand-strong); color:#fff; }
        .btn-brand:active{ transform:translateY(1px); }

        #login-error.d-none{ display:none; }
        #login-error{
            border:1px solid var(--brick);
            background:var(--brick-soft);
            color:var(--brick);
            font-size:13px;
            border-radius:8px;
            padding:10px 13px;
        }

        .demo-note{
            font-size:11.5px;
            color:var(--text-faint);
            text-align:center;
            margin-top:18px;
        }

        /* ============ dashboard shell ============ */
        #dashboard-section.d-none{ display:none; }
        #dashboard-section{
            max-width:none;
            margin:0;
            padding:0;
            display:flex;
            min-height:100vh;
            width:100%;
        }

        .sidebar{
            width:246px;
            flex-shrink:0;
            background:var(--ink);
            color:#EEF1F8;
            display:flex;
            flex-direction:column;
            padding:26px 20px;
            position:sticky;
            top:0;
            height:100vh;
        }
        .sidebar .brand-mark{ margin-bottom:34px; padding-left:2px; }

        .nav-group-label{
            font-family:var(--font-mono);
            font-size:10px;
            letter-spacing:.14em;
            text-transform:uppercase;
            color:rgba(238,241,248,.35);
            margin:6px 0 10px 10px;
        }

        .side-nav{ list-style:none; padding:0; margin:0; }
        .side-nav li{ margin-bottom:2px; }
        .side-nav a{
            display:flex;
            align-items:center;
            gap:11px;
            padding:9px 10px;
            border-radius:8px;
            color:rgba(238,241,248,.62);
            text-decoration:none;
            font-size:13.8px;
            font-weight:500;
            transition:background .12s, color .12s;
        }
        .side-nav a svg{ flex-shrink:0; opacity:.85; }
        .side-nav a:hover{ background:rgba(255,255,255,.06); color:#fff; }
        .side-nav a.active{
            background:rgba(15,140,116,.16);
            color:#fff;
            box-shadow:inset 3px 0 0 var(--teal);
        }

        .sidebar-foot{
            margin-top:auto;
            padding-top:16px;
            border-top:1px solid rgba(255,255,255,.09);
        }
        .status-pill{
            display:flex; align-items:center; gap:8px;
            font-size:12px; color:rgba(238,241,248,.55);
        }
        .status-pill .dot{
            width:7px; height:7px; border-radius:50%;
            background:var(--teal);
            box-shadow:0 0 0 3px rgba(15,140,116,.18);
        }
        .sidebar-foot .ver{
            font-family:var(--font-mono);
            font-size:11px;
            color:rgba(238,241,248,.3);
            margin-top:8px;
        }

        .main-area{
            flex:1;
            padding:30px 40px 56px;
            min-width:0;
        }

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:flex-end;
            margin-bottom:28px;
            flex-wrap:wrap;
            gap:16px;
        }
        .topbar h2{
            font-family:var(--font-display);
            font-weight:600;
            font-size:25px;
            letter-spacing:-.01em;
            color:var(--text);
            margin:2px 0 0;
        }
        .topbar-right{
            display:flex;
            align-items:center;
            gap:16px;
        }
        .today-chip{
            font-family:var(--font-mono);
            font-size:12px;
            color:var(--text-muted);
        }
        .admin-chip{
            display:flex; align-items:center; gap:8px;
            padding:6px 10px 6px 6px;
            border:1px solid var(--line);
            border-radius:30px;
            background:var(--surface);
        }
        .admin-chip .av{
            width:26px; height:26px; border-radius:50%;
            background:var(--brand);
            color:#fff;
            font-size:11px; font-weight:600;
            display:flex; align-items:center; justify-content:center;
            font-family:var(--font-display);
        }
        .admin-chip span{ font-size:13px; font-weight:500; color:var(--text); }

        #logoutBtn{
            border-radius:8px;
            font-size:13.5px;
            font-weight:600;
            padding:8px 15px;
            border:1px solid var(--line);
            color:var(--text-muted);
            background:var(--surface);
        }
        #logoutBtn:hover{
            border-color:var(--brick);
            color:var(--brick);
            background:var(--brick-soft);
        }

        /* ============ stat tiles ============ */
        .stat-grid{
            display:grid;
            grid-template-columns:repeat(4, 1fr);
            gap:16px;
            margin-bottom:26px;
        }
        .tile{
            background:var(--surface);
            border:1px solid var(--line);
            border-radius:12px;
            padding:18px 20px 20px;
            position:relative;
            overflow:hidden;
        }
        .tile::before{
            content:"";
            position:absolute;
            top:0; left:0; right:0;
            height:3px;
        }
        .tile.t-total::before{ background:var(--brand); }
        .tile.t-eligible::before{ background:var(--teal); }
        .tile.t-rejected::before{ background:var(--brick); }
        .tile.t-score::before{ background:var(--amber); }

        .tile .tile-top{
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
        }
        .tile .icon-box{
            width:30px; height:30px;
            border-radius:8px;
            display:flex; align-items:center; justify-content:center;
        }
        .tile.t-total .icon-box{ background:#EBEDF7; color:var(--brand); }
        .tile.t-eligible .icon-box{ background:var(--teal-soft); color:var(--teal); }
        .tile.t-rejected .icon-box{ background:var(--brick-soft); color:var(--brick); }
        .tile.t-score .icon-box{ background:var(--amber-soft); color:var(--amber); }

        .tile h5{
            font-family:var(--font-mono);
            font-size:11px;
            letter-spacing:.1em;
            text-transform:uppercase;
            color:var(--text-faint);
            font-weight:500;
            margin:14px 0 2px;
        }
        .tile h2{
            font-family:var(--font-mono);
            font-weight:600;
            font-size:32px;
            color:var(--text);
            margin:0;
            font-variant-numeric:tabular-nums;
        }

        /* ============ leads panel ============ */
        .panel{
            background:var(--surface);
            border:1px solid var(--line);
            border-radius:12px;
            overflow:hidden;
        }
        .panel-head{
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:18px 22px;
            border-bottom:1px solid var(--line);
            flex-wrap:wrap;
            gap:12px;
        }
        .panel-head h5{
            font-family:var(--font-display);
            font-weight:600;
            font-size:16.5px;
            color:var(--text);
            margin:0;
        }
        .panel-head .sub{
            font-size:12.5px;
            color:var(--text-faint);
            margin-top:2px;
        }
        .filter-row{ display:flex; gap:8px; }
        .filter-row .form-select, .filter-row .form-control{
            border-radius:8px;
            border:1px solid var(--line);
            font-size:13px;
            background:var(--paper);
        }
        .filter-row .form-select:focus, .filter-row .form-control:focus{
            background:var(--surface);
            border-color:var(--brand);
            box-shadow:0 0 0 3px rgba(47,60,126,.10);
        }

        .leads-table{ margin-bottom:0; }
        .leads-table thead th{
            font-family:var(--font-mono);
            font-size:10.5px;
            letter-spacing:.1em;
            text-transform:uppercase;
            color:var(--text-faint);
            font-weight:500;
            background:var(--paper);
            border-bottom:1px solid var(--line);
            padding:11px 20px;
            white-space:nowrap;
        }
        .leads-table tbody td{
            padding:13px 20px;
            font-size:13.8px;
            color:var(--text);
            border-bottom:1px solid var(--line-soft);
            vertical-align:middle;
        }
        .leads-table tbody tr{ transition:background .1s; }
        .leads-table tbody tr:hover{ background:#FAFBFD; }
        .leads-table tbody tr:last-child td{ border-bottom:none; }

        .leads-table td:nth-child(1){
            font-family:var(--font-mono);
            color:var(--text-faint);
            font-size:12.5px;
        }
        .leads-table td:nth-child(2){ font-weight:500; }
        .leads-table td:nth-child(3),
        .leads-table td:nth-child(4),
        .leads-table td:nth-child(5),
        .leads-table td:nth-child(7){
            font-family:var(--font-mono);
            font-variant-numeric:tabular-nums;
            font-size:13px;
            color:var(--text-muted);
        }
        .leads-table td:nth-child(4){ color:var(--text); font-weight:500; }
        .leads-table td:nth-child(5) strong{ color:var(--text); font-weight:600; }

        /* re-skin the badge classes the script assigns dynamically */
        .leads-table .badge{
            font-family:var(--font-body);
            font-weight:600;
            font-size:11.5px;
            letter-spacing:.02em;
            padding:5px 10px;
            border-radius:20px;
        }
        .leads-table .badge.bg-success{
            background:var(--teal-soft) !important;
            color:var(--teal) !important;
        }
        .leads-table .badge.bg-danger{
            background:var(--brick-soft) !important;
            color:var(--brick) !important;
        }

        .leads-table td[colspan]{
            text-align:center;
            padding:44px 20px;
            color:var(--text-faint);
            font-family:var(--font-body);
            font-size:13.5px;
        }

        @media (max-width: 992px){
            .stat-grid{ grid-template-columns:repeat(2,1fr); }
            #login-section{ flex-direction:column; }
            .auth-story{ padding:36px 28px; }
        }
        @media (max-width: 860px){
            .sidebar{ display:none; }
            .main-area{ padding:22px; }
        }
        @media (max-width: 620px){
            .stat-grid{ grid-template-columns:1fr 1fr; }
            .panel-head{ flex-direction:column; align-items:flex-start; }
            .filter-row{ width:100%; }
            .filter-row .form-select, .filter-row .form-control{ flex:1; width:auto !important; }
        }

        /* ============ rules engine panel ============ */
        .btn-add-rule{
            background:var(--teal);
            border:1px solid var(--teal);
            color:#fff;
            font-weight:600;
            font-size:13px;
            border-radius:8px;
            padding:7px 14px;
            transition:background .12s;
        }
        .btn-add-rule:hover{ background:#0B6F5C; color:#fff; }

        .leads-table code{
            font-family:var(--font-mono);
            font-size:12px;
            background:var(--paper);
            border:1px solid var(--line);
            color:var(--brand);
            padding:2px 7px;
            border-radius:6px;
        }

        .rule-action-btn{
            font-family:var(--font-body);
            font-size:12px;
            font-weight:600;
            border-radius:7px;
            padding:5px 11px;
            border:1px solid var(--line);
            background:var(--surface);
            transition:background .12s, border-color .12s, color .12s;
        }
        .editRuleBtn{ color:var(--brand); }
        .editRuleBtn:hover{ background:#EBEDF7; border-color:var(--brand); color:var(--brand); }
        .deleteRuleBtn{ color:var(--brick); margin-left:6px; }
        .deleteRuleBtn:hover{ background:var(--brick-soft); border-color:var(--brick); color:var(--brick); }

        /* ============ rule modal ============ */
        #ruleModal .modal-content{
            border:none;
            border-radius:14px;
            box-shadow:0 24px 48px -20px rgba(13,19,33,.3);
        }
        #ruleModal .modal-header{
            border-bottom:1px solid var(--line);
            padding:18px 22px;
        }
        #ruleModal .modal-title{
            font-family:var(--font-display);
            font-weight:600;
            font-size:17px;
            color:var(--text);
        }
        #ruleModal .modal-body{ padding:22px; }
        #ruleModal .form-control, #ruleModal .form-select{
            border:1px solid var(--line);
            border-radius:9px;
            padding:9px 12px;
            font-size:13.5px;
            background:var(--paper);
        }
        #ruleModal .form-control:focus, #ruleModal .form-select:focus{
            border-color:var(--brand);
            background:var(--surface);
            box-shadow:0 0 0 3px rgba(47,60,126,.10);
        }

        /* ============ pagination footer ============ */
        .table-footer{
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:14px 20px;
            border-top:1px solid var(--line);
            background:var(--surface);
            flex-wrap:wrap;
            gap:12px;
        }
        #pagination-info{
            font-family:var(--font-mono);
            font-size:12px;
            color:var(--text-faint);
        }
        .pagination-list{
            display:flex;
            align-items:center;
            gap:4px;
            list-style:none;
            padding:0;
            margin:0;
        }
        .pagination-list .page-item .page-link{
            display:flex;
            align-items:center;
            justify-content:center;
            min-width:30px;
            height:30px;
            padding:0 8px;
            border-radius:7px;
            border:1px solid var(--line);
            background:var(--surface);
            color:var(--text-muted);
            font-family:var(--font-mono);
            font-size:12.5px;
            font-weight:500;
            text-decoration:none;
            transition:background .12s, border-color .12s, color .12s;
        }
        .pagination-list .page-item .page-link:hover{
            background:var(--paper);
            border-color:var(--brand);
            color:var(--brand);
        }
        .pagination-list .page-item.active .page-link{
            background:var(--brand);
            border-color:var(--brand);
            color:#fff;
        }
        .pagination-list .page-item.disabled .page-link{
            opacity:.4;
            pointer-events:none;
        }
    </style>
</head>
<body>

<!-- Login Screen -->
<div id="login-section">
    <div class="auth-story">
        <div>
            <div class="brand-mark">
                <div class="glyph">MB</div>
                <div>
                    <div class="wordmark">MoneyBeing</div>
                    <span class="tagline">Lending Operations</span>
                </div>
            </div>
            <h1 style="margin-top:64px;">Infrastructure for confident lending decisions.</h1>
            <p class="lede">One pipeline for every lead — captured, scored, and decisioned against rules your team controls, not the engineering backlog.</p>
        </div>
        <div class="trust-row">
            <div class="item">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 1l6 2.5v4c0 4-2.6 6.6-6 7.5-3.4-.9-6-3.5-6-7.5v-4L8 1z" stroke="#8FE0CD" stroke-width="1.3" stroke-linejoin="round"/><path d="M5.5 8l1.8 1.8L10.8 6" stroke="#8FE0CD" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <div>
                    <div class="t">Configurable Rule Engine</div>
                    <div class="d">Eligibility criteria update without a code deploy.</div>
                </div>
            </div>
            <div class="item">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M2 12.5V3.5a1 1 0 011-1h6l4 4v6a1 1 0 01-1 1H3a1 1 0 01-1-1z" stroke="#8FE0CD" stroke-width="1.3" stroke-linejoin="round"/><path d="M9 2.5V6a1 1 0 001 1h3.5" stroke="#8FE0CD" stroke-width="1.3" stroke-linejoin="round"/><path d="M5 9h4M5 11h4" stroke="#8FE0CD" stroke-width="1.2" stroke-linecap="round"/></svg>
                <div>
                    <div class="t">Every decision, explainable</div>
                    <div class="d">Each approve / reject is traceable to the rule that fired.</div>
                </div>
            </div>
        </div>
    </div>

    <div class="auth-form-side">
        <div class="auth-card">
            <div class="lock-glyph">
                <svg width="17" height="17" viewBox="0 0 16 16" fill="none"><rect x="3" y="7" width="10" height="6.5" rx="1.4" stroke="#2F3C7E" stroke-width="1.3"/><path d="M5 7V5a3 3 0 016 0v2" stroke="#2F3C7E" stroke-width="1.3" stroke-linecap="round"/></svg>
            </div>
            <h4>Welcome back</h4>
            <div class="sub">Sign in to the MoneyBeing ops console.</div>

            <div id="login-error" class="alert alert-danger d-none"></div>
            <form id="loginForm">
                <div class="mb-3">
                    <label class="field-label">Email</label>
                    <input type="email" id="email" class="form-control" value="admin@moneybeing.com" required>
                </div>
                <div class="mb-3">
                    <label class="field-label">Password</label>
                    <input type="password" id="password" class="form-control" value="password123" required>
                </div>
                <button type="submit" class="btn btn-brand w-100">Sign in</button>
            </form>
            <div class="demo-note">Demo credentials are pre-filled for reviewer convenience.</div>
        </div>
    </div>
</div>

<!-- Dashboard Screen (Hidden until logged in) -->
<div id="dashboard-section" class="d-none">

    <aside class="sidebar">
        <div class="brand-mark">
            <div class="glyph">MB</div>
            <div>
                <div class="wordmark" style="font-size:16.5px;">MoneyBeing</div>
                <span class="tagline">Ops Console</span>
            </div>
        </div>

        <div class="nav-group-label">Workspace</div>
        <ul class="side-nav">
            <li><a href="javascript:void(0)" class="active">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><rect x="2" y="2" width="5" height="5" rx="1" stroke="currentColor" stroke-width="1.3"/><rect x="9" y="2" width="5" height="5" rx="1" stroke="currentColor" stroke-width="1.3"/><rect x="2" y="9" width="5" height="5" rx="1" stroke="currentColor" stroke-width="1.3"/><rect x="9" y="9" width="5" height="5" rx="1" stroke="currentColor" stroke-width="1.3"/></svg>
                Dashboard
            </a></li>
            <li><a href="javascript:void(0)" id="navLeadsBtn">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M2 4h12M2 8h12M2 12h8" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
                Leads
            </a></li>
            <li><a href="javascript:void(0)" id="navRulesBtn">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 1.5l1.2 2.5 2.7.4-2 1.9.5 2.7L8 7.7 5.6 9l.5-2.7-2-1.9 2.7-.4L8 1.5z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/></svg>
                Rules Engine
            </a></li>
            
        </ul>

        <!-- <div class="nav-group-label">Manage</div>
        <ul class="side-nav">
            <li><a href="javascript:void(0)">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="1.6" fill="currentColor"/><path d="M13 8.6c0 .2 0 .4-.03.6l1.2.94-1.2 2.06-1.44-.5c-.32.24-.68.44-1.06.58L10.2 14H7.8l-.27-1.66c-.38-.14-.74-.34-1.06-.58l-1.44.5-1.2-2.06 1.2-.94a4 4 0 010-1.2l-1.2-.94 1.2-2.06 1.44.5c.32-.24.68-.44 1.06-.58L7.8 2h2.4l.27 1.66c.38.14.74.34 1.06.58l1.44-.5 1.2 2.06-1.2.94c.02.2.03.4.03.6z" stroke="currentColor" stroke-width="1.1" stroke-linejoin="round"/></svg>
                Settings
            </a></li>
        </ul> -->

        <div class="sidebar-foot">
            <div class="status-pill"><span class="dot"></span> All systems operational</div>
            <div class="ver">v1.0.0 · ops-console</div>
        </div>
    </aside>

    <div class="main-area">
        <div class="topbar">
            <div>
                <div class="eyebrow" id="topbarEyebrow">Overview</div>
                <h2>Loan Pipeline</h2>
            </div>
            <div class="topbar-right">
                <span class="today-chip" id="todayChip"></span>
                <div class="admin-chip">
                    <div class="av">AD</div>
                    <span>Admin</span>
                </div>
                <button id="logoutBtn" class="btn btn-outline-danger">Logout</button>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="stat-grid">
            <div class="tile t-total">
                <div class="tile-top">
                    <div class="icon-box">
                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M2 4h12M2 8h12M2 12h8" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                    </div>
                </div>
                <h5 class="card-title">Total Leads</h5>
                <h2 id="stat-total">–</h2>
            </div>
            <div class="tile t-eligible">
                <div class="tile-top">
                    <div class="icon-box">
                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5l3 3 7-7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                </div>
                <h5 class="card-title">Eligible</h5>
                <h2 id="stat-eligible">–</h2>
            </div>
            <div class="tile t-rejected">
                <div class="tile-top">
                    <div class="icon-box">
                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M4 4l8 8M12 4l-8 8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                    </div>
                </div>
                <h5 class="card-title">Rejected</h5>
                <h2 id="stat-rejected">–</h2>
            </div>
            <div class="tile t-score">
                <div class="tile-top">
                    <div class="icon-box">
                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M2 12l3.2-4.4L8 10l5.5-7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                </div>
                <h5 class="card-title">Avg Credit Score</h5>
                <h2 id="stat-avg-score">–</h2>
            </div>
        </div>

        <!-- Leads Table -->
        <div class="panel" id="leads-panel">
            <div class="panel-head">
                <div>
                    <h5 class="mb-0" id="leadsPanelTitle">Recent Leads</h5>
                    <div class="sub" id="leadsPanelSub">Filtered results from the live lead pipeline</div>
                </div>
                <div class="filter-row">
                    <button id="exportBtn" class="btn btn-sm btn-outline-success" style="font-weight:600;">📥 Export CSV</button>
                    <select id="filterStatus" class="form-select form-select-sm" style="width: 150px;">
                        <option value="">All Statuses</option>
                        <option value="Eligible">Eligible</option>
                        <option value="Not Eligible">Not Eligible</option>
                    </select>
                    <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Search name/mobile..." style="width: 200px;">
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 leads-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Mobile</th>
                            <th>Loan Amount</th>
                            <th>Score</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody id="leadsTableBody">
                        <!-- Leads will be injected here via jQuery -->
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div id="pagination-info">Showing page 1 of 1</div>
                <nav>
                    <ul class="pagination-list" id="paginationLinks">
                        <!-- Buttons injected via jQuery -->
                    </ul>
                </nav>
            </div>
        </div>

        <!-- Rules Management Panel (Hidden by default) -->
        <div id="rules-panel" class="panel d-none" style="margin-top: 20px;">
            <div class="panel-head">
                <div>
                    <h5 class="mb-0">Configurable Business Rules</h5>
                    <div class="sub">Add, edit, or remove rules that instantly impact future loan evaluations</div>
                </div>
                <button class="btn btn-sm btn-add-rule" data-bs-toggle="modal" data-bs-target="#ruleModal" id="addRuleBtn">+ Add New Rule</button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 leads-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Rule Name</th>
                            <th>Field</th>
                            <th>Operator</th>
                            <th>Value</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="rulesTableBody">
                        <!-- Rules injected via jQuery -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Rule Modal for Add/Edit -->
<div class="modal fade" id="ruleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Business Rule</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="ruleForm">
                    <input type="hidden" id="ruleId">
                    <div class="mb-3">
                        <label class="field-label">Rule Name</label>
                        <input type="text" id="rule_name" class="form-control" placeholder="e.g., Minimum Income" required>
                    </div>
                    <div class="mb-3">
                        <label class="field-label">Field to Check</label>
                        <select id="field_to_check" class="form-select" required>
                            <option value="age">Age</option>
                            <option value="monthly_income">Monthly Income</option>
                            <option value="credit_score">Credit Score</option>
                            <option value="loan_to_value_ratio">Loan-to-Value Ratio</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="field-label">Operator</label>
                        <select id="operator" class="form-select" required>
                            <option value=">=">&gt;=</option>
                            <option value="<=">&lt;=</option>
                            <option value=">">&gt;</option>
                            <option value="<">&lt;</option>
                            <option value="==">==</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="field-label">Value</label>
                        <input type="number" step="any" id="rule_value" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-brand w-100">Save Rule</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
let authToken = localStorage.getItem('admin_token');
let currentPage = 1;

$(document).ready(function() {
    
    // Check if already logged in
    if(authToken) {
        showDashboard();
    }

    // Handle Login
    $('#loginForm').submit(function(e) {
        e.preventDefault();
        $('#login-error').addClass('d-none');
        
        $.ajax({
            url: '/api/login',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                email: $('#email').val(),
                password: $('#password').val()
            }),
            success: function(response) {
                authToken = response.token;
                localStorage.setItem('admin_token', authToken);
                showDashboard();
            },
            error: function() {
                $('#login-error').text('Invalid credentials.').removeClass('d-none');
            }
        });
    });

    // Handle Logout
    $('#logoutBtn').click(function() {
        localStorage.removeItem('admin_token');
        authToken = null;
        $('#dashboard-section').addClass('d-none');
        $('#login-section').removeClass('d-none');
    });

    // Handle Search and Filter
    $('#searchInput, #filterStatus').on('change keyup', function() {
        fetchLeads();
    });

    function showDashboard() {
        $('#login-section').addClass('d-none');
        $('#dashboard-section').removeClass('d-none');
        fetchLeads();
    }

    function fetchLeads(page = 1) {
        currentPage = page;
        let queryParams = [`page=${page}`];
        let search = $('#searchInput').val();
        let status = $('#filterStatus').val();

        if (search) queryParams.push(`search=${search}`);
        if (status) queryParams.push(`bre_status=${status}`);
        
        let url = '/api/leads?' + queryParams.join('&');

        $.ajax({
            url: url,
            type: 'GET',
            headers: {
                'Authorization': `Bearer ${authToken}`
            },
            success: function(response) {
                let paginatedData = response.data; // Full pagination object
                renderTable(paginatedData.data);
                updateStats(paginatedData.data);
                renderPagination(paginatedData);
            },
            error: function(xhr) {
                if(xhr.status === 401) $('#logoutBtn').click(); // Token expired
            }
        });
    }

    function renderTable(leads) {
        let html = '';
        if (leads.length === 0) {
            html = '<tr><td colspan="7" class="text-center py-4">No leads found.</td></tr>';
        } else {
            leads.forEach(lead => {
                let badgeClass = lead.bre_status === 'Eligible' ? 'bg-success' : 'bg-danger';
                html += `
                    <tr>
                        <td>#${lead.id}</td>
                        <td>${lead.full_name}</td>
                        <td>${lead.mobile_number}</td>
                        <td>₹${parseInt(lead.loan_amount_required).toLocaleString()}</td>
                        <td><strong>${lead.credit_score}</strong></td>
                        <td><span class="badge ${badgeClass}">${lead.bre_status}</span></td>
                        <td>${new Date(lead.created_at).toLocaleDateString()}</td>
                    </tr>
                `;
            });
        }
        $('#leadsTableBody').html(html);
    }

    function renderPagination(meta) {
        $('#pagination-info').text(`Showing ${meta.from || 0} to ${meta.to || 0} of ${meta.total} entries`);

        let linksHtml = '';
        meta.links.forEach(link => {
            let activeClass = link.active ? 'active' : '';
            let disabledClass = !link.url ? 'disabled' : '';

            // Clean up the label text
            let label = link.label.replace('&laquo;', '«').replace('&raquo;', '»');

            linksHtml += `
                <li class="page-item ${activeClass} ${disabledClass}">
                    <a class="page-link" href="#" data-page="${link.url ? new URL(link.url).searchParams.get('page') : ''}">${label}</a>
                </li>
            `;
        });
        $('#paginationLinks').html(linksHtml);
    }

    // Handle pagination click event
    $(document).on('click', '#paginationLinks .page-link', function(e) {
        e.preventDefault();
        let page = $(this).data('page');
        if (page) {
            fetchLeads(page);
        }
    });

    function updateStats(leads) {
        // Calculate basic stats for the current page of leads
        let total = leads.length;
        let eligible = leads.filter(l => l.bre_status === 'Eligible').length;
        let rejected = leads.filter(l => l.bre_status === 'Not Eligible').length;
        let avgScore = total > 0 ? Math.round(leads.reduce((sum, l) => sum + l.credit_score, 0) / total) : 0;

        $('#stat-total').text(total);
        $('#stat-eligible').text(eligible);
        $('#stat-rejected').text(rejected);
        $('#stat-avg-score').text(avgScore);
    }

    // cosmetic only — does not touch data fetching
    const d = new Date();
    document.getElementById('todayChip').textContent = d.toLocaleDateString(undefined, { weekday:'short', month:'short', day:'numeric' });

    // ===== Module 6: Business Rule Engine (BRE) Management =====

    // Toggle between Leads and Rules views
    let currentView = 'leads';

    $('#navRulesBtn').click(function() {
        currentView = 'rules';
        $('.side-nav a').removeClass('active');
        $(this).addClass('active');
        $('#topbarEyebrow').text('Configuration');
        $('.topbar h2').text('Business Rule Engine');
        $('.stat-grid').hide();
        $('#leads-panel').addClass('d-none');
        $('#rules-panel').removeClass('d-none');
        fetchRules();
    });

    // Dedicated "Leads" view — full table + pagination, no stat cards
    $('#navLeadsBtn').click(function() {
        currentView = 'leads-all';
        $('.side-nav a').removeClass('active');
        $(this).addClass('active');
        $('#topbarEyebrow').text('Leads');
        $('.topbar h2').text('All Leads');
        $('#leadsPanelTitle').text('All Leads');
        $('#leadsPanelSub').text('Every lead captured, in one searchable, paginated table');
        $('.stat-grid').hide();
        $('#rules-panel').addClass('d-none');
        $('#leads-panel').removeClass('d-none');
        fetchLeads();
    });

    // Switch back to leads when clicking Dashboard
    $('.side-nav a:first').click(function() {
        currentView = 'leads';
        $('.side-nav a').removeClass('active');
        $(this).addClass('active');
        $('#topbarEyebrow').text('Overview');
        $('.topbar h2').text('Loan Pipeline');
        $('#leadsPanelTitle').text('Recent Leads');
        $('#leadsPanelSub').text('Filtered results from the live lead pipeline');
        $('.stat-grid').show();
        $('#rules-panel').addClass('d-none');
        $('#leads-panel').removeClass('d-none');
        fetchLeads();
    });

    function fetchRules() {
        $.ajax({
            url: '/api/rules',
            type: 'GET',
            headers: { 'Authorization': `Bearer ${authToken}` },
            success: function(response) {
                let rules = response.data;
                let html = '';
                if(rules.length === 0) {
                    html = '<tr><td colspan="6" class="text-center py-4">No rules found.</td></tr>';
                } else {
                    rules.forEach(rule => {
                        html += `
                            <tr>
                                <td>#${rule.id}</td>
                                <td><strong>${rule.rule_name}</strong></td>
                                <td><code>${rule.field_to_check}</code></td>
                                <td><code>${rule.operator}</code></td>
                                <td><strong>${rule.value}</strong></td>
                                <td>
                                    <button class="rule-action-btn editRuleBtn" data-id="${rule.id}" data-name="${rule.rule_name}" data-field="${rule.field_to_check}" data-op="${rule.operator}" data-val="${rule.value}">Edit</button>
                                    <button class="rule-action-btn deleteRuleBtn" data-id="${rule.id}">Delete</button>
                                </td>
                            </tr>
                        `;
                    });
                }
                $('#rulesTableBody').html(html);
            }
        });
    }

    // Reset modal for adding
    $('#addRuleBtn').click(function() {
        $('#modalTitle').text('Add Business Rule');
        $('#ruleForm')[0].reset();
        $('#ruleId').val('');
    });

    // Edit rule button click
    $(document).on('click', '.editRuleBtn', function() {
        let id = $(this).data('id');
        $('#modalTitle').text('Edit Business Rule');
        $('#ruleId').val(id);
        $('#rule_name').val($(this).data('name'));
        $('#field_to_check').val($(this).data('field'));
        $('#operator').val($(this).data('op'));
        $('#rule_value').val($(this).data('val'));

        let modal = new bootstrap.Modal(document.getElementById('ruleModal'));
        modal.show();
    });

    // Handle Add/Edit Form Submit
    $('#ruleForm').submit(function(e) {
        e.preventDefault();
        let id = $('#ruleId').val();
        let url = id ? `/api/rules/${id}` : '/api/rules';
        let method = id ? 'PUT' : 'POST';

        let data = {
            rule_name: $('#rule_name').val(),
            field_to_check: $('#field_to_check').val(),
            operator: $('#operator').val(),
            value: $('#rule_value').val()
        };

        $.ajax({
            url: url,
            type: method,
            contentType: 'application/json',
            headers: { 'Authorization': `Bearer ${authToken}` },
            data: JSON.stringify(data),
            success: function() {
                $('#ruleModal').modal('hide');
                fetchRules();
            },
            error: function(xhr) {
                alert('Failed to save rule.');
            }
        });
    });

    // Handle Delete Rule
    $(document).on('click', '.deleteRuleBtn', function() {
        if(confirm('Are you sure you want to delete this rule?')) {
            let id = $(this).data('id');
            $.ajax({
                url: `/api/rules/${id}`,
                type: 'DELETE',
                headers: { 'Authorization': `Bearer ${authToken}` },
                success: function() {
                    fetchRules();
                }
            });
        }
    });

    // Handle Export Leads to Excel / CSV
$('#exportBtn').click(function() {
    $.ajax({
        url: '/api/leads/export',
        type: 'GET',
        headers: { 'Authorization': `Bearer ${authToken}` },
        xhrFields: { responseType: 'blob' },
        success: function(blob) {
            let link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = `leads_export_${new Date().toISOString().slice(0,10)}.csv`;
            link.click();
        },
        error: function() {
            alert('Failed to export leads.');
        }
    });
});
});
</script>

</body>
</html>