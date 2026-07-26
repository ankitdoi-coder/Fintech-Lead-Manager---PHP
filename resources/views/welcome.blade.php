<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MoneyBeing - Loan Application</title>
    <!-- Bootstrap CSS -->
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
            margin:0;
        }

        button:focus-visible, a:focus-visible, input:focus-visible, select:focus-visible{
            outline:2px solid var(--brand);
            outline-offset:2px;
        }
        @media (prefers-reduced-motion: reduce){
            *{ animation:none !important; transition:none !important; }
        }

        .brand-mark{ display:inline-flex; align-items:center; gap:11px; }
        .brand-mark .glyph{
            width:32px; height:32px; border-radius:9px;
            background:var(--teal); color:#08201B;
            font-family:var(--font-display); font-weight:700; font-size:13.5px;
            display:flex; align-items:center; justify-content:center; flex-shrink:0;
        }
        .brand-mark .wordmark{ font-family:var(--font-display); font-weight:600; font-size:16.5px; color:var(--text); }
        .brand-mark.on-dark .wordmark{ color:#F5F7FC; }
        .brand-mark .tagline{
            font-family:var(--font-mono); font-size:9.5px; letter-spacing:.13em;
            text-transform:uppercase; color:var(--text-faint); display:block; margin-top:1px;
        }
        .brand-mark.on-dark .tagline{ color:rgba(238,241,248,.45); }

        /* ============ top bar ============ */
        .topbar-public{
            display:flex; align-items:center; justify-content:space-between;
            padding:18px 44px;
            background:var(--surface);
            border-bottom:1px solid var(--line);
        }
        .secure-chip{
            font-family:var(--font-mono); font-size:11px; color:var(--text-faint);
            display:flex; align-items:center; gap:6px;
        }
        .secure-chip svg{ flex-shrink:0; }
        .top-actions{ display:flex; align-items:center; gap:22px; }
        .admin-link{
            font-size:13.5px; font-weight:600; color:var(--brand);
            border:1px solid var(--line); border-radius:20px;
            padding:7px 16px; text-decoration:none;
            transition:background .12s, border-color .12s;
        }
        .admin-link:hover{ background:var(--paper); border-color:var(--brand); }

        /* ============ hero band ============ */
        .hero-band{
            background:
                radial-gradient(circle at 85% 10%, rgba(255,255,255,0.06), transparent 45%),
                linear-gradient(155deg, var(--ink) 0%, var(--brand-strong) 130%);
            position:relative;
            overflow:hidden;
            padding:52px 44px 118px;
        }
        .hero-band::before{
            content:"";
            position:absolute; inset:0;
            background-image:
                linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px);
            background-size:40px 40px;
            mask-image:radial-gradient(ellipse at 30% 20%, rgba(0,0,0,.6), transparent 65%);
            pointer-events:none;
        }
        .hero-inner{ max-width:920px; margin:0 auto; position:relative; z-index:1; }
        .hero-band .eyebrow{
            font-family:var(--font-mono); font-size:11px; letter-spacing:.14em; text-transform:uppercase;
            color:#8FE0CD; margin-top:30px;
        }
        .hero-band h1{
            font-family:var(--font-display); font-weight:600;
            font-size:clamp(26px, 3.2vw, 36px); line-height:1.2; letter-spacing:-.01em;
            color:#F5F7FC; max-width:620px; margin:10px 0 0;
        }
        .hero-band .lede{
            font-size:14.5px; line-height:1.6; color:rgba(238,241,248,.65);
            max-width:560px; margin-top:12px;
        }
        .trust-row{ display:flex; gap:28px; margin-top:28px; flex-wrap:wrap; }
        .trust-row .item{ display:flex; align-items:center; gap:9px; }
        .trust-row .item .t{ font-size:13px; font-weight:500; color:rgba(238,241,248,.85); }

        /* ============ form panel ============ */
        .form-wrap{ max-width:920px; margin:-78px auto 60px; padding:0 24px; position:relative; z-index:2; }
        .form-panel{
            background:var(--surface);
            border:1px solid var(--line);
            border-radius:16px;
            box-shadow:0 24px 48px -20px rgba(13,19,33,.22);
            overflow:hidden;
        }
        .form-panel-head{
            padding:26px 34px 22px;
            border-bottom:1px solid var(--line);
        }
        .form-panel-head h4{
            font-family:var(--font-display); font-weight:600; font-size:20px;
            color:var(--text); margin:0 0 4px;
        }
        .form-panel-head .sub{ font-size:13px; color:var(--text-muted); }
        .form-panel-body{ padding:28px 34px 34px; }

        .section-label{
            font-family:var(--font-mono); font-size:11px; letter-spacing:.1em; text-transform:uppercase;
            color:var(--text-faint); font-weight:500;
            margin:26px 0 14px;
            padding-top:22px;
            border-top:1px solid var(--line-soft);
        }
        .section-label.first{ margin-top:0; padding-top:0; border-top:none; }

        .field-grid{
            display:grid;
            grid-template-columns:repeat(2, 1fr);
            gap:18px 20px;
        }
        .field-grid.three{ grid-template-columns:repeat(3, 1fr); }
        .field{ display:flex; flex-direction:column; }
        .field-label{
            font-size:12.5px; font-weight:600; color:var(--text); margin-bottom:6px;
        }
        .field-label .req{ color:var(--teal); margin-left:2px; }
        .field-hint{ font-size:11px; color:var(--text-faint); margin-top:4px; }

        .form-control, .form-select{
            border:1px solid var(--line);
            border-radius:9px;
            padding:10px 13px;
            font-size:14px;
            background:var(--paper);
            transition:border-color .15s, background .15s, box-shadow .15s;
        }
        .form-control:focus, .form-select:focus{
            border-color:var(--brand);
            background:var(--surface);
            box-shadow:0 0 0 3px rgba(47,60,126,.10);
        }
        .amount-field{ position:relative; }
        .amount-field .form-control{ padding-left:28px; }
        .amount-field .curr{
            position:absolute; left:12px; top:50%; transform:translateY(-50%);
            font-family:var(--font-mono); font-size:13px; color:var(--text-faint);
            pointer-events:none;
        }

        #alert-box.d-none{ display:none; }
        #alert-box{
            border-radius:10px;
            padding:14px 16px;
            font-size:13.5px;
            line-height:1.6;
            margin-bottom:22px;
            border:1px solid transparent;
        }
        #alert-box.alert-success{
            background:var(--teal-soft); color:#0B5C4C; border-color:rgba(15,140,116,.25);
        }
        #alert-box.alert-danger{
            background:var(--brick-soft); color:var(--brick); border-color:rgba(175,59,73,.25);
        }

        .consent-block{
            margin-top:24px;
            padding:14px 16px;
            background:var(--paper);
            border:1px solid var(--line);
            border-radius:10px;
        }
        .consent-block .form-check{
            display:flex;
            align-items:flex-start;
            gap:10px;
            padding-left:0;
            min-height:0;
        }
        .consent-block .form-check-input{
            margin-top:2px;
            width:16px; height:16px;
            border:1.5px solid var(--text-faint);
            border-radius:4px;
            flex-shrink:0;
        }
        .consent-block .form-check-input:checked{
            background-color:var(--teal);
            border-color:var(--teal);
        }
        .consent-block .form-check-input:focus{
            border-color:var(--brand);
            box-shadow:0 0 0 3px rgba(47,60,126,.10);
        }
        .consent-block .form-check-label{
            font-size:12.5px;
            line-height:1.55;
            color:var(--text-muted);
        }

        #submitBtn{
            background:var(--brand);
            border:1px solid var(--brand);
            border-radius:10px;
            font-weight:600;
            font-size:15px;
            padding:13px;
            margin-top:30px;
            transition:background .15s, transform .1s, opacity .15s;
        }
        #submitBtn:hover:not(:disabled){ background:var(--brand-strong); border-color:var(--brand-strong); }
        #submitBtn:active:not(:disabled){ transform:translateY(1px); }
        #submitBtn:disabled{ opacity:.65; cursor:progress; }

        .form-foot-note{
            text-align:center; font-size:11.5px; color:var(--text-faint);
            margin-top:16px;
        }

        .site-footer{
            text-align:center; font-size:12px; color:var(--text-faint);
            padding:0 24px 40px;
        }

        @media (max-width: 760px){
            .topbar-public{ padding:14px 20px; }
            .hero-band{ padding:34px 20px 96px; }
            .field-grid, .field-grid.three{ grid-template-columns:1fr; }
            .form-panel-head, .form-panel-body{ padding-left:22px; padding-right:22px; }
            .top-actions .secure-chip{ display:none; }
        }
    </style>
