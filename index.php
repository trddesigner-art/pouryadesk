<?php
// My Tools - صفحه اصلی
// ابزارها را اینجا تعریف کنید؛ لینک هر ابزار در فیلد url قرار می‌گیرد.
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
];

function icon_svg($name) {
    switch ($name) {
        case 'calculator':
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2.5" width="14" height="19" rx="2.5"/><line x1="8.5" y1="7" x2="15.5" y2="7"/><circle cx="8.5" cy="11" r="0.6" fill="currentColor"/><circle cx="12" cy="11" r="0.6" fill="currentColor"/><circle cx="15.5" cy="11" r="0.6" fill="currentColor"/><circle cx="8.5" cy="14.5" r="0.6" fill="currentColor"/><circle cx="12" cy="14.5" r="0.6" fill="currentColor"/><circle cx="15.5" cy="14.5" r="0.6" fill="currentColor"/><circle cx="8.5" cy="18" r="0.6" fill="currentColor"/><circle cx="12" cy="18" r="0.6" fill="currentColor"/><circle cx="15.5" cy="18" r="0.6" fill="currentColor"/></svg>';
        case 'panorama':
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 9a8 8 0 0 1 13.5-3"/><path d="M18 3v3h-3"/><path d="M20 15a8 8 0 0 1-13.5 3"/><path d="M6 21v-3h3"/></svg><span class="icon-text">360°</span>';
        case 'briefcase':
            return '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 6V5a3 3 0 0 1 3-3v0a3 3 0 0 1 3 3v1h4a2 2 0 0 1 2 2v3H3V8a2 2 0 0 1 2-2h4Zm2 0h2V5a1 1 0 0 0-2 0v1Zm-8 7h2v2h4v-2h6v2h4v3a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5v-3h-1Z" opacity="0"/><path d="M10 2h4a1 1 0 0 1 1 1v1h4a2 2 0 0 1 2 2v1.5h-7V9a2 2 0 0 1-4 0V7.5H3V6a2 2 0 0 1 2-2h4V3a1 1 0 0 1 1-1Zm-7 7.5h7V11a2 2 0 0 0 4 0V9.5h7V17a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9.5Z"/></svg>';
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
    overflow:hidden;
    padding:40px 20px;
  }

  /* موج‌های پس‌زمینه مثل تصویر */
  body::before, body::after {
    content:'';
    position:absolute;
    width:55vw; height:55vw;
    border-radius:50%;
    background:linear-gradient(135deg,#16233f,#0a1120);
    z-index:0;
  }
  body::before { top:-38vw; left:-15vw; transform:rotate(20deg); }
  body::after  { bottom:-42vw; right:-12vw; }

  main { position:relative; z-index:1; text-align:center; width:100%; }

  .logo-mark {
    display:flex; justify-content:center; gap:6px;
    margin-bottom:14px;
    transform:rotate(0deg);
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
    margin-bottom:64px;
    direction:ltr;
  }
  h1 .blue { color:#3b82f6; }

.tools {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    max-width: 600px;
    width: 100%;
    padding: 0 20px;
    box-sizing: border-box;
}

.tool-card {
    flex: 1 1 140px;
    max-width: 180px;
    /* بقیه استایل‌های کارت شما */
}

  .tool {
    text-decoration:none;
    color:#fff;
    display:flex;
    flex-direction:column;
    align-items:center;
    gap:18px;
    transition:transform .25s ease;
  }
  .tool:hover { transform:translateY(-8px) scale(1.03); }
  .tool:active { transform:scale(.97); }

  .tool-icon {
    width:118px; height:118px;
    border-radius:26px;
    display:flex; align-items:center; justify-content:center;
    color:#fff;
    position:relative;
    box-shadow:0 18px 40px rgba(0,0,0,.45);
  }
  .tool-icon svg { width:58px; height:58px; }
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

  .tool span.title { font-size:17px; font-weight:400; }

  footer { margin-top:70px; font-size:12px; color:#64748b; position:relative; z-index:1; }

@media (max-width: 480px) {
    .tools {
        flex-direction: column;
        align-items: center;
    }
    .tool-card {
        width: 100%;
        max-width: 240px;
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
