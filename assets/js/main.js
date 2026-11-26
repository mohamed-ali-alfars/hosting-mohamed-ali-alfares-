/* assets/js/main.js — كل التفاعل يعمل من المتصفح */
// بيانات الخطط من PHP (مضمّنة في الصفحة)
const PLANS = window.PLANS || [];
const TERMS = window.TERMS || {};

// --- Tooltips للمصطلحات ---
document.querySelectorAll('.term').forEach(function (el) {
  const key = el.dataset.term;
  if (TERMS[key]) {
    el.setAttribute('title', TERMS[key]);
    el.setAttribute('data-bs-toggle', 'tooltip');
  }
});
if (window.bootstrap) {
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
    new bootstrap.Tooltip(el);
  });
}

// --- محاكي السيناريو ---
const SIM_RULES = [
  { type: 'static', budget: 'low', exp: 'beginner', plan: 'GitHub Pages (مجاني)', domain: 'نطاق فرعي مجاني أو نطاق .com رخيص', dns: 'DNS الأساسي من GitHub / Cloudflare المجاني', why: 'مشروع ثابت صغير لا يحتاج خادماً — استضافة مجانية تكفي تماماً.' },
  { type: 'static', budget: 'low', exp: 'advanced', plan: 'Netlify (مجاني)', domain: 'نطاق .com', dns: 'Cloudflare DNS المجاني', why: 'نشر سريع مع CDN مدمج وبدون إدارة خادم.' },
  { type: 'blog', budget: 'low', exp: 'beginner', plan: 'استضافة مشتركة Hostinger', domain: 'نطاق .com (غالباً مجاني السنة الأولى)', dns: 'DNS الاستضافة أو Cloudflare', why: 'مدونة تحتاج لوحة تحكم سهلة وقاعدة بيانات صغيرة.' },
  { type: 'store', budget: 'medium', exp: 'beginner', plan: 'Hostinger VPS KVM 2', domain: 'نطاق .com + SSL', dns: 'Cloudflare DNS', why: 'متجر يحتاج موارد مخصصة وأماناً أعلى من الاستضافة المشتركة.' },
  { type: 'store', budget: 'high', exp: 'advanced', plan: 'Hostinger VPS KVM 4', domain: 'نطاق .com + SSL', dns: 'Cloudflare DNS Pro', why: 'متجر إلكتروني بزيارات متوسطة إلى عالية: 4 vCPU و16GB RAM.' },
  { type: 'app', budget: 'high', exp: 'advanced', plan: 'Hostinger VPS KVM 8', domain: 'نطاق .com + نطاقات فرعية', dns: 'Cloudflare DNS', why: 'تطبيق يحتاج أعلى الموارد: 8 vCPU و32GB RAM.' },
];
function runSimulator() {
  const type = document.getElementById('sim-type').value;
  const budget = document.getElementById('sim-budget').value;
  const exp = document.getElementById('sim-exp').value;
  let rule = SIM_RULES.find(r => r.type === type && r.budget === budget && r.exp === exp)
    || SIM_RULES.find(r => r.type === type)
    || SIM_RULES[0];
  if (type === 'store') rule = SIM_RULES.find(r => r.type === 'store' && r.plan.includes('KVM 4')) || rule;
  document.getElementById('sim-result').innerHTML =
    '<div class="alert alert-success"><h5>الاقتراح المناسب لك</h5>' +
    '<p><strong>الاستضافة:</strong> ' + rule.plan + '</p>' +
    '<p><strong>النطاق:</strong> ' + rule.domain + '</p>' +
    '<p><strong>DNS:</strong> ' + rule.dns + '</p>' +
    '<p class="mb-0"><strong>لماذا؟</strong> ' + rule.why + '</p></div>';
}
const simBtn = document.getElementById('sim-run');
if (simBtn) simBtn.addEventListener('click', runSimulator);

