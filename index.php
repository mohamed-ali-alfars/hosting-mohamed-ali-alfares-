<?php
// index.php — الصفحة الرئيسية
require_once __DIR__ . '/includes/functions.php';

$sections = get_sections();
$plans = get_plans();
$quizzes = quizzes_by_section(get_quizzes());
$terms = get_terms();
$db_on = db_available();
$total_questions = 0;
foreach ($quizzes as $list) { $total_questions += count($list); }

$page_title = 'Hosting و Domain و DNS — موقع تفاعلي';
require __DIR__ . '/includes/header.php';
?>
<script>
window.PLANS = <?= json_encode($plans, JSON_UNESCAPED_UNICODE) ?>;
window.TERMS = <?= json_encode($terms, JSON_UNESCAPED_UNICODE) ?>;
</script>

<header class="hero p-4 p-md-5 mb-4 text-center">
  <h1 class="fw-bold">🌐 Hosting و Domain و DNS</h1>
  <p class="lead mb-3">بحث أكاديمي تحوّل إلى موقع تفاعلي: من الفكرة إلى موقع يعمل، خطوة بخطوة.</p>
  <p class="mb-0">
    <span class="badge bg-light text-dark">11 قسماً</span>
    <span class="badge bg-light text-dark"><?= $total_questions ?> سؤالاً تفاعلياً</span>
    <span class="badge bg-light text-dark">4 خطط KVM</span>
    <span class="badge <?= $db_on ? 'bg-success' : 'bg-warning text-dark' ?>"><?= $db_on ? 'متصل بقاعدة البيانات' : 'يعمل بدون قاعدة بيانات (بيانات مضمّنة)' ?></span>
  </p>
</header>

<!-- 1) محاكي السيناريو -->
<section id="simulator" class="section-card">
  <h2>🧪 محاكي سيناريو المتجر</h2>
  <p>اختر نوع مشروعك وميزانيتك وخبرتك، وسيقترح الموقع الاستضافة والنطاق وDNS المناسبين.</p>
  <div class="row g-3">
    <div class="col-md-4"><label class="form-label">نوع المشروع</label>
      <select id="sim-type" class="form-select">
        <option value="static">مشروع ثابت صغير (موقع تعريفي / سيرة ذاتية)</option>
        <option value="blog">مدونة</option>
        <option value="store">متجر إلكتروني</option>
        <option value="app">تطبيق ويب</option>
      </select></div>
    <div class="col-md-4"><label class="form-label">الميزانية</label>
      <select id="sim-budget" class="form-select">
        <option value="low">منخفضة (مجاني / رخيص)</option>
        <option value="medium">متوسطة</option>
        <option value="high">عالية</option>
      </select></div>
    <div class="col-md-4"><label class="form-label">الخبرة التقنية</label>
      <select id="sim-exp" class="form-select">
        <option value="beginner">مبتدئ</option>
        <option value="advanced">متقدم</option>
      </select></div>
  </div>
  <button id="sim-run" class="btn btn-primary mt-3" type="button">اقترح لي الخطة المناسبة</button>
  <div id="sim-result" class="mt-3"></div>
  <p class="text-muted small mt-2">مثال: مشروع ثابت صغير ← GitHub Pages، ومتجر إلكتروني ← Hostinger VPS KVM 4.</p>
</section>

<!-- 2) مقارنة KVM -->
<section id="comparator" class="section-card">
  <h2>⚖️ أداة مقارنة خطط Hostinger KVM</h2>
  <p>اختر خطتين، وستُبرز الفروقات بالألوان (الأفضل بخلفية صفراء ✓). احسب الإجمالي حتى 48 شهراً.</p>
  <div class="row g-3 mb-3">
    <div class="col-md-4"><label class="form-label">الخطة الأولى</label>
      <select id="cmp-a" class="form-select">
        <?php foreach ($plans as $i => $p): ?><option value="<?= e($p['code']) ?>"<?= $i === 1 ? ' selected' : '' ?>><?= e($p['code']) ?> — $<?= number_format((float) $p['price_monthly'], 2) ?>/شهر</option><?php endforeach; ?>
      </select></div>
    <div class="col-md-4"><label class="form-label">الخطة الثانية</label>
      <select id="cmp-b" class="form-select">
        <?php foreach ($plans as $i => $p): ?><option value="<?= e($p['code']) ?>"<?= $i === 2 ? ' selected' : '' ?>><?= e($p['code']) ?> — $<?= number_format((float) $p['price_monthly'], 2) ?>/شهر</option><?php endforeach; ?>
      </select></div>
    <div class="col-md-4"><label class="form-label">عدد الأشهر (حتى 48)</label>
      <input id="cmp-months" type="number" class="form-control" value="24" min="1" max="48"></div>
  </div>
  <div id="cmp-result"></div>
