/**
 * Theme: CarMarket Theme
 * Version: 1.0.0
 * Description: الملف الرئيسي لتفاعلات القالب
 */

// انتظار تحميل الصفحة بالكامل
document.addEventListener('DOMContentLoaded', function() {

    // 1. معرض الصور (Gallery)
    initGallery();

    // 2. الفلاتر الديناميكية
    initDynamicFilters();

    // 3. رسائل الفلاش التلقائية
    initFlashMessages();

    // 4. البحث الحي
    initLiveSearch();

    // 5. إظهار/إخفاء كلمة المرور
    initPasswordToggle();

    // 6. التأكيد قبل الحذف
    initDeleteConfirmation();

    // 7. Scroll to Top Button
    initScrollToTop();
});

/**
 * معرض الصور – تحويل الصور المصغرة إلى رئيسية
 */
function initGallery() {
    const thumbnails = document.querySelectorAll('.gallery-thumb');
    const mainImage = document.getElementById('mainImage');

    if (!thumbnails.length || !mainImage) return;

    thumbnails.forEach(thumb => {
        thumb.addEventListener('click', function() {
            // تغيير الصورة الرئيسية
            const newSrc = this.getAttribute('data-src') || this.src;
            mainImage.src = newSrc;

            // إزالة الفئة active من جميع الصور المصغرة
            thumbnails.forEach(t => t.classList.remove('active'));

            // إضافة الفئة active للصورة المضغوطة
            this.classList.add('active');
        });
    });
}

/**
 * الفلاتر الديناميكية – تحديث النتائج بدون إعادة تحميل الصفحة
 */
function initDynamicFilters() {
    const filterForm = document.getElementById('filter-form');
    const resultsContainer = document.getElementById('results-container');

    if (!filterForm) return;

    filterForm.addEventListener('submit', async function(e) {
        e.preventDefault();

        // جمع بيانات الفلتر
        const formData = new FormData(filterForm);
        const params = new URLSearchParams(formData);

        // إظهار مؤشر التحميل
        if (resultsContainer) {
            resultsContainer.innerHTML = '<div class="skeleton h-48 w-full"></div>';
        }

        try {
            const response = await fetch(`/cars/filter?${params.toString()}`);
            const html = await response.text();

            if (resultsContainer) {
                resultsContainer.innerHTML = html;
            }
        } catch (error) {
            console.error('Filter error:', error);
        }
    });
}

/**
 * رسائل الفلاش – تختفي تلقائياً بعد 3 ثوانٍ
 */
function initFlashMessages() {
    const flashMessages = document.querySelectorAll('.flash-message');

    flashMessages.forEach(message => {
        setTimeout(() => {
            message.style.opacity = '0';
            setTimeout(() => {
                message.remove();
            }, 300);
        }, 3000);
    });
}

/**
 * البحث الحي – البحث عند الكتابة
 */
function initLiveSearch() {
    const searchInput = document.getElementById('live-search');

    if (!searchInput) return;

    let debounceTimer;

    searchInput.addEventListener('input', function(e) {
        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(() => {
            const keyword = e.target.value;
            if (keyword.length >= 2 || keyword.length === 0) {
                performSearch(keyword);
            }
        }, 500);
    });
}

async function performSearch(keyword) {
    const resultsContainer = document.getElementById('search-results');

    if (!resultsContainer) return;

    try {
        const response = await fetch(`/cars/search?keyword=${encodeURIComponent(keyword)}`);
        const html = await response.text();
        resultsContainer.innerHTML = html;
    } catch (error) {
        console.error('Search error:', error);
    }
}

/**
 * إظهار/إخفاء كلمة المرور
 */
function initPasswordToggle() {
    const toggleButtons = document.querySelectorAll('.toggle-password');

    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const passwordInput = document.getElementById(targetId);

            if (passwordInput) {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);

                // تغيير أيقونة العين
                const icon = this.querySelector('i');
                if (icon) {
                    icon.classList.toggle('fa-eye');
                    icon.classList.toggle('fa-eye-slash');
                }
            }
        });
    });
}

/**
 * التأكيد قبل الحذف
 */
function initDeleteConfirmation() {
    const deleteButtons = document.querySelectorAll('.delete-confirm');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const confirmed = confirm('هل أنت متأكد من تنفيذ هذا الإجراء؟ لا يمكن التراجع عنه.');
            if (!confirmed) {
                e.preventDefault();
            }
        });
    });
}

/**
 * زر العودة إلى الأعلى (Scroll to Top)
 */
function initScrollToTop() {
    const scrollBtn = document.getElementById('scroll-to-top');

    if (!scrollBtn) return;

    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            scrollBtn.style.display = 'flex';
        } else {
            scrollBtn.style.display = 'none';
        }
    });

    scrollBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

/**
 * عرض رقم الهاتف بعد الضغط على زر
 */
window.showPhoneNumber = function(phoneNumber) {
    if (phoneNumber && phoneNumber !== 'غير متوفر') {
        alert(`رقم الهاتف: ${phoneNumber}`);

        // تحديث الواجهة لعرض الرقم
        const phoneContainer = document.getElementById('phone-display');
        if (phoneContainer) {
            phoneContainer.innerHTML = `<i class="fas fa-phone ml-2"></i> ${phoneNumber}`;
        }
    } else {
        alert('رقم الهاتف غير متوفر');
    }
};

/**
 * نسخ النص إلى الحافظة
 */
window.copyToClipboard = function(text, elementId) {
    navigator.clipboard.writeText(text).then(() => {
        const button = document.getElementById(elementId);
        if (button) {
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-check ml-2"></i> تم النسخ';
            setTimeout(() => {
                button.innerHTML = originalText;
            }, 2000);
        }
        alert('تم نسخ النص إلى الحافظة');
    }).catch(err => {
        console.error('خطأ في النسخ:', err);
        alert('فشل نسخ النص');
    });
};