// --- أداة مقارنة KVM ---
function bestOf(field) {
  let best = null;
  PLANS.forEach(p => { if (best === null || p[field] > best) best = p[field]; });
  return best;
}
function renderComparator() {
  const a = document.getElementById('cmp-a').value;
  const b = document.getElementById('cmp-b').value;
  const months = parseInt(document.getElementById('cmp-months').value, 10) || 24;
  const pa = PLANS.find(p => p.code === a), pb = PLANS.find(p => p.code === b);
  if (!pa || !pb) return;
  const rows = [
    ['vCPU', pa.vcpu + ' نواة', pb.vcpu + ' نواة', Math.max(pa.vcpu, pb.vcpu)],
    ['RAM', pa.ram_gb + ' GB', pb.ram_gb + ' GB', Math.max(pa.ram_gb, pb.ram_gb)],
    ['NVMe', pa.nvme_gb + ' GB', pb.nvme_gb + ' GB', Math.max(pa.nvme_gb, pb.nvme_gb)],
    ['النطاق الترددي', pa.bandwidth_tb + ' TB', pb.bandwidth_tb + ' TB', Math.max(pa.bandwidth_tb, pb.bandwidth_tb)],
    ['السعر الشهري', '$' + pa.price_monthly.toFixed(2), '$' + pb.price_monthly.toFixed(2), Math.min(pa.price_monthly, pb.price_monthly)],
  ];
  let html = '<table class="table table-bordered text-center"><thead><tr><th>الميزة</th><th>' + pa.code + '</th><th>' + pb.code + '</th></tr></thead><tbody>';
  rows.forEach(r => {
    const isBestA = (r[0] === 'السعر الشهري') ? (pa.price_monthly <= pb.price_monthly) : (parseFloat(r[1]) === r[3]);
    const isBestB = (r[0] === 'السعر الشهري') ? (pb.price_monthly <= pa.price_monthly) : (parseFloat(r[2]) === r[3]);
    html += '<tr><td>' + r[0] + '</td><td class="' + (isBestA ? 'best' : '') + '">' + r[1] + (isBestA ? ' ✓' : '') + '</td><td class="' + (isBestB ? 'best' : '') + '">' + r[2] + (isBestB ? ' ✓' : '') + '</td></tr>';
  });
  html += '</tbody></table>';
  html += '<div class="row"><div class="col-md-6"><div class="alert alert-primary">' + pa.code + ': $' + pa.price_monthly.toFixed(2) + ' × ' + months + ' شهر = <strong>$' + (pa.price_monthly * months).toFixed(2) + '</strong></div></div>' +
    '<div class="col-md-6"><div class="alert alert-primary">' + pb.code + ': $' + pb.price_monthly.toFixed(2) + ' × ' + months + ' شهر = <strong>$' + (pb.price_monthly * months).toFixed(2) + '</strong></div></div></div>';
  document.getElementById('cmp-result').innerHTML = html;
}
['cmp-a', 'cmp-b', 'cmp-months'].forEach(id => {
  const el = document.getElementById(id);
  if (el) el.addEventListener('change', renderComparator);
});
if (document.getElementById('cmp-result')) renderComparator();

// --- رسم DNS المتحرك (7 خطوات) ---
const DNS_STEPS = [
  ['المتصفح', 'يكتب المستخدم example.com'],
  ['DNS Resolver', 'يستقبل الطلب من المتصفح'],
  ['Root Server', 'يرشد إلى خادم TLD'],
  ['TLD Server', 'خادم .com يرشد إلى الخادم المخوَّل'],
  ['Authoritative Server', 'يرد بعنوان IP الصحيح'],
  ['IP', '93.184.216.34'],
  ['Hosting', 'الخادم يرسل صفحات الموقع'],
];
let dnsTimer = null;
function runDns() {
  const steps = document.querySelectorAll('.dns-step');
  clearInterval(dnsTimer);
  steps.forEach(s => s.classList.remove('active', 'done'));
  document.getElementById('dns-log').textContent = '';
  let i = 0;
  dnsTimer = setInterval(() => {
    if (i > 0) { steps[i - 1].classList.remove('active'); steps[i - 1].classList.add('done'); }
    if (i >= steps.length) {
      clearInterval(dnsTimer);
      document.getElementById('dns-log').textContent = 'اكتملت الرحلة: وصل الطلب إلى الاستضافة وعاد الموقع إلى المتصفح.';
      return;
    }
    steps[i].classList.add('active');
    document.getElementById('dns-log').textContent = 'الخطوة ' + (i + 1) + ' من 7: ' + DNS_STEPS[i][0] + ' — ' + DNS_STEPS[i][1];
    i++;
  }, 900);
}
const dnsBtn = document.getElementById('dns-run');
if (dnsBtn) dnsBtn.addEventListener('click', runDns);

