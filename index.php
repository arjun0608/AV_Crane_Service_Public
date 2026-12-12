
<?php
$invoice = "CR-" . date("Ymd-His");
$logoBase64 = "av_crane_services_logo_hd_transparent.png";
$logoBase65 = "ace_crane_hd_transparent.png";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>AV Crane Services | Billing Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box}
:root{
 --page:#f3f6fc;--surface:#fff;--soft:#f7f9ff;--alt:#eef3ff;
 --ink:#17213b;--muted:#74809a;--line:#e4e9f3;
 --accent:#5267f2;--accent2:#8a5cf6;--accent-soft:#edf0ff;
 --danger:#e45c70;--shadow:0 14px 38px rgba(35,49,92,.07);
 --field:#fff;--field-ink:#17213b;
}
body{
 margin:0;font-family:'Inter',sans-serif;color:var(--ink);
 background:radial-gradient(ellipse at 8% 0%,rgba(82,103,242,.10),transparent 34%),
 radial-gradient(ellipse at 95% 8%,rgba(138,92,246,.09),transparent 28%),var(--page);
 -webkit-font-smoothing:antialiased;transition:background .25s,color .25s
}
body[data-theme="dark"]{
 --page:#0c1222;--surface:#151e32;--soft:#1a2640;--alt:#26334e;
 --ink:#edf2ff;--muted:#9aa8c4;--line:#2b3853;
 --accent:#8b9aff;--accent2:#b18aff;--accent-soft:#26345d;
 --shadow:0 14px 38px rgba(0,0,0,.22);--field:#111a2c;--field-ink:#edf2ff;
}
.layout{display:flex;min-height:100vh}
.main{flex:1;padding:34px 42px 55px;max-width:1500px;margin:0 auto}
.God{color:var(--muted);font-size:12px;letter-spacing:2px;margin:0 0 15px}

