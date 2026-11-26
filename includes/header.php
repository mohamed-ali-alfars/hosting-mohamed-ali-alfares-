<?php
// includes/header.php — بداية الصفحة (RTL + Bootstrap 5.3 + Tajawal)
if (!isset($page_title)) { $page_title = 'Hosting و Domain و DNS — موقع تفاعلي'; }
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?></title>
<meta name="description" content="موقع تعليمي تفاعلي بالعربية عن الاستضافة والنطاق ونظام DNS مع محاكيات واختبارات ومقارنات.">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/mermaid@10/dist/mermaid.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">🌐 Hosting • Domain • DNS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="القائمة">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="#simulator">محاكي السيناريو</a></li>
        <li class="nav-item"><a class="nav-link" href="#comparator">مقارنة KVM</a></li>
        <li class="nav-item"><a class="nav-link" href="#dns-visualizer">رسم DNS</a></li>
        <li class="nav-item"><a class="nav-link" href="#charts">الرسوم البيانية</a></li>
        <li class="nav-item"><a class="nav-link" href="#sections">الأقسام</a></li>
      </ul>
      <button class="btn btn-light btn-sm" id="export-pdf" type="button">📄 تصدير PDF</button>
    </div>
  </div>
</nav>
<main class="container my-4" id="page-content">
