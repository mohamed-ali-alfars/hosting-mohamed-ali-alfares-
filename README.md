# موقع Hosting و Domain و DNS التفاعلي — نسخة PHP

موقع تعليمي تفاعلي باللغة العربية (RTL) يحوّل بحثاً أكاديمياً عن الاستضافة والنطاق وDNS إلى تجربة تفاعلية، بدلاً من ملف PDF ثابت.

## التقنيات

- PHP 8+ مع PDO وMySQL
- Bootstrap 5.3 RTL
- خط Tajawal من Google Fonts
- Chart.js وMermaid.js وhtml2pdf.js عبر CDN
- JavaScript Vanilla — كل التفاعل يعمل من المتصفح

## الميزات

1. **محاكي سيناريو:** اختر نوع المشروع والميزانية والخبرة، فيقترح الاستضافة والنطاق وDNS المناسبين (مثال: مشروع ثابت صغير ← GitHub Pages، متجر إلكتروني ← Hostinger VPS KVM 4).
2. **أداة مقارنة Hostinger KVM 1/2/4/8:** إبراز الفروقات بالألوان وحاسبة إجمالي (شهري × عدد الأشهر حتى 48).
3. **رسم DNS متحرك:** 7 خطوات مع زر «تشغيل المحاكاة» ومخطط Mermaid.
4. **Tooltips:** لمصطلحات TLD وIP وSSL وVPS وKVM وNVMe وCDN وNameservers.
5. **اختبارات:** 3 أسئلة اختيار من متعدد في نهاية كل قسم من الأقسام الـ11 (33 سؤالاً)، مع تصحيح فوري وشرح الإجابة وزر إعادة لكل اختبار، وحفظ النتائج في MySQL عند توفرها.
6. **رسوم بيانية:** Bar Chart لأسعار KVM وRadar Chart لميزات الخطط.
7. **تصدير PDF** بزر واحد عبر html2pdf.js.

## هيكل المشروع

```
hosting-dns-php/
├── index.php                 # الصفحة الرئيسية (الأقسام الـ11 + كل الميزات)
├── save_result.php           # حفظ نتائج الاختبارات في MySQL (JSON)
├── config/
│   └── database.php          # اتصال PDO + قراءة .env
├── database/
│   └── schema.sql            # إنشاء قاعدة البيانات والجداول + بيانات الخطط
├── includes/
│   ├── data.php              # البيانات المضمّنة (Fallback عند غياب DB)
│   ├── functions.php         # قراءة الأقسام/الخطط/الأسئلة من DB أو من البيانات المضمّنة
│   ├── header.php            # بداية الصفحة + Bootstrap RTL + CDNs
│   └── footer.php            # نهاية الصفحة
├── assets/
│   ├── css/style.css
│   └── js/main.js            # المحاكي + المقارنة + DNS + الاختبارات + الرسوم
├── .env.example
├── .gitignore
└── README.md
```

## التثبيت على XAMPP (محلياً)

1. انسخ المجلد إلى `htdocs/hosting-dns-php` وشغّل Apache وMySQL من لوحة XAMPP.
2. أنشئ قاعدة البيانات:
   - من phpMyAdmin استورد ملف `database/schema.sql`، أو من سطر الأوامر:
     ```bash
     mysql -u root -p < database/schema.sql
     ```
3. انسخ `.env.example` إلى `.env` واضبط بيانات الاتصال:
   ```
   DB_HOST=localhost
   DB_NAME=hosting_dns
   DB_USER=root
   DB_PASS=
   ```
4. افتح المتصفح على: `http://localhost/hosting-dns-php/`

> **ملاحظة:** الموقع يعمل أيضاً **بدون قاعدة بيانات** — إن لم تُضبط بيانات الاتصال، تُقرأ الأقسام والخطط والأسئلة من `includes/data.php` تلقائياً، ولا تُحفظ نتائج الاختبارات إلا عند توفر MySQL.

## التثبيت على Hostinger

1. ارفع ملفات المشروع إلى `public_html` عبر مدير الملفات أو FTP.
2. من لوحة hPanel أنشئ قاعدة بيانات MySQL ومستخدماً لها.
3. من phpMyAdmin استورد `database/schema.sql`.
4. أنشئ ملف `.env` في جذر المشروع ببيانات قاعدة البيانات التي أنشأتها.
5. افتح نطاقك — الموقع جاهز.

## التشغيل السريع بدون خادم ويب (اختبار)

```bash
cd hosting-dns-php
php -S localhost:8000
# ثم افتح http://localhost:8000 في المتصفح
```

## فحص الصياغة

```bash
for f in $(find . -name '*.php'); do php -l "$f"; done
```

## ملاحظات

- الأسعار المعروضة في الموقع استرشادية؛ راجع موقع Hostinger الرسمي قبل الشراء.
- ملف `.env` محمي بواسطة `.gitignore` — لا ترفعه إلى Git أبداً.
- المحتوى التعليمي مبني من البحث الأصلي (11 قسماً)؛ تحقق من المراجع والأسعار على المواقع الرسمية قبل الاعتماد عليها.