</head>
<body>

<header class="topbar-public">
    <div class="brand-mark">
        <div class="glyph">MB</div>
        <div>
            <div class="wordmark">MoneyBeing</div>
            <span class="tagline">Lending, made explainable</span>
        </div>
    </div>
    <div class="top-actions">
        <span class="secure-chip">
            <svg width="13" height="13" viewBox="0 0 16 16" fill="none"><rect x="3" y="7" width="10" height="6.5" rx="1.4" stroke="#8C93A3" stroke-width="1.3"/><path d="M5 7V5a3 3 0 016 0v2" stroke="#8C93A3" stroke-width="1.3" stroke-linecap="round"/></svg>
            256-bit encrypted form
        </span>
        <a href="/admin" class="admin-link">Admin Login</a>
    </div>
</header>

<section class="hero-band">
    <div class="hero-inner">
        <div class="eyebrow">Loan Application</div>
        <h1>Get a lending decision without the paperwork chase.</h1>
        <p class="lede">Tell us about yourself and the loan you need. Our system checks eligibility instantly against transparent, up-to-date lending rules — no guesswork, no waiting on a callback.</p>
        <div class="trust-row">
            <div class="item">
                <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5l3 3 7-7" stroke="#8FE0CD" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span class="t">Instant eligibility check</span>
            </div>
            <div class="item">
                <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M8 1l6 2.5v4c0 4-2.6 6.6-6 7.5-3.4-.9-6-3.5-6-7.5v-4L8 1z" stroke="#8FE0CD" stroke-width="1.3" stroke-linejoin="round"/></svg>
                <span class="t">Every decision is explainable</span>
            </div>
            <div class="item">
                <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="6" stroke="#8FE0CD" stroke-width="1.3"/><path d="M8 5v3l2 1.5" stroke="#8FE0CD" stroke-width="1.3" stroke-linecap="round"/></svg>
                <span class="t">Takes about 3 minutes</span>
            </div>
        </div>
    </div>