// --- الاختبارات: تصحيح فوري + حفظ النتيجة ---
document.querySelectorAll('.quiz').forEach(function (quiz) {
  const btn = quiz.querySelector('.quiz-check');
  const retry = quiz.querySelector('.quiz-retry');
  const result = quiz.querySelector('.quiz-result');
  btn.addEventListener('click', function () {
    let score = 0, total = 0;
    quiz.querySelectorAll('.q').forEach(function (q) {
      total++;
      const correct = parseInt(q.dataset.correct, 10);
      const chosen = q.querySelector('input:checked');
      q.querySelectorAll('label').forEach(l => l.classList.remove('correct', 'wrong'));
      if (chosen) {
        const idx = parseInt(chosen.value, 10);
        if (idx === correct) { score++; chosen.closest('label').classList.add('correct'); }
        else { chosen.closest('label').classList.add('wrong'); q.querySelectorAll('label')[correct].classList.add('correct'); }
      } else {
        q.querySelectorAll('label')[correct].classList.add('correct');
      }
      q.querySelector('.q-explain').style.display = 'block';
    });
    result.innerHTML = '<div class="alert ' + (score === total ? 'alert-success' : 'alert-info') + '">نتيجتك: <strong>' + score + ' / ' + total + '</strong></div>';
    // حفظ النتيجة في MySQL عبر save_result.php عند توفرها (فشل الحفظ لا يوقف الاختبار)
    fetch('save_result.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ section_id: quiz.dataset.section, score: score, total: total })
    }).catch(() => {});
  });
  retry.addEventListener('click', function () {
    quiz.querySelectorAll('input').forEach(i => { i.checked = false; });
    quiz.querySelectorAll('label').forEach(l => l.classList.remove('correct', 'wrong'));
    quiz.querySelectorAll('.q-explain').forEach(e => { e.style.display = 'none'; });
    result.innerHTML = '';
  });
});

// --- الرسوم البيانية ---
if (window.Chart && PLANS.length) {
  const labels = PLANS.map(p => p.code);
  const bar = document.getElementById('price-chart');
  if (bar) new Chart(bar, { type: 'bar', data: { labels, datasets: [{ label: 'السعر الشهري ($)', data: PLANS.map(p => p.price_monthly), backgroundColor: '#0d6efd' }] }, options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } } });
  const radar = document.getElementById('feature-chart');
  if (radar) {
    const keys = Object.keys(PLANS[0].scores || {});
    new Chart(radar, { type: 'radar', data: { labels: keys, datasets: PLANS.map((p, i) => ({ label: p.code, data: keys.map(k => p.scores[k] || 0), borderColor: ['#0d6efd', '#198754', '#fd7e14', '#6610f2'][i % 4], backgroundColor: 'transparent' })) }, options: { responsive: true, maintainAspectRatio: false, scales: { r: { min: 0, max: 10 } } } });
  }
}

// --- Mermaid ---
if (window.mermaid) { mermaid.initialize({ startOnLoad: true, theme: 'default' }); }

// --- تصدير PDF ---
const pdfBtn = document.getElementById('export-pdf');
if (pdfBtn) pdfBtn.addEventListener('click', function () {
  if (window.html2pdf) {
    html2pdf().from(document.getElementById('page-content')).save('hosting-domain-dns.pdf');
  }
});