</section>

<!-- 3) رسم DNS -->
<section id="dns-visualizer" class="section-card">
  <h2>🔄 رسم DNS التفاعلي</h2>
  <p>اضغط «تشغيل المحاكاة» وشاهد الطلب ينتقل خطوة بخطوة من المتصفح إلى الاستضافة.</p>
  <div class="row g-2 align-items-stretch">
    <?php
    $dns_steps = [
        ['المتصفح', 'يكتب example.com'],
        ['DNS Resolver', 'يستقبل الطلب'],
        ['Root Server', 'يرشد إلى TLD'],
        ['TLD Server', 'خادم .com'],
        ['Authoritative', 'يرد بعنوان IP'],
        ['IP', '93.184.216.34'],
        ['Hosting', 'يرسل الصفحات'],
    ];
    foreach ($dns_steps as $s): ?>
      <div class="col-6 col-md-3 col-lg-1 flex-grow-1"><div class="dns-step"><strong><?= e($s[0]) ?></strong><br><small><?= e($s[1]) ?></small></div></div>
    <?php endforeach; ?>
  </div>
  <button id="dns-run" class="btn btn-success mt-3" type="button">▶ تشغيل المحاكاة</button>
  <p id="dns-log" class="mt-2 fw-bold text-primary"></p>
  <div class="mermaid" dir="ltr">
    flowchart LR
      A[المتصفح] --> B[Resolver]
      B --> C[Root Server]
      C --> D[TLD Server]
      D --> E[Authoritative]
      E --> F[IP]
      F --> G[Hosting]
  </div>
</section>

<!-- 6) الرسوم البيانية -->
<section id="charts" class="section-card">
  <h2>📊 الرسوم البيانية</h2>
  <div class="row">
    <div class="col-md-6"><h5>أسعار Hostinger KVM الشهرية ($)</h5><div class="chart-wrap"><canvas id="price-chart"></canvas></div></div>
    <div class="col-md-6"><h5>مقارنة ميزات الخطط (من 10)</h5><div class="chart-wrap"><canvas id="feature-chart"></canvas></div></div>
  </div>
  <div class="table-responsive mt-3">
    <table class="table table-striped text-center">
      <thead><tr><th>الخطة</th><th>vCPU</th><th>RAM</th><th>NVMe</th><th>النطاق الترددي</th><th>السعر/شهر</th><th>الأنسب لـ</th></tr></thead>
      <tbody>
        <?php foreach ($plans as $p): ?>
        <tr><td><strong><?= e($p['code']) ?></strong></td><td><?= (int) $p['vcpu'] ?></td><td><?= (int) $p['ram_gb'] ?> GB</td><td><?= (int) $p['nvme_gb'] ?> GB</td><td><?= (int) $p['bandwidth_tb'] ?> TB</td><td>$<?= number_format((float) $p['price_monthly'], 2) ?></td><td><?= e($p['best_for']) ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<!-- الأقسام الـ11 مع اختبار في نهاية كل قسم -->
<div id="sections">
<?php foreach ($sections as $sec): ?>
  <section class="section-card" id="section-<?= e($sec['id']) ?>">
    <h2><?= (int) $sec['number'] ?>. <?= e($sec['title']) ?></h2>
    <?php if (!empty($sec['subtitle'])): ?><p class="text-muted"><?= e($sec['subtitle']) ?></p><?php endif; ?>
    <div><?= $sec['content'] ?></div>
    <?php $qs = $quizzes[$sec['id']] ?? []; if ($qs): ?>
    <div class="quiz mt-4" data-section="<?= e($sec['id']) ?>">
      <h5>📝 اختبار قصير — <?= e($sec['title']) ?> (3 أسئلة)</h5>
      <?php foreach ($qs as $qi => $q): ?>
      <div class="q" data-correct="<?= (int) $q['correct'] ?>">
        <p class="fw-bold mb-1"><?= $qi + 1 ?>. <?= e($q['question']) ?></p>
        <?php foreach ($q['options'] as $oi => $opt): ?>
        <label><input type="radio" name="q-<?= e($sec['id']) ?>-<?= $qi ?>" value="<?= $oi ?>"> <?= e($opt) ?></label>
        <?php endforeach; ?>
        <p class="q-explain text-muted small" style="display:none">💡 <?= e($q['explanation']) ?></p>
      </div>
      <?php endforeach; ?>
      <button class="btn btn-primary btn-sm quiz-check" type="button">تصحيح النتيجة</button>
      <button class="btn btn-outline-secondary btn-sm quiz-retry" type="button">إعادة الاختبار</button>
      <div class="quiz-result mt-2"></div>
    </div>
    <?php endif; ?>
  </section>
<?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