/* HEADER */
.header{
 display:flex;justify-content:space-between;align-items:center;gap:20px;
 margin-bottom:28px;padding:26px 30px;position:relative;overflow:hidden;
 color:white;border-radius:22px;
 background:linear-gradient(115deg,#202d59 0%,#354c9b 55%,#6856c9 100%);
 border:1px solid rgba(255,255,255,.16);
 box-shadow:0 18px 45px rgba(37,53,111,.22)
}
.header:after{
 content:"";position:absolute;width:300px;height:300px;
 border:1px solid rgba(255,255,255,.13);border-radius:50%;
 right:17%;top:-205px;
 box-shadow:0 0 0 32px rgba(255,255,255,.035),0 0 0 68px rgba(255,255,255,.025);
 pointer-events:none
}
.header-left,.header-buttons{position:relative;z-index:1}
.header-left{display:flex;align-items:center;gap:18px}
.brand-logo{
 width:92px;height:92px;object-fit:contain;padding:8px;
 background:rgba(255,255,255,.96);border-radius:18px;
 box-shadow:0 8px 24px rgba(0,0,0,.15)
}
.header h1{margin:0;color:#fff;font-size:clamp(22px,2.5vw,30px);font-weight:800;letter-spacing:-.8px}
.header p{margin:7px 0 0;color:rgba(255,255,255,.75);font-size:13px}
.header-buttons{display:flex;gap:9px;flex-wrap:wrap}
.header-buttons button{border-radius:11px;padding:12px 16px}
.header-buttons .light{
 background:rgba(255,255,255,.13);border:1px solid rgba(255,255,255,.25);color:#fff
}
.header-buttons .blue{background:#fff;color:#3448ae;box-shadow:0 7px 18px rgba(0,0,0,.14)}
.theme-toggle{min-width:116px}

/* GENERAL PANELS */
.card{
 background:var(--surface);border:1px solid var(--line);
 border-radius:19px;padding:25px 27px;margin-bottom:22px;
 box-shadow:var(--shadow);transition:background .25s,border-color .25s
}
.title{
 font-size:16px;font-weight:700;color:var(--ink);
 margin-bottom:22px;display:flex;align-items:center;gap:8px
}
.title:before{
 content:"";display:inline-block;width:5px;height:19px;border-radius:8px;
 background:linear-gradient(180deg,var(--accent),var(--accent2));margin-right:4px
}
.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.field{margin-bottom:0}
label{
 display:block;font-size:10px;color:var(--muted);margin-bottom:7px;
 font-weight:700;text-transform:uppercase;letter-spacing:.8px
}
input,select{
 padding:12px 14px;border:1px solid var(--line);border-radius:10px;
 width:100%;font-size:14px;background:var(--field);color:var(--field-ink);
 min-height:44px;transition:all .2s
}
input:focus,select:focus{
 outline:none;border-color:var(--accent);box-shadow:0 0 0 4px rgba(82,103,242,.12)
}
input:disabled{background:var(--alt);color:var(--muted);cursor:not-allowed;border-color:var(--line)}
.discount-controls{display:grid;grid-template-columns:.85fr 1.15fr;gap:8px}
button{
 border:none;padding:11px 18px;border-radius:10px;cursor:pointer;
 font-weight:600;font-size:14px;transition:all .2s
}
button:hover{filter:brightness(.96);transform:translateY(-1px)}
.blue{
 background:linear-gradient(110deg,var(--accent),var(--accent2));
 color:white;box-shadow:0 7px 18px rgba(82,103,242,.22)
}
.light,.gray{background:var(--soft);color:var(--ink);border:1px solid var(--line)}
.red{background:rgba(228,92,112,.10);color:var(--danger);border:1px solid rgba(228,92,112,.16);padding:8px 12px;font-size:12px}
.gray{padding:8px 12px;font-size:12px}

/* DASHBOARD STAT CARDS */
.stats{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:14px;margin:0 0 22px}
.stat{
 position:relative;overflow:hidden;min-width:0;background:var(--surface);
 border:1px solid var(--line);border-radius:17px;padding:19px 18px;box-shadow:var(--shadow)
}
.stat:after{
 content:"";position:absolute;width:72px;height:72px;border-radius:50%;
 right:-27px;top:-27px;background:var(--accent-soft)
}
.stat:nth-child(2):after{background:rgba(14,159,120,.10)}
.stat:nth-child(3):after{background:rgba(245,158,11,.12)}
.stat:nth-child(4):after{background:rgba(138,92,246,.12)}
.stat:nth-child(5):after{background:rgba(14,159,120,.12)}
.stat span{position:relative;z-index:1;color:var(--muted);font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.75px}
.stat h2{
 position:relative;z-index:1;color:var(--ink);font-size:clamp(18px,2vw,24px);
 letter-spacing:-.7px;margin:12px 0 0;overflow-wrap:anywhere
}

/* WORK ENTRY CARDS */
.work-card{
 border:1px solid var(--line);padding:18px;border-radius:15px;
 margin-bottom:13px;background:var(--soft);transition:all .2s
}
.work-card:hover{border-color:rgba(82,103,242,.45);box-shadow:0 9px 22px rgba(40,55,110,.07)}
.work-head{
 display:flex;justify-content:space-between;align-items:center;gap:12px;
 margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid var(--line)
}
.work-head strong{color:var(--accent);font-size:14px}
.work-actions{display:flex;gap:6px;align-items:center}
.work-grid{display:grid;grid-template-columns:1.1fr 1.3fr 1fr 1.2fr .9fr;gap:15px}
.work-amount{
 background:var(--accent-soft);padding:12px 16px;border-radius:10px;
 margin-top:16px;text-align:right;font-weight:700;color:var(--accent);
 font-size:13px;border:1px solid rgba(82,103,242,.13)
}
#entries:empty:after{
 content:"No work entries yet. Add your first entry below.";
 display:block;color:var(--muted);padding:24px;text-align:center;
 border:1px dashed var(--line);border-radius:12px
}

/* PAYMENT SUMMARY */
.payment-layout{display:grid;grid-template-columns:minmax(0,1fr) 380px;gap:24px;align-items:start}
.payment-inputs{display:grid;grid-template-columns:1fr;gap:16px;max-width:380px}
.summary{display:flex;justify-content:flex-end}
.summary-box{
 width:100%;border:1px solid var(--line);border-radius:15px;overflow:hidden;
 background:var(--surface);box-shadow:var(--shadow)
}
.sumrow{
 display:flex;justify-content:space-between;gap:12px;padding:14px 18px;
 border-bottom:1px solid var(--line);font-size:14px;color:var(--muted)
}
.sumrow strong{color:var(--ink)}
.final{
 background:linear-gradient(110deg,#263a83,#5c56c5);
 font-size:16px;font-weight:bold;color:#fff;border:0
}
.final strong{color:#fff}

/* PRINT INVOICE */
.print-invoice{display:none;background:white;color:#0f172a;font-family:'Inter',sans-serif}
.invoice-header{display:flex;justify-content:space-between;align-items:flex-start;padding-bottom:24px;border-bottom:2px solid #0f172a}
.invoice-brand-group{display:flex;align-items:flex-start;gap:15px}
.invoice-logo{width:15vh;height:15vh;object-fit:contain}
.invoice-crane-logo-container{margin-top:15px;margin-bottom:10px}
.invoice-crane-logo{width:100%;max-width:260px;height:auto;object-fit:contain;display:block}
.invoice-brand{font-size:22px;font-weight:800;color:#0f172a;margin-bottom:6px;margin-top:20px}
.invoice-company-details{color:#64748b;font-size:11px;line-height:1.6}
.invoice-heading{text-align:right}
.invoice-heading h1{font-size:32px;letter-spacing:2px;color:#2563eb;margin:0 0 8px;font-weight:800}
.invoice-badge{display:inline-block;background:#eff6ff;color:#2563eb;padding:6px 10px;font-size:9px;font-weight:700;letter-spacing:1px;border-radius:4px}
.invoice-meta{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;background:#f8fafc;border:1px solid #e2e8f0;padding:16px;border-radius:10px;margin-top:24px}
.invoice-meta span,.invoice-customer span{display:block;font-size:9px;letter-spacing:.5px;color:#64748b;margin-bottom:4px;font-weight:700;text-transform:uppercase}
.invoice-meta strong{font-size:12px;color:#0f172a}
.invoice-customer{margin:24px 0}
.invoice-customer h2{margin:0;font-size:18px;color:#0f172a}
.invoice-table{width:100%;border-collapse:collapse;margin-top:16px;font-size:11px}
.invoice-table th{background:#0f172a;color:white;padding:10px;text-align:left;font-weight:600}
.invoice-table td{padding:11px 10px;border-bottom:1px solid #e2e8f0;color:#334155}
.invoice-table tbody tr{break-inside:avoid;page-break-inside:avoid}
.invoice-table tbody tr:nth-child(even){background:#f8fafc}
.invoice-table .right{text-align:right}
.invoice-bottom{display:grid;grid-template-columns:1fr 280px;gap:24px;margin-top:24px;align-items:start;break-inside:avoid;page-break-inside:avoid}
.invoice-thanks h3{color:#0f172a;font-size:15px;margin:0 0 6px}
.invoice-thanks p{color:#64748b;font-size:11px;line-height:1.5}
.invoice-totals{border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;background:white}
.invoice-totals>div{display:flex;justify-content:space-between;padding:10px 14px;border-bottom:1px solid #f1f5f9;gap:10px}
.invoice-totals>div:last-child{border:0}
.invoice-totals span{color:#64748b;font-size:11px}
.invoice-totals strong{color:#0f172a;font-size:11px;white-space:nowrap}
.invoice-totals .advance{color:#16a34a}
.invoice-totals .balance{background:#0f172a;color:white;padding:14px}
.invoice-totals .balance span,.invoice-totals .balance strong{color:white;font-size:14px;font-weight:700}
.invoice-footer{display:flex;justify-content:space-between;align-items:flex-end;margin-top:35px;padding-top:16px;border-top:1px solid #e2e8f0;color:#64748b;font-size:10px;break-inside:avoid;page-break-inside:avoid}
.signature{text-align:center;min-width:140px;color:#0f172a;font-size:11px}
.signature div{border-top:1px solid #94a3b8;margin-bottom:6px;margin-top:35px}

/* RESPONSIVE */
@media(max-width:1100px){
 .main{padding:24px}.grid{grid-template-columns:1fr 1fr}
 .stats{grid-template-columns:repeat(3,1fr)}
 .work-grid{grid-template-columns:1fr 1fr}
 .payment-layout{grid-template-columns:1fr}
 .payment-inputs{max-width:100%;grid-template-columns:1fr 1fr}
 .summary-box{margin-top:0}
}
@media(max-width:650px){
 .main{padding:14px}
 .header{flex-direction:column;align-items:flex-start;gap:15px;padding:20px;border-radius:17px}
 .header-left{gap:13px}.brand-logo{width:68px;height:68px}
 .header-buttons{display:grid;grid-template-columns:1fr 1fr;width:100%}
 .header-buttons .blue{grid-column:1/-1}
 .grid,.work-grid{grid-template-columns:1fr}
 .stats{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
 .stat{padding:15px}.card{padding:19px 16px}
 .work-actions{flex-wrap:wrap;justify-content:flex-end}
 .work-actions button{padding:7px 9px}
 .payment-inputs{grid-template-columns:1fr}
}
@media print{
 body,body[data-theme="dark"]{background:white!important;color:#0f172a!important}
 .layout{display:block!important}
 .sidebar,.header,.main>.card:not(#printInvoice),.stats,.footer,.God{display:none!important}
 .main{padding:0!important;max-width:none!important}
 .print-invoice{display:block!important;background:white!important;color:#0f172a!important}
 .invoice-table th{background:#0f172a!important;color:white!important;print-color-adjust:exact;-webkit-print-color-adjust:exact}
 .invoice-totals .balance{background:#0f172a!important;print-color-adjust:exact;-webkit-print-color-adjust:exact}
 @page{size:A4;margin:10mm;margin-top:8mm;
  @bottom-right{content:counter(page) " / " counter(pages);font-family:'Inter',sans-serif;font-size:10px;color:#64748b}
 }
}

/* PREMIUM DASHBOARD POLISH */
:root{--radius-xl:24px}
html{scroll-behavior:smooth}
body{background-attachment:fixed}
.main{max-width:1600px}
.header{
 min-height:176px;padding:30px 34px;border-radius:26px;
 background:linear-gradient(115deg,#111c3e 0%,#263f83 42%,#6254c7 100%);
 box-shadow:0 22px 55px rgba(37,53,111,.25),inset 0 1px 0 rgba(255,255,255,.2)
}
.header:before{
 content:"";position:absolute;inset:0;opacity:.13;pointer-events:none;
 background-image:linear-gradient(rgba(255,255,255,.2) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.2) 1px,transparent 1px);
 background-size:34px 34px;mask-image:linear-gradient(90deg,black,transparent 85%)
}
.header:after{width:360px;height:360px;right:9%;top:-235px;box-shadow:0 0 0 38px rgba(255,255,255,.035),0 0 0 82px rgba(255,255,255,.025),0 0 0 126px rgba(255,255,255,.018)}
.header-left{gap:20px}
.brand-logo{width:100px;height:100px;border-radius:23px;padding:9px;border:1px solid rgba(255,255,255,.7);box-shadow:0 12px 30px rgba(0,0,0,.22)}
.header h1{font-size:clamp(25px,3vw,35px);letter-spacing:-1.2px}
.header p{display:flex;align-items:center;gap:9px;font-size:12px;letter-spacing:.35px}
.header p:before{content:"";width:8px;height:8px;border-radius:50%;background:#5ef0b1;box-shadow:0 0 0 4px rgba(94,240,177,.15)}
.header-buttons button{min-height:44px;font-size:12px;letter-spacing:.1px}
.header-buttons .blue{font-weight:800}
.card{border-radius:22px;padding:27px 29px;position:relative;overflow:hidden}
.card:before{content:"";position:absolute;left:0;top:0;width:100%;height:3px;background:linear-gradient(90deg,var(--accent),var(--accent2),transparent 85%);opacity:.7}
.title{font-size:17px;letter-spacing:-.35px;margin-bottom:24px}
.title:before{height:22px;width:6px;border-radius:10px}
label{font-size:10px;letter-spacing:1px}
input,select{border-radius:12px;min-height:47px;font-size:13px}
input:hover,select:hover{border-color:rgba(82,103,242,.45)}
button{border-radius:12px}
.blue{background:linear-gradient(115deg,#4c63ee,#8057e8);box-shadow:0 8px 20px rgba(82,103,242,.25)}
.blue:hover{box-shadow:0 11px 25px rgba(82,103,242,.32);filter:brightness(1.04)}
.stats{gap:16px}
.stat{border-radius:20px;padding:20px 19px 22px;min-height:124px;transition:transform .22s,box-shadow .22s,border-color .22s}
.stat:hover{transform:translateY(-4px);box-shadow:0 18px 35px rgba(35,49,92,.12);border-color:rgba(82,103,242,.3)}
.stat:after{width:94px;height:94px;right:-32px;top:-32px}
.stat:before{position:absolute;right:17px;top:15px;z-index:1;font-size:19px;opacity:.8}
.stat:nth-child(1):before{content:"▦";color:var(--accent)}
.stat:nth-child(2):before{content:"◷";color:#0e9f78}
.stat:nth-child(3):before{content:"☀";color:#d99a21}
.stat:nth-child(4):before{content:"☾";color:#9b75ed}
.stat:nth-child(5):before{content:"₹";color:#0e9f78;font-weight:800}
.stat span{font-size:9px;letter-spacing:1px}
.stat h2{font-size:clamp(20px,2.1vw,26px);margin-top:17px;font-weight:800;letter-spacing:-1px}
.work-card{border-radius:18px;padding:20px;background:linear-gradient(145deg,var(--soft),var(--surface));position:relative}
.work-head{padding-bottom:14px}
.work-head strong{display:flex;align-items:center;gap:9px;font-size:13px;letter-spacing:.2px}
.work-head strong:before{content:"";display:inline-block;width:8px;height:8px;border-radius:50%;background:var(--accent);box-shadow:0 0 0 4px var(--accent-soft)}
.work-actions button{font-size:11px;border-radius:9px}
.work-amount{border-radius:12px;font-size:12px;padding:14px 16px;background:linear-gradient(100deg,var(--accent-soft),var(--soft));display:flex;justify-content:flex-end;gap:5px;flex-wrap:wrap}
#entries:empty:after{padding:35px 20px;background:linear-gradient(135deg,var(--soft),var(--surface));font-size:13px;border-radius:16px}
#entries:not(:empty){counter-reset:workitem}
#entries .work-card{counter-increment:workitem}
#entries .work-head strong:after{content:"#" counter(workitem);font-size:10px;color:var(--muted);background:var(--alt);padding:4px 7px;border-radius:6px}
.payment-layout{gap:30px}
.payment-inputs .field{background:var(--soft);padding:17px;border:1px solid var(--line);border-radius:15px}
.summary-box{border-radius:18px}
.sumrow{padding:15px 19px;font-size:13px}
.sumrow.final{padding:18px 19px;background:linear-gradient(110deg,#233879,#6253c8);font-size:15px}
.sumrow.final strong{font-size:19px;letter-spacing:-.4px}
.God{letter-spacing:3px;font-weight:600}
@media(max-width:1100px){.header{min-height:0}.stat{min-height:112px}}
@media(max-width:650px){
 .header{padding:21px;border-radius:20px}.brand-logo{width:72px;height:72px;border-radius:17px}
 .header h1{font-size:23px}.header p{font-size:10px}
 .card{padding:20px 16px;border-radius:18px}.stat{min-height:105px;padding:15px 13px;border-radius:16px}
 .stat h2{font-size:19px}.stat:before{right:12px;top:12px;font-size:16px}
 .work-card{padding:15px;border-radius:15px}.work-amount{justify-content:flex-start}
}
@media(prefers-reduced-motion:reduce){*,*:before,*:after{scroll-behavior:auto!important;transition:none!important;animation:none!important}}

/* SIGNATURE EDITION — refined visual system */
:root{
 --accent:#315eea;--accent2:#7854e8;--accent-soft:#edf2ff;
 --page:#f4f6fb;--surface:#ffffff;--soft:#f8faff;--alt:#edf1f8;
 --ink:#17233d;--muted:#78849b;--line:#e5eaf3;
 --shadow:0 12px 34px rgba(29,45,83,.065);
}
body[data-theme="dark"]{
 --page:#090f1d;--surface:#121c2f;--soft:#17243a;--alt:#22314b;
 --ink:#edf3ff;--muted:#9aa9c2;--line:#293852;
 --accent:#8ba5ff;--accent2:#b18aff;--accent-soft:#24375f;
 --shadow:0 16px 38px rgba(0,0,0,.24);
}
body{background-image:radial-gradient(ellipse at 12% 0%,rgba(49,94,234,.10),transparent 31%),radial-gradient(ellipse at 95% 16%,rgba(120,84,232,.09),transparent 29%),linear-gradient(180deg,var(--page),var(--page));}
.main{padding-top:28px}
.God{font-size:11px;margin-bottom:12px;color:var(--muted);opacity:.9}
.header{isolation:isolate;min-height:190px;border:1px solid rgba(255,255,255,.17);background:linear-gradient(118deg,#101b38 0%,#1e3975 46%,#5147a8 100%);box-shadow:0 24px 58px rgba(31,48,103,.24),inset 0 1px 0 rgba(255,255,255,.18)}
.header:before{z-index:-1;opacity:.18;background-image:radial-gradient(rgba(255,255,255,.7) .7px,transparent .7px);background-size:17px 17px;mask-image:linear-gradient(90deg,black,transparent 78%)}
.header:after{z-index:-1;right:4%;top:-245px;width:430px;height:430px;border-color:rgba(255,255,255,.15);box-shadow:0 0 0 45px rgba(255,255,255,.035),0 0 0 95px rgba(255,255,255,.025),0 0 0 145px rgba(255,255,255,.018)}
.brand-logo{width:106px;height:106px;border-radius:25px;padding:10px;box-shadow:0 15px 35px rgba(0,0,0,.24);}
.header h1{font-size:clamp(27px,3.2vw,39px);letter-spacing:-1.55px;text-shadow:0 2px 15px rgba(0,0,0,.12)}
.header p{font-size:12px;color:rgba(255,255,255,.82);letter-spacing:.55px}
.header-buttons{gap:10px}
.header-buttons button{min-height:46px;padding:0 17px;border-radius:13px;box-shadow:0 7px 18px rgba(0,0,0,.10)}
.header-buttons .light{background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.22);backdrop-filter:blur(10px)}
.header-buttons .blue{background:linear-gradient(135deg,#fff,#edf1ff);color:#263d91}
.card{border:1px solid color-mix(in srgb,var(--line) 85%,transparent);box-shadow:0 10px 30px rgba(31,48,87,.045),0 2px 7px rgba(31,48,87,.025);padding:29px 31px;border-radius:21px;}
.card:before{height:2px;opacity:.48}
.card:hover{box-shadow:0 16px 38px rgba(31,48,87,.075),0 3px 9px rgba(31,48,87,.025)}
.title{font-size:16px;font-weight:800;letter-spacing:-.45px;margin-bottom:25px}
.title:before{height:23px;width:5px;box-shadow:0 2px 8px rgba(49,94,234,.22)}
label{font-size:9px;letter-spacing:1.15px;color:var(--muted);margin-bottom:9px}
input,select{min-height:49px;border-radius:12px;padding:0 15px;background:var(--field);box-shadow:inset 0 1px 2px rgba(20,35,70,.025);}
input:focus,select:focus{box-shadow:0 0 0 4px rgba(49,94,234,.12),inset 0 1px 2px rgba(20,35,70,.025)}
button{font-weight:700;letter-spacing:.05px;box-shadow:0 2px 4px rgba(22,35,68,.035)}
button:active{transform:translateY(0) scale(.985)}
.blue{background:linear-gradient(120deg,#315eea 0%,#6257e8 58%,#8054dd 100%);box-shadow:0 8px 20px rgba(67,87,218,.22),inset 0 1px 0 rgba(255,255,255,.2)}
.blue:hover{box-shadow:0 12px 25px rgba(67,87,218,.28)}
.stats{gap:15px;margin-bottom:25px}
.stat{border-radius:19px;border-color:var(--line);background:linear-gradient(145deg,var(--surface),var(--soft));min-height:132px;padding:21px 20px;box-shadow:0 9px 25px rgba(31,48,87,.045)}
.stat span{font-size:9px;letter-spacing:1.05px}
.stat h2{font-size:clamp(21px,2.2vw,28px);font-weight:800;letter-spacing:-1.1px;margin-top:20px}
.stat:after{width:112px;height:112px;right:-42px;top:-42px;opacity:.75}
.stat:before{font-size:21px;right:19px;top:17px}
.stat:hover{transform:translateY(-5px);box-shadow:0 19px 38px rgba(31,48,87,.11)}
.work-card{border-radius:17px;border-color:var(--line);padding:21px;background:linear-gradient(145deg,var(--soft),var(--surface));box-shadow:inset 0 1px 0 rgba(255,255,255,.35)}
.work-card:hover{transform:translateY(-1px);box-shadow:0 12px 26px rgba(31,48,87,.07)}
.work-head{border-bottom-color:var(--line)}
.work-head strong{font-size:13px;font-weight:800}
.work-head strong:before{width:9px;height:9px}
.work-actions button{min-height:33px;padding:7px 11px;border-radius:9px}
.work-amount{border:1px solid color-mix(in srgb,var(--accent) 16%,var(--line));font-weight:800;letter-spacing:.1px}
.payment-layout{grid-template-columns:minmax(0,1fr) minmax(340px,430px);gap:34px}
.payment-inputs{max-width:420px;gap:14px}
.payment-inputs .field{padding:18px;border-radius:16px;background:linear-gradient(145deg,var(--soft),var(--surface));box-shadow:inset 0 1px 0 rgba(255,255,255,.35)}
.summary-box{border-radius:17px;border-color:var(--line);box-shadow:0 13px 30px rgba(31,48,87,.075)}
.sumrow{padding:16px 20px;font-size:13px}
.sumrow strong{font-weight:800;font-variant-numeric:tabular-nums}
.sumrow.final{background:linear-gradient(115deg,#1c3475,#3e4bb0 55%,#684fc2);padding:20px}
.sumrow.final span{color:rgba(255,255,255,.82);font-weight:700}
.sumrow.final strong{font-size:22px;letter-spacing:-.6px}
#entries:empty:after{background:linear-gradient(135deg,var(--soft),var(--surface));border:1px dashed color-mix(in srgb,var(--accent) 35%,var(--line));color:var(--muted)}
/* smooth, restrained focus and hover states */
.card,.stat,.work-card,.summary-box,.payment-inputs .field{transition:transform .22s ease,box-shadow .22s ease,border-color .22s ease,background .22s ease}
::selection{background:rgba(88,111,238,.22)}
@media(max-width:1100px){.payment-layout{grid-template-columns:1fr}.payment-inputs{max-width:none}.summary{justify-content:stretch}}
@media(max-width:650px){
 .main{padding:13px 12px 35px}.header{min-height:0;padding:20px 17px;gap:17px}
 .header-left{gap:13px}.brand-logo{width:67px;height:67px;border-radius:16px;padding:7px}
 .header h1{font-size:22px;letter-spacing:-.8px}.header p{font-size:10px}
 .header-buttons{gap:8px}.header-buttons button{min-height:43px;padding:0 10px;font-size:11px}
 .card{padding:20px 15px;margin-bottom:16px;border-radius:17px}.title{font-size:15px;margin-bottom:19px}
 .stats{gap:9px;margin-bottom:17px}.stat{min-height:104px;padding:15px 12px;border-radius:15px}
 .stat h2{font-size:18px;margin-top:16px}.stat span{font-size:8px;letter-spacing:.7px}
 .stat:before{right:11px;top:10px;font-size:15px}.stat:after{width:75px;height:75px;right:-30px;top:-30px}
 .work-card{padding:14px}.work-head{align-items:flex-start}.work-actions{gap:4px}.work-actions button{font-size:10px;padding:6px 8px}
 .payment-inputs .field{padding:14px}.sumrow{padding:13px 14px}.sumrow.final strong{font-size:19px}
}
@media(prefers-reduced-motion:reduce){.card,.stat,.work-card,.summary-box,.payment-inputs .field{transition:none!important}}
@media print{
 body{background:white!important}.card,.stat,.work-card,.summary-box{box-shadow:none!important}
}
</style>
</head>

<body>
<div class="layout">
<main class="main">

<center><div class="God"><span>|| श्री राम ||</span></div></center>

<div class="header">
 <div class="header-left">
  <img src="<?php echo $logoBase64; ?>" alt="AV Crane Logo" class="brand-logo">
  <div>
   <h1>AV Crane Services</h1>
   <p>Invoice Billing Dashboard</p>
  </div>
 </div>
 <div class="header-buttons">
  <button class="light theme-toggle" id="themeToggle" type="button" onclick="toggleTheme()">☾ Dark mode</button>
  <button class="light" onclick="resetBill()">Clear Form</button>
  <button class="blue" onclick="printBill()">Print Bill / PDF</button>
 </div>
</div>

<!-- CUSTOMER DETAILS -->
<div class="card">
 <div class="title">Customer Details</div>
 <div class="grid">
  <div class="field">
   <label>Client Name</label>
   <input id="client" placeholder="Enter client name">
  </div>
  <div class="field">
   <label>Billing Month</label>
   <input id="month" type="month" value="<?php echo date('Y-m'); ?>">
  </div>
  <div class="field">
   <label>Invoice Number</label>
   <input id="invoice" value="<?php echo $invoice; ?>">
  </div>
 </div>
</div>

<!-- LIVE DASHBOARD STATS -->
<div class="stats">
 <div class="stat"><span>Total Entries</span><h2 id="entryCount">0</h2></div>
 <div class="stat"><span>Total Work Hours</span><h2 id="hours">0</h2></div>
 <div class="stat"><span>Day Work</span><h2 id="day">₹0</h2></div>
 <div class="stat"><span>Night Work</span><h2 id="night">₹0</h2></div>
 <div class="stat"><span>Total Work Amount</span><h2 id="total">₹0</h2></div>
</div>

<!-- WORK ENTRIES -->
<div class="card">
 <div class="title">Work Entries</div>
 <div id="entries"></div>
 <button class="blue screen-only" onclick="addWork()" style="margin-top:5px">＋ Add Work Entry</button>
</div>

<!-- PAYMENT -->
<div class="card">
 <div class="title">Payment & Summary</div>
 <div class="payment-layout">
  <div class="payment-inputs">
   <div class="field">
    <label>Advance Paid (₹)</label>
    <input type="number" id="advance" value="0" min="0" step="0.01" oninput="calculate()">
   </div>
   <div class="field">
    <label>Discount</label>
    <div class="discount-controls">
     <select id="discountType" onchange="calculate()">
      <option value="amount">₹ Amount</option>
      <option value="percentage">Percentage (%)</option>
     </select>
     <input type="number" id="discount" value="0" min="0" step="0.01" placeholder="Enter discount" oninput="calculate()">
    </div>
   </div>
  </div>
  <div class="summary">
   <div class="summary-box">
    <div class="sumrow"><span>Total Day Work</span><strong id="dayTotal">₹0</strong></div>
    <div class="sumrow"><span>Total Night Work</span><strong id="nightTotal">₹0</strong></div>
    <div class="sumrow"><span>Custom Weight Work</span><strong id="customTotal">₹0</strong></div>
    <div class="sumrow"><span>Gross Amount</span><strong id="gross">₹0</strong></div>
    <div class="sumrow"><span>Discount (-)</span><strong id="discountShow">₹0</strong></div>
    <div class="sumrow"><span>Advance (-)</span><strong id="advanceShow">₹0</strong></div>
    <div class="sumrow final"><span>Balance Due</span><strong id="balance">₹0</strong></div>
   </div>
  </div>
 </div>
</div>

<!-- PRINTABLE INVOICE -->
<div class="print-invoice" id="printInvoice">
 <div class="invoice-header">
  <div class="invoice-brand-group">
   <img src="<?php echo $logoBase64; ?>" alt="AV Crane Logo" class="invoice-logo">
   <div>
    <div class="invoice-brand">AV Crane Services</div>
    <div class="invoice-company-details">
     All Type Of Crane Services<br>
     Sector 23, Transport Nagar, Pune - 411044<br>
     Phone: +91 8788465646<br>
     Email: avcraneservice3@gmail.com
    </div>
   </div>
  </div>
  <div class="invoice-heading">
   <h1>INVOICE</h1>
   <div class="invoice-badge">CRANE SERVICES</div>
  </div>
 </div>

 <div class="invoice-meta">
  <div><span>INVOICE NUMBER</span><strong id="pInvoice">—</strong></div>
  <div><span>INVOICE DATE</span><strong id="pDate">—</strong></div>
  <div><span>BILLING MONTH</span><strong id="pMonth">—</strong></div>
  <div><span>TOTAL ENTRIES</span><strong id="pEntriesCount">0</strong></div>
 </div>

 <div class="invoice-customer">
  <span>BILL TO</span>
  <h2 id="pCustomer">Customer Name</h2>
 </div>

 <table class="invoice-table">
  <thead>
   <tr>
    <th>Date</th><th>Challan / Description</th><th>Type</th><th>Ropes</th>
    <th>Weight</th><th>Hours</th><th>Rate</th><th class="right">Amount</th>
   </tr>
  </thead>
  <tbody id="pRows"></tbody>
 </table>

 <div class="invoice-bottom">
  <div class="invoice-thanks">
   <h3>Thank you for your business!</h3>
   <p id="pNotes" style="margin-top:10px;font-weight:500"></p>
   <div class="invoice-crane-logo-container">
    <img src="<?php echo $logoBase65; ?>" alt="Crane Equipment" class="invoice-crane-logo">
   </div>
   <p>We appreciate your trust in our crane services.</p>
  </div>

  <div class="invoice-totals">
   <div><span>Total Work Hours</span><strong id="pHours">0</strong></div>
   <div><span>Day Work</span><strong id="pDay">₹0</strong></div>
   <div><span>Night Work</span><strong id="pNight">₹0</strong></div>
   <div><span>Custom Weight Work</span><strong id="pCustomAmount">₹0</strong></div>
   <div><span>Total Work Amount</span><strong id="pGross">₹0</strong></div>
   <div><span>Discount</span><strong id="pDiscount">₹0</strong></div>
   <div class="advance"><span>Advance Paid</span><strong id="pAdvance">₹0</strong></div>
   <div class="balance"><span>Balance Due</span><strong id="pBalance">₹0</strong></div>
  </div>
 </div>

 <div class="invoice-footer">
  <div>Payment due as agreed. Terms & Conditions apply.</div>
  <div class="signature"><div></div>Authorized Signatory</div>
 </div>
</div>

</main>
</div>

<script>
const DAY_RATE = 500;
const NIGHT_RATE = 600;
const SINGLE_ROPE_DAY = 200;
const SINGLE_ROPE_NIGHT = 300;
const DOUBLE_ROPE_DAY = 400;
const DOUBLE_ROPE_NIGHT = 500;

function money(n){
 return "₹" + Number(n || 0).toLocaleString("en-IN",{
  minimumFractionDigits:2,maximumFractionDigits:2
 });
}

/* ADD WORK ENTRY */
function addWork(referenceNode=null,position='append'){
 const div=document.createElement("div");
 div.className="work-card";
 div.innerHTML=`
  <div class="work-head">
   <strong>Work Entry</strong>
   <div class="work-actions screen-only">
    <button class="gray" onclick="insertAbove(this)" title="Insert Above">▲ Above</button>
    <button class="gray" onclick="moveUp(this)" title="Move Up">↑ Up</button>
    <button class="gray" onclick="moveDown(this)" title="Move Down">↓ Down</button>
    <button class="red" onclick="removeWork(this)">Remove</button>
   </div>
  </div>

  <div style="margin-bottom:16px">
   <label>Billing Method</label>
   <select class="billing-method" onchange="calculate()">
    <option value="standard">Hourly / Rope Based</option>
    <option value="custom">Custom Weight & Amount</option>
   </select>
  </div>

  <div class="work-grid" style="grid-template-columns:1fr 1fr">
   <div>
    <label>Work Date</label>
    <input type="date" class="date" value="${new Date().toISOString().slice(0,10)}">
   </div>
   <div>
    <label>Challan Number</label>
    <input type="text" class="description" placeholder="Challan Number">
   </div>
  </div>

  <div class="standard-fields" style="margin-top:16px">
   <div class="work-grid" style="grid-template-columns:1fr 1fr 1fr">
    <div>
     <label>Work Type</label>
     <select class="type" onchange="calculate()">
      <option value="day">Day Work</option>
      <option value="night">Night Work</option>
     </select>
    </div>
    <div>
     <label>Ropes Used</label>
     <select class="ropes" onchange="calculate()">
      <option value="more" selected>More than 2 Ropes</option>
      <option value="1">1 Rope</option>
      <option value="2">2 Ropes</option>
     </select>
    </div>
    <div>
     <label>Hours Worked</label>
     <input type="number" min="0" step="0.25" class="hrs" placeholder="Enter hours" oninput="calculate()">
    </div>
   </div>
  </div>

  <div class="custom-fields" style="display:none;margin-top:16px">
   <div class="work-grid" style="grid-template-columns:1fr 1fr">
    <div>
     <label>Weight Lifted (Tons)</label>
     <input type="number" min="0" step="0.1" class="custom-weight" placeholder="e.g. 13.5" oninput="calculate()">
    </div>
    <div>
     <label>Custom Amount (₹)</label>
     <input type="number" min="0" step="0.01" class="custom-amount" placeholder="Enter amount" oninput="calculate()">
    </div>
   </div>
  </div>

  <div class="work-amount">
   Rate: <span class="rate">₹500.00 / hour</span>
   &nbsp; | &nbsp;
   Entry Amount: <span class="amount">₹0.00</span>
  </div>
 `;
 const container=document.getElementById("entries");
 if(position==='before' && referenceNode) container.insertBefore(div,referenceNode);
 else container.appendChild(div);
 calculate();
}

function insertAbove(btn){
 const card=btn.closest(".work-card");
 addWork(card,'before');
}
function moveUp(btn){
 const card=btn.closest(".work-card");
 const prev=card.previousElementSibling;
 if(prev){card.parentNode.insertBefore(card,prev);calculate();}
}
function moveDown(btn){
 const card=btn.closest(".work-card");
 const next=card.nextElementSibling;
 if(next){card.parentNode.insertBefore(next,card);calculate();}
}
function removeWork(btn){
 btn.closest(".work-card").remove();
 calculate();
}

/* ENTRY PRICING */
function getEntryPricing(card){
 const billingMethod=card.querySelector(".billing-method").value;
 const standardFields=card.querySelector(".standard-fields");
 const customFields=card.querySelector(".custom-fields");

 if(billingMethod==="custom"){
  standardFields.style.display="none";
  customFields.style.display="block";
  const weight=Math.max(0,parseFloat(card.querySelector(".custom-weight").value)||0);
  const amount=Math.max(0,parseFloat(card.querySelector(".custom-amount").value)||0);
  return{
   type:"custom",ropeLabel:"—",hrs:0,hrsDisplay:"—",
   weightDisplay:weight>0?weight+" Tons":"—",
   rateLabel:"Custom Amount",amount:amount,isValid:weight>0&&amount>0
  };
 }

 standardFields.style.display="block";
 customFields.style.display="none";
 const type=card.querySelector(".type").value;
 const ropeSelect=card.querySelector(".ropes");
 const ropeVal=ropeSelect.value;
 const ropeLabel=ropeSelect.options[ropeSelect.selectedIndex].text;
 const hrsInput=card.querySelector(".hrs");
 let rateLabel="",amount=0,hrs=0,isValid=false;

 if(ropeVal==="1"||ropeVal==="2"){
  hrsInput.disabled=true;
  hrsInput.value="";
  hrsInput.placeholder="Fixed Rate";
  isValid=true;
  if(ropeVal==="1"){
   const flatRate=type==="night"?SINGLE_ROPE_NIGHT:SINGLE_ROPE_DAY;
   rateLabel=`${money(flatRate)} (1 Rope Flat)`;
   amount=flatRate;
  }else{
   const flatRate=type==="night"?DOUBLE_ROPE_NIGHT:DOUBLE_ROPE_DAY;
   rateLabel=`${money(flatRate)} (2 Ropes Flat)`;
   amount=flatRate;
  }
 }else{
  hrsInput.disabled=false;
  hrsInput.placeholder="Enter hours";
  hrs=Math.max(0,parseFloat(hrsInput.value)||0);
  isValid=hrs>0;
  const hourlyRate=type==="night"?NIGHT_RATE:DAY_RATE;
  rateLabel=`${money(hourlyRate)} / hour`;
  amount=hrs*hourlyRate;
 }

 return{
  type,ropeLabel,hrs,
  hrsDisplay:(ropeVal==="1"||ropeVal==="2")?"—":hrs,
  weightDisplay:"—",rateLabel,amount,isValid
 };
}

/* CALCULATE TOTALS */
function calculate(){
 const workCards=document.querySelectorAll(".work-card");
 let validEntryCount=0,dayHours=0,nightHours=0;
 let dayAmount=0,nightAmount=0,customAmount=0;

 workCards.forEach(card=>{
  const{type,hrs,rateLabel,amount,isValid}=getEntryPricing(card);
  card.querySelector(".rate").textContent=rateLabel;
  card.querySelector(".amount").textContent=money(amount);
  if(isValid){
   validEntryCount++;
   if(type==="custom")customAmount+=amount;
   else if(type==="night"){nightHours+=hrs;nightAmount+=amount;}
   else{dayHours+=hrs;dayAmount+=amount;}
  }
 });

 const totalHours=dayHours+nightHours;
 const gross=dayAmount+nightAmount+customAmount;
 const advance=Math.max(0,parseFloat(document.getElementById("advance").value)||0);
 const discountType=document.getElementById("discountType").value;
 const discountInput=Math.max(0,parseFloat(document.getElementById("discount").value)||0);
 let discount=discountType==="percentage"
  ?gross*Math.min(discountInput,100)/100
  :discountInput;
 discount=Math.min(discount,gross);
 const balance=gross-discount-advance;

 document.getElementById("entryCount").textContent=validEntryCount;
 document.getElementById("hours").textContent=totalHours;
 document.getElementById("day").textContent=money(dayAmount);
 document.getElementById("night").textContent=money(nightAmount);
 document.getElementById("total").textContent=money(gross);

 document.getElementById("dayTotal").textContent=money(dayAmount);
 document.getElementById("nightTotal").textContent=money(nightAmount);
 document.getElementById("customTotal").textContent=money(customAmount);
 document.getElementById("gross").textContent=money(gross);
 document.getElementById("discountShow").textContent=money(discount);
 document.getElementById("advanceShow").textContent=money(advance);
 document.getElementById("balance").textContent=money(balance);
}

/* RESET BILL */
function resetBill(){
 if(!confirm("Clear this customer's bill?"))return;
 document.getElementById("client").value="";
 document.getElementById("advance").value="0";
 document.getElementById("discount").value="0";
 document.getElementById("discountType").value="amount";
 if(document.getElementById("notes"))document.getElementById("notes").value="";
 document.getElementById("entries").innerHTML="";
 addWork();
 calculate();
}

/* INITIAL ENTRY */
addWork();

/* PREPARE PRINT INVOICE */
function prepareInvoice(){
 document.getElementById("pCustomer").textContent=
  document.getElementById("client").value||"Customer";
 document.getElementById("pInvoice").textContent=
  document.getElementById("invoice").value;
 document.getElementById("pDate").textContent=
  document.getElementById("invoiceDate")?.value||
  new Date().toLocaleDateString("en-IN");

 const month=document.getElementById("month").value;
 document.getElementById("pMonth").textContent=month
  ?new Date(month+"-01").toLocaleDateString("en-IN",{month:"long",year:"numeric"})
  :"—";
 document.getElementById("pNotes").textContent=
  document.getElementById("notes")?.value||"";

 const printRows=document.getElementById("pRows");
 printRows.innerHTML="";
 let count=0,customTotal=0;

 document.querySelectorAll(".work-card").forEach(card=>{
  const{type,ropeLabel,hrsDisplay,weightDisplay,rateLabel,amount,isValid}=getEntryPricing(card);
  if(!isValid)return;
  count++;
  const date=card.querySelector(".date").value;
  const description=card.querySelector(".description").value;
  const tr=document.createElement("tr");
  if(type==="custom")customTotal+=amount;

  [
   date,
   description||"Crane Service",
   type==="custom"?"Custom Lift":(type==="night"?"Night":"Day"),
   ropeLabel,weightDisplay,hrsDisplay,rateLabel,money(amount)
  ].forEach((value,index)=>{
   const td=document.createElement("td");
   td.textContent=value;
   if(index===7)td.style.textAlign="right";
   tr.appendChild(td);
  });
  printRows.appendChild(tr);
 });

 document.getElementById("pEntriesCount").textContent=count;
 document.getElementById("pHours").textContent=document.getElementById("hours").textContent;
 document.getElementById("pDay").textContent=document.getElementById("day").textContent;
 document.getElementById("pNight").textContent=document.getElementById("night").textContent;
 document.getElementById("pCustomAmount").textContent=money(customTotal);
 document.getElementById("pGross").textContent=document.getElementById("total").textContent;
 document.getElementById("pDiscount").textContent=document.getElementById("discountShow").textContent;
 document.getElementById("pAdvance").textContent=document.getElementById("advanceShow").textContent;
 document.getElementById("pBalance").textContent=document.getElementById("balance").textContent;
}

/* PRINT BILL */
function printBill(){
 calculate();
 prepareInvoice();
 window.print();
}
window.addEventListener("beforeprint",prepareInvoice);

/* LIGHT / DARK MODE */
function applyTheme(theme){
 const selected=theme==="dark"?"dark":"light";
 document.body.setAttribute("data-theme",selected);
 const toggle=document.getElementById("themeToggle");
 if(toggle){
  toggle.textContent=selected==="dark"?"☀ Light mode":"☾ Dark mode";
  toggle.setAttribute("aria-label",selected==="dark"?"Switch to light mode":"Switch to dark mode");
 }
}
function toggleTheme(){
 const next=document.body.getAttribute("data-theme")==="dark"?"light":"dark";
 applyTheme(next);
 try{localStorage.setItem("avCraneTheme",next);}catch(e){}
}
(function(){
 let saved="light";
 try{saved=localStorage.getItem("avCraneTheme")||"light";}catch(e){}
 applyTheme(saved);
})();
</script>
</body>
</html>