</section>

<div class="form-wrap">
    <div class="form-panel">
        <div class="form-panel-head">
            <h4>Apply for a loan</h4>
            <div class="sub">Fields marked <span style="color:var(--teal); font-weight:600;">*</span> are required. Your details are used only to assess this application.</div>
        </div>
        <div class="form-panel-body">

            <div id="alert-box" class="alert d-none"></div>

            <form id="loanForm">

                <div class="section-label first">Personal details</div>
                <div class="field-grid">
                    <div class="field">
                        <label class="field-label">Full Name<span class="req">*</span></label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    <div class="field">
                        <label class="field-label">Mobile Number<span class="req">*</span></label>
                        <input type="text" name="mobile_number" class="form-control" maxlength="15" required>
                    </div>
                    <div class="field">
                        <label class="field-label">Email ID<span class="req">*</span></label>
                        <input type="email" name="email_id" class="form-control" required>
                    </div>
                    <div class="field">
                        <label class="field-label">Date of Birth<span class="req">*</span></label>
                        <input type="date" name="date_of_birth" class="form-control" required>
                    </div>
                    <div class="field">
                        <label class="field-label">City<span class="req">*</span></label>
                        <input type="text" name="city" class="form-control" required>
                    </div>
                    <div class="field">
                        <label class="field-label">Pincode<span class="req">*</span></label>
                        <input type="text" name="pincode" class="form-control" maxlength="10" required>
                    </div>
                </div>

                <div class="section-label">Loan details</div>
                <div class="field-grid">
                    <div class="field">
                        <label class="field-label">Loan Type<span class="req">*</span></label>
                        <select name="loan_type" class="form-select" required>
                            <option value="Home Loan">Home Loan</option>
                            <option value="LAP">LAP</option>
                        </select>
                    </div>
                    <div class="field">
                        <label class="field-label">Employment Type<span class="req">*</span></label>
                        <select name="employment_type" class="form-select" required>
                            <option value="Salaried">Salaried</option>
                            <option value="Self Employed">Self Employed</option>
                        </select>
                    </div>
                </div>

                <div class="field-grid three" style="margin-top:18px;">
                    <div class="field">
                        <label class="field-label">Monthly Income<span class="req">*</span></label>
                        <div class="amount-field">
                            <span class="curr">₹</span>
                            <input type="number" name="monthly_income" class="form-control" required>
                        </div>
                    </div>
                    <div class="field">
                        <label class="field-label">Loan Amount<span class="req">*</span></label>
                        <div class="amount-field">
                            <span class="curr">₹</span>
                            <input type="number" name="loan_amount_required" class="form-control" required>
                        </div>
                    </div>
                    <div class="field">
                        <label class="field-label">Property Value<span class="req">*</span></label>
                        <div class="amount-field">
                            <span class="curr">₹</span>
                            <input type="number" name="property_value" class="form-control" required>
                        </div>
                    </div>
                </div>

                <!-- Mandatory Consent Checkbox -->
                <div class="consent-block">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="consent" name="consent" required>
                        <label class="form-check-label" for="consent">
                            I consent that my information will be shared with lending partners for loan processing. *
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100" id="submitBtn">Submit Application</button>
                <div class="form-foot-note">By submitting, you'll receive an instant eligibility decision based on our current lending rules.</div>
            </form>
        </div>
    </div>
</div>

<div class="site-footer">© MoneyBeing · Lending Operations</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    $('#loanForm').submit(function(e) {
        e.preventDefault(); 
        
        $('#submitBtn').prop('disabled', true).text('Processing...');
        $('#alert-box').addClass('d-none').removeClass('alert-success alert-danger').html('');

        let formData = {};
        $(this).serializeArray().forEach(function(item) {
            formData[item.name] = item.value;
        });

        $.ajax({
            url: '/api/leads',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(formData),
            success: function(response) {
                let msg = `<strong>Success!</strong> Application submitted. <br> 
                           Credit Score: ${response.credit_score} <br> 
                           Status: ${response.bre_status}`;
                
                if(response.bre_status === 'Not Eligible') {
                    msg += `<br> <small>Reasons: ${response.rejection_reasons.join(', ')}</small>`;
                }

                $('#alert-box').html(msg).addClass('alert-success').removeClass('d-none');
                $('#loanForm')[0].reset(); 
            },
            error: function(xhr) {
                let errorMsg = 'An error occurred.';
                if(xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                $('#alert-box').html(`<strong>Error:</strong> ${errorMsg}`).addClass('alert-danger').removeClass('d-none');
            },
            complete: function() {
                $('#submitBtn').prop('disabled', false).text('Submit Application');
            }
        });
    });
});
</script>

</body>
</html>