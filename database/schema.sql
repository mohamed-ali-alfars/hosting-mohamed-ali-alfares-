-- database/schema.sql — إنشاء قاعدة البيانات والجداول
-- الاستخدام: mysql -u root -p < database/schema.sql
-- أو من phpMyAdmin: أنشئ قاعدة بيانات ثم استورد هذا الملف.

CREATE DATABASE IF NOT EXISTS hosting_dns CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hosting_dns;

CREATE TABLE IF NOT EXISTS sections (
    id VARCHAR(50) PRIMARY KEY,
    number INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    subtitle VARCHAR(255) DEFAULT '',
    content TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL,
    vcpu INT NOT NULL,
    ram_gb INT NOT NULL,
    nvme_gb INT NOT NULL,
    bandwidth_tb INT NOT NULL,
    price_monthly DECIMAL(6,2) NOT NULL,
    best_for VARCHAR(255) DEFAULT '',
    scores_json JSON NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS quiz_questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    section_id VARCHAR(50) NOT NULL,
    question TEXT NOT NULL,
    options_json JSON NOT NULL,
    correct TINYINT NOT NULL,
    explanation TEXT NOT NULL,
    INDEX (section_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS quiz_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    section_id VARCHAR(50) NOT NULL,
    score INT NOT NULL,
    total INT NOT NULL,
    created_at DATETIME NOT NULL,
    INDEX (section_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- بيانات أولية: خطط Hostinger KVM (أسعار استرشادية — راجع الموقع الرسمي)
INSERT INTO plans (code, vcpu, ram_gb, nvme_gb, bandwidth_tb, price_monthly, best_for, scores_json) VALUES
('KVM 1', 1, 4, 50, 4, 4.99, 'مواقع صغيرة ومدونات', '{"الأداء":3,"التخزين":3,"قابلية التوسع":3,"القيمة مقابل السعر":9,"الموثوقية":7}'),
('KVM 2', 2, 8, 100, 8, 7.99, 'مواقع متوسطة ومتاجر صغيرة', '{"الأداء":5,"التخزين":5,"قابلية التوسع":5,"القيمة مقابل السعر":8,"الموثوقية":7}'),
('KVM 4', 4, 16, 200, 16, 12.99, 'متاجر إلكترونية وتطبيقات', '{"الأداء":8,"التخزين":7,"قابلية التوسع":8,"القيمة مقابل السعر":7,"الموثوقية":8}'),
('KVM 8', 8, 32, 400, 32, 24.99, 'مشاريع كبيرة وزيارات عالية', '{"الأداء":10,"التخزين":10,"قابلية التوسع":10,"القيمة مقابل السعر":6,"الموثوقية":9}');
