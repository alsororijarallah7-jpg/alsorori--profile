
<section class="glass-effect rounded-3xl p-6 shadow-2xl">
  <h3 class="text-xl font-bold text-white mb-2">تواصل مع المدرسة</h3>
  <p class="text-white/70 text-xs mb-4">
    نموذج تواصل بسيط يمكن تطويره لاحقاً لإرسال الرسائل إلى قاعدة البيانات أو البريد.
  </p>
  <form class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
    <div>
      <label class="block text-white/70 mb-1">الاسم الكامل</label>
      <input class="w-full rounded-2xl bg-white/5 border border-white/10 px-3 py-2 text-xs text-white" type="text">
    </div>
    <div>
      <label class="block text-white/70 mb-1">البريد الإلكتروني</label>
      <input class="w-full rounded-2xl bg-white/5 border border-white/10 px-3 py-2 text-xs text-white" type="email">
    </div>
    <div class="md:col-span-2">
      <label class="block text-white/70 mb-1">الرسالة</label>
      <textarea class="w-full rounded-2xl bg-white/5 border border-white/10 px-3 py-2 text-xs text-white" rows="4"></textarea>
    </div>
    <div class="md:col-span-2 flex justify-end">
      <button class="px-5 py-2 rounded-2xl bg-secondary hover:bg-secondary/80 text-xs font-semibold text-neutralDark" type="button">
        إرسال (تجريبي)
      </button>
    </div>
  </form>
</section>



