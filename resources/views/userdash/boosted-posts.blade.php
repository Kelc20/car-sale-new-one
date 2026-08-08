<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boosted Posts - Vehicle Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{asset('assets/css/styles.css')}}">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.11/clipboard.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.1/build/qrcode.min.js"></script>

<style>
/* =============================================
   SOCIAL POST CANVAS — THEME-AWARE
   ============================================= */

/* Preview wrapper */
.social-canvas-wrapper {
    width: 540px;
    height: 540px;
    overflow: hidden;
    border-radius: 12px;
    box-shadow: 0 12px 40px rgba(0,0,0,0.5);
    margin: 0 auto;
    flex-shrink: 0;
}
#socialPostCanvas {
    width: 1080px;
    height: 1080px;
    position: relative;
    transform: scale(0.5);
    transform-origin: top left;
    overflow: hidden;
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    background: #ffffff;
}

/* ── Left / Right panels ── */
.sp-left-panel {
    position: absolute; top: 0; left: 0;
    width: 432px; height: 100%; z-index: 2;
    transition: background 0.3s;
}
.sp-left-panel::after {
    content: '';
    position: absolute; top: 0; right: -80px;
    width: 0; height: 0;
    border-top: 1080px solid transparent;
    border-right: 80px solid transparent;
    z-index: 3;
}
.sp-right-panel {
    position: absolute; top: 0; right: 0;
    width: 648px; height: 100%; z-index: 1;
}

/* ── Accent strips ── */
.sp-orange-strip-top {
    position: absolute; top: 0; left: 0; right: 0;
    height: 10px; z-index: 10;
}
.sp-orange-strip-bottom {
    position: absolute; bottom: 0; left: 0; right: 0;
    height: 10px; z-index: 10;
}
.sp-orange-line {
    position: absolute; top: 10px; bottom: 10px;
    left: 432px; width: 6px; z-index: 8;
}

/* ── Vehicle image ── */
.sp-vehicle-image {
    position: absolute; top: 10px; right: 0;
    width: 648px; height: 500px; overflow: hidden; z-index: 3;
}
.sp-vehicle-image img { width: 100%; height: 100%; object-fit: cover; }
.sp-image-overlay {
    position: absolute; bottom: 0; left: 0; right: 0;
    height: 150px;
}
.sp-img-placeholder {
    width: 100%; height: 100%;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    font-size: 70px;
}

/* ── Type badge ── */
.sp-type-badge {
    position: absolute; top: 30px; right: 24px;
    padding: 12px 30px; border-radius: 40px;
    font-size: 20px; font-weight: 800;
    letter-spacing: 2px; text-transform: uppercase;
    z-index: 10; box-shadow: 0 6px 20px rgba(0,0,0,0.25);
}

/* ── Left content ── */
.sp-left-content {
    position: absolute;
    top: 50px; left: 30px; right: 0; bottom: 50px;
    z-index: 5; display: flex; flex-direction: column;
}
.sp-brand { display: flex; align-items: center; gap: 12px; margin-bottom: 40px; }
.sp-brand-icon {
    width: 56px; height: 56px; border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 28px; color: white; flex-shrink: 0;
}
.sp-brand-text { font-size: 18px; font-weight: 800; color: white; letter-spacing: 1px; line-height: 1.2; }
.sp-brand-sub  { font-size: 12px; color: rgba(255,255,255,0.5); letter-spacing: 2px; text-transform: uppercase; }

