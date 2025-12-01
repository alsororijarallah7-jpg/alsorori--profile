<section class="glass-effect rounded-3xl p-6 shadow-2xl">
  <h3 class="text-xl font-bold text-white mb-2">إعدادات النظام والصلاحيات</h3>
  <p class="text-white/70 text-xs mb-4">
    لاحقاً ستضيف هنا إدارة الأدوار (Roles) والصلاحيات لكل جزء من النظام.
  </p>
  <div class="border border-white/10 rounded-2xl p-4 text-xs text-white/70">
    الآن هذه صفحة تجريبية فقط. يمكنك مستقبلاً نقل واجهة settings.html الكاملة إلى هنا.
  </div>
</section>



<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>إعدادات النظام والصلاحيات - نظام المدرسة</title>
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
          <i class="fas fa-sliders-h text-white text-xl"></i>
        </div>
        <div>
          <h1 class="text-2xl font-black bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">إعدادات النظام</h1>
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
        <a href="finance.html" class="menu-item">
          <i class="fas fa-dollar-sign text-secondary"></i>
          <span>الحسابات المالية</span>
        </a>
        <a href="settings.html" class="menu-item active">
          <i class="fas fa-shield-halved text-secondary"></i>
          <span>إعدادات النظام والصلاحيات</span>
        </a>
      </nav>

      <!-- أسفل الشريط -->
      <div class="border-t border-white/10 pt-6 space-y-1">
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
            إعدادات النظام والصلاحيات
          </h1>
          <p class="text-white/70 text-sm md:text-base">
            ضبط إعدادات المدرسة، إدارة المستخدمين والأدوار، والتحكم في صلاحيات الوصول لكل جزء من النظام.
          </p>
        </div>
        <div class="flex items-center space-x-4 space-x-reverse">
          <div class="w-14 h-14 bg-gradient-to-br from-primary to-secondary rounded-3xl flex items-center justify-center shadow-2xl">
            <i class="fas fa-user-shield text-white text-xl"></i>
          </div>
          <div class="text-right">
            <p class="text-white font-semibold text-sm md:text-base">مدير النظام (Super Admin)</p>
            <p class="text-white/60 text-xs">تحكم كامل في الإعدادات والصلاحيات</p>
          </div>
        </div>
      </div>
    </header>

    <!-- إعدادات عامة + معلومات المدرسة -->
    <section class="grid grid-cols-1 xl:grid-cols-3 gap-8 mb-10">
      <div class="glass-effect rounded-3xl p-6 shadow-2xl xl:col-span-2">
        <h2 class="text-xl font-bold text-white mb-4">إعدادات عامة للنظام</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
          <div>
            <label class="block text-white/70 mb-1">اسم المدرسة</label>
            <input type="text" value="مدرسة النخبة الحديثة"
                   class="w-full rounded-2xl bg-white/5 border border-white/10 px-3 py-2 text-xs text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary">
          </div>
          <div>
            <label class="block text-white/70 mb-1">المرحلة الدراسية</label>
            <select class="w-full rounded-2xl bg-white/5 border border-white/10 px-3 py-2 text-xs text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary">
              <option class="bg-neutralDark">أساسي + ثانوي</option>
              <option class="bg-neutralDark">أساسي فقط</option>
              <option class="bg-neutralDark">ثانوي فقط</option>
            </select>
          </div>
          <div>
            <label class="block text-white/70 mb-1">الهاتف</label>
            <input type="text" value="777777777"
                   class="w-full rounded-2xl bg-white/5 border border-white/10 px-3 py-2 text-xs text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary">
          </div>
          <div>
            <label class="block text-white/70 mb-1">البريد الإلكتروني</label>
            <input type="email" value="info@school.com"
                   class="w-full rounded-2xl bg-white/5 border border-white/10 px-3 py-2 text-xs text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary">
          </div>
          <div class="md:col-span-2">
            <label class="block text-white/70 mb-1">عنوان المدرسة</label>
            <input type="text" value="اليمن - صنعاء - شارع الجامعة"
                   class="w-full rounded-2xl bg-white/5 border border-white/10 px-3 py-2 text-xs text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary">
          </div>
          <div>
            <label class="block text-white/70 mb-1">لغة الواجهة الافتراضية</label>
            <select class="w-full rounded-2xl bg-white/5 border border-white/10 px-3 py-2 text-xs text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary">
              <option class="bg-neutralDark">العربية</option>
              <option class="bg-neutralDark">English</option>
            </select>
          </div>
          <div>
            <label class="block text-white/70 mb-1">المنطقة الزمنية</label>
            <select class="w-full rounded-2xl bg-white/5 border border-white/10 px-3 py-2 text-xs text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary">
              <option class="bg-neutralDark">Asia/Riyadh (GMT+3)</option>
            </select>
          </div>
        </div>
        <div class="flex justify-end mt-4">
          <button class="px-5 py-2 rounded-2xl bg-secondary hover:bg-secondary/80 text-xs font-semibold text-neutralDark">
            حفظ الإعدادات العامة
          </button>
        </div>
      </div>

      <div class="glass-effect rounded-3xl p-6 shadow-2xl">
        <h2 class="text-xl font-bold text-white mb-4">إعدادات النظام السريعة</h2>
        <div class="space-y-3 text-xs">
          <label class="flex items-center justify-between">
            <span class="text-white/80">تفعيل إشعارات البريد الإلكتروني</span>
            <input type="checkbox" checked
                   class="w-4 h-4 rounded border-white/20 bg-white/10">
          </label>
          <label class="flex items-center justify-between">
            <span class="text-white/80">تفعيل إشعارات SMS</span>
            <input type="checkbox"
                   class="w-4 h-4 rounded border-white/20 bg-white/10">
          </label>
          <label class="flex items-center justify-between">
            <span class="text-white/80">تفعيل تسجيل النشاط (Logs)</span>
            <input type="checkbox" checked
                   class="w-4 h-4 rounded border-white/20 bg-white/10">
          </label>
          <label class="flex items-center justify-between">
            <span class="text-white/80">إجبار تغيير كلمة المرور كل 90 يوم</span>
            <input type="checkbox"
                   class="w-4 h-4 rounded border-white/20 bg-white/10">
          </label>
          <label class="flex items-center justify-between">
            <span class="text-white/80">السماح بتسجيل الدخول المزدوج</span>
            <input type="checkbox"
                   class="w-4 h-4 rounded border-white/20 bg-white/10">
          </label>
        </div>
      </div>
    </section>

    <!-- الأدوار والصلاحيات -->
    <section class="grid grid-cols-1 xl:grid-cols-3 gap-8">
      <!-- قائمة الأدوار -->
      <div class="glass-effect rounded-3xl p-6 shadow-2xl">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-xl font-bold text-white">الأدوار (Roles)</h2>
          <button id="addRoleBtn"
                  class="px-3 py-1 rounded-2xl bg-secondary hover:bg-secondary/80 text-[11px] font-semibold text-neutralDark flex items-center gap-1">
            <i class="fas fa-plus text-[9px]"></i>
            <span>دور جديد</span>
          </button>
        </div>
        <p class="text-white/60 text-[11px] mb-3">مثال للأدوار الشائعة: مدير نظام، مدير مدرسة، معلم، ولي أمر، موظف مالي.[web:129][web:130]</p>
        <div id="rolesList" class="space-y-2">
          <!-- ديناميكي -->
        </div>
      </div>

      <!-- صلاحيات الدور -->
      <div class="glass-effect rounded-3xl p-6 shadow-2xl xl:col-span-2">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-xl font-bold text-white">صلاحيات الدور المختار</h2>
          <p class="text-white/60 text-xs" id="selectedRoleLabel">لم يتم اختيار دور بعد.</p>
        </div>
        <div id="noRoleSelected" class="text-xs text-white/50">
          يرجى اختيار دور من القائمة لعرض الصلاحيات وتعديلها.
        </div>
        <div id="permissionsContent" class="hidden">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            <!-- أمثلة وحدات النظام -->
            <div class="bg-white/5 rounded-2xl p-3 border border-white/10">
              <p class="font-semibold text-white mb-2">لوحة التحكم الرئيسية</p>
              <label class="flex items-center gap-2 mb-1">
                <input type="checkbox" data-module="dashboard" data-action="view" class="perm-check w-3 h-3">
                <span class="text-white/80">عرض لوحة التحكم</span>
              </label>
            </div>

            <div class="bg-white/5 rounded-2xl p-3 border border-white/10">
              <p class="font-semibold text-white mb-2">إدارة الطلاب</p>
              <label class="flex items-center gap-2 mb-1">
                <input type="checkbox" data-module="students" data-action="view" class="perm-check w-3 h-3">
                <span class="text-white/80">عرض الطلاب</span>
              </label>
              <label class="flex items-center gap-2 mb-1">
                <input type="checkbox" data-module="students" data-action="create" class="perm-check w-3 h-3">
                <span class="text-white/80">إضافة طالب</span>
              </label>
              <label class="flex items-center gap-2 mb-1">
                <input type="checkbox" data-module="students" data-action="edit" class="perm-check w-3 h-3">
                <span class="text-white/80">تعديل بيانات الطلاب</span>
              </label>
              <label class="flex items-center gap-2 mb-1">
                <input type="checkbox" data-module="students" data-action="delete" class="perm-check w-3 h-3">
                <span class="text-white/80">حذف الطلاب</span>
              </label>
            </div>

            <div class="bg-white/5 rounded-2xl p-3 border border-white/10">
              <p class="font-semibold text-white mb-2">إدارة المعلمين</p>
              <label class="flex items-center gap-2 mb-1">
                <input type="checkbox" data-module="teachers" data-action="view" class="perm-check w-3 h-3">
                <span class="text-white/80">عرض المعلمين</span>
              </label>
              <label class="flex items-center gap-2 mb-1">
                <input type="checkbox" data-module="teachers" data-action="create" class="perm-check w-3 h-3">
                <span class="text-white/80">إضافة معلم</span>
              </label>
              <label class="flex items-center gap-2 mb-1">
                <input type="checkbox" data-module="teachers" data-action="edit" class="perm-check w-3 h-3">
                <span class="text-white/80">تعديل بيانات المعلمين</span>
              </label>
            </div>

            <div class="bg-white/5 rounded-2xl p-3 border border-white/10">
              <p class="font-semibold text-white mb-2">الحسابات المالية</p>
              <label class="flex items-center gap-2 mb-1">
                <input type="checkbox" data-module="finance" data-action="view" class="perm-check w-3 h-3">
                <span class="text-white/80">عرض الحسابات المالية</span>
              </label>
              <label class="flex items-center gap-2 mb-1">
                <input type="checkbox" data-module="finance" data-action="edit" class="perm-check w-3 h-3">
                <span class="text-white/80">تسجيل المدفوعات والتعديلات</span>
              </label>
              <label class="flex items-center gap-2 mb-1">
                <input type="checkbox" data-module="finance" data-action="export" class="perm-check w-3 h-3">
                <span class="text-white/80">تصدير التقارير المالية</span>
              </label>
            </div>

            <div class="bg-white/5 rounded-2xl p-3 border border-white/10">
              <p class="font-semibold text-white mb-2">الجداول والدرجات</p>
              <label class="flex items-center gap-2 mb-1">
                <input type="checkbox" data-module="schedule" data-action="edit" class="perm-check w-3 h-3">
                <span class="text-white/80">تعديل الجداول الدراسية</span>
              </label>
              <label class="flex items-center gap-2 mb-1">
                <input type="checkbox" data-module="grades" data-action="edit" class="perm-check w-3 h-3">
                <span class="text-white/80">إدخال وتعديل الدرجات</span>
              </label>
            </div>

            <div class="bg-white/5 rounded-2xl p-3 border border-white/10">
              <p class="font-semibold text-white mb-2">الأخبار والإشعارات</p>
              <label class="flex items-center gap-2 mb-1">
                <input type="checkbox" data-module="news" data-action="create" class="perm-check w-3 h-3">
                <span class="text-white/80">نشر أخبار وإشعارات</span>
              </label>
              <label class="flex items-center gap-2 mb-1">
                <input type="checkbox" data-module="notifications" data-action="send" class="perm-check w-3 h-3">
                <span class="text-white/80">إرسال تنبيهات لأولياء الأمور</span>
              </label>
            </div>
          </div>

          <div class="flex justify-between items-center mt-4 text-[11px]">
            <button id="selectAllPerms"
                    class="px-3 py-1 rounded-2xl bg-white/5 hover:bg-white/10 text-white/80">
              تحديد كل الصلاحيات
            </button>
            <div class="flex gap-2">
              <button id="clearPerms"
                      class="px-3 py-1 rounded-2xl bg-white/5 hover:bg-white/10 text-white/80">
                مسح الصلاحيات
              </button>
              <button id="savePermsBtn"
                      class="px-4 py-2 rounded-2xl bg-secondary hover:bg-secondary/80 text-[11px] font-semibold text-neutralDark">
                حفظ صلاحيات الدور
              </button>
            </div>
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

    // بيانات أدوار نموذجية (يمكن ربطها لاحقاً بقاعدة البيانات)
    const rolesData = [
      {
        id: 1,
        name: 'مدير النظام',
        key: 'super_admin',
        description: 'صلاحيات كاملة على جميع وحدات النظام.',
        permissions: 'ALL' // خاص
      },
      {
        id: 2,
        name: 'مدير المدرسة',
        key: 'school_admin',
        description: 'إدارة الطلاب والمعلمين والجداول والدرجات والمالية.',
        permissions: {
          dashboard: ['view'],
          students: ['view', 'create', 'edit', 'delete'],
          teachers: ['view', 'create', 'edit'],
          finance: ['view', 'edit', 'export'],
          schedule: ['edit'],
          grades: ['edit'],
          news: ['create'],
          notifications: ['send']
        }
      },
      {
        id: 3,
        name: 'معلم',
        key: 'teacher',
        description: 'إدارة الدرجات والحضور للطلاب ضمن فصوله.',
        permissions: {
          dashboard: ['view'],
          students: ['view'],
          grades: ['edit'],
          schedule: ['view']
        }
      },
      {
        id: 4,
        name: 'ولي أمر',
        key: 'parent',
        description: 'عرض درجات وحضور أبنائه فقط وإرسال رسائل للإدارة.',
        permissions: {
          dashboard: ['view'],
          students: ['view'],
          grades: ['view'],
          notifications: ['view']
        }
      }
    ];

    let selectedRoleId = null;

    function renderRolesList() {
      const list = document.getElementById('rolesList');
      list.innerHTML = '';

      rolesData.forEach(role => {
        const div = document.createElement('div');
        div.className =
          'px-3 py-2 rounded-2xl cursor-pointer border ' +
          (selectedRoleId === role.id
            ? 'bg-primary/40 border-primary/60'
            : 'bg-white/5 hover:bg-white/10 border-white/10');
        div.onclick = () => {
          selectedRoleId = role.id;
          renderRolesList();
          loadRolePermissions(role.id);
        };
        div.innerHTML = `
          <p class="text-xs font-semibold text-white">${role.name}</p>
          <p class="text-[10px] text-white/60 mt-1">${role.description}</p>
        `;
        list.appendChild(div);
      });
    }

    function clearPermChecks() {
      document.querySelectorAll('.perm-check').forEach(ch => (ch.checked = false));
    }

    function loadRolePermissions(roleId) {
      const role = rolesData.find(r => r.id === roleId);
      if (!role) return;

      document.getElementById('noRoleSelected').classList.add('hidden');
      document.getElementById('permissionsContent').classList.remove('hidden');
      document.getElementById('selectedRoleLabel').textContent = 'الدور المختار: ' + role.name;

      clearPermChecks();

      if (role.permissions === 'ALL') {
        document.querySelectorAll('.perm-check').forEach(ch => (ch.checked = true));
        return;
      }

      const perms = role.permissions || {};
      Object.entries(perms).forEach(([module, actions]) => {
        actions.forEach(action => {
          const selector = `.perm-check[data-module="${module}"][data-action="${action}"]`;
          const input = document.querySelector(selector);
          if (input) input.checked = true;
        });
      });
    }

    document.getElementById('selectAllPerms')?.addEventListener('click', () => {
      document.querySelectorAll('.perm-check').forEach(ch => (ch.checked = true));
    });

    document.getElementById('clearPerms')?.addEventListener('click', () => {
      clearPermChecks();
    });

    document.getElementById('savePermsBtn')?.addEventListener('click', () => {
      if (!selectedRoleId) {
        alert('يرجى اختيار دور أولاً.');
        return;
      }
      const role = rolesData.find(r => r.id === selectedRoleId);
      if (!role) return;

      // جمع الصلاحيات من الشيك بوكس
      const newPerms = {};
      document.querySelectorAll('.perm-check').forEach(ch => {
        if (!ch.checked) return;
        const module = ch.getAttribute('data-module');
        const action = ch.getAttribute('data-action');
        if (!newPerms[module]) newPerms[module] = [];
        newPerms[module].push(action);
      });

      role.permissions = newPerms; // في التطبيق الحقيقي ترسلها إلى API لحفظها في DB
      console.log('Permissions saved for role:', role.key, newPerms);
      alert('تم حفظ صلاحيات الدور (واجهة فقط، اربطها لاحقاً مع الباك إند).');
    });

    document.getElementById('addRoleBtn')?.addEventListener('click', () => {
      const name = prompt('أدخل اسم الدور الجديد:');
      if (!name) return;
      const id = rolesData.length + 1;
      rolesData.push({
        id,
        name,
        key: 'custom_' + id,
        description: 'دور مخصص جديد.',
        permissions: {}
      });
      renderRolesList();
      selectedRoleId = id;
      loadRolePermissions(id);
    });

    document.addEventListener('DOMContentLoaded', () => {
      renderRolesList();
    });
  </script>
</body>
</html>
