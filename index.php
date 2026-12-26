<?php
// My Tools - صفحه اصلی
$tools = [
    [
        'title' => 'حسابداری',
        'url'   => 'accounting',
        'class' => 'green',
        'icon'  => 'calculator',
    ],
    [
        'title' => 'پانوراما 360',
        'url'   => 'panorama',
        'class' => 'purple',
        'icon'  => 'panorama',
    ],
    [
        'title' => 'کار پرداز',
        'url'   => 'karpardaz',
        'class' => 'orange',
        'icon'  => 'briefcase',
    ],
    [
        'title' => 'به زودی...',
        'url'   => '#',
        'class' => 'gray',
        'icon'  => 'soon',
    ],
];

function icon_svg($name) {
    switch ($name) {
        case 'calculator':
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2.5" width="14" height="19" rx="2.5"/><line x1="8.5" y1="7" x2="15.5" y2="7"/><circle cx="8.5" cy="11" r="0.6" fill="currentColor"/><circle cx="12" cy="11" r="0.6" fill="currentColor"/><circle cx="15.5" cy="11" r="0.6" fill="currentColor"/><circle cx="8.5" cy="14.5" r="0.6" fill="currentColor"/><circle cx="12" cy="14.5" r="0.6" fill="currentColor"/><circle cx="15.5" cy="14.5" r="0.6" fill="currentColor"/><circle cx="8.5" cy="18" r="0.6" fill="currentColor"/><circle cx="12" cy="18" r="0.6" fill="currentColor"/><circle cx="15.5" cy="18" r="0.6" fill="currentColor"/></svg>';
        case 'panorama':
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 9a8 8 0 0 1 13.5-3"/><path d="M18 3v3h-3"/><path d="M20 15a8 8 0 0 1-13.5 3"/><path d="M6 21v-3h3"/></svg><span class="icon-text">360°</span>';
        case 'briefcase':
            return '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M10 2h4a1 1 0 0 1 1 1v1h4a2 2 0 0 1 2 2v1.5h-7V9a2 2 0 0 1-4 0V7.5H3V6a2 2 0 0 1 2-2h4V3a1 1 0 0 1 1-1Zm-7 7.5h7V11a2 2 0 0 0 4 0V9.5h7V17a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9.5Z"/></svg>';
        case 'soon':
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 6 12 12 16 14"/></svg>';
    }
    return '';
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Tools</title>
<style>
  @import url('https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css');

  * { margin:0; padding:0; box-sizing:border-box; }

  body {
    font-family:'Vazirmatn', Tahoma, sans-serif;
    min-height:100vh;
    background:#05070d;
    color:#fff;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    position:relative;
    overflow-x:hidden;
    padding:40px 20px;
    width: 100%;
  }

  /* موج‌های پس‌زمینه */
  body::before, body::after {
    content:'';
    position:absolute;
    width:55vw; height:55vw;
    border-radius:50%;
    background:linear-gradient(135deg,#16233f,#0a1120);
    z-index:0;
  }
  /* body::before { top:-38vw; transform:rotate(20deg); }
  body::after  { bottom:-42vw; right:-12vw; } */

  main { 
    position:relative; 
    z-index:1; 
    text-align:center; 
    width:100%; 
    display:flex; 
    flex-direction:column; 
    align-items:center; 
    justify-content:center;
  }

  .logo-mark {
    display:flex; justify-content:center; gap:6px;
    margin-bottom:14px;
  }
  .logo-mark i {
    display:block; width:26px; height:52px;
    border-radius:8px;
    transform:rotate(38deg);
  }
  .logo-mark i:first-child { background:linear-gradient(180deg,#22d3ee,#0ea5e9); margin-top:-8px; }
  .logo-mark i:last-child  { background:linear-gradient(180deg,#3b82f6,#1d4ed8); }

  h1 {
    font-family:Arial, sans-serif;
    font-size:clamp(28px,4vw,40px);
    font-weight:500;
    letter-spacing:.5px;
    margin-bottom:50px;
    direction:ltr;
  }
  h1 .blue { color:#3b82f6; }

  /* حالت دسکتاپ: ردیف افقی کاملاً مرکز و با ترتیب صحیح راست به چپ */
  .tools {
    display: flex;
    flex-direction: row;
    justify-content: center;
    align-items: center;
    gap: 30px;
    width: 100%;
    max-width: 900px;
    margin: 0 auto;
  }

  .tool {
    text-decoration:none;
    color:#fff;
    display:flex;
    flex-direction:column;
    align-items:center;
    gap:14px;
    transition:transform .25s ease;
  }
  .tool:hover { transform:translateY(-8px) scale(1.03); }
  .tool:active { transform:scale(.97); }

  .tool-icon {
    width:115px; height:115px;
    border-radius:26px;
    display:flex; align-items:center; justify-content:center;
    color:#fff;
    position:relative;
  }
  .tool-icon svg { width:54px; height:54px; }
  .tool-icon .icon-text {
    position:absolute;
    font-family:Arial, sans-serif;
    font-weight:700;
    font-size:18px;
    letter-spacing:.5px;
  }

  .green  { background:linear-gradient(145deg,#22c55e,#0d9488); box-shadow:0 18px 40px rgba(16,185,129,.35); }
  .purple { background:linear-gradient(145deg,#6366f1,#4f46e5); box-shadow:0 18px 40px rgba(99,102,241,.35); }
  .orange { background:linear-gradient(145deg,#f59e0b,#f97316); box-shadow:0 18px 40px rgba(249,115,22,.35); }
  .gray   { background:linear-gradient(145deg,#334155,#1e293b); box-shadow:0 18px 40px rgba(100,116,139,.25); opacity: 0.85; }

  .tool span.title { font-size:16px; font-weight:400; color:#cbd5e1; }

  footer { margin-top:60px; font-size:12px; color:#64748b; position:relative; z-index:1; }

  /* حالت موبایل: گرید ۲ در ۲ متقارن */
  @media (max-width: 600px) {
    .tools {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
      max-width: 270px;
      margin: 0 auto;
      justify-items: center;
    }
    .tool-icon {
      width: 95px;
      height: 95px;
      border-radius: 22px;
    }
    .tool-icon svg { width: 44px; height: 44px; }
    .tool span.title { font-size: 14px; }
  }
</style>
</head>
<body>
<main>
  <div class="logo-mark" aria-hidden="true"><i></i><i></i></div>
  <h1>My <span class="blue">Tools</span></h1>

  <nav class="tools">
    <?php foreach ($tools as $tool): ?>
      <a class="tool" href="<?= htmlspecialchars($tool['url'], ENT_QUOTES, 'UTF-8') ?>">
        <div class="tool-icon <?= htmlspecialchars($tool['class']) ?>">
          <?= icon_svg($tool['icon']) ?>
        </div>
        <span class="title"><?= htmlspecialchars($tool['title'], ENT_QUOTES, 'UTF-8') ?></span>
      </a>
    <?php endforeach; ?>
  </nav>

  <footer>&copy; <?= date('Y') ?> ساخته شده توسط : پوریا عاطف شعار</footer>
</main>
</body>
</html>