.sp-vehicle-name { flex: 0 0 auto; margin-bottom: 18px; }
.sp-year  { font-size: 24px; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; margin-bottom: 2px; }
.sp-make  { font-size: 54px; font-weight: 900; color: #ffffff; line-height: 1; letter-spacing: -1px; text-shadow: 0 2px 8px rgba(0,0,0,0.3); }
.sp-model { font-size: 36px; font-weight: 600; color: rgba(255,255,255,0.75); letter-spacing: 1px; }

/* Price box */
.sp-price-box {
    border-radius: 14px; padding: 18px 22px;
    margin-bottom: 22px; flex-shrink: 0;
}
.sp-price-label { font-size: 13px; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 4px; color: rgba(255,255,255,0.85); }
.sp-price-value { font-size: 32px; font-weight: 900; color: #fff; line-height: 1; text-shadow: 0 2px 6px rgba(0,0,0,0.2); }

/* Specs */
.sp-specs-list { display: flex; flex-direction: column; gap: 10px; margin-bottom: 22px; flex-shrink: 0; }
.sp-spec-row   { display: flex; align-items: center; gap: 12px; }
.sp-spec-dot   { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.sp-spec-key   { font-size: 15px; width: 130px; flex-shrink: 0; color: rgba(255,255,255,0.55); font-weight: 500; }
.sp-spec-val-left { font-size: 16px; font-weight: 800; color: #ffffff; letter-spacing: 0.5px; }

/* ── CONTACT — highlighted ── */
.sp-contact-list {
    margin-top: auto;
    padding-top: 14px;
    border-radius: 12px;
    padding: 16px 18px;
    margin-top: auto;
}
.sp-contact-row {
    display: flex; align-items: center; gap: 12px;
    margin-bottom: 12px;
    background: rgba(255,255,255,0.12);
    border-radius: 10px;
    padding: 12px 16px;
    backdrop-filter: blur(4px);
}
.sp-contact-row:last-child { margin-bottom: 0; }
.sp-contact-row i { font-size: 20px; width: 24px; text-align: center; flex-shrink: 0; }
.sp-contact-row span { font-size: 18px; font-weight: 800; color: #ffffff; letter-spacing: 0.5px; }

/* ── Stat cards ── */
.sp-stat-card {
    background: white;
    border-radius: 14px; padding: 16px 10px;
    text-align: center; box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}
.sp-stat-card i    { font-size: 26px; margin-bottom: 6px; display: block; }
.sp-stat-val       { font-size: 18px; font-weight: 900; display: block; margin-bottom: 2px; }
.sp-stat-lbl       { font-size: 11px; color: #888; text-transform: uppercase; letter-spacing: 1px; }

/* Right bottom */
.sp-right-bottom {
    position: absolute; top: 520px; right: 0;
    width: 648px; bottom: 10px; z-index: 5;
    padding: 20px 30px 20px 50px;
    display: flex; flex-direction: column; justify-content: space-between;
}
.sp-stat-cards { display: grid; grid-template-columns: repeat(3,1fr); gap: 12px; margin-bottom: 16px; }
.sp-feature-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 14px; }
.sp-chip {
    border-radius: 20px; padding: 7px 18px;
    font-size: 15px; font-weight: 700;
    display: flex; align-items: center; gap: 7px;
}
.sp-chip i { font-size: 14px; }
.sp-description { font-size: 14px; color: #555; line-height: 1.5; margin-bottom: 14px; }

/* QR row */
.sp-qr-row {
    display: flex; align-items: center; gap: 16px;
    background: white; border-radius: 14px;
    padding: 14px 18px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}
.sp-qr-canvas-wrap {
    width: 80px; height: 80px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
}
.sp-qr-text h6 { font-size: 17px; font-weight: 900; margin: 0 0 4px; }
.sp-qr-text p  { font-size: 13px; color: #777; margin: 0; line-height: 1.4; }
.sp-qr-scan-badge {
    display: inline-block; margin-top: 6px;
    color: white; border-radius: 20px;
    padding: 4px 14px; font-size: 12px;
    font-weight: 800; letter-spacing: 1px;
}

/* ══════════════════════════════════════════════
   THEME DEFINITIONS  (applied to #socialPostCanvas)
══════════════════════════════════════════════ */

/* ─── THEME: blue-orange (default) ─── */
#socialPostCanvas.theme-blue-orange .sp-left-panel { background: linear-gradient(175deg,#0a2463 0%,#1b3f8e 40%,#0d3272 70%,#061a4a 100%); }
#socialPostCanvas.theme-blue-orange .sp-left-panel::after { border-top-color: #0a2463; }
#socialPostCanvas.theme-blue-orange .sp-right-panel { background: #f8f9fc; }
#socialPostCanvas.theme-blue-orange .sp-orange-strip-top,
#socialPostCanvas.theme-blue-orange .sp-orange-strip-bottom { background: linear-gradient(90deg,#ff4500,#ff8c00,#ffb347); }
#socialPostCanvas.theme-blue-orange .sp-orange-line { background: linear-gradient(180deg,#ff4500,#ff8c00,#ff4500); }
#socialPostCanvas.theme-blue-orange .sp-image-overlay { background: linear-gradient(transparent,rgba(248,249,252,0.95)); }
#socialPostCanvas.theme-blue-orange .sp-img-placeholder { background: linear-gradient(135deg,#e8eef8,#cdd8f0); color: #8aa0cc; }
#socialPostCanvas.theme-blue-orange .sp-type-badge { background: #ff4500; color: #fff; }
#socialPostCanvas.theme-blue-orange .sp-brand-icon { background: linear-gradient(135deg,#ff4500,#ff8c00); box-shadow: 0 6px 20px rgba(255,69,0,0.4); }
#socialPostCanvas.theme-blue-orange .sp-year { color: #ff8c00; }
#socialPostCanvas.theme-blue-orange .sp-price-box { background: linear-gradient(135deg,#ff4500,#ff7700); box-shadow: 0 8px 30px rgba(255,69,0,0.4); }
#socialPostCanvas.theme-blue-orange .sp-spec-dot { background: #ff8c00; }
#socialPostCanvas.theme-blue-orange .sp-contact-row i { color: #ffb347; }
#socialPostCanvas.theme-blue-orange .sp-contact-list { background: rgba(255,255,255,0.07); border-radius: 12px; padding: 12px; }
#socialPostCanvas.theme-blue-orange .sp-stat-card { border-top: 4px solid #ff4500; }
#socialPostCanvas.theme-blue-orange .sp-stat-card i { color: #ff4500; }
#socialPostCanvas.theme-blue-orange .sp-stat-val { color: #0a2463; }
#socialPostCanvas.theme-blue-orange .sp-chip { background: #fff0e8; color: #1a1a1a; }
#socialPostCanvas.theme-blue-orange .sp-chip i { color: #ff4500; }
#socialPostCanvas.theme-blue-orange .sp-qr-row { border-left: 5px solid #ff4500; }
#socialPostCanvas.theme-blue-orange .sp-qr-text h6 { color: #0a2463; }
#socialPostCanvas.theme-blue-orange .sp-qr-scan-badge { background: #ff4500; }

/* ─── THEME: black-gold ─── */
#socialPostCanvas.theme-black-gold .sp-left-panel { background: linear-gradient(175deg,#0d0d0d 0%,#1a1a1a 40%,#111 70%,#000 100%); }
#socialPostCanvas.theme-black-gold .sp-left-panel::after { border-top-color: #0d0d0d; }
#socialPostCanvas.theme-black-gold .sp-right-panel { background: #f9f5e8; }
#socialPostCanvas.theme-black-gold .sp-orange-strip-top,
#socialPostCanvas.theme-black-gold .sp-orange-strip-bottom { background: linear-gradient(90deg,#b8860b,#ffd700,#daa520,#ffd700,#b8860b); }
#socialPostCanvas.theme-black-gold .sp-orange-line { background: linear-gradient(180deg,#b8860b,#ffd700,#b8860b); }
#socialPostCanvas.theme-black-gold .sp-image-overlay { background: linear-gradient(transparent,rgba(249,245,232,0.95)); }
#socialPostCanvas.theme-black-gold .sp-img-placeholder { background: linear-gradient(135deg,#1a1a1a,#2d2d2d); color: rgba(255,215,0,0.3); }
#socialPostCanvas.theme-black-gold .sp-type-badge { background: linear-gradient(135deg,#b8860b,#ffd700); color: #000; font-weight: 900; }
#socialPostCanvas.theme-black-gold .sp-brand-icon { background: linear-gradient(135deg,#b8860b,#ffd700); box-shadow: 0 6px 20px rgba(255,215,0,0.3); }
#socialPostCanvas.theme-black-gold .sp-year { color: #ffd700; }
#socialPostCanvas.theme-black-gold .sp-price-box { background: linear-gradient(135deg,#b8860b,#c8960c); box-shadow: 0 8px 30px rgba(184,134,11,0.4); }
#socialPostCanvas.theme-black-gold .sp-spec-dot { background: #ffd700; }
#socialPostCanvas.theme-black-gold .sp-contact-row i { color: #ffd700; }
#socialPostCanvas.theme-black-gold .sp-contact-list { background: rgba(255,215,0,0.08); border-radius: 12px; padding: 12px; }
#socialPostCanvas.theme-black-gold .sp-stat-card { border-top: 4px solid #b8860b; }
#socialPostCanvas.theme-black-gold .sp-stat-card i { color: #b8860b; }
#socialPostCanvas.theme-black-gold .sp-stat-val { color: #0d0d0d; }
#socialPostCanvas.theme-black-gold .sp-chip { background: #f0e8d0; color: #0d0d0d; }
#socialPostCanvas.theme-black-gold .sp-chip i { color: #b8860b; }
#socialPostCanvas.theme-black-gold .sp-qr-row { border-left: 5px solid #b8860b; }
#socialPostCanvas.theme-black-gold .sp-qr-text h6 { color: #0d0d0d; }
#socialPostCanvas.theme-black-gold .sp-qr-scan-badge { background: linear-gradient(135deg,#b8860b,#ffd700); color: #000; }

/* ─── THEME: navy-cyan ─── */
#socialPostCanvas.theme-navy-cyan .sp-left-panel { background: linear-gradient(175deg,#050d1f 0%,#0a1a3e 45%,#071530 75%,#020a1a 100%); }
#socialPostCanvas.theme-navy-cyan .sp-left-panel::after { border-top-color: #050d1f; }
#socialPostCanvas.theme-navy-cyan .sp-right-panel { background: #f0f6ff; }
#socialPostCanvas.theme-navy-cyan .sp-orange-strip-top,
#socialPostCanvas.theme-navy-cyan .sp-orange-strip-bottom { background: linear-gradient(90deg,#00b4d8,#48cae4,#00cfff,#48cae4,#00b4d8); }
#socialPostCanvas.theme-navy-cyan .sp-orange-line { background: linear-gradient(180deg,#00b4d8,#48cae4,#00b4d8); }
#socialPostCanvas.theme-navy-cyan .sp-image-overlay { background: linear-gradient(transparent,rgba(240,246,255,0.95)); }
#socialPostCanvas.theme-navy-cyan .sp-img-placeholder { background: linear-gradient(135deg,#050d1f,#0a1a3e); color: rgba(0,207,255,0.25); }
#socialPostCanvas.theme-navy-cyan .sp-type-badge { background: linear-gradient(135deg,#0077b6,#00b4d8); color: #fff; }
#socialPostCanvas.theme-navy-cyan .sp-brand-icon { background: linear-gradient(135deg,#00b4d8,#48cae4); box-shadow: 0 6px 20px rgba(0,180,216,0.4); }
#socialPostCanvas.theme-navy-cyan .sp-year { color: #48cae4; }
#socialPostCanvas.theme-navy-cyan .sp-price-box { background: linear-gradient(135deg,#0077b6,#0096c7); box-shadow: 0 8px 30px rgba(0,119,182,0.5); }
#socialPostCanvas.theme-navy-cyan .sp-spec-dot { background: #48cae4; }
#socialPostCanvas.theme-navy-cyan .sp-contact-row i { color: #48cae4; }
#socialPostCanvas.theme-navy-cyan .sp-contact-list { background: rgba(72,202,228,0.1); border-radius: 12px; padding: 12px; }
#socialPostCanvas.theme-navy-cyan .sp-stat-card { border-top: 4px solid #00b4d8; }
#socialPostCanvas.theme-navy-cyan .sp-stat-card i { color: #0077b6; }
#socialPostCanvas.theme-navy-cyan .sp-stat-val { color: #050d1f; }
#socialPostCanvas.theme-navy-cyan .sp-chip { background: #dff4fa; color: #050d1f; }
#socialPostCanvas.theme-navy-cyan .sp-chip i { color: #0077b6; }
#socialPostCanvas.theme-navy-cyan .sp-qr-row { border-left: 5px solid #00b4d8; }
#socialPostCanvas.theme-navy-cyan .sp-qr-text h6 { color: #050d1f; }
#socialPostCanvas.theme-navy-cyan .sp-qr-scan-badge { background: linear-gradient(135deg,#0077b6,#00b4d8); }

/* ─── THEME: teal-coral ─── */
#socialPostCanvas.theme-teal-coral .sp-left-panel { background: linear-gradient(175deg,#012a2a 0%,#034a4a 45%,#023838 75%,#011e1e 100%); }
#socialPostCanvas.theme-teal-coral .sp-left-panel::after { border-top-color: #012a2a; }
#socialPostCanvas.theme-teal-coral .sp-right-panel { background: #f0fafa; }
#socialPostCanvas.theme-teal-coral .sp-orange-strip-top,
#socialPostCanvas.theme-teal-coral .sp-orange-strip-bottom { background: linear-gradient(90deg,#e8573a,#ff7b5a,#f0654a,#ff7b5a,#e8573a); }
#socialPostCanvas.theme-teal-coral .sp-orange-line { background: linear-gradient(180deg,#e8573a,#ff7b5a,#e8573a); }
#socialPostCanvas.theme-teal-coral .sp-image-overlay { background: linear-gradient(transparent,rgba(240,250,250,0.95)); }
#socialPostCanvas.theme-teal-coral .sp-img-placeholder { background: linear-gradient(135deg,#012a2a,#034a4a); color: rgba(255,123,90,0.25); }
#socialPostCanvas.theme-teal-coral .sp-type-badge { background: linear-gradient(135deg,#e8573a,#ff7b5a); color: #fff; }
#socialPostCanvas.theme-teal-coral .sp-brand-icon { background: linear-gradient(135deg,#e8573a,#ff7b5a); box-shadow: 0 6px 20px rgba(232,87,58,0.4); }
#socialPostCanvas.theme-teal-coral .sp-year { color: #7ecece; }
#socialPostCanvas.theme-teal-coral .sp-price-box { background: linear-gradient(135deg,#bf3f25,#e8573a); box-shadow: 0 8px 30px rgba(191,63,37,0.5); }
#socialPostCanvas.theme-teal-coral .sp-spec-dot { background: #7ecece; }
#socialPostCanvas.theme-teal-coral .sp-contact-row i { color: #7ecece; }
#socialPostCanvas.theme-teal-coral .sp-contact-list { background: rgba(126,206,206,0.1); border-radius: 12px; padding: 12px; }
#socialPostCanvas.theme-teal-coral .sp-stat-card { border-top: 4px solid #e8573a; }
#socialPostCanvas.theme-teal-coral .sp-stat-card i { color: #bf3f25; }
#socialPostCanvas.theme-teal-coral .sp-stat-val { color: #012a2a; }
#socialPostCanvas.theme-teal-coral .sp-chip { background: #ffe5df; color: #012a2a; }
#socialPostCanvas.theme-teal-coral .sp-chip i { color: #e8573a; }
#socialPostCanvas.theme-teal-coral .sp-qr-row { border-left: 5px solid #e8573a; }
#socialPostCanvas.theme-teal-coral .sp-qr-text h6 { color: #012a2a; }
#socialPostCanvas.theme-teal-coral .sp-qr-scan-badge { background: linear-gradient(135deg,#bf3f25,#e8573a); }

/* ─── THEME: charcoal-rose ─── */
#socialPostCanvas.theme-charcoal-rose .sp-left-panel { background: linear-gradient(175deg,#1a1a1a 0%,#2d2d2d 45%,#222 75%,#111 100%); }
#socialPostCanvas.theme-charcoal-rose .sp-left-panel::after { border-top-color: #1a1a1a; }
#socialPostCanvas.theme-charcoal-rose .sp-right-panel { background: #fdf6f0; }
#socialPostCanvas.theme-charcoal-rose .sp-orange-strip-top,
#socialPostCanvas.theme-charcoal-rose .sp-orange-strip-bottom { background: linear-gradient(90deg,#b5706a,#e8a598,#c9856e,#e8a598,#b5706a); }
#socialPostCanvas.theme-charcoal-rose .sp-orange-line { background: linear-gradient(180deg,#b5706a,#e8a598,#b5706a); }
#socialPostCanvas.theme-charcoal-rose .sp-image-overlay { background: linear-gradient(transparent,rgba(253,246,240,0.95)); }
#socialPostCanvas.theme-charcoal-rose .sp-img-placeholder { background: linear-gradient(135deg,#1a1a1a,#2d2d2d); color: rgba(232,165,152,0.25); }
#socialPostCanvas.theme-charcoal-rose .sp-type-badge { background: linear-gradient(135deg,#b5706a,#c9856e); color: #fff; }
#socialPostCanvas.theme-charcoal-rose .sp-brand-icon { background: linear-gradient(135deg,#b5706a,#e8a598); box-shadow: 0 6px 20px rgba(181,112,106,0.4); }
#socialPostCanvas.theme-charcoal-rose .sp-year { color: #e8a598; }
#socialPostCanvas.theme-charcoal-rose .sp-price-box { background: linear-gradient(135deg,#8b4a47,#b5706a); box-shadow: 0 8px 30px rgba(139,74,71,0.5); }
#socialPostCanvas.theme-charcoal-rose .sp-spec-dot { background: #e8a598; }
#socialPostCanvas.theme-charcoal-rose .sp-contact-row i { color: #e8a598; }
#socialPostCanvas.theme-charcoal-rose .sp-contact-list { background: rgba(232,165,152,0.1); border-radius: 12px; padding: 12px; }
#socialPostCanvas.theme-charcoal-rose .sp-stat-card { border-top: 4px solid #b5706a; }
#socialPostCanvas.theme-charcoal-rose .sp-stat-card i { color: #8b4a47; }
#socialPostCanvas.theme-charcoal-rose .sp-stat-val { color: #1a1a1a; }
#socialPostCanvas.theme-charcoal-rose .sp-chip { background: #fae8e4; color: #1a1a1a; }
#socialPostCanvas.theme-charcoal-rose .sp-chip i { color: #b5706a; }
#socialPostCanvas.theme-charcoal-rose .sp-qr-row { border-left: 5px solid #b5706a; }
#socialPostCanvas.theme-charcoal-rose .sp-qr-text h6 { color: #1a1a1a; }
#socialPostCanvas.theme-charcoal-rose .sp-qr-scan-badge { background: linear-gradient(135deg,#8b4a47,#b5706a); }

/* ─── THEME: slate-lime ─── */
#socialPostCanvas.theme-slate-lime .sp-left-panel { background: linear-gradient(175deg,#1c2230 0%,#2e3a50 45%,#232f43 75%,#111824 100%); }
#socialPostCanvas.theme-slate-lime .sp-left-panel::after { border-top-color: #1c2230; }
#socialPostCanvas.theme-slate-lime .sp-right-panel { background: #f5faee; }
#socialPostCanvas.theme-slate-lime .sp-orange-strip-top,
#socialPostCanvas.theme-slate-lime .sp-orange-strip-bottom { background: linear-gradient(90deg,#6abf30,#8fd946,#78cc38,#8fd946,#6abf30); }
#socialPostCanvas.theme-slate-lime .sp-orange-line { background: linear-gradient(180deg,#6abf30,#8fd946,#6abf30); }
#socialPostCanvas.theme-slate-lime .sp-image-overlay { background: linear-gradient(transparent,rgba(245,250,238,0.95)); }
#socialPostCanvas.theme-slate-lime .sp-img-placeholder { background: linear-gradient(135deg,#1c2230,#2e3a50); color: rgba(143,217,70,0.25); }
#socialPostCanvas.theme-slate-lime .sp-type-badge { background: linear-gradient(135deg,#4a9020,#6abf30); color: #fff; }
#socialPostCanvas.theme-slate-lime .sp-brand-icon { background: linear-gradient(135deg,#6abf30,#8fd946); box-shadow: 0 6px 20px rgba(106,191,48,0.4); }
#socialPostCanvas.theme-slate-lime .sp-year { color: #8fd946; }
#socialPostCanvas.theme-slate-lime .sp-price-box { background: linear-gradient(135deg,#4a9020,#5aa825); box-shadow: 0 8px 30px rgba(74,144,32,0.5); }
#socialPostCanvas.theme-slate-lime .sp-spec-dot { background: #8fd946; }
#socialPostCanvas.theme-slate-lime .sp-contact-row i { color: #8fd946; }
#socialPostCanvas.theme-slate-lime .sp-contact-list { background: rgba(143,217,70,0.1); border-radius: 12px; padding: 12px; }
#socialPostCanvas.theme-slate-lime .sp-stat-card { border-top: 4px solid #6abf30; }
#socialPostCanvas.theme-slate-lime .sp-stat-card i { color: #4a9020; }
#socialPostCanvas.theme-slate-lime .sp-stat-val { color: #1c2230; }
#socialPostCanvas.theme-slate-lime .sp-chip { background: #e8f5d5; color: #1c2230; }
#socialPostCanvas.theme-slate-lime .sp-chip i { color: #4a9020; }
#socialPostCanvas.theme-slate-lime .sp-qr-row { border-left: 5px solid #6abf30; }
#socialPostCanvas.theme-slate-lime .sp-qr-text h6 { color: #1c2230; }
#socialPostCanvas.theme-slate-lime .sp-qr-scan-badge { background: linear-gradient(135deg,#4a9020,#6abf30); }

/* ── Theme selector UI ── */
.theme-picker {
    display: flex; gap: 8px; align-items: center;
    flex-wrap: wrap; margin-bottom: 14px;
    padding: 10px 14px;
    background: rgba(255,255,255,0.06);
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.1);
}
.theme-picker-label {
    color: rgba(255,255,255,0.6);
    font-size: 12px; font-weight: 600;
    text-transform: uppercase; letter-spacing: 1px;
    margin-right: 4px; white-space: nowrap;
}
.theme-swatch {
    width: 36px; height: 36px; border-radius: 50%;
    cursor: pointer; border: 3px solid transparent;
    transition: transform 0.15s, border-color 0.15s;
    position: relative; flex-shrink: 0;
    box-shadow: 0 3px 10px rgba(0,0,0,0.4);
}
.theme-swatch:hover { transform: scale(1.15); }
.theme-swatch.active { border-color: #ffffff; transform: scale(1.2); }
.theme-swatch[data-theme="blue-orange"]   { background: conic-gradient(#0a2463 0% 50%, #ff4500 50% 100%); }
.theme-swatch[data-theme="black-gold"]    { background: conic-gradient(#111111 0% 50%, #ffd700 50% 100%); }
.theme-swatch[data-theme="navy-cyan"]     { background: conic-gradient(#050d1f 0% 50%, #48cae4 50% 100%); }
.theme-swatch[data-theme="teal-coral"]    { background: conic-gradient(#012a2a 0% 50%, #ff7b5a 50% 100%); }
.theme-swatch[data-theme="charcoal-rose"] { background: conic-gradient(#1a1a1a 0% 50%, #e8a598 50% 100%); }
.theme-swatch[data-theme="slate-lime"]    { background: conic-gradient(#1c2230 0% 50%, #8fd946 50% 100%); }
.theme-name-badge {
    color: rgba(255,255,255,0.5);
    font-size: 11px; margin-left: auto;
    font-style: italic;
}

/* Modal sizing */
#socialPostModal .modal-dialog { max-width: 680px; }
#socialPostModal .modal-body { background: #1a1a1a; }
</style>
</head>

<body>

@include('userdash.partials.sidebar')

<div class="content-area">

{{-- Toast --}}
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
    <div id="successToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header bg-success text-white">
            <i class="bi bi-check-circle-fill me-2"></i>
            <strong class="me-auto">Success</strong>
            <small>Just now</small>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body"><span id="toastMessage"></span></div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    @if(session('success'))
        const successToast = new bootstrap.Toast(document.getElementById('successToast'));
        document.getElementById('toastMessage').textContent = "{{ session('success') }}";
        successToast.show();
        setTimeout(() => successToast.hide(), 5000);
    @endif
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(alert => {
            setTimeout(() => { try { new bootstrap.Alert(alert).close(); } catch(e){} }, 5000);
        });
    }, 100);
});
</script>

<div class="page-header">
    <div>
        <h2>Boosted Posts</h2>
        <p>Increase visibility and get more inquiries for your listings</p>
    </div>
    <button class="btn btn-primary"><i class="bi bi-rocket"></i> Boost a Listing</button>
</div>

{{-- Stats --}}
<div class="row g-4 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="boost-stat-card">
            <div class="boost-stat-content"><h5>Active Boosts</h5><h2>1</h2></div>
            <div class="boost-stat-icon red"><i class="bi bi-graph-up-arrow"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="boost-stat-card">
            <div class="boost-stat-content"><h5>Total Spent</h5><h2>$44.98</h2></div>
            <div class="boost-stat-icon green"><i class="bi bi-currency-dollar"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="boost-stat-card">
            <div class="boost-stat-content"><h5>Boost Views</h5><h2>801</h2></div>
            <div class="boost-stat-icon yellow"><i class="bi bi-eye"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="boost-stat-card">
            <div class="boost-stat-content"><h5>Boost Inquiries</h5><h2>35</h2></div>
            <div class="boost-stat-icon purple"><i class="bi bi-chat-dots"></i></div>
        </div>
    </div>
</div>

<!-- Welcome Banner (appears at top) -->
<div id="welcomeBanner" style="display: none; background: linear-gradient(90deg, #667eea, #764ba2); color: white; padding: 12px; text-align: center; position: relative; margin-bottom: 20px; border-radius: 8px;">
    <i class="bi bi-megaphone me-2"></i>
    <strong>New Feature!</strong> 
    Create beautiful social media posts from your vehicle ads! 
    Click the <span style="background: rgba(255,255,255,0.2); padding: 3px 8px; border-radius: 4px;">📥 download button</span> next to any ad.
    <button onclick="dismissBanner()" style="background: none; border: none; color: white; position: absolute; right: 10px; top: 50%; transform: translateY(-50%);">
        <i class="bi bi-x-lg"></i>
    </button>
</div>

<script>
// Show banner for first-time users
document.addEventListener('DOMContentLoaded', function() {
    if (!localStorage.getItem('welcome_banner_dismissed')) {
        document.getElementById('welcomeBanner').style.display = 'block';
    }
});

function dismissBanner() {
    document.getElementById('welcomeBanner').style.display = 'none';
    localStorage.setItem('welcome_banner_dismissed', 'true');
}
</script>

{{-- Vehicle Ads --}}
<div class="section-card mt-4">
    <h3 class="section-title">Your Vehicle Ads</h3>

    @if(isset($vehicleAds) && $vehicleAds->count() > 0)
         <div class="table-responsive d-none d-md-block">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Make & Model</th>
                        <th>Year</th>
                        <th>Price</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>End Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vehicleAds as $index => $ad)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $ad->make }} {{ $ad->model }}</strong><br>
                            <small class="text-muted">{{ $ad->category->name ?? 'N/A' }}</small>
                        </td>
                        <td>{{ $ad->year }}</td>
                        <td>
                            @if($ad->type === 'buy')
                                Rs {{ number_format($ad->min_price) }} - {{ number_format($ad->max_price) }}
                            @else
                                Rs {{ number_format($ad->price) }}
                            @endif
                        </td>
                        <td>
                            <span class="badge @if($ad->type === 'sell') bg-success @elseif($ad->type === 'rent') bg-warning @else bg-info @endif">
                                {{ ucfirst($ad->type) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge @if($ad->status === 'approved') bg-success @elseif($ad->status === 'rejected') bg-danger @else bg-warning @endif">
                                {{ ucfirst($ad->status) }}
                            </span>
                        </td>
                        <td>
                            @if($ad->end_date)
                                {{ $ad->end_date->format('M d, Y') }}
                                @php $daysLeft = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($ad->end_date), false); @endphp
                                <br>
                                <small class="@if($daysLeft < 0) text-danger @elseif($daysLeft < 7) text-warning @else text-success @endif">
                                    <i class="bi bi-clock"></i>
                                    @if($daysLeft < 0) Expired {{ abs(round($daysLeft)) }} days ago
                                    @else {{ round($daysLeft) }} days left
                                    @endif
                                </small>
                            @else
                                @if($ad->status == 'approved') <span class="text-muted">Not set</span>
                                @elseif($ad->status == 'pending') <span class="badge bg-warning">Pending Approval</span>
                                @elseif($ad->status == 'rejected') <span class="badge bg-danger">Rejected</span>
                                @else <span class="text-muted">N/A</span>
                                @endif
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">

                                {{-- VIEW --}}
                                <button type="button" class="btn btn-outline-primary view-btn"
                                    data-ad-id="{{ $ad->id }}"
                                    data-ad-make="{{ $ad->make }}"
                                    data-ad-model="{{ $ad->model }}"
                                    data-ad-year="{{ $ad->year }}"
                                    data-ad-price="{{ $ad->price }}"
                                    data-ad-min-price="{{ $ad->min_price }}"
                                    data-ad-max-price="{{ $ad->max_price }}"
                                    data-ad-type="{{ $ad->type }}"
                                    data-ad-status="{{ $ad->status }}"
                                    data-ad-mileage="{{ $ad->mileage }}"
                                    data-ad-fuel="{{ $ad->fuel_type }}"
                                    data-ad-transmission="{{ $ad->transmission }}"
                                    data-ad-condition="{{ $ad->condition }}"
                                    data-ad-description="{{ $ad->description }}"
                                    data-ad-created="{{ $ad->created_at->format('M d, Y') }}"
                                    title="View Details">
                                    <i class="bi bi-eye"></i>
                                </button>

                                {{-- SOCIAL POST DOWNLOAD --}}
                                <button type="button"
                                    class="btn btn-outline-success download-social-btn"
                                    data-ad-id="{{ $ad->id }}"
                                    data-ad-make="{{ $ad->make }}"
                                    data-ad-model="{{ $ad->model }}"
                                    data-ad-year="{{ $ad->year }}"
                                    data-ad-price="{{ $ad->price }}"
                                    data-ad-min-price="{{ $ad->min_price }}"
                                    data-ad-max-price="{{ $ad->max_price }}"
                                    data-ad-mileage="{{ $ad->mileage }}"
                                    data-ad-fuel="{{ $ad->fuel_type }}"
                                    data-ad-transmission="{{ $ad->transmission }}"
                                    data-ad-type="{{ $ad->type }}"
                                    data-ad-features="{{ $ad->features }}"
                                    data-ad-location="{{ $ad->contact_location }}"
                                    data-ad-phone="{{ $ad->contact_phone }}"
                                    data-ad-description="{{ $ad->description }}"
                                    title="📱 Create a beautiful social media post from this ad! Download as PNG/JPG and share on Facebook, Instagram, WhatsApp"
                                    data-bs-toggle="tooltip" data-bs-placement="top">
                                    <i class="bi bi-download"></i>
                                </button>

                                {{-- PROMOTE --}}
                                @php
                                    $adPromotionsList = $adPromotions[$ad->id] ?? collect();
                                    $hasActivePromotion = $adPromotionsList->where('status', 'approved')->count() > 0;
                                    $hasPendingPromotion = $adPromotionsList->where('status', 'pending')->count() > 0;
                                    $promotionCount = $adPromotionsList->count();
                                @endphp
                                <button type="button" class="btn promote-btn
                                    @if($hasActivePromotion) btn-success
                                    @elseif($hasPendingPromotion) btn-warning
                                    @else btn-outline-primary @endif"
                                    data-ad-id="{{ $ad->id }}"
                                    data-ad-make="{{ $ad->make }}"
                                    data-ad-model="{{ $ad->model }}"
                                    data-ad-year="{{ $ad->year }}"
                                    data-ad-price="{{ $ad->price }}"
                                    data-ad-type="{{ $ad->type }}"
                                    data-ad-status="{{ $ad->status }}"
                                    data-ad-created="{{ $ad->created_at->format('M d, Y') }}"
                                    data-promotion-count="{{ $promotionCount }}"
                                    data-has-active-promotion="{{ $hasActivePromotion ? '1' : '0' }}"
                                    data-has-pending-promotion="{{ $hasPendingPromotion ? '1' : '0' }}"
                                    title="Promote">
                                    <i class="bi bi-rocket"></i>
                                    @if($promotionCount > 0)
                                        <span class="badge bg-dark">{{ $promotionCount }}</span>
                                    @endif
                                </button>

                                {{-- EXTEND BUTTON - Updated to open modal --}}
                                <button type="button"
                                    class="btn btn-outline-info extend-btn {{ $ad->status == 'expired' ? 'btn-warning' : '' }}"
                                    data-ad-id="{{ $ad->id }}"
                                    data-ad-title="{{ $ad->make }} {{ $ad->model }}"
                                    data-ad-price="{{ $ad->price }}"
                                    data-ad-end-date="{{ $ad->end_date ? $ad->end_date->format('Y-m-d') : '' }}"
                                    data-ad-status="{{ $ad->status }}"
                                    title="View Extension History"
                                    onclick="showExtensionHistory(this)">
                                    <i class="bi bi-calendar-plus"></i>
                                    @php
                                        if($ad->end_date) {
                                            $daysLeft = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($ad->end_date), false);
                                            if($daysLeft < 0) {
                                                echo '<span class="badge bg-danger">Expired</span>';
                                            } elseif($daysLeft <= 7) {
                                                echo '<span class="badge bg-warning">' . round($daysLeft) . 'd</span>';
                                            }
                                        }
                                    @endphp
                                </button>

                                {{-- EDIT --}}
                                @if($ad->status === 'approved')
                                    <button type="button"
                                        class="btn btn-outline-warning edit-btn"
                                        data-ad-id="{{ $ad->id }}"
                                        data-status-change="true"
                                        data-ad-title="{{ $ad->make }} {{ $ad->model }}"
                                        title="Edit (Will change status to Pending)">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                @else
                                    <a href="{{ route('ads.edit', $ad->id) }}" class="btn btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                @endif

                                {{-- DELETE --}}
                                <button type="button" class="btn btn-outline-danger delete-btn"
                                    data-ad-id="{{ $ad->id }}"
                                    data-ad-title="{{ $ad->make }} {{ $ad->model }}"
                                    title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards View --}}
<div class="d-block d-md-none">
    @foreach($vehicleAds as $ad)
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h5 class="card-title mb-0">{{ $ad->make }} {{ $ad->model }}</h5>
                <span class="badge @if($ad->status === 'approved') bg-success @elseif($ad->status === 'rejected') bg-danger @else bg-warning @endif">
                    {{ ucfirst($ad->status) }}
                </span>
            </div>
            
            <p class="text-muted small mb-2">{{ $ad->category->name ?? 'N/A' }}</p>
            
            <div class="mb-3">
                <div class="row">
                    <div class="col-6">
                        <small class="text-muted d-block">Year</small>
                        <strong>{{ $ad->year }}</strong>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Type</small>
                        <span class="badge @if($ad->type === 'sell') bg-success @elseif($ad->type === 'rent') bg-warning @else bg-info @endif">
                            {{ ucfirst($ad->type) }}
                        </span>
                    </div>
                    <div class="col-12 mt-2">
                        <small class="text-muted d-block">Price</small>
                        <strong class="text-primary">
                            @if($ad->type === 'buy')
                                Rs {{ number_format($ad->min_price) }} - {{ number_format($ad->max_price) }}
                            @else
                                Rs {{ number_format($ad->price) }}
                            @endif
                        </strong>
                    </div>
                    <div class="col-12 mt-2">
                        <small class="text-muted d-block">End Date</small>
                        @if($ad->end_date)
                            <div>
                                {{ $ad->end_date->format('M d, Y') }}
                                @php $daysLeft = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($ad->end_date), false); @endphp
                                <small class="@if($daysLeft < 0) text-danger @elseif($daysLeft < 7) text-warning @else text-success @endif d-block">
                                    <i class="bi bi-clock"></i>
                                    @if($daysLeft < 0) Expired
                                    @else {{ round($daysLeft) }} days left
                                    @endif
                                </small>
                            </div>
                        @else
                            <span class="text-muted">Not set</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Action Buttons with ALL data attributes --}}
            <div class="d-flex flex-wrap gap-2">
                {{-- VIEW BUTTON --}}
                <button type="button" 
                    class="btn btn-sm btn-outline-primary flex-fill view-btn"
                    data-ad-id="{{ $ad->id }}"
                    data-ad-make="{{ $ad->make }}"
                    data-ad-model="{{ $ad->model }}"
                    data-ad-year="{{ $ad->year }}"
                    data-ad-price="{{ $ad->price }}"
                    data-ad-min-price="{{ $ad->min_price }}"
                    data-ad-max-price="{{ $ad->max_price }}"
                    data-ad-type="{{ $ad->type }}"
                    data-ad-status="{{ $ad->status }}"
                    data-ad-mileage="{{ $ad->mileage }}"
                    data-ad-fuel="{{ $ad->fuel_type }}"
                    data-ad-transmission="{{ $ad->transmission }}"
                    data-ad-condition="{{ $ad->condition }}"
                    data-ad-description="{{ $ad->description }}"
                    data-ad-district="{{ $ad->contact_district }}"
                    data-ad-province="{{ $ad->contact_province }}"
                    data-ad-created="{{ $ad->created_at->format('M d, Y') }}">
                    <i class="bi bi-eye"></i>
                </button>

                {{-- SOCIAL DOWNLOAD BUTTON --}}
                <button type="button"
                    class="btn btn-sm btn-outline-success flex-fill download-social-btn"
                    data-ad-id="{{ $ad->id }}"
                    data-ad-make="{{ $ad->make }}"
                    data-ad-model="{{ $ad->model }}"
                    data-ad-year="{{ $ad->year }}"
                    data-ad-price="{{ $ad->price }}"
                    data-ad-min-price="{{ $ad->min_price }}"
                    data-ad-max-price="{{ $ad->max_price }}"
                    data-ad-mileage="{{ $ad->mileage }}"
                    data-ad-fuel="{{ $ad->fuel_type }}"
                    data-ad-transmission="{{ $ad->transmission }}"
                    data-ad-type="{{ $ad->type }}"
                    data-ad-features="{{ $ad->features }}"
                    data-ad-location="{{ $ad->contact_location }}"
                    data-ad-phone="{{ $ad->contact_phone }}"
                    data-ad-description="{{ $ad->description }}">
                    <i class="bi bi-download"></i>
                </button>

                {{-- PROMOTE BUTTON --}}
                @php
                    $adPromotionsList = $adPromotions[$ad->id] ?? collect();
                    $hasActivePromotion = $adPromotionsList->where('status', 'approved')->count() > 0;
                    $hasPendingPromotion = $adPromotionsList->where('status', 'pending')->count() > 0;
                    $promotionCount = $adPromotionsList->count();
                @endphp
                <button type="button" 
                    class="btn btn-sm promote-btn flex-fill
                    @if($hasActivePromotion) btn-success
                    @elseif($hasPendingPromotion) btn-warning
                    @else btn-outline-primary @endif"
                    data-ad-id="{{ $ad->id }}"
                    data-ad-make="{{ $ad->make }}"
                    data-ad-model="{{ $ad->model }}"
                    data-ad-year="{{ $ad->year }}"
                    data-ad-price="{{ $ad->price }}"
                    data-ad-type="{{ $ad->type }}"
                    data-ad-status="{{ $ad->status }}"
                    data-ad-created="{{ $ad->created_at->format('M d, Y') }}"
                    data-promotion-count="{{ $promotionCount }}"
                    data-has-active-promotion="{{ $hasActivePromotion ? '1' : '0' }}"
                    data-has-pending-promotion="{{ $hasPendingPromotion ? '1' : '0' }}">
                    <i class="bi bi-rocket"></i>
                    @if($promotionCount > 0)
                        <span class="badge bg-dark">{{ $promotionCount }}</span>
                    @endif
                </button>

                {{-- EXTEND BUTTON --}}
                <button type="button"
                    class="btn btn-sm btn-outline-info flex-fill extend-btn {{ $ad->status == 'expired' ? 'btn-warning' : '' }}"
                    data-ad-id="{{ $ad->id }}"
                    data-ad-title="{{ $ad->make }} {{ $ad->model }}"
                    data-ad-price="{{ $ad->price }}"
                    data-ad-end-date="{{ $ad->end_date ? $ad->end_date->format('Y-m-d') : '' }}"
                    data-ad-status="{{ $ad->status }}">
                    <i class="bi bi-calendar-plus"></i>
                </button>

                {{-- EDIT BUTTON --}}
                @if($ad->status === 'approved')
                    <button type="button"
                        class="btn btn-sm btn-outline-warning flex-fill edit-btn"
                        data-ad-id="{{ $ad->id }}"
                        data-status-change="true"
                        data-ad-title="{{ $ad->make }} {{ $ad->model }}">
                        <i class="bi bi-pencil"></i>
                    </button>
                @else
                    <a href="{{ route('ads.edit', $ad->id) }}" class="btn btn-sm btn-outline-warning flex-fill">
                        <i class="bi bi-pencil"></i>
                    </a>
                @endif

                {{-- DELETE BUTTON --}}
                <button type="button" 
                    class="btn btn-sm btn-outline-danger flex-fill delete-btn"
                    data-ad-id="{{ $ad->id }}"
                    data-ad-title="{{ $ad->make }} {{ $ad->model }}">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
    </div>
    @endforeach
</div>

       {{-- Pagination --}}
@if($vehicleAds->hasPages())
<div class="d-flex justify-content-between align-items-center mt-4">
    <div class="text-muted small">
        Showing {{ $vehicleAds->firstItem() }} to {{ $vehicleAds->lastItem() }} of {{ $vehicleAds->total() }} results
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center mb-0">
            {{-- Previous Page Link --}}
            @if($vehicleAds->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link"><i class="fas fa-chevron-left"></i></span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $vehicleAds->previousPageUrl() }}" rel="prev">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach($vehicleAds->getUrlRange(1, $vehicleAds->lastPage()) as $page => $url)
                @if($page >= $vehicleAds->currentPage() - 2 && $page <= $vehicleAds->currentPage() + 2)
                    <li class="page-item {{ $page == $vehicleAds->currentPage() ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if($vehicleAds->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $vehicleAds->nextPageUrl() }}" rel="next">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link"><i class="fas fa-chevron-right"></i></span>
                </li>
            @endif
        </ul>
    </nav>
</div>
@endif
    @else
        <div class="alert alert-info text-center">
            <i class="bi bi-info-circle me-2"></i>
            You haven't posted any vehicle ads yet.
            <a href="{{ route('post-ad.create') }}" class="alert-link">Post your first ad</a>
        </div>
    @endif
</div>

</div>{{-- /content-area --}}

{{-- ═══════════════════════ MODALS ═══════════════════════ --}}

{{-- Delete Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete: <strong id="adTitle"></strong>?
                <p class="text-danger mt-2"><small>This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn"><i class="bi bi-trash me-1"></i>Delete</button>
            </div>
        </div>
    </div>
</div>

{{-- Status Warning Modal --}}
<div class="modal fade" id="statusWarningModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title"><i class="bi bi-exclamation-triangle me-2"></i>Status Change Warning</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-2"></i><strong>Important:</strong> You are about to edit an <strong>approved</strong> advertisement.</div>
                <div class="card mb-3">
                    <div class="card-body">
                        <h6 id="warningAdTitle" class="mb-2">-</h6>
                        <div class="row">
                            <div class="col-6"><small class="text-muted">Current:</small><br><span class="badge bg-success">Approved</span></div>
                            <div class="col-6"><small class="text-muted">New:</small><br><span class="badge bg-warning">Pending</span></div>
                        </div>
                    </div>
                </div>
                <div class="alert alert-info">
                    <ul class="mb-0">
                        <li>Status changes from <strong>Approved</strong> to <strong>Pending</strong></li>
                        <li>Ad will be hidden from public view</li>
                        <li>Admin re-review takes 24-48 hours</li>
                    </ul>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="#" id="editWithStatusChange" class="btn btn-warning"><i class="bi bi-pencil me-1"></i>Continue Editing</a>
            </div>
        </div>
    </div>
</div>

{{-- Promotion Modal --}}
<div class="modal fade" id="promotionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Promote Your Ad</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="promotionForm">
                    @csrf
                    <input type="hidden" name="ad_id" id="promotionAdId">
                    <input type="hidden" name="ad_type" id="promotionAdType">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Ad Details</label>
                            <div class="card p-3">
                                <h6 id="adMakeModel" class="mb-1">-</h6>
                                <p class="text-muted mb-1" id="adType">-</p>
                                <p class="text-muted mb-0" id="adPrice">-</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Current Status</label>
                            <div class="card p-3">
                                <div class="d-flex justify-content-between"><span>Status:</span><span class="badge" id="currentStatus">-</span></div>
                                <div class="d-flex justify-content-between mt-2"><span>Created:</span><span id="createdDate">-</span></div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Select Promotion Type *</label>
                        <div class="row">
                            @php
                                $promotionTypes = \App\Models\Price::where('type', 'promotion')->where('is_active', 1)->orderBy('sort_order')->get();
                            @endphp
                            @foreach($promotionTypes as $type)
                            <div class="col-md-4 mb-3">
                                <div class="promotion-card card h-100 @if($type->featured) border-primary @elseif($type->urgent) border-danger @elseif($type->highlighted) border-warning @endif">
                                    <div class="card-body text-center">
                                        <div class="promotion-icon mb-2">
                                            @if($type->featured)<i class="bi bi-star-fill text-warning fs-3"></i>
                                            @elseif($type->urgent)<i class="bi bi-clock-fill text-danger fs-3"></i>
                                            @elseif($type->highlighted)<i class="bi bi-highlighter text-success fs-3"></i>
                                            @else<i class="bi bi-rocket text-primary fs-3"></i>@endif
                                        </div>
                                        <h5 class="card-title">{{ $type->name }}</h5>
                                        <h4 class="text-primary">Rs {{ number_format($type->price, 2) }}</h4>
                                        <small class="text-muted">per day</small>
                                        <button type="button" class="btn btn-outline-primary btn-sm mt-2 select-promotion-btn"
                                            onclick="selectPromotionDirectly(this)"
                                            data-price-id="{{ $type->id }}"
                                            data-price="{{ $type->price }}"
                                            data-name="{{ $type->name }}"
                                            data-description="{{ $type->description }}"
                                            data-featured="{{ $type->featured }}"
                                            data-urgent="{{ $type->urgent }}"
                                            data-highlighted="{{ $type->highlighted }}">
                                            Select
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <input type="hidden" id="selectedPromotionId" name="price_id">
                        <div id="selectedPromotionInfo" class="alert alert-info mt-2" style="display:none;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div><strong>Selected:</strong> <span id="selectedPromotionName"></span><br><small id="selectedPromotionDesc"></small></div>
                                <div><strong>Price:</strong> <span id="selectedPromotionPrice"></span>/day</div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Duration (Days) *</label>
                        <div class="row">
                            <div class="col-md-8"><input type="range" class="form-range" id="durationSlider" min="1" max="30" value="7"></div>
                            <div class="col-md-4"><input type="number" class="form-control text-center" id="durationDays" name="duration_days" min="1" max="30" value="7" required></div>
                        </div>
                    </div>
                    <div class="card bg-light p-3 mb-3">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-2"><strong>Price per day:</strong> <span id="pricePerDay" class="float-end">Rs 0.00</span></div>
                                <div class="mb-2"><strong>Selected days:</strong> <span id="selectedDays" class="float-end">0 days</span></div>
                                <div><strong>Features:</strong><div id="promotionFeatures" class="mt-1"></div></div>
                            </div>
                            <div class="col-md-6">
                                <div class="total-price bg-primary text-white p-3 rounded">
                                    <h4 class="mb-0">Total Amount</h4>
                                    <h1 class="display-6 mb-1">Rs <span id="totalPrice">0.00</span></h1>
                                    <small>(Inclusive of all charges)</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="proceedToPaymentBtn"><i class="bi bi-credit-card me-1"></i>Proceed to Payment</button>
            </div>
        </div>
    </div>
</div>

{{-- Payment Modal --}}
<div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Make Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="paymentForm" action="{{ route('payment.process') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="ad_id" id="paymentAdId">
                    <input type="hidden" name="price_id" id="paymentPriceId">
                    <input type="hidden" name="duration_days" id="paymentDurationDays">
                    <input type="hidden" name="total_amount" id="paymentTotalAmount">
                    <input type="hidden" name="ad_make" id="paymentAdMake">
                    <input type="hidden" name="ad_model" id="paymentAdModel">
                    <input type="hidden" name="ad_year" id="paymentAdYear">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Order Summary</h6>
                            <div class="card p-3">
                                <table class="table table-sm">
                                    <tr><td>Ad:</td><td id="orderAdTitle" class="text-end">-</td></tr>
                                    <tr><td>Promotion:</td><td id="orderPromotionType" class="text-end">-</td></tr>
                                    <tr><td>Duration:</td><td id="orderDuration" class="text-end">-</td></tr>
                                    <tr><td>Per day:</td><td id="orderAmountPerDay" class="text-end">Rs 0.00</td></tr>
                                    <tr class="table-primary"><td><strong>Total:</strong></td><td id="orderTotalAmount" class="text-end"><strong>Rs 0.00</strong></td></tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6>Your Information</h6>
                            <div class="card p-3">
                                <div class="mb-2"><label class="form-label">Full Name *</label><input type="text" class="form-control" name="name" value="{{ auth()->user()->name }}" required></div>
                                <div class="mb-2"><label class="form-label">Email *</label><input type="email" class="form-control" name="email" value="{{ auth()->user()->email }}" required></div>
                                <div class="mb-2"><label class="form-label">Contact *</label><input type="text" class="form-control" name="contact_no" value="{{ auth()->user()->phone ?? '' }}" required></div>
                                <div class="mb-2">
                                    <label class="form-label">Payment Code *</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="payment_code" id="paymentCodeInput" placeholder="PAY-XXXXXX" required>
                                        <button type="button" class="btn btn-outline-primary" id="verifyPaymentCodeBtn"><i class="bi bi-check-circle"></i> Verify</button>
                                    </div>
                                    <div id="paymentCodeFeedback" class="mt-1"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3"><label class="form-label">Address *</label><textarea class="form-control" name="address" rows="2" required></textarea></div>
                    <div class="mb-3"><label class="form-label">Description (Optional)</label><textarea class="form-control" name="description" rows="2"></textarea></div>
                    <div class="card p-3 mb-3">
                        <h6>Bank Account Details</h6>
                        <p class="mb-1"><strong>Bank:</strong> ABC Bank | <strong>Account:</strong> Vehicle Marketplace</p>
                        <p class="mb-0"><strong>Account No:</strong> 123456789012 | <strong>Ref:</strong> {{ auth()->user()->name }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Upload Payment Slip *</label>
                        <input type="file" class="form-control" name="payment_slip" accept="image/*,.pdf" required>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" name="terms" id="terms" required>
                        <label class="form-check-label" for="terms">I agree to the Terms and Conditions</label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="submitPaymentBtn" disabled><i class="bi bi-check-circle me-1"></i>Submit Payment</button>
            </div>
        </div>
    </div>
</div>

{{-- Success Modal --}}
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-check-circle me-2"></i>Payment Submitted</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <i class="bi bi-check-circle-fill text-success" style="font-size:4rem;"></i>
                <h4 class="mt-3">Payment Submitted Successfully!</h4>
                <p>Payment ID: <strong id="successPaymentId"></strong></p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

{{-- Existing Promotions Modal --}}
<div class="modal fade" id="existingPromotionsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-rocket me-2"></i>Promotion History</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6"><div class="card p-3"><h6 id="existingAdTitle">-</h6><p class="text-muted mb-0" id="existingAdPrice">-</p></div></div>
                    <div class="col-md-6"><div class="card p-3"><div class="d-flex justify-content-between"><span>Status:</span><span class="badge" id="existingAdStatus">-</span></div><div class="d-flex justify-content-between mt-2"><span>Promotions:</span><span id="promotionCount">0</span></div></div></div>
                </div>
                <div id="promotionsList"><div class="text-center py-4"><div class="spinner-border text-primary"></div></div></div>
                <div class="text-center mt-3"><button class="btn btn-primary" id="addNewPromotionBtn"><i class="bi bi-plus-circle me-1"></i>Add New Promotion</button></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button></div>
        </div>
    </div>
</div>

{{-- View Ad Modal --}}
<div class="modal fade" id="viewAdModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-car-front me-2"></i>Post Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header bg-light"><h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Vehicle Information</h6></div>
                            <div class="card-body">
                                <h4 id="viewAdTitle" class="text-primary mb-3"></h4>
                                <div class="row mb-2"><div class="col-6"><small class="text-muted d-block">Make</small><strong id="viewAdMake"></strong></div><div class="col-6"><small class="text-muted d-block">Model</small><strong id="viewAdModel"></strong></div></div>
                                <div class="row mb-2"><div class="col-6"><small class="text-muted d-block">Year</small><strong id="viewAdYear"></strong></div><div class="col-6"><small class="text-muted d-block">Mileage</small><strong id="viewAdMileage"></strong> km</div></div>
                                <div class="row mb-2"><div class="col-6"><small class="text-muted d-block">Fuel</small><strong id="viewAdFuel"></strong></div><div class="col-6"><small class="text-muted d-block">Transmission</small><strong id="viewAdTransmission"></strong></div></div>
                                <div class="row mb-2"><div class="col-6"><small class="text-muted d-block">Condition</small><strong id="viewAdCondition"></strong></div><div class="col-6"><small class="text-muted d-block">Type</small><span id="viewAdTypeBadge" class="badge"></span></div></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header bg-light"><h6 class="mb-0"><i class="bi bi-card-checklist me-2"></i>Ad Details</h6></div>
                            <div class="card-body">
                                <div class="row mb-3"><div class="col-6"><small class="text-muted d-block">Price</small><h5 id="viewAdPrice" class="text-success mb-0"></h5></div><div class="col-6"><small class="text-muted d-block">Status</small><span id="viewAdStatusBadge" class="badge"></span></div></div>
                                <div class="mb-3"><small class="text-muted d-block">Created</small><strong id="viewAdCreated"></strong></div>
                               <div class="mb-3"><small class="text-muted d-block">Description</small><div id="viewAdDescription" class="mt-2 p-3 bg-light rounded"></div></div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="mb-3"><small class="text-muted d-block">District</small><strong id="viewAdDistrict">—</strong></div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-3"><small class="text-muted d-block">Province</small><strong id="viewAdProvince">—</strong></div>
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-light"><h6 class="mb-0"><i class="bi bi-images me-2"></i>Images</h6></div>
                            <div class="card-body"><div id="viewAdImages" class="row"><div class="col-12 text-center py-4"><div class="spinner-border text-primary"></div></div></div></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button></div>
        </div>
    </div>
</div>

{{-- Extension History Modal --}}
<div class="modal fade" id="extensionHistoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="bi bi-calendar-plus me-2"></i>Extension History</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Ad Summary Card -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h5 id="extensionAdTitle" class="fw-bold mb-2">2023 Toyota Camry</h5>
                                <p class="text-muted mb-1">
                                    <i class="bi bi-tag me-1"></i> 
                                    <span id="extensionAdPrice">Rs 4,500,000</span>
                                </p>
                                <p class="text-muted mb-0">
                                    <i class="bi bi-calendar me-1"></i> 
                                    Current End Date: <strong id="extensionCurrentEndDate">2024-12-31</strong>
                                    <span id="extensionDaysLeft" class="badge bg-warning ms-2">15 days left</span>
                                </p>
                            </div>
                            <div class="col-md-4 text-end">
                                <span id="extensionAdStatus" class="badge bg-success">Active</span>
                                <div class="mt-2">
                                    <small class="text-muted">Ad ID: <span id="extensionAdId">#123</span></small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Extension Requests List -->
                <h6 class="fw-bold mb-3">Extension Requests</h6>
                
                @if(isset($extensionRequests) && $extensionRequests->count() > 0)
                    <div class="list-group" id="extensionRequestsList">
                        @foreach($extensionRequests as $request)
                            @php
                                $vehicleAd = $request->vehicleAd;
                                $currentEndDate = $vehicleAd && $vehicleAd->end_date ? $vehicleAd->end_date : now();
                                $newEndDate = \Carbon\Carbon::parse($currentEndDate)->addDays($request->duration_days);
                                $statusClass = $request->status == 'approved' ? 'success' : ($request->status == 'rejected' ? 'danger' : 'warning');
                            @endphp
                            <div class="list-group-item list-group-item-action mb-2 border-0 shadow-sm" style="border-radius: 10px;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="badge bg-{{ $statusClass }} me-2">{{ ucfirst($request->status) }}</span>
                                            <small class="text-muted">{{ $request->created_at->format('M d, Y') }}</small>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <small class="text-muted d-block">Duration</small>
                                                <strong>+{{ $request->duration_days }} days</strong>
                                            </div>
                                            <div class="col-md-6">
                                                <small class="text-muted d-block">Amount Paid</small>
                                                <strong>LKR {{ number_format($request->amount, 2) }}</strong>
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-md-6">
                                                <small class="text-muted d-block">New End Date</small>
                                                <strong class="text-success">{{ $newEndDate->format('M d, Y') }}</strong>
                                            </div>
                                            @if($request->status == 'rejected' && $request->description)
                                                <div class="col-md-6">
                                                    <small class="text-muted d-block">Rejection Reason</small>
                                                    <span class="text-danger">{{ $request->description }}</span>
                                                </div>
                                            @endif
                                        </div>
                                        @if($request->paymentSlip)
                                            <div class="mt-2">
                                                <a href="{{ asset('storage/' . $request->paymentSlip->path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-file-earmark-pdf me-1"></i> View Payment Slip
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="text-end">
                                        @if($request->status == 'approved')
                                            <span class="badge bg-success p-2">
                                                <i class="bi bi-check-circle me-1"></i> Approved
                                            </span>
                                        @elseif($request->status == 'rejected')
                                            <span class="badge bg-danger p-2">
                                                <i class="bi bi-x-circle me-1"></i> Rejected
                                            </span>
                                        @else
                                            <span class="badge bg-warning p-2">
                                                <i class="bi bi-hourglass me-1"></i> Pending
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-info text-center py-4">
                        <i class="bi bi-calendar-plus" style="font-size: 3rem;"></i>
                        <h6 class="mt-3">No Extension Requests Yet</h6>
                        <p class="text-muted mb-3">When you request to extend an ad, it will appear here.</p>
                        <button class="btn btn-info" onclick="window.location.href='{{ route('boosted-posts2') }}'">
                            <i class="bi bi-arrow-left me-1"></i> Back to Ads
                        </button>
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-info" id="newExtensionRequestBtn">
                    <i class="bi bi-plus-circle me-1"></i> New Extension Request
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════
     SOCIAL POST MODAL — Theme Selector + Live Preview
══════════════════════════════════════════════ --}}
<div class="modal fade" id="socialPostModal" tabindex="-1" aria-labelledby="socialPostModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:680px;">
        <div class="modal-content" style="border:none;background:#1a1a1a;border-radius:16px;overflow:hidden;">

            {{-- Header --}}
            <div class="modal-header" style="background:#111;border-bottom:2px solid rgba(255,255,255,0.08);padding:16px 20px;">
                <h5 class="modal-title" style="color:white;font-size:16px;font-weight:700;display:flex;align-items:center;gap:8px;">
                    <i class="bi bi-share" style="color:#ff8c00;"></i>
                    Social Post Creator
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body" style="background:#1a1a1a;padding:20px;">

                {{-- Theme Picker --}}
                <div class="theme-picker">
                    <span class="theme-picker-label"><i class="bi bi-palette me-1"></i>Theme</span>
                    <div class="theme-swatch active" data-theme="blue-orange"   title="Blue & Orange"></div>
                    <div class="theme-swatch"        data-theme="black-gold"    title="Black & Gold"></div>
                    <div class="theme-swatch"        data-theme="navy-cyan"     title="Navy & Cyan"></div>
                    <div class="theme-swatch"        data-theme="teal-coral"    title="Teal & Coral"></div>
                    <div class="theme-swatch"        data-theme="charcoal-rose" title="Charcoal & Rose"></div>
                    <div class="theme-swatch"        data-theme="slate-lime"    title="Slate & Lime"></div>
                    <span class="theme-name-badge" id="activeThemeName">Blue & Orange</span>
                </div>

                {{-- Canvas preview (540×540 = 50% of 1080×1080) --}}
                <div class="social-canvas-wrapper">
                    <div id="socialPostCanvas" class="theme-blue-orange">

                        {{-- Panels --}}
                        <div class="sp-left-panel"></div>
                        <div class="sp-right-panel"></div>

                        {{-- Accent lines --}}
                        <div class="sp-orange-strip-top"></div>
                        <div class="sp-orange-strip-bottom"></div>
                        <div class="sp-orange-line"></div>

                        {{-- Left content --}}
                        <div class="sp-left-content">
                            <div class="sp-brand">
                                <div class="sp-brand-icon"><i class="bi bi-car-front-fill"></i></div>
                                <div>
                                    <div class="sp-brand-text">Vehicle<br>Marketplace</div>
                                    <div class="sp-brand-sub">LK</div>
                                </div>
                            </div>
                            <div class="sp-vehicle-name">
                                <div class="sp-year"  id="postYear">2023</div>
                                <div class="sp-make"  id="postMake">Toyota</div>
                                <div class="sp-model" id="postModel">Camry</div>
                            </div>
                            <div class="sp-price-box">
                                <div class="sp-price-label">Asking Price</div>
                                <div class="sp-price-value" id="postVehiclePrice">Rs 7,500,000</div>
                            </div>
                            <div class="sp-specs-list">
                                <div class="sp-spec-row">
                                    <div class="sp-spec-dot"></div>
                                    <div class="sp-spec-key">Mileage</div>
                                    <div class="sp-spec-val-left" id="postMileage">50,000 km</div>
                                </div>
                                <div class="sp-spec-row">
                                    <div class="sp-spec-dot"></div>
                                    <div class="sp-spec-key">Fuel Type</div>
                                    <div class="sp-spec-val-left" id="postFuel">Petrol</div>
                                </div>
                                <div class="sp-spec-row">
                                    <div class="sp-spec-dot"></div>
                                    <div class="sp-spec-key">Transmission</div>
                                    <div class="sp-spec-val-left" id="postTransmission">Automatic</div>
                                </div>
                            </div>
                            {{-- HIGHLIGHTED CONTACT SECTION --}}
                            <div class="sp-contact-list">
                                <div class="sp-contact-row">
                                    <i class="bi bi-geo-alt-fill"></i>
                                    <span id="postLocation">Colombo, Sri Lanka</span>
                                </div>
                                <div class="sp-contact-row">
                                    <i class="bi bi-telephone-fill"></i>
                                    <span id="postPhone">+94 77 123 4567</span>
                                </div>
                            </div>
                        </div>

                        {{-- Vehicle image --}}
                        <div class="sp-vehicle-image">
                            <img id="postVehicleImage" src="" alt="Vehicle" style="display:none;">
                            <div id="imagePlaceholder" class="sp-img-placeholder">
                                <i class="bi bi-car-front-fill"></i>
                            </div>
                            <div class="sp-image-overlay"></div>
                            <div id="postVehicleType" class="sp-type-badge">For Sale</div>
                        </div>

                        {{-- Right bottom --}}
                        <div class="sp-right-bottom">
                            <div class="sp-stat-cards">
                                <div class="sp-stat-card">
                                    <i class="bi bi-speedometer2"></i>
                                    <span class="sp-stat-val" id="statMileage">—</span>
                                    <span class="sp-stat-lbl">km driven</span>
                                </div>
                                <div class="sp-stat-card">
                                    <i class="bi bi-fuel-pump-fill"></i>
                                    <span class="sp-stat-val" id="statFuel">—</span>
                                    <span class="sp-stat-lbl">fuel type</span>
                                </div>
                                <div class="sp-stat-card">
                                    <i class="bi bi-gear-fill"></i>
                                    <span class="sp-stat-val" id="statTransmission">—</span>
                                    <span class="sp-stat-lbl">gearbox</span>
                                </div>
                            </div>
                            <div class="sp-feature-chips" id="postFeatureChips"></div>
                            <div class="sp-description" id="postFeatures"></div>
                            <div class="sp-qr-row">
                                <div class="sp-qr-canvas-wrap">
                                    <canvas id="qrCodeCanvas" width="76" height="76"></canvas>
                                </div>
                                <div class="sp-qr-text">
                                    <h6>Scan to View Full Ad</h6>
                                    <p>See all photos, specs &amp;<br>contact seller instantly</p>
                                    <span class="sp-qr-scan-badge">SCAN NOW</span>
                                </div>
                            </div>
                        </div>

                    </div>{{-- /socialPostCanvas --}}
                </div>{{-- /social-canvas-wrapper --}}

                {{-- Action buttons row --}}
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="d-flex gap-2 flex-wrap">
                        <button id="downloadPNGBtn" class="btn btn-sm fw-bold" style="background:linear-gradient(90deg,#ff4500,#ff8c00);color:#fff;border:none;border-radius:8px;">
                            <i class="bi bi-download me-1"></i>Download PNG
                        </button>
                        <button id="downloadJPGBtn" class="btn btn-sm btn-outline-secondary text-white" style="border-radius:8px;">
                            <i class="bi bi-image me-1"></i>JPG
                        </button>
                        <button id="copyToClipboardBtn" class="btn btn-sm btn-outline-secondary text-white" style="border-radius:8px;">
                            <i class="bi bi-clipboard me-1"></i>Copy
                        </button>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-sm dropdown-toggle" style="background:rgba(255,120,0,0.15);color:#ff8c00;border:1px solid rgba(255,120,0,0.4);border-radius:8px;" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-share me-1"></i>Share
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#" id="shareFacebookBtn"><i class="bi bi-facebook me-2 text-primary"></i>Facebook</a></li>
                            <li><a class="dropdown-item" href="#" id="shareTwitterBtn"><i class="bi bi-twitter-x me-2"></i>Twitter/X</a></li>
                            <li><a class="dropdown-item" href="#" id="shareWhatsappBtn"><i class="bi bi-whatsapp me-2 text-success"></i>WhatsApp</a></li>
                            <li><a class="dropdown-item" href="#" id="shareLinkedinBtn"><i class="bi bi-linkedin me-2 text-primary"></i>LinkedIn</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#" id="copyLinkBtn"><i class="bi bi-link me-2"></i>Copy Link</a></li>
                        </ul>
                    </div>
                </div>

                <p class="text-center mt-2 mb-0" style="color:rgba(255,255,255,0.25);font-size:11px;">
                    Preview at 50% · Download is full 1080×1080px
                </p>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════ SCRIPTS ═══════════════════════ --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{asset('assets/js/script.js')}}"></script>

<script>
// ══════════════════════════════════════════
// PAYMENT CODE VERIFICATION
// ══════════════════════════════════════════
document.addEventListener('DOMContentLoaded', function() {
    let isCodeVerified = false;
    const verifyBtn   = document.getElementById('verifyPaymentCodeBtn');
    const codeInput   = document.getElementById('paymentCodeInput');
    const feedbackDiv = document.getElementById('paymentCodeFeedback');
    const submitBtn   = document.getElementById('submitPaymentBtn');

    if (!verifyBtn) return;

    verifyBtn.addEventListener('click', function(e) {
        e.preventDefault();
        const code = codeInput.value.trim();
        if (!code) { feedbackDiv.innerHTML = '<div class="alert alert-warning mt-2">Please enter your payment code.</div>'; return; }

        verifyBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Verifying...';
        verifyBtn.disabled = true;

        fetch('{{ route("payment.verify-code") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
            body: JSON.stringify({ payment_code: code })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                isCodeVerified = true;
                feedbackDiv.innerHTML = '<div class="alert alert-success mt-2"><i class="bi bi-check-circle me-2"></i>' + data.message + '</div>';
                submitBtn.disabled = false;
                codeInput.readOnly = true;
                codeInput.style.backgroundColor = '#e9ecef';
            } else {
                isCodeVerified = false;
                feedbackDiv.innerHTML = '<div class="alert alert-danger mt-2"><i class="bi bi-x-circle me-2"></i>' + data.message + '</div>';
                submitBtn.disabled = true;
            }
        })
        .catch(() => {
            feedbackDiv.innerHTML = '<div class="alert alert-danger mt-2">Error verifying code. Please try again.</div>';
            submitBtn.disabled = true;
        })
        .finally(() => { verifyBtn.innerHTML = '<i class="bi bi-check-circle"></i> Verify'; verifyBtn.disabled = false; });
    });

    codeInput.addEventListener('input', function() {
        if (isCodeVerified) {
            isCodeVerified = false;
            submitBtn.disabled = true;
            feedbackDiv.innerHTML = '<div class="alert alert-info mt-2">Please verify the new code.</div>';
            codeInput.readOnly = false;
            codeInput.style.backgroundColor = '';
        }
    });

    window.isPaymentCodeVerified = function() { return isCodeVerified; };
});

// ══════════════════════════════════════════
// GLOBALS
// ══════════════════════════════════════════
let currentAdIdToDelete    = null;
let selectedPricePerDay    = 0;
let currentAdDetails       = null;
let currentPromotionData   = null;
let currentVehicleUrl      = '';
let currentVehicleData     = {};

// ══════════════════════════════════════════
// INIT
// ══════════════════════════════════════════
document.addEventListener('DOMContentLoaded', function() {
    initPromotionHandlers();
    initDeleteHandler();
    initEditHandler();
    initViewHandler();
    initThemePicker();
    initSocialPostHandler();
    initQRAndShare();
    initPaymentTransition();
    
    // Initialize all Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

// ══════════════════════════════════════════
// EXTENSION HISTORY MODAL
// ══════════════════════════════════════════
function showExtensionHistory(button) {
    const adId = button.dataset.adId;
    const adTitle = button.dataset.adTitle;
    const adPrice = button.dataset.adPrice;
    const adEndDate = button.dataset.adEndDate;
    const adStatus = button.dataset.adStatus;
    
    // Update modal with ad info
    document.getElementById('extensionAdTitle').textContent = adTitle;
    document.getElementById('extensionAdPrice').textContent = adPrice ? 'Rs ' + parseFloat(adPrice).toLocaleString() : 'Contact for Price';
    document.getElementById('extensionAdId').textContent = '#' + adId;
    
    // Format end date
    if (adEndDate) {
        const endDate = new Date(adEndDate);
        const formattedDate = endDate.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
        document.getElementById('extensionCurrentEndDate').textContent = formattedDate;
        
        // Calculate days left
        const today = new Date();
        const diffTime = endDate - today;
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
        
        const daysLeftSpan = document.getElementById('extensionDaysLeft');
        if (diffDays < 0) {
            daysLeftSpan.textContent = 'Expired';
            daysLeftSpan.className = 'badge bg-danger ms-2';
        } else if (diffDays <= 7) {
            daysLeftSpan.textContent = diffDays + ' days left';
            daysLeftSpan.className = 'badge bg-warning ms-2';
        } else {
            daysLeftSpan.textContent = diffDays + ' days left';
            daysLeftSpan.className = 'badge bg-success ms-2';
        }
    } else {
        document.getElementById('extensionCurrentEndDate').textContent = 'Not set';
        document.getElementById('extensionDaysLeft').textContent = '';
    }
    
    // Set status badge
    const statusBadge = document.getElementById('extensionAdStatus');
    statusBadge.textContent = adStatus.charAt(0).toUpperCase() + adStatus.slice(1);
    statusBadge.className = 'badge ' + (adStatus === 'approved' ? 'bg-success' : 
                           adStatus === 'rejected' ? 'bg-danger' : 'bg-warning');
    
    // Load extension requests for this ad
    loadExtensionRequests(adId);
    
    // Show modal
    new bootstrap.Modal(document.getElementById('extensionHistoryModal')).show();
}

function loadExtensionRequests(adId) {
    const listContainer = document.getElementById('extensionRequestsList');
    if (!listContainer) return;
    
    // Show loading
    listContainer.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-info" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Loading extension history...</p>
        </div>
    `;
    
    // Fetch extension requests via AJAX
    fetch('/extensions/' + adId, {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.extensions && data.extensions.length > 0) {
            renderExtensionRequests(data.extensions);
        } else {
            listContainer.innerHTML = `
                <div class="alert alert-info text-center py-4">
                    <i class="bi bi-calendar-plus" style="font-size: 2rem;"></i>
                    <h6 class="mt-2">No extension requests for this ad</h6>
                    <p class="text-muted mb-0">Click "New Extension Request" to extend this ad.</p>
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error loading extensions:', error);
        listContainer.innerHTML = `
            <div class="alert alert-danger text-center py-4">
                <i class="bi bi-exclamation-triangle" style="font-size: 2rem;"></i>
                <h6 class="mt-2">Failed to load extension history</h6>
                <p class="text-muted mb-0">Please try again later.</p>
            </div>
        `;
    });
}

function renderExtensionRequests(extensions) {
    const listContainer = document.getElementById('extensionRequestsList');
    let html = '';
    
    extensions.forEach(ext => {
        const statusClass = ext.status === 'approved' ? 'success' : 
                           ext.status === 'rejected' ? 'danger' : 'warning';
        
        const newEndDate = ext.new_end_date ? new Date(ext.new_end_date).toLocaleDateString('en-US', {
            year: 'numeric', month: 'short', day: 'numeric'
        }) : 'Calculating...';
        
        html += `
            <div class="list-group-item list-group-item-action mb-2 border-0 shadow-sm" style="border-radius: 10px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge bg-${statusClass} me-2">${ext.status.charAt(0).toUpperCase() + ext.status.slice(1)}</span>
                            <small class="text-muted">${new Date(ext.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}</small>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <small class="text-muted d-block">Duration</small>
                                <strong>+${ext.duration_days} days</strong>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted d-block">Amount Paid</small>
                                <strong>LKR ${parseFloat(ext.amount).toFixed(2)}</strong>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <small class="text-muted d-block">New End Date</small>
                                <strong class="text-success">${newEndDate}</strong>
                            </div>
                            ${ext.status === 'rejected' && ext.description ? `
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Rejection Reason</small>
                                    <span class="text-danger">${ext.description}</span>
                                </div>
                            ` : ''}
                        </div>
                        ${ext.payment_slip ? `
                            <div class="mt-2">
                                <a href="/storage/${ext.payment_slip}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-file-earmark-pdf me-1"></i> View Payment Slip
                                </a>
                            </div>
                        ` : ''}
                    </div>
                    <div class="text-end">
                        ${ext.status === 'approved' ? 
                            '<span class="badge bg-success p-2"><i class="bi bi-check-circle me-1"></i> Approved</span>' : 
                         ext.status === 'rejected' ? 
                            '<span class="badge bg-danger p-2"><i class="bi bi-x-circle me-1"></i> Rejected</span>' : 
                            '<span class="badge bg-warning p-2"><i class="bi bi-hourglass me-1"></i> Pending</span>'}
                    </div>
                </div>
            </div>
        `;
    });
    
    listContainer.innerHTML = html;
}

// Add click handler for New Extension Request button
document.addEventListener('DOMContentLoaded', function() {
    const newExtBtn = document.getElementById('newExtensionRequestBtn');
    if (newExtBtn) {
        newExtBtn.addEventListener('click', function() {
            const adId = document.getElementById('extensionAdId').textContent.replace('#', '');
            window.location.href = '/ads/' + adId + '/extend';
        });
    }
});

// ══════════════════════════════════════════
// PROMOTION SELECTION
// ══════════════════════════════════════════
function selectPromotionDirectly(button) {
    currentPromotionData = {
        priceId:     button.dataset.priceId,
        price:       parseFloat(button.dataset.price) || 0,
        name:        button.dataset.name || '',
        description: button.dataset.description || '',
        featured:    button.dataset.featured === '1' || button.dataset.featured === 'true',
        urgent:      button.dataset.urgent   === '1' || button.dataset.urgent   === 'true',
        highlighted: button.dataset.highlighted === '1' || button.dataset.highlighted === 'true'
    };

    document.getElementById('selectedPromotionId').value = currentPromotionData.priceId;
    document.getElementById('pricePerDay').textContent   = 'Rs ' + currentPromotionData.price.toFixed(2);
    selectedPricePerDay = currentPromotionData.price;

    let featuresHtml = '';
    if (currentPromotionData.featured)    featuresHtml += '<span class="badge bg-warning me-1">Featured</span>';
    if (currentPromotionData.urgent)      featuresHtml += '<span class="badge bg-danger me-1">Urgent</span>';
    if (currentPromotionData.highlighted) featuresHtml += '<span class="badge bg-success me-1">Highlighted</span>';
    document.getElementById('promotionFeatures').innerHTML = featuresHtml || '<span class="text-muted">Standard</span>';

    const info = document.getElementById('selectedPromotionInfo');
    if (info) {
        info.style.display = 'block';
        document.getElementById('selectedPromotionName').textContent  = currentPromotionData.name;
        document.getElementById('selectedPromotionDesc').textContent  = currentPromotionData.description || '';
        document.getElementById('selectedPromotionPrice').textContent = 'Rs ' + currentPromotionData.price.toFixed(2);
    }

    document.querySelectorAll('.promotion-card').forEach(c => c.classList.remove('border-primary','border-3'));
    const parentCard = button.closest('.promotion-card');
    if (parentCard) parentCard.classList.add('border-primary','border-3');

    calculateTotal();
}

function calculateTotal() {
    if (selectedPricePerDay <= 0) return;
    const days  = parseInt(document.getElementById('durationDays').value) || 7;
    const total = selectedPricePerDay * days;
    document.getElementById('selectedDays').textContent = days + ' day' + (days !== 1 ? 's' : '');
    document.getElementById('totalPrice').textContent   = total.toFixed(2);
}

// ══════════════════════════════════════════
// PROMOTION HANDLERS
// ══════════════════════════════════════════
function initPromotionHandlers() {
    document.querySelectorAll('.promote-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            currentAdDetails = {
                id: this.dataset.adId, make: this.dataset.adMake, model: this.dataset.adModel,
                year: this.dataset.adYear, price: this.dataset.adPrice, type: this.dataset.adType,
                status: this.dataset.adStatus, created: this.dataset.adCreated
            };
            const count = parseInt(this.dataset.promotionCount) || 0;
            if (count > 0) showExistingPromotions(currentAdDetails);
            else showNewPromotion(currentAdDetails);
        });
    });

    const slider = document.getElementById('durationSlider');
    const daysInput = document.getElementById('durationDays');
    if (slider && daysInput) {
        slider.addEventListener('input', function() { daysInput.value = this.value; calculateTotal(); });
        daysInput.addEventListener('input', function() {
            let v = parseInt(this.value); if (isNaN(v)||v<1) v=1; if (v>30) v=30;
            this.value = v; slider.value = v; calculateTotal();
        });
    }

    document.getElementById('submitPaymentBtn')?.addEventListener('click', handlePaymentSubmission);
}

function initPaymentTransition() {
    const proceedBtn    = document.getElementById('proceedToPaymentBtn');
    const promoModalEl  = document.getElementById('promotionModal');
    const paymentModalEl = document.getElementById('paymentModal');

    if (!proceedBtn) return;

    proceedBtn.addEventListener('click', function() {
        if (!currentPromotionData?.priceId) { alert('Please select a promotion type first'); return; }
        if (!currentAdDetails) { alert('Ad details not found. Please try again.'); return; }

        const duration = parseInt(document.getElementById('durationDays').value) || 7;
        const total    = parseFloat(document.getElementById('totalPrice').textContent) || 0;
        if (total <= 0) { alert('Please select a valid promotion and duration'); return; }

        document.getElementById('paymentAdId').value       = currentAdDetails.id;
        document.getElementById('paymentPriceId').value    = currentPromotionData.priceId;
        document.getElementById('paymentDurationDays').value = duration;
        document.getElementById('paymentTotalAmount').value = total.toFixed(2);
        document.getElementById('paymentAdMake').value     = currentAdDetails.make;
        document.getElementById('paymentAdModel').value    = currentAdDetails.model;
        document.getElementById('paymentAdYear').value     = currentAdDetails.year;

        document.getElementById('orderAdTitle').textContent     = currentAdDetails.year + ' ' + currentAdDetails.make + ' ' + currentAdDetails.model;
        document.getElementById('orderPromotionType').textContent = currentPromotionData.name;
        document.getElementById('orderDuration').textContent    = duration + ' days';
        document.getElementById('orderAmountPerDay').textContent = 'Rs ' + currentPromotionData.price.toFixed(2);
        document.getElementById('orderTotalAmount').innerHTML   = '<strong>Rs ' + total.toFixed(2) + '</strong>';

        const promoModal = bootstrap.Modal.getInstance(promoModalEl) || new bootstrap.Modal(promoModalEl);
        promoModal.hide();
        promoModalEl.addEventListener('hidden.bs.modal', function() {
            new bootstrap.Modal(paymentModalEl).show();
        }, { once: true });
    });
}

function showNewPromotion(ad) {
    currentPromotionData = null;
    selectedPricePerDay  = 0;
    document.getElementById('promotionAdId').value    = ad.id;
    document.getElementById('promotionAdType').value  = ad.type;
    document.getElementById('adMakeModel').textContent = ad.year + ' ' + ad.make + ' ' + ad.model;
    document.getElementById('adType').textContent     = ad.type.charAt(0).toUpperCase() + ad.type.slice(1);
    document.getElementById('adPrice').textContent    = ad.price ? 'Rs ' + parseFloat(ad.price).toLocaleString() : 'Negotiable';
    const sb = document.getElementById('currentStatus');
    sb.textContent = ad.status;
    sb.className   = 'badge ' + (ad.status === 'approved' ? 'bg-success' : ad.status === 'rejected' ? 'bg-danger' : 'bg-warning');
    document.getElementById('createdDate').textContent = ad.created;

    document.getElementById('selectedPromotionId').value = '';
    document.getElementById('totalPrice').textContent    = '0.00';
    document.getElementById('selectedDays').textContent  = '7 days';
    document.getElementById('pricePerDay').textContent   = 'Rs 0.00';
    document.getElementById('promotionFeatures').innerHTML = '<span class="text-muted">Select a promotion type</span>';
    document.getElementById('durationSlider').value = 7;
    document.getElementById('durationDays').value   = 7;
    const si = document.getElementById('selectedPromotionInfo');
    if (si) si.style.display = 'none';
    document.querySelectorAll('.promotion-card').forEach(c => c.classList.remove('border-primary','border-3'));

    new bootstrap.Modal(document.getElementById('promotionModal')).show();
}

function showExistingPromotions(ad) {
    document.getElementById('existingAdTitle').textContent  = ad.year + ' ' + ad.make + ' ' + ad.model;
    document.getElementById('existingAdPrice').textContent  = ad.price ? 'Rs ' + parseFloat(ad.price).toLocaleString() : 'Negotiable';
    const sb = document.getElementById('existingAdStatus');
    sb.textContent = ad.status;
    sb.className   = 'badge ' + (ad.status === 'approved' ? 'bg-success' : ad.status === 'rejected' ? 'bg-danger' : 'bg-warning');
    new bootstrap.Modal(document.getElementById('existingPromotionsModal')).show();
    loadPromotions(ad.id);
}

function loadPromotions(adId) {
    fetch('/promotions/' + adId, { headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' } })
    .then(r => r.json())
    .then(data => {
        if (data.success && data.promotions) {
            document.getElementById('promotionCount').textContent = data.promotions.length;
            renderPromotionsList(data.promotions);
        } else { document.getElementById('promotionsList').innerHTML = '<div class="alert alert-info">No promotions found.</div>'; }
    })
    .catch(() => { document.getElementById('promotionsList').innerHTML = '<div class="alert alert-danger">Error loading promotions.</div>'; });
}

function renderPromotionsList(promotions) {
    if (!promotions?.length) { document.getElementById('promotionsList').innerHTML = '<div class="alert alert-info">No promotions found.</div>'; return; }
    let html = '<div class="list-group">';
    promotions.forEach(p => {
        const cls = p.status === 'approved' ? 'bg-success' : p.status === 'pending' ? 'bg-warning' : p.status === 'rejected' ? 'bg-danger' : 'bg-secondary';
        html += `<div class="list-group-item"><div class="d-flex justify-content-between"><div><h6 class="mb-1">${p.promotion_type||'Promotion'}</h6><small>${p.start_date||'N/A'} to ${p.end_date||'N/A'}</small></div><div class="text-end"><span class="badge ${cls}">${p.status}</span><br><strong>Rs ${parseFloat(p.amount||0).toFixed(2)}</strong></div></div></div>`;
    });
    html += '</div>';
    document.getElementById('promotionsList').innerHTML = html;
}

// ══════════════════════════════════════════
// PAYMENT SUBMISSION
// ══════════════════════════════════════════
function handlePaymentSubmission() {
    const form      = document.getElementById('paymentForm');
    const terms     = document.getElementById('terms');
    const feedbackDiv = document.getElementById('paymentCodeFeedback');
    const submitBtn = document.getElementById('submitPaymentBtn');

    if (typeof window.isPaymentCodeVerified === 'function' && !window.isPaymentCodeVerified()) {
        feedbackDiv.innerHTML = '<div class="alert alert-danger mt-2">Please verify your payment code first.</div>';
        return;
    }
    if (!terms.checked) { alert('Please agree to the Terms and Conditions'); return; }
    if (submitBtn.dataset.submitting === 'true') return;

    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
    submitBtn.disabled = true;
    submitBtn.dataset.submitting = 'true';

    fetch('/payment/process', {
        method: 'POST',
        body: new FormData(form),
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
        credentials: 'same-origin'
    })
    .then(r => { if (!r.headers.get('content-type')?.includes('application/json')) throw new Error('Server error'); return r.json(); })
    .then(data => {
        if (data.success) {
            document.getElementById('successPaymentId').textContent = data.payment_id || 'N/A';
            bootstrap.Modal.getInstance(document.getElementById('paymentModal'))?.hide();
            setTimeout(() => {
                const sm = new bootstrap.Modal(document.getElementById('successModal'));
                sm.show();
                document.getElementById('successModal').addEventListener('hidden.bs.modal', () => data.redirect_url ? window.location.href = data.redirect_url : window.location.reload(), { once: true });
            }, 500);
        } else {
            alert('Error: ' + (data.message || 'Payment failed'));
            submitBtn.innerHTML = originalText; submitBtn.disabled = false; submitBtn.dataset.submitting = 'false';
        }
    })
    .catch(err => {
        alert('Error: ' + err.message);
        submitBtn.innerHTML = originalText; submitBtn.disabled = false; submitBtn.dataset.submitting = 'false';
    });
}

// ══════════════════════════════════════════
// DELETE HANDLER
// ══════════════════════════════════════════
function initDeleteHandler() {
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            currentAdIdToDelete = this.dataset.adId;
            document.getElementById('adTitle').textContent = this.dataset.adTitle || 'Ad #' + currentAdIdToDelete;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        });
    });

    document.getElementById('confirmDeleteBtn')?.addEventListener('click', function() {
        if (!currentAdIdToDelete) return;
        const orig = this.innerHTML;
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Deleting...';
        this.disabled = true;
        fetch('/ads/' + currentAdIdToDelete, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Content-Type': 'application/json', 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(data => {
            bootstrap.Modal.getInstance(document.getElementById('deleteModal'))?.hide();
            if (data.success) { showToast('Ad deleted!', 'success'); setTimeout(() => location.reload(), 1000); }
            else throw new Error(data.error || 'Failed');
        })
        .catch(err => { alert('Error: ' + err.message); this.innerHTML = orig; this.disabled = false; });
    });
}

