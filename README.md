[![GitHub stars](https://img.shields.io/github/stars/yourusername/cars-marketplace)](https://github.com/yourusername/cars-marketplace/stargazers)
[![GitHub forks](https://img.shields.io/github/forks/yourusername/cars-marketplace)](https://github.com/yourusername/cars-marketplace/network)
[![GitHub issues](https://img.shields.io/github/issues/yourusername/cars-marketplace)](https://github.com/yourusername/cars-marketplace/issues)
[![GitHub license](https://img.shields.io/github/license/yourusername/cars-marketplace)](https://github.com/yourusername/cars-marketplace/blob/main/LICENSE)
![GitHub last commit](https://img.shields.io/github/last-commit/yourusername/cars-marketplace)
![GitHub repo size](https://img.shields.io/github/repo-size/yourusername/cars-marketplace)

<div align="center">
  
  # 🚗 سوق السيارات – Car Marketplace
  
  ### منصة متكاملة لبيع وشراء السيارات المستعملة
  
  [![Laravel Version](https://img.shields.io/badge/Laravel-13.x-red.svg)](https://laravel.com)
  [![PHP Version](https://img.shields.io/badge/PHP-8.2+-blue.svg)](https://php.net)
  [![MySQL Version](https://img.shields.io/badge/MySQL-8.0+-orange.svg)](https://mysql.com)
  [![License](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)
  
</div>

---

## 📖 عن المشروع

**سوق السيارات** هو منصة إلكترونية متكاملة لبيع وشراء السيارات المستعملة، تهدف إلى ربط البائعين بالمشترين في بيئة آمنة وموثوقة. يوفر الموقع ثلاث واجهات رئيسية تناسب احتياجات كل مستخدم:

| نوع المستخدم | الصلاحيات |
|--------------|-----------|
| 👤 **زائر (Guest)** | تصفح السيارات، البحث، الفلترة، مشاهدة التفاصيل |
| 🏪 **بائع (Seller)** | إضافة، تعديل، حذف، تعليم كمباعة (مع عمولة 5%) |
| 👑 **مدير (Admin)** | إدارة البائعين، السيارات، العمولات |

---

## ✨ المميزات الرئيسية

### 👥 للزوار (المشترين)
- ✅ عرض جميع السيارات بشكل شبكي (Grid) أو جدولي
- ✅ **بحث متقدم** بالكلمات المفتاحية
- ✅ **فلترة ذكية** حسب: الماركة، السعر، السنة، نوع الوقود، ناقل الحركة
- ✅ معرض صور للسيارة مع إمكانية التكبير
- ✅ عرض كامل المواصفات (السعر، السنة، الكيلومترات، اللون، الحالة)
- ✅ التواصل مع البائع عبر رقم الهاتف

### 🏪 للبائعين
- ✅ لوحة تحكم متكاملة مع إحصائيات فورية
- ✅ إضافة سيارة جديدة مع رفع صور متعددة
- ✅ تعديل بيانات السيارة (السعر، الوصف، المواصفات)
- ✅ تعليم السيارة كمباعة (يتم تسجيل عمولة 5% تلقائياً)
- ✅ مشاهدة العمولات المستحقة

### 👑 للمدير
- ✅ إحصائيات عامة عن الموقع
- ✅ إدارة البائعين (تفعيل، إيقاف، حذف)
- ✅ إدارة السيارات المعروضة
- ✅ متابعة وتسديد العمولات

### 💰 نظام العمولات
- نسبة العمولة: **5%** من سعر السيارة
- العملة المعروضة: **الدولار الأمريكي ($)**
- يتم تسجيل العمولة تلقائياً عند تعليم السيارة كمباعة

---

## 🛠️ التقنيات المستخدمة

| المجال | التقنية | الإصدار |
|--------|---------|---------|
| إطار العمل الخلفي | Laravel | 13.x |
| لغة البرمجة | PHP | 8.2+ |
| قاعدة البيانات | MySQL | 8.0+ |
| واجهات المستخدم | Tailwind CSS | 3.x |
| نظام المصادقة | Laravel Breeze | - |
| JavaScript | Alpine.js | 3.x |

---

## 📊 نموذج قاعدة البيانات

![ERD Diagram](https://via.placeholder.com/800x400?text=ERD+Diagram+of+the+database)

**الجداول الرئيسية:**
- `users` - المستخدمين (بائعون + مدير)
- `brands` - ماركات السيارات
- `cars` - السيارات المعروضة
- `car_images` - صور السيارات
- `commissions` - العمولات
- `contacts` - رسائل التواصل

**العلاقات:**
- User (1) → Cars (M) : بائع واحد يملك عدة سيارات
- Brand (1) → Cars (M) : ماركة واحدة تظهر في عدة سيارات
- Car (1) → CarImages (M) : سيارة واحدة لها عدة صور
- Car (1) → Commission (1) : سيارة واحدة لها عمولة واحدة

---

## 🚀 البدء السريع – Installation

### المتطلبات الأساسية (Prerequisites)

```bash
PHP >= 8.2
Composer >= 2.x
MySQL >= 8.0
Node.js >= 18.x
npm >= 9.x
