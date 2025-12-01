<?php
require_once 'db.php';
$page = $_GET['page'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>لوحة تحكم المدرسة - PHP</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            primary: '#1e3a8a',
            secondary: '#3b82f6',
            neutralLight: '#f9fafb',
            neutralDark: '#020617'
          }
        }
      }
    }
  </script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css">

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap');
    * { font-family: 'Cairo', sans-serif; }

    .glass-effect {
      background: rgba(255, 255, 255, 0.06);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .sidebar-hover { transition: all 0.3s; }
    .sidebar-hover:hover { transform: translateX(-8px) scale(1.02); }

    .menu-item {
      display: flex; align-items: center;
      padding: 14px 20px; margin-bottom: 8px;
      border-radius: 16px;
      color: rgba(255,255,255,0.8);
      font-weight: 500;
      transition: all 0.3s;
      border-right: 4px solid transparent;
      position: relative; overflow: hidden;
      text-decoration: none; font-size: 13px;
    }
    .menu-item::before {
      content: '';
      position: absolute; right: 0; top: 0;
      height: 100%; width: 0;
      background: linear-gradient(90deg, rgba(255,255,255,0.12), transparent);
      transition: width 0.6s;
    }
    .menu-item:hover {
      background: rgba(255,255,255,0.12);
      color: white; transform: translateX(-8px);
      border-right-color: #3b82f6;
    }
    .menu-item:hover::before { width: 100%; }
    .menu-item.active {
      background: rgba(59,130,246,0.25);
      color: white; border-right-color: #3b82f6;
    }
    .menu-item i {
      width: 24px; margin-left: 16px;
      transition: transform 0.3s;
    }
    .menu-item:hover i { transform: scale(1.2); }
  </style>

  <script>
    (function () {
      const theme = localStorage.getItem('theme');
      if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
      }
    })();
  </script>
</head>
<body class="bg-gradient-to-br from-neutralDark via-primary to-neutralDark dark:from-slate-900 dark:via-slate-900 dark:to-slate-950 min-h-screen text-white overflow-x-hidden">

  <!-- الشريط الجانبي -->
  <aside class="fixed inset-y-0 right-0 z-50 w-72 bg-neutralDark/80 dark:bg-slate-950/90 backdrop-blur-xl border-l border-white/10 shadow-2xl sidebar-hover">
    <div class="p-8 h-full flex flex-col">
      <div class="flex items-center justify-between mb-10 pb-8 border-b border-white/10">
        <div class="flex items-center space-x-3 space-x-reverse">
          <div class="w-12 h-12 bg-gradient-to-br from-primary to-secondary rounded-2xl flex items-center justify-center shadow-lg">
            <i class="fas fa-graduation-cap text-white text-xl"></i>
          </div>
          <div>
            <h1 class="text-2xl font-black bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">
              لوحة تحكم المدرسة
            </h1>
            <p class="text-white/60 text-sm">PHP + MySQL (XAMPP)</p>
          </div>
        </div>
        <button id="themeToggle"
                class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-xs text-white">
          <i class="fas fa-moon hidden dark:inline-block"></i>
          <i class="fas fa-sun dark:hidden"></i>
        </button>
      </div>

      <nav class="space-y-1 mb-6 flex-1">
        <p class="text-white/40 text-[11px] mb-1 px-2">لوحة الإدارة</p>
        <a href="index.php?page=dashboard" class="menu-item <?php if($page=='dashboard') echo 'active'; ?>">
          <i class="fas fa-house text-secondary"></i><span>الرئيسية</span>
        </a>
        <a href="index.php?page=students" class="menu-item <?php if($page=='students') echo 'active'; ?>">
          <i class="fas fa-users text-secondary"></i><span>إدارة الطلاب</span>
        </a>
        <a href="index.php?page=teachers" class="menu-item <?php if($page=='teachers') echo 'active'; ?>">
          <i class="fas fa-chalkboard-teacher text-secondary"></i><span>إدارة المعلمين</span>
        </a>
        <a href="index.php?page=schedule" class="menu-item <?php if($page=='schedule') echo 'active'; ?>">
          <i class="fas fa-calendar-week text-secondary"></i><span>الجداول الدراسية</span>
        </a>
        <a href="index.php?page=grades" class="menu-item <?php if($page=='grades') echo 'active'; ?>">
          <i class="fas fa-chart-line text-secondary"></i><span>الدرجات والتقارير</span>
        </a>
        <a href="index.php?page=finance" class="menu-item <?php if($page=='finance') echo 'active'; ?>">
          <i class="fas fa-coins text-secondary"></i><span>الحسابات المالية</span>
        </a>
        <a href="index.php?page=news" class="menu-item <?php if($page=='news') echo 'active'; ?>">
          <i class="fas fa-bullhorn text-secondary"></i><span>الأخبار والإشعارات</span>
        </a>
        <a href="index.php?page=parents" class="menu-item <?php if($page=='parents') echo 'active'; ?>">
          <i class="fas fa-user-friends text-secondary"></i><span>أولياء الأمور</span>
        </a>
      </nav>

      <div class="border-t border-white/10 pt-4 space-y-1 text-xs">
        <p class="text-white/40 text-[11px] mb-1 px-2">التواصل والإعدادات</p>
        <a href="index.php?page=contact" class="menu-item <?php if($page=='contact') echo 'active'; ?>">
          <i class="fas fa-phone-volume text-secondary"></i><span>تواصل مع المدرسة</span>
        </a>
        <a href="index.php?page=register-student" class="menu-item <?php if($page=='register-student') echo 'active'; ?>">
          <i class="fas fa-user-plus text-secondary"></i><span>تسجيل طالب جديد</span>
        </a>
        <a href="index.php?page=settings" class="menu-item <?php if($page=='settings') echo 'active'; ?>">
          <i class="fas fa-shield-halved text-secondary"></i><span>إعدادات النظام</span>
        </a>
        <a href="#" class="menu-item bg-primary/20 hover:bg-primary/30 border-r-4 border-primary">
          <i class="fas fa-sign-out-alt text-secondary"></i><span>خروج</span>
        </a>
      </div>
    </div>
  </aside>

  <main class="mr-72 p-10">
    <?php
      switch ($page) {
        case 'students':        include 'pages/students.php'; break;
        case 'teachers':        include 'pages/teacher.php'; break;
        case 'schedule':        include 'pages/schedule.php'; break;
        case 'grades':          include 'pages/grades.php'; break;
        case 'finance':         include 'pages/finance.php'; break;
        case 'news':            include 'pages/news.php'; break;
        case 'parents':         include 'pages/parent.php'; break;
        case 'contact':         include 'pages/contact.php'; break;
        case 'register-student':include 'pages/register-student.php'; break;
        case 'settings':        include 'pages/settings.php'; break;
        default:                include 'pages/dashboard.php';
      }
    ?>
  </main>

  <script src="assets/js/app.js"></script>
  <script>
    const toggleBtn = document.getElementById('themeToggle');
    if (toggleBtn) {
      toggleBtn.addEventListener('click', () => {
        const root = document.documentElement;
        const isDark = root.classList.toggle('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
      });
    }
  </script>
</body>
</html>
