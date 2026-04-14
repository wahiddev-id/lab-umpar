<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab Praktikum - UMPAR | Sistem Informasi Laboratorium</title>
    <meta name="description" content="Sistem Informasi Laboratorium Praktikum Universitas Muhammadiyah Parepare">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="font-family:'Plus Jakarta Sans',sans-serif;margin:0;background:#fff;color:#1e293b;overflow-x:hidden;scroll-behavior:smooth;">

{{-- ===== INLINE STYLES ===== --}}
<style>
/* Navbar */
.wnav{position:fixed;top:0;width:100%;z-index:100;transition:.3s;padding:18px 0}
.wnav.scrolled{background:rgba(255,255,255,.92);backdrop-filter:blur(24px);box-shadow:0 1px 20px rgba(0,0,0,.06);padding:10px 0}
.wnav-in{max-width:1280px;margin:0 auto;padding:0 28px;display:flex;align-items:center;justify-content:space-between}
.wlogo{display:flex;align-items:center;gap:10px;text-decoration:none}
.wlogo img{height:42px}
.wlogo b{font-size:1.25rem;color:#1e293b}.wlogo .ac{color:#2563eb}
.wpills{display:flex;gap:4px;background:#f1f5f9;border-radius:100px;padding:4px}
.wpills a{padding:9px 22px;border-radius:100px;font-size:.85rem;font-weight:600;color:#64748b;text-decoration:none;transition:.2s}
.wpills a:hover,.wpills a.on{background:#2563eb;color:#fff}
.wacts{display:flex;align-items:center;gap:14px}
.wacts .login{font-size:.875rem;font-weight:600;color:#64748b;text-decoration:none;padding:8px 16px}
.wacts .login:hover{color:#2563eb}
.wacts .signup{font-size:.875rem;font-weight:700;color:#fff;background:linear-gradient(135deg,#2563eb,#3b82f6);padding:11px 28px;border-radius:100px;text-decoration:none;transition:.25s;box-shadow:0 4px 16px rgba(37,99,235,.25)}
.wacts .signup:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(37,99,235,.35)}
.wacts .dash{font-size:.875rem;font-weight:700;color:#fff;background:#0f172a;padding:11px 28px;border-radius:100px;text-decoration:none}
.wmob{display:none;background:none;border:none;font-size:1.3rem;color:#334155;cursor:pointer}

/* Hero */
.whero{min-height:100vh;display:flex;align-items:center;position:relative;overflow:hidden;background:linear-gradient(135deg,#f8fafc 0%,#eff6ff 40%,#dbeafe 100%);padding:120px 0 80px}
.whero::before{content:'';position:absolute;top:-200px;right:-100px;width:800px;height:800px;background:radial-gradient(circle,rgba(37,99,235,.08) 0%,transparent 70%);pointer-events:none}
.whero::after{content:'';position:absolute;bottom:-300px;left:-200px;width:600px;height:600px;background:radial-gradient(circle,rgba(14,165,233,.06) 0%,transparent 70%);pointer-events:none}
.whero-in{max-width:1280px;margin:0 auto;padding:0 28px;display:grid;grid-template-columns:1fr 1.1fr;gap:60px;align-items:center}
.whero-badge{display:inline-flex;align-items:center;gap:10px;background:rgba(255,255,255,.8);backdrop-filter:blur(12px);border:1px solid rgba(37,99,235,.12);padding:8px 20px;border-radius:100px;font-size:.72rem;font-weight:700;color:#2563eb;text-transform:uppercase;letter-spacing:.06em;margin-bottom:28px;box-shadow:0 2px 12px rgba(37,99,235,.06)}
.whero-badge .dot{width:8px;height:8px;background:#2563eb;border-radius:50%;animation:blinker 2s infinite}
@keyframes blinker{0%,100%{opacity:1}50%{opacity:.3}}
.whero h1{font-size:3.8rem;font-weight:900;line-height:1.05;color:#0f172a;margin:0 0 24px;letter-spacing:-.03em}
.whero h1 span{background:linear-gradient(135deg,#2563eb,#0ea5e9);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.whero .sub{font-size:1.15rem;color:#475569;line-height:1.8;margin-bottom:36px;max-width:480px;font-weight:400}
.wcta{display:inline-flex;align-items:center;gap:12px;padding:16px 36px;background:linear-gradient(135deg,#1d4ed8,#1e40af);color:#fff;font-weight:700;font-size:.95rem;border-radius:100px;text-decoration:none;transition:.3s;box-shadow:0 8px 32px rgba(37,99,235,.3);text-shadow:0 1px 2px rgba(0,0,0,.15)}
.wcta:hover{transform:translateY(-3px);box-shadow:0 12px 40px rgba(37,99,235,.4)}
.wcta .arr{width:34px;height:34px;background:rgba(255,255,255,.2);border-radius:50%;display:flex;align-items:center;justify-content:center;transition:.2s}
.wcta:hover .arr{background:rgba(255,255,255,.35)}

/* Hero Visual */
.whero-vis{position:relative}
.wimg-grid{display:grid;grid-template-columns:1.2fr 1fr;gap:14px;position:relative}
.wimg-main{border-radius:24px;overflow:hidden;height:420px;position:relative;box-shadow:0 20px 60px rgba(0,0,0,.12)}
.wimg-main img{width:100%;height:100%;object-fit:cover;transition:.6s}
.wimg-main:hover img{transform:scale(1.05)}
.wimg-main::after{content:'';position:absolute;inset:0;background:linear-gradient(to top,rgba(15,23,42,.4) 0%,transparent 50%);pointer-events:none}
.wimg-main .tag{position:absolute;bottom:20px;left:20px;color:#fff;z-index:2}
.wimg-main .tag h3{font-size:1.1rem;font-weight:800;margin:0 0 2px}.wimg-main .tag p{font-size:.75rem;opacity:.8;margin:0}
.wimg-side{display:flex;flex-direction:column;gap:14px}
.wimg-sm{border-radius:20px;overflow:hidden;flex:1;position:relative;box-shadow:0 12px 40px rgba(0,0,0,.1)}
.wimg-sm img{width:100%;height:100%;object-fit:cover}
.wimg-sm.accent{background:linear-gradient(135deg,#2563eb,#0ea5e9);display:flex;align-items:center;justify-content:center;padding:28px;color:#fff}
.wimg-sm.accent h3{font-size:1.4rem;font-weight:800;margin:0 0 6px}.wimg-sm.accent p{font-size:.8rem;opacity:.85;margin:0}

/* Float card */
.wfloat{position:absolute;bottom:-16px;left:50%;transform:translateX(-50%);background:rgba(255,255,255,.95);backdrop-filter:blur(20px);border-radius:20px;padding:16px 24px;box-shadow:0 12px 40px rgba(0,0,0,.1);display:flex;align-items:center;gap:14px;z-index:5;border:1px solid rgba(255,255,255,.8);white-space:nowrap}
.wfloat .ic{width:48px;height:48px;background:linear-gradient(135deg,#2563eb,#0ea5e9);border-radius:14px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.2rem}
.wfloat .lb{font-size:.72rem;color:#94a3b8;font-weight:600}.wfloat .vl{font-size:1rem;font-weight:800;color:#0f172a}

/* Geometric decorations */
.geo1{position:absolute;top:60px;right:-40px;width:120px;height:120px;border:3px solid rgba(37,99,235,.1);border-radius:24px;transform:rotate(15deg);pointer-events:none}
.geo2{position:absolute;bottom:40px;right:80px;width:80px;height:80px;border:3px solid rgba(14,165,233,.1);border-radius:50%;pointer-events:none}
.geo3{position:absolute;top:30%;left:-60px;width:100px;height:100px;background:rgba(37,99,235,.03);border-radius:20px;transform:rotate(-12deg);pointer-events:none}

/* Stats */
.wstats{padding:50px 0;background:linear-gradient(135deg,#f8fafc 0%,#eff6ff 50%,#f0f9ff 100%);border-bottom:1px solid #e2e8f0;position:relative;overflow:hidden}
.wstats::before{content:'';position:absolute;top:-100px;right:-50px;width:350px;height:350px;background:radial-gradient(circle,rgba(37,99,235,.05) 0%,transparent 70%);pointer-events:none}
.wstats::after{content:'';position:absolute;bottom:-80px;left:-30px;width:250px;height:250px;background:radial-gradient(circle,rgba(14,165,233,.04) 0%,transparent 70%);pointer-events:none}
.wstats-in{max-width:1280px;margin:0 auto;padding:0 28px;display:grid;grid-template-columns:repeat(4,1fr);gap:32px}
.wst{text-align:center;position:relative;padding:28px 20px;border-radius:20px;transition:all .3s ease}
.wst:hover{background:rgba(255,255,255,.7);box-shadow:0 8px 32px rgba(37,99,235,.08);transform:translateY(-4px)}
.wst+.wst::before{content:'';position:absolute;left:0;top:20%;height:60%;width:1px;background:linear-gradient(to bottom,transparent,#cbd5e1,transparent)}
.wst-ic{width:52px;height:52px;margin:0 auto 16px;background:linear-gradient(135deg,#eff6ff,#dbeafe);border-radius:16px;display:flex;align-items:center;justify-content:center;color:#2563eb;font-size:1.2rem;transition:all .3s ease}
.wst:hover .wst-ic{background:linear-gradient(135deg,#2563eb,#0ea5e9);color:#fff;box-shadow:0 6px 20px rgba(37,99,235,.25)}
.wst-n{font-size:3.2rem;font-weight:900;background:linear-gradient(135deg,#0f172a,#334155);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;line-height:1}
.wst-l{font-size:.85rem;color:#475569;margin-top:8px;font-weight:600;letter-spacing:.02em}

/* Section utils */
.slbl{font-size:.72rem;font-weight:700;color:#2563eb;text-transform:uppercase;letter-spacing:.12em;margin-bottom:10px;display:flex;align-items:center;gap:8px}
.slbl::before{content:'';width:24px;height:2px;background:linear-gradient(90deg,#2563eb,#0ea5e9);border-radius:2px}
.stit{font-size:2.6rem;font-weight:900;color:#0f172a;line-height:1.15;margin-bottom:18px;letter-spacing:-.02em}
.sdsc{font-size:1.05rem;color:#64748b;line-height:1.75;max-width:560px}

/* About */
.wabout{padding:80px 0;background:#fff;position:relative;overflow:hidden}
.wabout-in{max-width:1280px;margin:0 auto;padding:0 28px;display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:stretch;position:relative;z-index:1}
.wab-img{position:relative}
.wab-img>img{width:100%;height:100%;object-fit:cover;border-radius:24px;box-shadow:0 24px 64px rgba(0,0,0,.1)}
.wab-tag{position:absolute;top:20px;right:-20px;background:linear-gradient(135deg,#2563eb,#0ea5e9);color:#fff;padding:14px 22px;border-radius:16px;font-size:.85rem;font-weight:700;box-shadow:0 8px 24px rgba(37,99,235,.3);display:flex;align-items:center;gap:8px}
.wab-card{padding:0}
.wab-feats{margin-top:32px;display:grid;grid-template-columns:1fr 1fr;gap:16px}
.wab-fi{display:flex;align-items:flex-start;gap:14px;padding:16px;background:rgba(239,246,255,.55);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border-radius:16px;border:1px solid rgba(37,99,235,.08);transition:.3s;box-shadow:0 2px 12px rgba(30,58,138,.07)}
.wab-fi:hover{background:rgba(219,234,254,.6);border-color:rgba(37,99,235,.15);box-shadow:0 6px 20px rgba(30,58,138,.1);transform:translateY(-2px)}
.wab-fi .ic{width:42px;height:42px;background:linear-gradient(135deg,#eff6ff,#dbeafe);border-radius:12px;display:flex;align-items:center;justify-content:center;color:#2563eb;font-size:.95rem;flex-shrink:0}
.wab-fi h4{font-size:.88rem;font-weight:700;color:#0f172a;margin:0 0 2px}.wab-fi p{font-size:.78rem;color:#475569;margin:0}

/* Services */
.wserv{padding:80px 0;background:#f8fafc;position:relative}
.wserv-in{max-width:1280px;margin:0 auto;padding:0 28px}
.wserv-g{display:grid;grid-template-columns:1fr 1.2fr;gap:60px;align-items:start}
.wsrv-list{display:flex;flex-direction:column}
.wsrv-i{display:flex;align-items:center;gap:20px;padding:26px 0;border-bottom:1px solid #e2e8f0;cursor:pointer;transition:all .3s;position:relative}
.wsrv-i:hover,.wsrv-i.active{padding-left:16px}
.wsrv-i::before{content:'';position:absolute;left:0;top:25%;height:50%;width:3px;background:linear-gradient(180deg,#2563eb,#0ea5e9);border-radius:3px;opacity:0;transition:opacity .3s}
.wsrv-i:hover::before,.wsrv-i.active::before{opacity:1}
.wsrv-nm{font-size:.95rem;font-weight:800;color:#94a3b8;min-width:32px;transition:color .3s}
.wsrv-i:hover .wsrv-nm,.wsrv-i.active .wsrv-nm{color:#2563eb}
.wsrv-tt{font-size:1.4rem;font-weight:700;color:#1e293b;flex:1}
.wsrv-tg{font-size:.9rem;color:#64748b;font-weight:500;margin-top:3px}
.wsrv-wrap{display:flex;flex-direction:column;justify-content:space-between;height:100%}
.wsrv-ar{width:40px;height:40px;background:linear-gradient(135deg,#2563eb,#0ea5e9);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:.8rem;opacity:0;transition:.3s;flex-shrink:0}
.wsrv-i:hover .wsrv-ar,.wsrv-i.active .wsrv-ar{opacity:1}
/* Lab photo grid */
.wlab-grid{display:grid;grid-template-columns:1fr;grid-template-rows:auto auto;gap:14px}
.wlab-main{border-radius:20px;overflow:hidden;height:280px;position:relative;box-shadow:0 12px 40px rgba(0,0,0,.1)}
.wlab-main img{width:100%;height:100%;object-fit:cover;transition:opacity .5s ease}
.wlab-main::after{content:'';position:absolute;inset:0;background:linear-gradient(to top,rgba(15,23,42,.5) 0%,transparent 50%);pointer-events:none}
.wlab-main .wlab-cap{position:absolute;bottom:18px;left:20px;color:#fff;z-index:2}
.wlab-main .wlab-cap h3{font-size:1.1rem;font-weight:800;margin:0 0 2px}.wlab-main .wlab-cap p{font-size:.78rem;opacity:.85;margin:0}
.wlab-thumbs{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:0}
.wlab-thumb{border-radius:16px;overflow:hidden;height:140px;position:relative;box-shadow:0 6px 24px rgba(0,0,0,.08);cursor:pointer;transition:all .3s}
.wlab-thumb:hover{transform:translateY(-3px);box-shadow:0 10px 32px rgba(0,0,0,.12)}
.wlab-thumb img{width:100%;height:100%;object-fit:cover}
.wlab-thumb::after{content:'';position:absolute;inset:0;background:linear-gradient(to top,rgba(15,23,42,.4) 0%,transparent 60%);pointer-events:none}
.wlab-thumb .wlab-tname{position:absolute;bottom:12px;left:14px;color:#fff;font-size:.75rem;font-weight:700;z-index:2}
.wlab-desc{padding:22px 24px;background:rgba(239,246,255,.55);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border:1px solid rgba(37,99,235,.08);border-top:none;border-radius:0 0 20px 20px;box-shadow:0 4px 12px rgba(30,58,138,.05)}
.wlab-desc p{font-size:.88rem;color:#475569;line-height:1.7;margin:0}
/* Lab highlights strip */
.wlab-highlights{display:flex;gap:12px;margin-top:auto;padding-top:24px}
.wlab-hl{flex:1;display:flex;align-items:center;gap:10px;padding:14px 16px;background:rgba(239,246,255,.55);backdrop-filter:blur(12px);border:1px solid rgba(37,99,235,.08);border-radius:14px;box-shadow:0 2px 8px rgba(30,58,138,.05)}
.wlab-hl .hl-ic{width:36px;height:36px;background:linear-gradient(135deg,#eff6ff,#dbeafe);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#2563eb;font-size:.85rem;flex-shrink:0}
.wlab-hl .hl-tx{font-size:.78rem;font-weight:600;color:#1e293b;line-height:1.3}
.wlab-hl .hl-sub{font-size:.68rem;color:#64748b;font-weight:400}

/* Features */
.wfeat{padding:80px 0;background:linear-gradient(180deg,#f8fafc,#f1f5f9);position:relative;overflow:hidden}
.wfeat::before{content:'';position:absolute;top:-200px;right:-200px;width:500px;height:500px;background:radial-gradient(circle,rgba(37,99,235,.04) 0%,transparent 70%);pointer-events:none}
.wfeat::after{content:'';position:absolute;bottom:-150px;left:-150px;width:400px;height:400px;background:radial-gradient(circle,rgba(14,165,233,.04) 0%,transparent 70%);pointer-events:none}
.wfeat-in{max-width:1280px;margin:0 auto;padding:0 28px;position:relative;z-index:1}
.wfeat-hd{text-align:center;margin-bottom:56px}
.wfeat-g{display:grid;grid-template-columns:repeat(4,1fr);gap:22px}
.wfc{background:#fff;border:1px solid #f1f5f9;border-radius:24px;padding:36px 28px;transition:all .4s cubic-bezier(.25,.46,.45,.94);position:relative;overflow:hidden}
.wfc::before{content:'';position:absolute;top:0;left:0;width:100%;height:3px;background:linear-gradient(90deg,var(--fc-c1,#3b82f6),var(--fc-c2,#6366f1));opacity:0;transition:.4s}
.wfc::after{content:'';position:absolute;top:-60px;right:-60px;width:120px;height:120px;border-radius:50%;background:radial-gradient(circle,var(--fc-glow,rgba(59,130,246,.06)) 0%,transparent 70%);transition:.4s;pointer-events:none}
.wfc:hover{transform:translateY(-10px);box-shadow:0 24px 56px var(--fc-shadow,rgba(37,99,235,.12));border-color:var(--fc-border,#dbeafe)}
.wfc:hover::before{opacity:1}
.wfc:hover::after{top:-40px;right:-40px;width:160px;height:160px;opacity:.8}
.wfc-step{position:absolute;top:20px;right:22px;font-size:.7rem;font-weight:800;color:#cbd5e1;letter-spacing:.08em}
.wfc-ic{width:60px;height:60px;border-radius:18px;display:flex;align-items:center;justify-content:center;font-size:1.4rem;color:#fff;margin-bottom:24px;position:relative;transition:transform .4s}
.wfc-ic::after{content:'';position:absolute;inset:-5px;border-radius:22px;background:inherit;opacity:.12;z-index:-1;transition:.4s}
.wfc:hover .wfc-ic{transform:scale(1.08)}
.wfc:hover .wfc-ic::after{inset:-8px;opacity:.2}
.wfc h3{font-size:1.05rem;font-weight:700;color:#1e293b;margin:0 0 10px}.wfc p{font-size:.83rem;color:#94a3b8;line-height:1.65;margin:0}
/* card color variants */
.wfc--blue{--fc-c1:#3b82f6;--fc-c2:#6366f1;--fc-glow:rgba(59,130,246,.06);--fc-shadow:rgba(59,130,246,.12);--fc-border:#dbeafe}
.wfc--green{--fc-c1:#10b981;--fc-c2:#14b8a6;--fc-glow:rgba(16,185,129,.06);--fc-shadow:rgba(16,185,129,.12);--fc-border:#d1fae5}
.wfc--orange{--fc-c1:#f97316;--fc-c2:#ef4444;--fc-glow:rgba(249,115,22,.06);--fc-shadow:rgba(249,115,22,.12);--fc-border:#fed7aa}
.wfc--purple{--fc-c1:#8b5cf6;--fc-c2:#ec4899;--fc-glow:rgba(139,92,246,.06);--fc-shadow:rgba(139,92,246,.12);--fc-border:#ede9fe}

/* Works */
.wworks{padding:80px 0;background:linear-gradient(180deg,#f8fafc,#eff6ff);position:relative;overflow:hidden}
.wworks::before{content:'';position:absolute;top:-100px;left:-100px;width:400px;height:400px;background:radial-gradient(circle,rgba(99,102,241,.06) 0%,transparent 70%);pointer-events:none}
.wworks::after{content:'';position:absolute;bottom:-120px;right:-80px;width:450px;height:450px;background:radial-gradient(circle,rgba(37,99,235,.05) 0%,transparent 70%);pointer-events:none}
.wworks-in{max-width:1280px;margin:0 auto;padding:0 28px}
.wworks-hd{display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:48px}
.wworks-g{display:grid;grid-template-columns:repeat(3,1fr);gap:24px}
.wwc{background:#fff;border-radius:24px;overflow:hidden;border:1px solid #e2e8f0;border-bottom:3px solid transparent;background-image:linear-gradient(#fff,#fff),linear-gradient(90deg,#3b82f6,#8b5cf6);background-origin:border-box;background-clip:padding-box,border-box;transition:all .4s cubic-bezier(.25,.46,.45,.94);box-shadow:0 4px 20px rgba(0,0,0,.04)}
.wwc:hover{transform:translateY(-10px);box-shadow:0 24px 56px rgba(0,0,0,.1)}
.wwc-img{height:220px;overflow:hidden;position:relative}
.wwc-img img{width:100%;height:100%;object-fit:cover;transition:.6s}
.wwc:hover .wwc-img img{transform:scale(1.08)}
.wwc-img::after{content:'';position:absolute;inset:0;background:linear-gradient(to top,rgba(15,23,42,.4) 0%,transparent 50%);pointer-events:none}
/* Glassmorphism tech tags on image */
.wwc-img-tags{position:absolute;bottom:12px;left:12px;display:flex;gap:6px;flex-wrap:wrap;z-index:2}
.wwc-img-tag{font-size:.62rem;font-weight:700;padding:5px 12px;background:rgba(255,255,255,.2);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);color:#fff;border-radius:100px;text-transform:uppercase;letter-spacing:.04em;border:1px solid rgba(255,255,255,.25);text-shadow:0 1px 2px rgba(0,0,0,.2)}
.wwc-b{padding:24px}
.wwc-b h3{font-size:1.05rem;font-weight:700;color:#1e293b;margin:0 0 8px}.wwc-b p{font-size:.83rem;color:#94a3b8;line-height:1.6;margin:0}
.wwc-au{display:flex;align-items:center;gap:10px;margin-top:18px;padding-top:16px;border-top:1px solid #f1f5f9}
.wwc-au span{font-size:.83rem;font-weight:600;color:#64748b}

/* News */
.wnews{padding:65px 0 80px;background:#f8fafc}
.wnews-in{max-width:1280px;margin:0 auto;padding:0 28px}
.wnews-g{display:grid;grid-template-columns:1fr 1fr;gap:60px;margin-top:48px;align-items:stretch}
.wni{display:flex;gap:20px;align-items:stretch;padding:18px;border-radius:20px;transition:all .4s cubic-bezier(.25,.46,.45,.94);cursor:pointer;border:1px solid #f1f5f9;background:#fff;box-shadow:0 2px 12px rgba(0,0,0,.03)}
.wni:hover{background:#fff;transform:translateY(-4px);box-shadow:0 16px 40px rgba(37,99,235,.08);border-color:#dbeafe}
.wni-img{width:130px;min-height:100px;border-radius:14px;overflow:hidden;flex-shrink:0;position:relative}
.wni-img img{width:100%;height:100%;object-fit:cover;transition:.5s}
.wni:hover .wni-img img{transform:scale(1.06)}
.wni-img::after{content:'';position:absolute;inset:0;background:linear-gradient(to top,rgba(15,23,42,.3) 0%,transparent 50%);pointer-events:none;border-radius:14px}
.wni-badge{position:absolute;top:10px;left:10px;font-size:.58rem;font-weight:700;padding:4px 10px;background:rgba(255,255,255,.2);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);color:#fff;border-radius:100px;text-transform:uppercase;letter-spacing:.04em;border:1px solid rgba(255,255,255,.25);z-index:2}
.wni-body{display:flex;flex-direction:column;justify-content:center;flex:1;min-width:0}
.wni-dt{font-size:.7rem;font-weight:700;color:#2563eb;text-transform:uppercase;margin-bottom:6px;letter-spacing:.04em;display:flex;align-items:center;gap:6px}
.wni-dt::before{content:'';width:8px;height:2px;background:linear-gradient(90deg,#2563eb,#0ea5e9);border-radius:2px}
.wni h4{font-size:.95rem;font-weight:700;color:#1e293b;line-height:1.4;margin:0 0 6px}
.wni-exc{font-size:.78rem;color:#94a3b8;line-height:1.5;margin:0;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.wni-more{font-size:.72rem;font-weight:700;color:#2563eb;margin-top:8px;display:inline-flex;align-items:center;gap:4px;opacity:0;transform:translateX(-6px);transition:.3s}
.wni:hover .wni-more{opacity:1;transform:translateX(0)}
.wann{background:linear-gradient(135deg,#1e40af,#2563eb,#0ea5e9);border-radius:28px;padding:36px;color:#fff;position:relative;overflow:hidden}
.wann::before{content:'';position:absolute;top:-40px;right:-40px;width:180px;height:180px;background:rgba(255,255,255,.06);border-radius:50%}
.wann::after{content:'';position:absolute;bottom:-60px;left:-30px;width:120px;height:120px;background:rgba(255,255,255,.04);border-radius:50%}
.wann-i{display:flex;gap:16px;padding:20px 0;border-bottom:1px solid rgba(255,255,255,.12);position:relative;z-index:1}
.wann-i:last-child{border-bottom:none}
.wann-d{background:rgba(255,255,255,.12);backdrop-filter:blur(8px);border-radius:14px;padding:12px 16px;text-align:center;flex-shrink:0;min-width:62px}
.wann-d .dy{font-size:1.5rem;font-weight:900;display:block}.wann-d .mo{font-size:.62rem;font-weight:700;text-transform:uppercase;opacity:.75}
.wann-i h4{font-size:1rem;font-weight:700;margin:0 0 4px}.wann-i p{font-size:.78rem;opacity:.75;line-height:1.55;margin:0}
.wann-btn{display:block;text-align:center;background:#fff;color:#2563eb;font-weight:700;padding:16px;border-radius:16px;margin-top:24px;text-decoration:none;transition:.2s;position:relative;z-index:1;font-size:.95rem}
.wann-btn:hover{background:#eff6ff;transform:translateY(-2px);box-shadow:0 4px 16px rgba(0,0,0,.1)}

/* Footer */
.wfoot{background:linear-gradient(135deg,#1e3a5f,#1d4ed8);padding:64px 0 32px;color:#fff;position:relative;overflow:hidden}
.wfoot::before{content:'';position:absolute;top:-120px;right:-120px;width:500px;height:500px;background:rgba(37,99,235,.06);border-radius:50%}
.wfoot-in{max-width:1280px;margin:0 auto;padding:0 28px}
.wfoot-g{display:grid;grid-template-columns:2fr 1fr 1fr;gap:48px;margin-bottom:48px}
.wfoot-b p{color:rgba(255,255,255,.65);font-size:.88rem;line-height:1.7;margin:16px 0 24px;max-width:360px}
.wfoot-s{display:flex;gap:10px}
.wfoot-s a{width:40px;height:40px;background:rgba(255,255,255,.12);border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;text-decoration:none;transition:.2s}
.wfoot-s a:hover{background:#fff;color:#2563eb;transform:translateY(-3px)}
.wfoot h4{font-size:1rem;font-weight:700;margin:0 0 20px}
.wfoot-l{list-style:none;padding:0;margin:0}
.wfoot-l li{margin-bottom:12px}
.wfoot-l a{color:rgba(255,255,255,.65);text-decoration:none;font-size:.88rem;transition:.2s}
.wfoot-l a:hover{color:#fff;padding-left:4px}
.wfoot-fa{display:flex;align-items:center;justify-content:space-between;padding:13px 18px;border-radius:14px;margin-bottom:10px;text-decoration:none;transition:.2s;font-weight:700;font-size:.88rem}
.wfoot-fl{background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.15);color:rgba(255,255,255,.9)}
.wfoot-fl:hover{background:rgba(255,255,255,.2);color:#fff}
.wfoot-fr{background:#fff;color:#2563eb}
.wfoot-fr:hover{background:#eff6ff}
.wfoot-bt{border-top:1px solid rgba(255,255,255,.15);padding-top:24px;display:flex;justify-content:space-between;align-items:center;font-size:.8rem;color:rgba(255,255,255,.5)}

/* Animations */
.fu{opacity:0;transform:translateY(24px);transition:opacity .7s cubic-bezier(.4,0,.2,1),transform .7s cubic-bezier(.4,0,.2,1)}.fu.v{opacity:1;transform:translateY(0)}
.d1{transition-delay:.1s}.d2{transition-delay:.2s}.d3{transition-delay:.3s}.d4{transition-delay:.4s}

/* Responsive */
@media(max-width:1024px){
    .whero h1{font-size:3rem}
    .whero-in,.wabout-in,.wserv-g,.wnews-g{grid-template-columns:1fr;gap:40px}
    .wfeat-g{grid-template-columns:repeat(2,1fr)}
    .wworks-g{grid-template-columns:repeat(2,1fr)}
    .wfoot-g{grid-template-columns:1fr 1fr}
    .wabout::before{display:none}
    .wab-tag{right:10px}
    .wimg-grid{grid-template-columns:1fr}
    .wimg-main{height:350px}
    .wimg-side{display:none} /* Hide side images on tablet to save space/complexity, or keep them? Let's hide side images to simplify hero on smaller screens */
    .wimg-side{flex-direction:row;display:flex} .wimg-sm{height:180px} /* Actually, let's keep them but row */
}
@media(max-width:768px){
    .wnav{position:relative;background:#fff;padding:14px 0;box-shadow:0 1px 10px rgba(0,0,0,.05)}
    .whero{padding:60px 0;text-align:center}
    .whero{padding:40px 0 60px;text-align:center}
    .whero{padding:10px 0 60px;text-align:center}
    .wnav-in{padding:0 20px}
    .wpills{display:none;position:absolute;top:100%;left:0;right:0;flex-direction:column;background:#fff;padding:0;box-shadow:0 10px 40px rgba(0,0,0,.15);border-top:1px solid #f1f5f9;z-index:101}
    .wpills a{width:100%;text-align:left;background:transparent;padding:16px 24px;border-radius:0;border-bottom:1px solid #f8fafc;font-size:1rem;color:#334155}
    .wpills a:last-child{border-bottom:none}
    .wpills a.on,.wpills a:hover{background:#f8fafc;color:#2563eb;padding-left:28px}
    .wmob{display:block}
    .wacts .login{display:block;padding:8px 12px;font-size:.85rem} 
    .wacts .signup{display:none} 
    .wmob-auth{display:flex!important;padding:20px!important;background:#fff} 
    .wma-btn{border-radius:12px!important;padding:14px!important;font-weight:700!important;border:none;margin-bottom:0!important}
    
    .whero h1{font-size:2.2rem}
    .whero .sub{margin:0 auto 32px}
    .whero-badge{margin:0 auto 24px}
    .wfloat{display:none} /* Hide float card on mobile to prevent obstruction */
    
    .wstats-in{grid-template-columns:repeat(2,1fr);gap:20px}
    .wst+.wst::before{display:none}
    .wst{padding:20px 10px} .wst-n{font-size:2.4rem}
    
    .wfeat-g,.wworks-g{grid-template-columns:1fr}
    
    .wfoot-g{grid-template-columns:1fr;gap:40px}
    .wworks-hd{flex-direction:column;align-items:flex-start;gap:16px}
    .wab-feats{grid-template-columns:1fr}
    
    .wni{flex-direction:column;align-items:flex-start}
    .wni-img{width:100%;height:180px}
    
    /* Services Mobile */
    .wsrv-i{padding:18px 0}
    .wlab-grid{grid-template-rows:auto auto auto} /* Allow flow */
    .wlab-thumbs{display:none} /* Hide thumbs on mobile, too cluttered */
    .wlab-main{height:220px}
    
    section{padding:60px 0!important} /* Normalize padding */
    .wlogo b{font-size:1.1rem}
}
</style>

{{-- ===== NAVBAR ===== --}}
<nav class="wnav" id="navbar">
    <div class="wnav-in">
        <a href="#" class="wlogo"><img src="{{ asset('images/logo-lab.png') }}" alt="Logo"><b>Lab<span class="ac">Informatika</span></b></a>
        <div class="wpills" id="navLinks">
            <a href="#about" class="on">Tentang</a><a href="#services">Fasilitas</a><a href="#features">Fitur</a><a href="#works">Karya</a>
            {{-- Mobile only auth links --}}
            <div class="wmob-auth" style="display:none;width:100%;flex-direction:column;gap:10px;padding-top:16px;margin-top:8px;border-top:1px solid #f1f5f9">
                @auth
                    <a href="{{ url('/' . Auth::user()->role . '/dashboard') }}" class="wma-btn" style="background:#0f172a;color:#fff;text-align:center;justify-content:center">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="wma-btn" style="background:#fff;border:1px solid #e2e8f0;color:#64748b;text-align:center;justify-content:center">Masuk</a>
                    <a href="{{ route('register') }}" class="wma-btn" style="background:#2563eb;color:#fff;text-align:center;justify-content:center">Daftar</a>
                @endauth
            </div>
        </div>
        <div class="wacts">
            @auth
                <a href="{{ url('/' . Auth::user()->role . '/dashboard') }}" class="dash">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="login">Masuk</a>
                <a href="{{ route('register') }}" class="signup">Daftar</a>
            @endauth
            <button class="wmob" onclick="document.getElementById('navLinks').style.display=document.getElementById('navLinks').style.display==='flex'?'none':'flex'"><i class="fas fa-bars"></i></button>
        </div>
    </div>
</nav>

{{-- ===== HERO ===== --}}
<section class="whero">
    <div class="whero-in">
        <div class="fu">
            <div class="whero-badge"><span class="dot"></span>Universitas Muhammadiyah Parepare</div>
            <h1>Laboratorium<br><span>Teknik Informatika</span></h1>
            <p class="sub">Laboratorium Komputer sebagai pusat praktikum dan pengembangan teknologi. Mendukung mahasiswa belajar, berkreasi, dan berinovasi di era digital.</p>
            <a href="#about" class="wcta">Jelajahi Lab <span class="arr"><i class="fas fa-arrow-right" style="font-size:.8rem"></i></span></a>
        </div>
        <div class="whero-vis fu d2">
            <div class="geo1"></div><div class="geo2"></div><div class="geo3"></div>
            @php
                $heroMain = $heroImages->where('position', 1)->first();
                $heroTopRight = $heroImages->where('position', 2)->first();
                $heroBotRight = $heroImages->where('position', 3)->first();
            @endphp
            <div class="wimg-grid">
                <div class="wimg-main">
                    @if($heroMain)
                        <img src="{{ asset('storage/' . $heroMain->image) }}" alt="{{ $heroMain->title ?? 'Lab' }}">
                        <div class="tag"><h3>{{ $heroMain->title ?? 'Lab Komputer' }}</h3><p>Fasilitas Modern & Lengkap</p></div>
                    @else
                        <img src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?q=80&w=600&auto=format&fit=crop" alt="Lab">
                        <div class="tag"><h3>Lab Komputer</h3><p>Fasilitas Modern & Lengkap</p></div>
                    @endif
                </div>
                <div class="wimg-side">
                    <div class="wimg-sm">
                        @if($heroTopRight)
                            <img src="{{ asset('storage/' . $heroTopRight->image) }}" alt="{{ $heroTopRight->title ?? 'Lab' }}">
                        @else
                            <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=400&auto=format&fit=crop" alt="Coding">
                        @endif
                    </div>
                    <div class="wimg-sm">
                        @if($heroBotRight)
                            <img src="{{ asset('storage/' . $heroBotRight->image) }}" alt="{{ $heroBotRight->title ?? 'Lab' }}">
                        @else
                            <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=400&auto=format&fit=crop" alt="Learning">
                        @endif
                    </div>
                </div>
            </div>
            <div class="wfloat"><div class="ic"><i class="fas fa-flask"></i></div><div><div class="lb">Total Laboratorium</div><div class="vl">{{ $laboratories->count() }} Lab Aktif</div></div></div>
        </div>
    </div>
</section>

{{-- ===== STATS ===== --}}
<section class="wstats fu">
    <div class="wstats-in">
        <div class="wst"><div class="wst-ic"><i class="fas fa-user-graduate"></i></div><div class="wst-n counter" data-target="500">0</div><div class="wst-l">Mahasiswa Aktif</div></div>
        <div class="wst"><div class="wst-ic"><i class="fas fa-book-open"></i></div><div class="wst-n counter" data-target="20">0</div><div class="wst-l">Mata Praktikum</div></div>
        <div class="wst"><div class="wst-ic"><i class="fas fa-chalkboard-teacher"></i></div><div class="wst-n counter" data-target="30">0</div><div class="wst-l">Instruktur Profesional</div></div>
        <div class="wst"><div class="wst-ic"><i class="fas fa-laptop-code"></i></div><div class="wst-n counter" data-target="10">0</div><div class="wst-l">Laboratorium</div></div>
    </div>
</section>

{{-- ===== ABOUT ===== --}}
<section id="about" class="wabout">
    <div class="wabout-in">
        <div class="wab-img fu">
            <img src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?q=80&w=800&auto=format&fit=crop" alt="Lab">
            <div class="wab-tag"><i class="fas fa-award"></i> Fasilitas Unggulan</div>
        </div>
        <div class="wab-card fu d1">
            <div class="slbl">Tentang Kami</div>
            <h2 class="stit">Membangun Masa Depan<br>Digital Bersama</h2>
            <p class="sdsc">Laboratorium Teknik Informatika UMPAR hadir dengan fasilitas lengkap dan modern untuk menunjang pembelajaran praktikum serta inovasi di bidang teknologi.</p>
            <div class="wab-feats">
                @forelse($facilities as $facility)
                <div class="wab-fi">
                    <div class="ic"><i class="{{ $facility->icon ?? 'fas fa-check-circle' }}"></i></div>
                    <div><h4>{{ $facility->name }}</h4><p>{{ $facility->description ?? '' }}</p></div>
                </div>
                @empty
                <div class="wab-fi"><div class="ic"><i class="fas fa-desktop"></i></div><div><h4>Perangkat Terkini</h4><p>Komputer spesifikasi tinggi</p></div></div>
                <div class="wab-fi"><div class="ic"><i class="fas fa-shield-alt"></i></div><div><h4>Lingkungan Kondusif</h4><p>Ruangan ber-AC & internet cepat</p></div></div>
                <div class="wab-fi"><div class="ic"><i class="fas fa-users"></i></div><div><h4>Instruktur Berpengalaman</h4><p>Dosen & asisten kompeten</p></div></div>
                <div class="wab-fi"><div class="ic"><i class="fas fa-code"></i></div><div><h4>Software Berlisensi</h4><p>Akses penuh perangkat profesional</p></div></div>
                @endforelse
            </div>
        </div>
    </div>
</section>

{{-- ===== SERVICES ===== --}}
<section id="services" class="wserv">
    <div class="wserv-in">
        <div class="wserv-g">
            <div class="fu">
                <div class="slbl">Laboratorium</div>
                <h2 class="stit">Laboratorium &<br>Fasilitas Unggulan</h2>
                <p class="sdsc" style="margin-bottom:32px">Berbagai laboratorium dan fasilitas yang siap mendukung kegiatan akademik dan riset mahasiswa.</p>
                <div class="wsrv-list" id="labList">
                    @forelse($laboratories as $i => $lab)
                    <div class="wsrv-i {{ $i === 0 ? 'active' : '' }}" data-lab-index="{{ $i }}" data-lab-name="{{ $lab->name }}" data-lab-tagline="{{ $lab->tagline }}" data-lab-desc="{{ $lab->description }}" data-lab-img="{{ $lab->image ? asset('storage/' . $lab->image) : '' }}">
                        <span class="wsrv-nm">{{ str_pad($i+1,2,'0',STR_PAD_LEFT) }}</span>
                        <div style="flex:1">
                            <div class="wsrv-tt">{{ $lab->name }}</div>
                            <div class="wsrv-tg">{{ $lab->tagline }}</div>
                        </div>
                        <span class="wsrv-ar"><i class="fas fa-arrow-right"></i></span>
                    </div>
                    @empty
                    <div style="color:#94a3b8;padding:20px 0">Belum ada data lab.</div>
                    @endforelse
                </div>
            </div>
            <div class="fu d2">
                @if($laboratories->count() >= 1)
                <div class="wlab-grid" id="labGrid">
                    {{-- Main large image --}}
                    <div class="wlab-main">
                        <img id="labMainImg" src="{{ $laboratories->first()->image ? asset('storage/' . $laboratories->first()->image) : 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=800&auto=format&fit=crop' }}" alt="{{ $laboratories->first()->name }}">
                        <div class="wlab-cap">
                            <h3 id="labMainName">{{ $laboratories->first()->name }}</h3>
                            <p id="labMainTagline">{{ $laboratories->first()->tagline }}</p>
                        </div>
                    </div>
                    {{-- Thumbnail row --}}
                    <div class="wlab-thumbs">
                        @foreach($laboratories->skip(1)->take(2) as $j => $thumbLab)
                        <div class="wlab-thumb" data-lab-index="{{ $loop->index + 1 }}">
                            <img src="{{ $thumbLab->image ? asset('storage/' . $thumbLab->image) : 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?q=80&w=400&auto=format&fit=crop' }}" alt="{{ $thumbLab->name }}">
                            <span class="wlab-tname">{{ $thumbLab->tagline }}</span>
                        </div>
                        @endforeach
                    </div>
                    {{-- Description --}}
                    <div class="wlab-desc">
                        <p id="labDescText">{{ $laboratories->first()->description }}</p>
                    </div>
                </div>
                @else
                <div style="color:#94a3b8;padding:40px;text-align:center">Belum ada data laboratorium.</div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- ===== FEATURES ===== --}}
<section id="features" class="wfeat">
    <div class="wfeat-in">
        <div class="wfeat-hd fu">
            <div class="slbl" style="justify-content:center">Fitur Unggulan</div>
            <h2 class="stit" style="text-align:center">Semua yang Anda Butuhkan</h2>
            <p class="sdsc" style="margin:0 auto;text-align:center">Kelola seluruh aktivitas praktikum dengan fitur lengkap dan mudah digunakan.</p>
        </div>
        <div class="wfeat-g">
            <div class="wfc wfc--blue fu d1"><span class="wfc-step">01</span><div class="wfc-ic" style="background:linear-gradient(135deg,#3b82f6,#6366f1)"><i class="fas fa-clipboard-list"></i></div><h3>Pendaftaran Online</h3><p>Daftar praktikum secara online kapan saja dan dimana saja dengan mudah.</p></div>
            <div class="wfc wfc--green fu d2"><span class="wfc-step">02</span><div class="wfc-ic" style="background:linear-gradient(135deg,#10b981,#14b8a6)"><i class="fas fa-calendar-alt"></i></div><h3>Jadwal Realtime</h3><p>Cek jadwal praktikum terkini, ruangan, dan instruktur secara langsung.</p></div>
            <div class="wfc wfc--orange fu d3"><span class="wfc-step">03</span><div class="wfc-ic" style="background:linear-gradient(135deg,#f97316,#ef4444)"><i class="fas fa-user-check"></i></div><h3>Absensi Digital</h3><p>Sistem pencatatan kehadiran digital yang akurat per pertemuan.</p></div>
            <div class="wfc wfc--purple fu d4"><span class="wfc-step">04</span><div class="wfc-ic" style="background:linear-gradient(135deg,#8b5cf6,#ec4899)"><i class="fas fa-chart-line"></i></div><h3>Rekap Nilai</h3><p>Pantau perkembangan nilai praktikum secara transparan.</p></div>
        </div>
    </div>
</section>

{{-- ===== WORKS ===== --}}
<section id="works" class="wworks">
    <div class="wworks-in">
        <div class="wworks-hd fu">
            <div><div class="slbl">Showcase</div><h2 class="stit">Karya Mahasiswa</h2><p class="sdsc">Inovasi terbaik dari mahasiswa kami.</p></div>
            <a href="#" style="color:#2563eb;font-weight:700;text-decoration:none;display:flex;align-items:center;gap:8px;font-size:.9rem">Lihat Semua <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="wworks-g">
            @forelse($studentWorks->take(3) as $w)
            <div class="wwc fu">
                <div class="wwc-img">
                    @if($w->image)<img src="{{ Str::startsWith($w->image,['http://','https://'])?$w->image:asset('storage/'.$w->image) }}" alt="{{ $w->title }}">
                    @else<div style="width:100%;height:100%;background:#e2e8f0;display:flex;align-items:center;justify-content:center;color:#94a3b8"><i class="fas fa-image" style="font-size:2rem"></i></div>@endif
                    <div class="wwc-img-tags">@foreach($w->tech_tags as $t)<span class="wwc-img-tag">{{ $t }}</span>@endforeach</div>
                </div>
                <div class="wwc-b">
                    <h3>{{ $w->title }}</h3><p>{{ Str::limit($w->description,100) }}</p>
                    <div class="wwc-au"><i class="fas fa-user-circle" style="color:#94a3b8;font-size:1.2rem"></i><span>{{ $w->student_name }}</span></div>
                </div>
            </div>
            @empty
            <div style="grid-column:1/-1;text-align:center;padding:48px;color:#94a3b8;border:2px dashed #e2e8f0;border-radius:24px">Belum ada karya.</div>
            @endforelse
        </div>
    </div>
</section>

{{-- ===== NEWS ===== --}}
<section class="wnews">
    <div class="wnews-in">
        <div class="fu"><div class="slbl">Informasi</div><h2 class="stit">Berita & Pengumuman</h2></div>
        <div class="wnews-g">
            <div class="fu d1" style="display:flex;flex-direction:column;justify-content:space-between;gap:16px">
                @forelse($news->take(3) as $n)
                <div class="wni">
                    <div class="wni-img">
                        @if($n->image)<img src="{{ Str::startsWith($n->image,['http://','https://'])?$n->image:asset('storage/'.$n->image) }}" alt="{{ $n->title }}">@else<div style="width:100%;height:100%;background:linear-gradient(135deg,#e2e8f0,#cbd5e1);display:flex;align-items:center;justify-content:center;color:#94a3b8"><i class="fas fa-newspaper" style="font-size:1.2rem"></i></div>@endif
                        <span class="wni-badge">Berita</span>
                    </div>
                    <div class="wni-body">
                        <div class="wni-dt">{{ $n->published_at->format('d M Y') }}</div>
                        <h4>{{ $n->title }}</h4>
                        <p class="wni-exc">{{ Str::limit($n->excerpt ?? $n->content ?? '', 80) }}</p>
                        <span class="wni-more">Baca Selengkapnya <i class="fas fa-arrow-right" style="font-size:.6rem"></i></span>
                    </div>
                </div>
                @empty<p style="color:#94a3b8">Tidak ada berita.</p>@endforelse
            </div>
            <div class="fu d2" style="display:flex;flex-direction:column">
                <div class="wann" style="flex:1;display:flex;flex-direction:column">
                    <h3 style="font-size:1.15rem;font-weight:800;margin:0 0 20px;position:relative;z-index:1">📢 Pengumuman</h3>
                    @forelse($announcements->take(2) as $a)
                    <div class="wann-i"><div class="wann-d"><span class="dy">{{ $a->event_date->format('d') }}</span><span class="mo">{{ $a->event_date->format('M') }}</span></div><div><h4>{{ $a->title }}</h4><p>{{ Str::limit($a->content,80) }}</p></div></div>
                    @empty<div style="text-align:center;padding:30px 0;opacity:.7;position:relative;z-index:1"><i class="fas fa-bell-slash" style="font-size:2rem;opacity:.4;display:block;margin-bottom:12px"></i><p>Tidak ada pengumuman aktif.</p></div>@endforelse
                    <div style="flex:1"></div>
                    <a href="#" class="wann-btn">Lihat Semua Agenda</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== FOOTER ===== --}}
<footer class="wfoot">
    <div class="wfoot-in">
        <div class="wfoot-g fu">
            <div class="wfoot-b">
                <a href="#" class="wlogo" style="text-decoration:none"><img src="{{ asset('images/logo-lab.png') }}" alt="Logo" style="height:44px"><b style="color:#fff;font-size:1.2rem">Lab<span style="color:rgba(255,255,255,.6)">Informatika</span></b></a>
                <p>Sistem Informasi Laboratorium Praktikum Universitas Muhammadiyah Parepare — solusi digital pengelolaan praktikum modern.</p>
                <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:24px">
                    <div style="display:flex;align-items:center;gap:10px;font-size:.82rem;color:rgba(255,255,255,.65)"><i class="fas fa-map-marker-alt" style="width:16px;text-align:center;color:#60a5fa"></i> Jl. Jend. Ahmad Yani KM. 6, Parepare, Sulawesi Selatan</div>
                    <div style="display:flex;align-items:center;gap:10px;font-size:.82rem;color:rgba(255,255,255,.65)"><i class="fas fa-envelope" style="width:16px;text-align:center;color:#60a5fa"></i> labinformatika@umpar.ac.id</div>
                    <div style="display:flex;align-items:center;gap:10px;font-size:.82rem;color:rgba(255,255,255,.65)"><i class="fas fa-phone-alt" style="width:16px;text-align:center;color:#60a5fa"></i> (0421) 22757</div>
                </div>
                <div class="wfoot-s"><a href="#"><i class="fab fa-facebook-f"></i></a><a href="#"><i class="fab fa-instagram"></i></a><a href="https://www.youtube.com/@umpar" target="_blank"><i class="fab fa-youtube"></i></a></div>
            </div>
            <div><h4>Quick Links</h4><ul class="wfoot-l"><li><a href="#about">Tentang Kami</a></li><li><a href="#services">Fasilitas</a></li><li><a href="#features">Fitur Unggulan</a></li><li><a href="#works">Karya Mahasiswa</a></li></ul></div>
            <div><h4>Akses Portal</h4><a href="{{ route('login') }}" class="wfoot-fa wfoot-fl"><span>Login User</span><i class="fas fa-sign-in-alt"></i></a><a href="{{ route('register') }}" class="wfoot-fa wfoot-fr"><span>Daftar Akun</span><i class="fas fa-user-plus"></i></a></div>
        </div>
        <div class="wfoot-bt"><p>&copy; {{ date('Y') }} Universitas Muhammadiyah Parepare. All rights reserved.</p><p>Dikembangkan dengan <i class="fas fa-heart" style="opacity:.5;margin:0 4px"></i> oleh Tim Lab IT</p></div>
    </div>
</footer>

{{-- ===== SCRIPTS ===== --}}
<script>
const nb=document.getElementById('navbar');
window.addEventListener('scroll',()=>nb.classList.toggle('scrolled',scrollY>20));
const obs=new IntersectionObserver(e=>e.forEach(x=>{if(x.isIntersecting)x.target.classList.add('v')}),{threshold:.1,rootMargin:'0px 0px -40px 0px'});
document.querySelectorAll('.fu').forEach(el=>obs.observe(el));
const cobs=new IntersectionObserver(e=>e.forEach(x=>{if(x.isIntersecting){const t=+x.target.dataset.target,d=2e3,s=t/(d/16);let c=0;const u=()=>{c+=s;if(c<t){x.target.textContent=Math.ceil(c)+'+';requestAnimationFrame(u)}else x.target.textContent=t+'+'};u();cobs.unobserve(x.target)}}),{threshold:.5});
document.querySelectorAll('.counter').forEach(el=>cobs.observe(el));
document.querySelectorAll('a[href^="#"]').forEach(a=>a.addEventListener('click',e=>{e.preventDefault();const t=document.querySelector(a.getAttribute('href'));if(t)t.scrollIntoView({behavior:'smooth',block:'start'})}));

// Lab grid interaction
(function(){
    const items=document.querySelectorAll('#labList .wsrv-i');
    const mainImg=document.getElementById('labMainImg');
    const mainName=document.getElementById('labMainName');
    const mainTagline=document.getElementById('labMainTagline');
    const descText=document.getElementById('labDescText');
    const thumbsContainer=document.querySelector('.wlab-thumbs');
    if(!items.length||!mainImg)return;

    // Build labs array from data attributes
    const labs=[];
    items.forEach(item=>{
        labs.push({
            name:item.dataset.labName,
            tagline:item.dataset.labTagline,
            desc:item.dataset.labDesc,
            img:item.dataset.labImg
        });
    });

    let currentMain=0;

    function setActive(index){
        if(index===currentMain)return;
        currentMain=index;
        // Update active state on left list
        items.forEach(i=>i.classList.remove('active'));
        items[index].classList.add('active');
        // Update main image with fade
        mainImg.style.opacity='0';
        setTimeout(()=>{
            mainImg.src=labs[index].img||'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=800&auto=format&fit=crop';
            mainImg.alt=labs[index].name;
            mainName.textContent=labs[index].name;
            mainTagline.textContent=labs[index].tagline;
            descText.textContent=labs[index].desc;
            mainImg.style.opacity='1';
        },250);
        // Update thumbnails (show the other 2 labs)
        const others=labs.filter((_,i)=>i!==index);
        const otherIndices=labs.map((_,i)=>i).filter(i=>i!==index);
        if(thumbsContainer){
            const thumbs=thumbsContainer.querySelectorAll('.wlab-thumb');
            thumbs.forEach((thumb,ti)=>{
                if(others[ti]){
                    thumb.querySelector('img').src=others[ti].img||'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?q=80&w=400&auto=format&fit=crop';
                    thumb.querySelector('.wlab-tname').textContent=others[ti].tagline;
                    thumb.dataset.labIndex=otherIndices[ti];
                }
            });
        }
    }

    // Hover/click on left list
    items.forEach((item,i)=>{
        item.addEventListener('mouseenter',()=>setActive(i));
        item.addEventListener('click',()=>setActive(i));
    });

    // Click on thumbnail to swap to main
    if(thumbsContainer){
        thumbsContainer.addEventListener('click',e=>{
            const thumb=e.target.closest('.wlab-thumb');
            if(thumb){
                const idx=parseInt(thumb.dataset.labIndex);
                if(!isNaN(idx))setActive(idx);
            }
        });
    }
})();
</script>
</body>
</html>