<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>تواصل مع المدرسة - نظام المدرسة</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#1e3a8a',
            secondary: '#3b82f6',
            neutralLight: '#f9fafb',
            neutralDark: '#020617'
          },
          animation: {
            'float': 'float 3s ease-in-out infinite',
            'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite'
          }
        }
      }
    }
  </script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap');
    * { font-family: 'Cairo', sans-serif; }

    .glass-effect {
      background: rgba(255, 255, 255, 0.06);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .sidebar-hover { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    .sidebar-hover:hover { transform: translateX(-8px) scale(1.02); }

    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
    }

    .floating-card { animation: float 6s ease-in-out infinite; }
  </style>
</head>
<body class="bg-gradient-to-br from-neutralDark via-primary to-neutralDark min-h-screen text-white overflow-x-hidden">

  <!-- خلفية متحركة -->
  <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
    <div class="absolute inset-0">
      <div class="w-2 h-2 bg-primary/30 rounded-full animate-pulse absolute top-20 right-20"></div>
      <div class="w-4 h-4 bg-secondary/30 rounded-full animate-pulse absolute top-1/2 left-10 animate-delay-1000"></div>
      <div class="w-3 h-3 bg-secondary/40 rounded-full animate-bounce absolute bottom-32 right-32"></div>
      <div class="w-6 h-6 bg-primary/30 rounded-full animate-ping absolute top-80 left-1/4 animate-delay-2000"></div>
    </div>
  </div>

  <!-- الشريط الجانبي -->
  <aside class="fixed inset-y-0 right-0 z-50 w-72 bg-neutralDark/80 backdrop-blur-xl border-l border-white/10 shadow-2xl sidebar-hover">
    <div class="p-8 h-full flex flex-col">
      <!-- شعار -->
      <div class="flex items-center space-x-3 space-x-reverse mb-10 pb-8 border-b border-white/10">
        <div class="w-12 h-12 bg-gradient-to-br from-primary to-secondary rounded-2xl flex items-center justify-center shadow-lg">
          <i class="fas fa-phone-volume text-white text-xl"></i>
        </div>
        <div>
          <h1 class="text-2xl font-black bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">تواصل مع المدرسة</h1>
          <p class="text-white/60 text-sm">نظام إدارة المدرسة</p>
        </div>
      </div>

      <!-- القائمة -->
      <nav class="space-y-1 mb-8 flex-1">
        <a href="index.html#dashboard" class="menu-item">
          <i class="fas fa-tachometer-alt text-secondary"></i>
          <span>لوحة التحكم الرئيسية</span>
        </a>
        <a href="index.html#students" class="menu-item">
          <i class="fas fa-users text-secondary"></i>
          <span>إدارة الطلاب</span>
        </a>
        <a href="teacher.html" class="menu-item">
          <i class="fas fa-chalkboard-teacher text-secondary"></i>
          <span>إدارة المعلمين</span>
        </a>
        <a href="schedule.html" class="menu-item">
          <i class="fas fa-calendar-week text-secondary"></i>
          <span>الجداول الدراسية</span>
        </a>
        <a href="parent.html" class="menu-item">
          <i class="fas fa-user-friends text-secondary"></i>
          <span>أولياء الأمور</span>
        </a>
        <a href="contact.html" class="menu-item active">
          <i class="fas fa-phone text-secondary"></i>
          <span>تواصل مع المدرسة</span>
        </a>
      </nav>

      <!-- أسفل الشريط -->
      <div class="border-t border-white/10 pt-6 space-y-1">
        <a href="settings.html" class="menu-item">
          <i class="fas fa-cog text-secondary"></i>
          <span>إعدادات النظام</span>
        </a>
        <a href="#logout" class="menu-item bg-primary/20 hover:bg-primary/30 border-r-4 border-primary">
          <i class="fas fa-sign-out-alt text-secondary"></i>
          <span>خروج</span>
        </a>
      </div>
    </div>
  </aside>

  <!-- المحتوى الرئيسي -->
  <main class="mr-72 p-10">
    <!-- هيدر -->
    <header class="glass-effect rounded-3xl p-8 mb-10 shadow-2xl floating-card">
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div>
          <h1 class="text-3xl lg:text-4xl font-black bg-gradient-to-r from-primary via-secondary to-primary bg-clip-text text-transparent mb-2">
            صفحة التواصل مع المدرسة
          </h1>
          <p class="text-white/70 text-sm md:text-base">
            يمكنك من هنا إرسال رسالة إلى إدارة المدرسة أو قسم محدد، مع عرض كل بيانات التواصل الرسمية.
          </p>
        </div>
        <div class="flex items-center space-x-4 space-x-reverse">
          <div class="w-14 h-14 bg-gradient-to-br from-primary to-secondary rounded-3xl flex items-center justify-center shadow-2xl">
            <i class="fas fa-envelope-open-text text-white text-xl"></i>
          </div>
          <div class="text-right">
            <p class="text-white font-semibold text-sm md:text-base">مركز التواصل</p>
            <p class="text-white/60 text-xs">رسائل واستفسارات أولياء الأمور والطلاب</p>
          </div>
        </div>
      </div>
    </header>

    <!-- قسم بيانات الاتصال + فورم -->
    <section class="grid grid-cols-1 xl:grid-cols-3 gap-8 mb-10">
      <!-- بيانات الاتصال -->
      <div class="glass-effect rounded-3xl p-6 shadow-2xl">
        <h2 class="text-xl font-bold text-white mb-4">بيانات التواصل</h2>
        <div class="space-y-3 text-xs">
          <div class="flex items-start gap-3">
            <div class="w-8 h-8 rounded-2xl bg-primary/30 flex items-center justify-center">
              <i class="fas fa-location-dot text-secondary text-sm"></i>
            </div>
            <div>
              <p class="font-semibold text-white/90 mb-1">العنوان</p>
              <p class="text-white/70">اليمن - صنعاء - شارع الجامعة - بجوار مبنى التربية والتعليم.</p>
            </div>
          </div>
          <div class="flex items-start gap-3">
            <div class="w-8 h-8 rounded-2xl bg-primary/30 flex items-center justify-center">
              <i class="fas fa-phone text-secondary text-sm"></i>
            </div>
            <div>
              <p class="font-semibold text-white/90 mb-1">الهاتف</p>
              <p class="text-white/70">777777777 / 01-123456</p>
            </div>
          </div>
          <div class="flex items-start gap-3">
            <div class="w-8 h-8 rounded-2xl bg-primary/30 flex items-center justify-center">
              <i class="fas fa-envelope text-secondary text-sm"></i>
            </div>
            <div>
              <p class="font-semibold text-white/90 mb-1">البريد الإلكتروني</p>
              <p class="text-white/70">info@school.com</p>
            </div>
          </div>
          <div class="flex items-start gap-3">
            <div class="w-8 h-8 rounded-2xl bg-primary/30 flex items-center justify-center">
              <i class="fas fa-clock text-secondary text-sm"></i>
            </div>
            <div>
              <p class="font-semibold text-white/90 mb-1">أوقات الدوام</p>
              <p class="text-white/70">الأحد - الخميس: 7:30 صباحاً - 2:00 ظهراً</p>
              <p class="text-white/60 text-[11px]">السبت والجمعة: إجازة رسمية.</p>
            </div>
          </div>
        </div>
        <hr class="border-white/10 my-4">
        <h3 class="text-sm font-semibold text-white mb-2">حسابات التواصل الاجتماعي</h3>
        <div class="flex gap-2 text-xs">
          <a href="#" class="px-3 py-1 rounded-2xl bg-white/5 hover:bg-white/10 flex items-center gap-2">
            <i class="fab fa-facebook text-secondary text-sm"></i>
            <span>Facebook</span>
          </a>
          <a href="#" class="px-3 py-1 rounded-2xl bg-white/5 hover:bg-white/10 flex items-center gap-2">
            <i class="fab fa-whatsapp text-green-400 text-sm"></i>
            <span>WhatsApp</span>
          </a>
        </div>
      </div>

      <!-- فورم التواصل -->
      <div class="glass-effect rounded-3xl p-6 shadow-2xl xl:col-span-2">
        <h2 class="text-xl font-bold text-white mb-4">إرسال رسالة إلى المدرسة</h2>
        <form id="contactForm" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
          <div>
            <label class="block text-white/70 mb-1">الاسم الكامل</label>
            <input type="text" id="cf_name"
                   class="w-full rounded-2xl bg-white/5 border border-white/10 px-3 py-2 text-xs text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary"
                   placeholder="اكتب اسمك الثلاثي">
          </div>
          <div>
            <label class="block text-white/70 mb-1">البريد الإلكتروني</label>
            <input type="email" id="cf_email"
                   class="w-full rounded-2xl bg-white/5 border border-white/10 px-3 py-2 text-xs text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary"
                   placeholder="example@mail.com">
          </div>
          <div>
            <label class="block text-white/70 mb-1">رقم الهاتف</label>
            <input type="text" id="cf_phone"
                   class="w-full rounded-2xl bg-white/5 border border-white/10 px-3 py-2 text-xs text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary"
                   placeholder="777000000">
          </div>
          <div>
            <label class="block text-white/70 mb-1">جهة الاتصال</label>
            <select id="cf_department"
                    class="w-full rounded-2xl bg-white/5 border border-white/10 px-3 py-2 text-xs text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary">
              <option class="bg-neutralDark" value="">اختر القسم</option>
              <option class="bg-neutralDark" value="admin">إدارة المدرسة</option>
              <option class="bg-neutralDark" value="students">شؤون الطلاب</option>
              <option class="bg-neutralDark" value="finance">الحسابات المالية</option>
              <option class="bg-neutralDark" value="support">الدعم الفني</option>
            </select>
          </div>
          <div class="md:col-span-2">
            <label class="block text-white/70 mb-1">موضوع الرسالة</label>
            <input type="text" id="cf_subject"
                   class="w-full rounded-2xl bg-white/5 border border-white/10 px-3 py-2 text-xs text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary"
                   placeholder="مثال: استفسار عن الرسوم الدراسية">
          </div>
          <div class="md:col-span-2">
            <label class="block text-white/70 mb-1">نص الرسالة</label>
            <textarea id="cf_message" rows="4"
                      class="w-full rounded-2xl bg-white/5 border border-white/10 px-3 py-2 text-xs text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary"
                      placeholder="اكتب رسالتك بالتفصيل..."></textarea>
          </div>
          <div class="md:col-span-2 flex justify-between items-center mt-2">
            <p class="text-[10px] text-white/40">
              * هذا النموذج واجهة فقط، اربطه لاحقاً مع سكربت PHP أو API لإرسال الرسائل إلى البريد أو تخزينها في قاعدة البيانات.[web:136][web:138]
            </p>
            <button type="submit"
                    class="px-5 py-2 rounded-2xl bg-secondary hover:bg-secondary/80 text-xs font-semibold text-neutralDark flex items-center gap-1">
              <i class="fas fa-paper-plane text-[9px]"></i>
              <span>إرسال الرسالة</span>
            </button>
          </div>
        </form>
      </div>
    </section>

    <!-- خريطة بسيطة / مكان المدرسة -->
    <section class="glass-effect rounded-3xl p-6 shadow-2xl">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1">
          <h2 class="text-xl font-bold text-white mb-2">موقع المدرسة على الخريطة</h2>
          <p class="text-white/70 text-xs mb-3">
            يمكنك زيارة المدرسة في العنوان الموضح أو استخدام الخريطة التالية للوصول إلينا بسهولة.
          </p>
          <ul class="text-white/70 text-xs space-y-1">
            <li>إحداثيات تقريبية: 15.3694° N, 44.1910° E (صنعاء).</li>
            <li>أقرب معلم رئيسي: مبنى وزارة التربية والتعليم.</li>
            <li>مواقف متاحة للسيارات أمام المدرسة.</li>
          </ul>
        </div>
        <div class="lg:col-span-2">
          <!-- يمكنك استبدال src بخريطة Google حقيقية -->
          <div class="w-full h-64 rounded-2xl overflow-hidden border border-white/10 bg-white/5">
            <iframe
              title="School Location"
              class="w-full h-full"
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3398.9459753599193!2d44.1910063152409!3d15.36944598931652!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1603db6e2a1b1f59%3A0x123456789abcdef!2z2KfZhNiz2KfZhtmK2YYg2KfZhNiz2KfYt9mI2YrZhNmK2Kk!5e0!3m2!1sar!2sye!4v1700000000000"
              loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>
      </div>
    </section>
  </main>

  <script>
    // ستايل القائمة
    const menuItemStyle = `
      .menu-item {
          display: flex;
          align-items: center;
          padding: 14px 20px;
          margin-bottom: 8px;
          border-radius: 16px;
          color: rgba(255,255,255,0.8);
          font-weight: 500;
          transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
          border-right: 4px solid transparent;
          position: relative;
          overflow: hidden;
      }
      .menu-item::before {
          content: '';
          position: absolute;
          right: 0;
          top: 0;
          height: 100%;
          width: 0;
          background: linear-gradient(90deg, rgba(255,255,255,0.12), transparent);
          transition: width 0.6s;
      }
      .menu-item:hover {
          background: rgba(255,255,255,0.12);
          color: white;
          transform: translateX(-8px);
          border-right-color: #3b82f6;
      }
      .menu-item:hover::before {
          width: 100%;
      }
      .menu-item.active {
          background: rgba(59,130,246,0.25);
          color: white;
          border-right-color: #3b82f6;
      }
      .menu-item i {
          width: 24px;
          margin-left: 16px;
          transition: transform 0.3s ease;
      }
      .menu-item:hover i {
          transform: scale(1.2);
      }
    `;
    const style = document.createElement('style');
    style.textContent = menuItemStyle;
    document.head.appendChild(style);

    document.addEventListener('DOMContentLoaded', () => {
      document.querySelectorAll('.glass-effect').forEach(el => {
        el.addEventListener('mouseenter', () => {
          el.style.transform = 'translateY(-8px) scale(1.02)';
        });
        el.addEventListener('mouseleave', () => {
          el.style.transform = 'translateY(0) scale(1)';
        });
      });
    });

    // معالجة بسيطة لفورم التواصل (واجهة فقط)
    document.getElementById('contactForm')?.addEventListener('submit', function (e) {
      e.preventDefault();
      const name = document.getElementById('cf_name').value.trim();
      const email = document.getElementById('cf_email').value.trim();
      const msg = document.getElementById('cf_message').value.trim();
      if (!name || !email || !msg) {
        alert('يرجى تعبئة الاسم والبريد ونص الرسالة على الأقل.');
        return;
      }
      // هنا لاحقاً تستبدل بـ fetch('/api/contact', {method: 'POST', body: FormData...})
      alert('تم استلام الرسالة (واجهة فقط). اربط النموذج مع باك إند لإرسالها فعلياً.');
      this.reset();
    });
  </script>
</body>
</html>
