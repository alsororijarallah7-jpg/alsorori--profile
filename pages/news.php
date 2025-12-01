<section class="glass-effect rounded-3xl p-6 shadow-2xl">
  <h3 class="text-xl font-bold text-white mb-2">الأخبار والإشعارات</h3>
  <p class="text-white/70 text-xs mb-4">
    هنا مركز الأخبار والإشعارات. لاحقاً تضيف قائمة الأخبار، الإشعارات المالية، وفلاتر التاريخ والفئة.
  </p>
  <div class="border border-white/10 rounded-2xl p-4 text-xs text-white/70">
    حالياً هذه صفحة تجريبية. تأكد فقط أن الرابط يعمل، ثم أضف كود news.html الذي جهزناه سابقاً.
  </div>
</section>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>الأخبار والإشعارات - نظام المدرسة</title>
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
          <i class="fas fa-bullhorn text-white text-xl"></i>
        </div>
        <div>
          <h1 class="text-2xl font-black bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">الأخبار والإشعارات</h1>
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
        <a href="news.html" class="menu-item active">
          <i class="fas fa-bell text-secondary"></i>
          <span>الأخبار والإشعارات</span>
        </a>
      </nav>

      <!-- أسفل الشريط -->
      <div class="border-t border-white/10 pt-6 space-y-1">
        <a href="index.html#settings" class="menu-item">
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
            آخر الأخبار والإشعارات
          </h1>
          <p class="text-white/70 text-sm md:text-base">
            متابعة أحدث الإعلانات المدرسية، التنبيهات، وأخبار الأنشطة والاختبارات.
          </p>
        </div>
        <div class="flex items-center space-x-4 space-x-reverse">
          <div class="w-14 h-14 bg-gradient-to-br from-primary to-secondary rounded-3xl flex items-center justify-center shadow-2xl">
            <i class="fas fa-bell text-white text-xl"></i>
          </div>
          <div class="text-right">
            <p class="text-white font-semibold text-sm md:text-base">مركز الأخبار</p>
            <p class="text-white/60 text-xs">إدارة وإرسال الإشعارات</p>
          </div>
        </div>
      </div>
    </header>

    <!-- قسم الأخبار + الإشعارات -->
    <section class="grid grid-cols-1 xl:grid-cols-3 gap-8">
      <!-- الأخبار -->
      <div class="glass-effect rounded-3xl p-6 shadow-2xl xl:col-span-2">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-xl font-bold text-white">أحدث الأخبار</h2>
          <span class="text-white/60 text-xs" id="newsCountLabel">عدد الأخبار: 0</span>
        </div>
        <div id="newsList" class="space-y-4">
          <!-- عناصر الأخبار سيتم توليدها -->
        </div>
      </div>

      <!-- الإشعارات السريعة -->
      <div class="glass-effect rounded-3xl p-6 shadow-2xl">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-xl font-bold text-white">الإشعارات السريعة</h2>
          <span class="text-white/60 text-xs" id="notifCountLabel">عدد الإشعارات: 0</span>
        </div>
        <div id="notifList" class="space-y-2 mb-4">
          <!-- الإشعارات -->
        </div>
        <hr class="border-white/10 my-4">
        <h3 class="text-sm font-semibold text-white mb-2">ملخص اليوم</h3>
        <ul class="text-white/70 text-xs space-y-1" id="todaySummary">
          <li>لا توجد اختبارات اليوم.</li>
          <li>آخر موعد لسداد رسوم النقل: 5 ديسمبر.</li>
          <li>اجتماع مجلس المعلمين غداً الساعة 11 صباحاً.</li>
        </ul>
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

    // بيانات أخبار نموذجية
    const newsData = [
      {
        title: 'إعلان بدء الاختبارات الفصلية للفصل الأول',
        body: 'سيتم بدء الاختبارات الفصلية للصفوف من السابع إلى الثاني عشر ابتداءً من يوم الأحد الموافق 15 ديسمبر.',
        author: 'إدارة المدرسة',
        date: '2025-11-28 09:30'
      },
      {
        title: 'فعالية اليوم المفتوح لأولياء الأمور',
        body: 'تدعو المدرسة أولياء الأمور لحضور اليوم المفتوح للتواصل مع المعلمين ومتابعة مستوى أبنائهم.',
        author: 'قسم الإرشاد',
        date: '2025-11-26 11:00'
      },
      {
        title: 'إطلاق منصة التعلم الإلكتروني الجديدة',
        body: 'تم إطلاق منصة تعليم إلكتروني جديدة تتيح للطلاب متابعة الدروس والواجبات عن بعد.',
        author: 'قسم تقنية المعلومات',
        date: '2025-11-20 08:15'
      }
    ];

    // بيانات إشعارات نموذجية
    const notifData = [
      { type: 'exam',   text: 'غداً اختبار قصير في مادة الرياضيات للصف العاشر.', time: 'قبل 3 ساعات' },
      { type: 'fees',   text: 'تبقّى 5 أيام على موعد سداد رسوم الفصل الأول.',     time: 'قبل 6 ساعات' },
      { type: 'event',  text: 'اليوم: نشاط رياضي للمرحلة الثانوية بعد الحصة الخامسة.', time: 'قبل ساعة' }
    ];

    function renderNews() {
      const list = document.getElementById('newsList');
      const label = document.getElementById('newsCountLabel');
      list.innerHTML = '';

      newsData.forEach(item => {
        const card = document.createElement('article');
        card.className = 'bg-white/5 rounded-2xl p-4 border border-white/5 hover:bg-white/10 transition';
        card.innerHTML = `
          <div class="flex items-center justify-between mb-2">
            <h3 class="text-sm md:text-base font-bold text-white">${item.title}</h3>
            <span class="text-[10px] text-white/50">${item.date}</span>
          </div>
          <p class="text-white/70 text-xs md:text-sm mb-3">${item.body}</p>
          <div class="flex items-center justify-between text-[11px] text-white/60">
            <span>الكاتب: ${item.author}</span>
            <span class="flex items-center gap-1">
              <i class="fas fa-bullhorn text-[9px] text-secondary"></i>
              خبر عام
            </span>
          </div>
        `;
        list.appendChild(card);
      });

      label.textContent = 'عدد الأخبار: ' + newsData.length;
    }

    function getNotifIcon(type) {
      if (type === 'exam') return 'fa-file-pen';
      if (type === 'fees') return 'fa-file-invoice-dollar';
      if (type === 'event') return 'fa-calendar-check';
      return 'fa-info-circle';
    }

    function renderNotifs() {
      const list = document.getElementById('notifList');
      const label = document.getElementById('notifCountLabel');
      list.innerHTML = '';

      notifData.forEach(item => {
        const row = document.createElement('div');
        row.className = 'flex items-start gap-3 bg-white/5 rounded-2xl px-3 py-2 border border-white/5';
        row.innerHTML = `
          <div class="w-7 h-7 rounded-xl bg-primary/30 flex items-center justify-center mt-0.5">
            <i class="fas ${getNotifIcon(item.type)} text-[11px] text-secondary"></i>
          </div>
          <div class="flex-1">
            <p class="text-xs text-white">${item.text}</p>
            <p class="text-[10px] text-white/50 mt-1">${item.time}</p>
          </div>
        `;
        list.appendChild(row);
      });

      label.textContent = 'عدد الإشعارات: ' + notifData.length;
    }

    document.addEventListener('DOMContentLoaded', () => {
      renderNews();
      renderNotifs();
    });
  </script>
</body>
</html>