// ══════════════════════════════════════════
// EDIT HANDLER
// ══════════════════════════════════════════
function initEditHandler() {
    document.querySelectorAll('.edit-btn[data-status-change="true"]').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('warningAdTitle').textContent = this.dataset.adTitle || 'Ad #' + this.dataset.adId;
            document.getElementById('editWithStatusChange').href = '/ads/' + this.dataset.adId + '/edit?status_change=true&reason=user_edit';
            new bootstrap.Modal(document.getElementById('statusWarningModal')).show();
        });
    });
    document.getElementById('editWithStatusChange')?.addEventListener('click', function(e) { e.preventDefault(); window.location.href = this.href; });
}

// ══════════════════════════════════════════
// VIEW HANDLER
// ══════════════════════════════════════════
function initViewHandler() {
    document.querySelectorAll('.view-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('viewAdTitle').textContent       = this.dataset.adYear + ' ' + this.dataset.adMake + ' ' + this.dataset.adModel;
            document.getElementById('viewAdMake').textContent        = this.dataset.adMake;
            document.getElementById('viewAdModel').textContent       = this.dataset.adModel;
            document.getElementById('viewAdYear').textContent        = this.dataset.adYear;
            document.getElementById('viewAdMileage').textContent     = this.dataset.adMileage;
            document.getElementById('viewAdFuel').textContent        = this.dataset.adFuel;
            document.getElementById('viewAdTransmission').textContent = this.dataset.adTransmission;
            document.getElementById('viewAdCondition').textContent   = this.dataset.adCondition;
document.getElementById('viewAdDescription').textContent = this.dataset.adDescription;
document.getElementById('viewAdDistrict').textContent    = this.dataset.adDistrict || 'N/A';
document.getElementById('viewAdProvince').textContent    = this.dataset.adProvince || 'N/A';
document.getElementById('viewAdCreated').textContent     = this.dataset.adCreated; 
            const type = this.dataset.adType;
            if (type === 'buy') {
                document.getElementById('viewAdPrice').textContent = 'Rs ' + parseFloat(this.dataset.adMinPrice).toLocaleString() + ' - ' + parseFloat(this.dataset.adMaxPrice).toLocaleString();
            } else {
                document.getElementById('viewAdPrice').textContent = 'Rs ' + parseFloat(this.dataset.adPrice).toLocaleString();
            }

            const tb = document.getElementById('viewAdTypeBadge');
            tb.textContent = type.charAt(0).toUpperCase() + type.slice(1);
            tb.className = 'badge ' + (type === 'sell' ? 'bg-success' : type === 'rent' ? 'bg-warning' : 'bg-info');

            const sb = document.getElementById('viewAdStatusBadge');
            const status = this.dataset.adStatus;
            sb.textContent = status.charAt(0).toUpperCase() + status.slice(1);
            sb.className = 'badge ' + (status === 'approved' ? 'bg-success' : status === 'rejected' ? 'bg-danger' : 'bg-warning');

            fetchImages(this.dataset.adId);
            new bootstrap.Modal(document.getElementById('viewAdModal')).show();
        });
    });
}

function fetchImages(adId) {
    const container = document.getElementById('viewAdImages');
    container.innerHTML = '<div class="col-12 text-center py-4"><div class="spinner-border text-primary"></div></div>';
    fetch('/ads/' + adId + '/images', { headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' } })
    .then(r => r.json())
    .then(images => {
        if (images?.length) {
            container.innerHTML = images.map(img => `<div class="col-md-3 col-6 mb-3"><div class="card"><img src="/storage/${img.path}" class="card-img-top" style="height:150px;object-fit:cover;" onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'"></div></div>`).join('');
        } else {
            container.innerHTML = '<div class="col-12 text-center py-4"><i class="bi bi-image text-muted" style="font-size:3rem;"></i><p class="mt-2 text-muted">No images</p></div>';
        }
    })
    .catch(() => { container.innerHTML = '<div class="col-12 text-center py-4"><p class="text-warning">Failed to load images</p></div>'; });
}

// ══════════════════════════════════════════
// SOCIAL POST MODAL
// ══════════════════════════════════════════
let currentSocialAdData = {};

const THEME_NAMES = {
    'blue-orange':   'Blue & Orange',
    'black-gold':    'Black & Gold',
    'navy-cyan':     'Navy & Cyan',
    'teal-coral':    'Teal & Coral',
    'charcoal-rose': 'Charcoal & Rose',
    'slate-lime':    'Slate & Lime',
};

function initThemePicker() {
    document.querySelectorAll('.theme-swatch').forEach(swatch => {
        swatch.addEventListener('click', function() {
            const theme = this.dataset.theme;
            // update canvas class
            const canvas = document.getElementById('socialPostCanvas');
            canvas.className = canvas.className.replace(/theme-\S+/, '').trim();
            canvas.classList.add('theme-' + theme);
            // update active swatch
            document.querySelectorAll('.theme-swatch').forEach(s => s.classList.remove('active'));
            this.classList.add('active');
            // update label
            const badge = document.getElementById('activeThemeName');
            if (badge) badge.textContent = THEME_NAMES[theme] || theme;
        });
    });
}

function initSocialPostHandler() {
    document.querySelectorAll('.download-social-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const data = {
                id:           this.dataset.adId,
                make:         this.dataset.adMake,
                model:        this.dataset.adModel,
                year:         this.dataset.adYear,
                price:        this.dataset.adPrice,
                minPrice:     this.dataset.adMinPrice,
                maxPrice:     this.dataset.adMaxPrice,
                mileage:      this.dataset.adMileage,
                fuel:         this.dataset.adFuel,
                transmission: this.dataset.adTransmission,
                type:         this.dataset.adType,
                features:     this.dataset.adFeatures,
                location:     this.dataset.adLocation,
                phone:        this.dataset.adPhone,
                description:  this.dataset.adDescription,
            };
            currentSocialAdData = data;
            populateSocialPost(data);
            new bootstrap.Modal(document.getElementById('socialPostModal')).show();
        });
    });

    document.getElementById('downloadPNGBtn')?.addEventListener('click', () => downloadSocialPost('png'));
    document.getElementById('downloadJPGBtn')?.addEventListener('click', () => downloadSocialPost('jpeg'));
    document.getElementById('copyToClipboardBtn')?.addEventListener('click', copyPostToClipboard);
}

function populateSocialPost(data) {
    // Vehicle name
    document.getElementById('postYear').textContent  = data.year  || '';
    document.getElementById('postMake').textContent  = data.make  || '';
    document.getElementById('postModel').textContent = data.model || '';

    // Price
    let priceText = '';
    if (data.type === 'buy' && data.minPrice && data.maxPrice) {
        priceText = 'Rs ' + Number(data.minPrice).toLocaleString() + ' – ' + Number(data.maxPrice).toLocaleString();
    } else if (data.price) {
        priceText = 'Rs ' + Number(data.price).toLocaleString();
    }
    document.getElementById('postVehiclePrice').textContent = priceText;

    // Left specs
    const mil = data.mileage ? Number(data.mileage).toLocaleString() + ' km' : '—';
    document.getElementById('postMileage').textContent     = mil;
    document.getElementById('postFuel').textContent        = data.fuel         || '—';
    document.getElementById('postTransmission').textContent = data.transmission || '—';

    // Right stat cards
    document.getElementById('statMileage').textContent     = data.mileage ? Number(data.mileage).toLocaleString() : '—';
    document.getElementById('statFuel').textContent        = data.fuel         || '—';
    document.getElementById('statTransmission').textContent = data.transmission || '—';

    // Contact — shown clearly
    document.getElementById('postLocation').textContent = data.location || '';
    document.getElementById('postPhone').textContent    = data.phone    || '';

    // Type badge
    const badge = document.getElementById('postVehicleType');
    const typeLabels = { sell: 'For Sale', rent: 'For Rent', buy: 'Wanted' };
    badge.textContent = typeLabels[data.type] || data.type || 'For Sale';
    badge.className = 'sp-type-badge ' + (data.type || 'sell');

    // Feature chips — handle JSON array, comma-string, or plain text
    const chipsEl = document.getElementById('postFeatureChips');
    const descEl  = document.getElementById('postFeatures');
    chipsEl.innerHTML = '';
    descEl.textContent = '';

    if (data.features && data.features.trim() && data.features.trim() !== 'null') {
        let featureList = [];
        const raw = data.features.trim();
        try {
            const parsed = JSON.parse(raw);
            featureList = Array.isArray(parsed) ? parsed : [String(parsed)];
        } catch(e) {
            featureList = raw.replace(/^\[|\]$/g, '').split(',').map(f => f.replace(/['"]/g, '').trim()).filter(f => f.length > 1);
        }
        if (featureList.length > 0) {
            chipsEl.innerHTML = featureList.slice(0, 5).map(f =>
                '<div class="sp-chip"><i class="bi bi-check-circle-fill"></i>' + f + '</div>'
            ).join('');
        } else if (data.description) {
            descEl.textContent = data.description.substring(0, 120) + (data.description.length > 120 ? '...' : '');
        }
    } else if (data.description && data.description.trim()) {
        descEl.textContent = data.description.substring(0, 120) + (data.description.length > 120 ? '...' : '');
    }

    // Load vehicle image
    loadVehicleImage(data.id);
}

function loadVehicleImage(adId) {
    const img         = document.getElementById('postVehicleImage');
    const placeholder = document.getElementById('imagePlaceholder');

    fetch('/ads/' + adId + '/images', {
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(images => {
        if (images?.length) {
            img.crossOrigin = 'anonymous';
            img.onload  = () => { img.style.display = 'block'; placeholder.style.display = 'none'; };
            img.onerror = () => { img.style.display = 'none';  placeholder.style.display = 'flex'; };
            img.src = '/storage/' + images[0].path + '?v=' + Date.now();
        } else {
            img.style.display = 'none';
            placeholder.style.display = 'flex';
        }
    })
    .catch(() => { img.style.display = 'none'; placeholder.style.display = 'flex'; });
}

// ── Core capture: temporarily removes scale so html2canvas captures 1080×1080 ──
function captureCanvas() {
    return new Promise((resolve, reject) => {
        const el = document.getElementById('socialPostCanvas');
        el.style.transform       = 'none';
        el.style.transformOrigin = 'top left';
        const modalBody = document.querySelector('#socialPostModal .modal-body');
        const prevScroll = modalBody ? modalBody.scrollTop : 0;
        if (modalBody) modalBody.scrollTop = 0;

        setTimeout(() => {
            html2canvas(el, {
                scale: 1, backgroundColor: '#ffffff',
                allowTaint: true, useCORS: true, logging: false,
                width: 1080, height: 1080, x: 0, y: 0, scrollX: 0, scrollY: 0
            })
            .then(canvas => {
                el.style.transform       = 'scale(0.5)';
                el.style.transformOrigin = 'top left';
                if (modalBody) modalBody.scrollTop = prevScroll;
                resolve(canvas);
            })
            .catch(err => {
                el.style.transform       = 'scale(0.5)';
                el.style.transformOrigin = 'top left';
                if (modalBody) modalBody.scrollTop = prevScroll;
                reject(err);
            });
        }, 80);
    });
}

function downloadSocialPost(format) {
    const btnId = format === 'png' ? 'downloadPNGBtn' : 'downloadJPGBtn';
    const btn   = document.getElementById(btnId);
    if (btn) { btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Generating...'; btn.disabled = true; }

    captureCanvas()
    .then(canvas => {
        const link      = document.createElement('a');
        link.download   = 'vehicle-post-' + Date.now() + (format === 'png' ? '.png' : '.jpg');
        link.href       = canvas.toDataURL('image/' + format, 1.0);
        link.click();
        showToast('✅ Downloaded at full 1080×1080px!', 'success');
    })
    .catch(err => { console.error(err); showToast('Error generating image', 'danger'); })
    .finally(() => {
        if (btn) {
            btn.innerHTML = format === 'png' ? '<i class="bi bi-download me-1"></i>Download PNG' : '<i class="bi bi-image me-1"></i>JPG';
            btn.disabled  = false;
        }
    });
}

function copyPostToClipboard() {
    captureCanvas()
    .then(canvas => canvas.toBlob(blob => {
        navigator.clipboard.write([new ClipboardItem({ [blob.type]: blob })])
        .then(()  => showToast('Copied to clipboard!', 'success'))
        .catch(()  => showToast('Copy failed, try downloading instead', 'warning'));
    }))
    .catch(err => { console.error(err); showToast('Error capturing image', 'danger'); });
}

// ══════════════════════════════════════════
// QR + SHARE
// ══════════════════════════════════════════
function initQRAndShare() {
    document.getElementById('socialPostModal')?.addEventListener('shown.bs.modal', () => {
        setTimeout(generateQRCode, 400);
    });

    document.getElementById('shareFacebookBtn')?.addEventListener('click', e => { e.preventDefault(); shareOnFacebook(); });
    document.getElementById('shareTwitterBtn')?.addEventListener('click',  e => { e.preventDefault(); shareOnTwitter(); });
    document.getElementById('shareWhatsappBtn')?.addEventListener('click', e => { e.preventDefault(); shareOnWhatsApp(); });
    document.getElementById('shareLinkedinBtn')?.addEventListener('click', e => { e.preventDefault(); shareOnLinkedIn(); });
    document.getElementById('copyLinkBtn')?.addEventListener('click',      e => { e.preventDefault(); copyPageLink(); });
}

function generateQRCode() {
    const canvas = document.getElementById('qrCodeCanvas');
    if (!canvas) return;
    const url = currentVehicleUrl || window.location.href;
    QRCode.toCanvas(canvas, url, { width: 76, margin: 1, color: { dark: '#0a2463', light: '#ffffff' } }, err => { if(err) console.error('QR error:', err); });
}

function shareOnFacebook() { if(currentVehicleUrl) window.open('https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(currentVehicleUrl), '_blank', 'width=600,height=400'); }
function shareOnTwitter()  { if(currentVehicleUrl) window.open('https://twitter.com/intent/tweet?text=' + encodeURIComponent('Check out this ' + currentVehicleData.year + ' ' + currentVehicleData.make + ' ' + currentVehicleData.model + '!') + '&url=' + encodeURIComponent(currentVehicleUrl), '_blank', 'width=600,height=400'); }
function shareOnWhatsApp() { if(currentVehicleUrl) window.open('https://wa.me/?text=' + encodeURIComponent('Check out this ' + currentVehicleData.year + ' ' + currentVehicleData.make + ' ' + currentVehicleData.model + ' - ' + currentVehicleUrl), '_blank'); }
function shareOnLinkedIn() { if(currentVehicleUrl) window.open('https://www.linkedin.com/sharing/share-offsite/?url=' + encodeURIComponent(currentVehicleUrl), '_blank', 'width=600,height=400'); }
function copyPageLink()    { if(currentVehicleUrl) navigator.clipboard.writeText(currentVehicleUrl).then(() => showToast('Link copied!','success')).catch(() => showToast('Copy failed','danger')); }

// ══════════════════════════════════════════
// TOAST
// ══════════════════════════════════════════
function showToast(message, type) {
    const container = document.querySelector('.toast-container');
    if (!container) return;
    const el = document.createElement('div');
    el.className = 'toast align-items-center text-white bg-' + (type||'success') + ' border-0';
    el.setAttribute('role','alert');
    el.innerHTML = '<div class="d-flex"><div class="toast-body">' + message + '</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>';
    container.appendChild(el);
    const t = new bootstrap.Toast(el, { delay: 3000 });
    t.show();
    el.addEventListener('hidden.bs.toast', () => el.remove());
}

// ══════════════════════════════════════════
// RESUBMIT PROMOTION
// ══════════════════════════════════════════
window.resubmitPromotion = function(promotionId) {
    if (!confirm('Resubmit this promotion?')) return;
    fetch('/promotions/' + promotionId + '/resubmit', { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Content-Type': 'application/json' } })
    .then(r => r.json())
    .then(data => { if (data.success) { alert('Resubmitted!'); location.reload(); } else alert('Error: ' + data.message); })
    .catch(() => alert('Failed to resubmit.'));
};
</script>

</body>
</html>
<script type="module">
  // Import the functions you need from the SDKs you need
  import { initializeApp } from "https://www.gstatic.com/firebasejs/12.10.0/firebase-app.js";
  import { getAnalytics } from "https://www.gstatic.com/firebasejs/12.10.0/firebase-analytics.js";
  // TODO: Add SDKs for Firebase products that you want to use
  // https://firebase.google.com/docs/web/setup#available-libraries

  // Your web app's Firebase configuration
  // For Firebase JS SDK v7.20.0 and later, measurementId is optional
  const firebaseConfig = {
    apiKey: "AIzaSyAQ5_OyhfVS58rPHl-ciy9Xq2NN3gjhlIc",
    authDomain: "vehiclesell-562b3.firebaseapp.com",
    projectId: "vehiclesell-562b3",
    storageBucket: "vehiclesell-562b3.firebasestorage.app",
    messagingSenderId: "345965431074",
    appId: "1:345965431074:web:2c9fc6b0446e60c345fd7b",
    measurementId: "G-52TVSRE3HN"
  };

  // Initialize Firebase
  const app = initializeApp(firebaseConfig);
  const analytics = getAnalytics(app);
</script>