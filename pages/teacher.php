<section class="glass-effect rounded-3xl p-6 shadow-2xl">
  <h3 class="text-xl font-bold text-white mb-2">إدارة المعلمين</h3>
  <p class="text-white/70 text-xs mb-4">
    صفحة تجريبية لإدارة بيانات المعلمين. لاحقاً تضيف جدول المعلمين والعمليات (إضافة / تعديل / حذف).
  </p>
  <div class="border border-white/10 rounded-2xl p-4 text-xs text-white/70">
    لا توجد بيانات معلمين حالياً. ابدأ بإضافة نموذج أو جدول معلمين هنا.
  </div>
</section>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المعلمين - نظام المدرسة</title>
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
                    <i class="fas fa-school text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-black bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">إدارة المعلمين</h1>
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
                <a href="teacher.html" class="menu-item active">
                    <i class="fas fa-chalkboard-teacher text-secondary"></i>
                    <span>إدارة المعلمين</span>
                </a>
                <a href="index.html#schedule" class="menu-item">
                    <i class="fas fa-calendar-alt text-secondary"></i>
                    <span>الجداول الدراسية</span>
                </a>
                <a href="index.html#grades" class="menu-item">
                    <i class="fas fa-chart-line text-secondary"></i>
                    <span>الدرجات والتقويم</span>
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
        <!-- هيدر الصفحة -->
        <header class="glass-effect rounded-3xl p-8 mb-10 shadow-2xl floating-card">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div>
                    <h1 class="text-3xl lg:text-4xl font-black bg-gradient-to-r from-primary via-secondary to-primary bg-clip-text text-transparent mb-2">
                        صفحة إدارة المعلمين
                    </h1>
                    <p class="text-white/70 text-sm md:text-base">
                        إدارة كاملة للمعلمين: البيانات الشخصية، الحالة الوظيفية، الشهادات، المواد، والجداول.
                    </p>
                </div>
                <div class="flex items-center space-x-4 space-x-reverse">
                    <div class="w-14 h-14 bg-gradient-to-br from-primary to-secondary rounded-3xl flex items-center justify-center shadow-2xl">
                        <i class="fas fa-user-shield text-white text-xl"></i>
                    </div>
                    <div class="text-right">
                        <p class="text-white font-semibold text-sm md:text-base">مسؤول النظام</p>
                        <p class="text-white/60 text-xs">لوحة إدارة المعلمين</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- إدارة المعلمين -->
        <section class="space-y-8">
            <!-- العنوان والفلاتر -->
            <div class="glass-effect rounded-3xl p-8 shadow-2xl flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div>
                    <h2 class="text-2xl md:text-3xl font-black text-white">قائمة المعلمين وحالاتهم</h2>
                    <p class="text-white/60 mt-1">
                        تتبع حالة كل معلم، سجله الوظيفي، الشهادات، والمواد التي يقوم بتدريسها.
                    </p>
                </div>
                <div class="flex flex-col md:flex-row gap-3 w-full lg:w-auto">
                    <div class="relative flex-1">
                        <input type="text" id="teacherSearch"
                               class="w-full rounded-2xl bg-white/5 border border-white/10 px-4 py-2 pr-10 text-sm text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary"
                               placeholder="ابحث باسم المعلم أو الكود...">
                        <i class="fas fa-search absolute right-3 top-2.5 text-white/40 text-sm"></i>
                    </div>
                    <select id="subjectFilter"
                            class="rounded-2xl bg-white/5 border border-white/10 px-4 py-2 text-sm text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary">
                        <option class="bg-neutralDark" value="">كل التخصصات</option>
                        <option class="bg-neutralDark" value="math">رياضيات</option>
                        <option class="bg-neutralDark" value="arabic">لغة عربية</option>
                        <option class="bg-neutralDark" value="english">لغة إنجليزية</option>
                        <option class="bg-neutralDark" value="science">علوم</option>
                    </select>
                    <select id="teacherStatusFilter"
                            class="rounded-2xl bg-white/5 border border-white/10 px-4 py-2 text-sm text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary">
                        <option class="bg-neutralDark" value="">كل الحالات</option>
                        <option class="bg-neutralDark" value="active">على رأس العمل</option>
                        <option class="bg-neutralDark" value="vacation">إجازة</option>
                        <option class="bg-neutralDark" value="inactive">موقوف</option>
                    </select>
                    <div class="flex gap-2">
                        <button id="addTeacherBtn"
                                class="px-4 py-2 rounded-2xl bg-secondary hover:bg-secondary/80 text-sm font-semibold flex items-center gap-2 text-neutralDark">
                            <i class="fas fa-user-tie text-xs"></i>
                            <span>معلم جديد</span>
                        </button>
                        <button id="exportTeacherBtn"
                                class="px-4 py-2 rounded-2xl bg-primary hover:bg-primary/80 text-sm font-semibold flex items-center gap-2">
                            <i class="fas fa-file-export text-xs"></i>
                            <span>تصدير</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- جدول المعلمين -->
            <div class="glass-effect rounded-3xl p-8 shadow-2xl">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-bold text-white">قائمة المعلمين</h3>
                    <span id="teachersCount" class="text-white/60 text-sm">عدد المعلمين: 0</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-right">
                        <thead>
                            <tr class="border-b border-white/10 text-white/60">
                                <th class="pb-3">#</th>
                                <th class="pb-3">اسم المعلم</th>
                                <th class="pb-3">الكود الوظيفي</th>
                                <th class="pb-3">التخصص</th>
                                <th class="pb-3">المؤهل</th>
                                <th class="pb-3">سنوات الخبرة</th>
                                <th class="pb-3">الحالة</th>
                                <th class="pb-3">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody id="teachersTable" class="divide-y divide-white/5">
                            <!-- الصفوف ديناميكية -->
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- بانل ملف المعلم -->
        <div id="teacherProfilePanel"
             class="fixed inset-0 bg-black/50 backdrop-blur-sm flex justify-end z-50 hidden">
            <div class="w-full max-w-xl h-full bg-neutralDark/95 border-l border-white/10 p-8 overflow-y-auto">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-2xl font-bold text-white" id="teacherProfileName">ملف المعلم</h3>
                        <p class="text-white/60 text-sm">بيانات المعلم، الشهادات، المواد، والجداول.</p>
                    </div>
                    <button onclick="closeTeacherProfile()"
                            class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center">
                        <i class="fas fa-times text-white text-sm"></i>
                    </button>
                </div>

                <!-- بيانات أساسية -->
                <div class="glass-effect rounded-2xl p-6 mb-6">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center">
                            <i class="fas fa-user-tie text-white text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-white font-semibold" id="tp_name">اسم المعلم</p>
                            <p class="text-white/60 text-sm" id="tp_subjectLabel">التخصص: رياضيات</p>
                            <p class="text-white/50 text-xs mt-1" id="tp_code">الكود الوظيفي: TCH-2025-001</p>
                        </div>
                    </div>
                </div>

                <!-- ملخص التدريس -->
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="glass-effect rounded-2xl p-4">
                        <p class="text-white/60 text-xs mb-1">عدد المواد التي يدرّسها</p>
                        <p class="text-3xl font-black text-secondary" id="tp_subjectCount">0</p>
                        <p class="text-white/50 text-xs mt-1">موزعة على المراحل الدراسية.</p>
                    </div>
                    <div class="glass-effect rounded-2xl p-4">
                        <p class="text-white/60 text-xs mb-1">سنوات الخبرة</p>
                        <p class="text-3xl font-black text-secondary" id="tp_experience">0</p>
                        <p class="text-white/50 text-xs mt-1">داخل المدرسة وخارجها.</p>
                    </div>
                </div>

                <!-- المواد والجداول -->
                <div class="glass-effect rounded-2xl p-6 mb-6">
                    <h4 class="text-white font-semibold mb-3">المواد والجداول</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-xs text-right" id="tp_subjectsTable">
                            <thead>
                                <tr class="border-b border-white/10 text-white/60">
                                    <th class="pb-2">المادة</th>
                                    <th class="pb-2">الصفوف</th>
                                    <th class="pb-2">عدد الحصص الأسبوعية</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                <!-- ديناميكي -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- الشهادات -->
                <div class="glass-effect rounded-2xl p-6 mb-6">
                    <h4 class="text-white font-semibold mb-3">الشهادات والمؤهلات</h4>
                    <ul class="list-disc pr-5 text-white/70 text-xs space-y-1" id="tp_certifications">
                        <!-- ديناميكي -->
                    </ul>
                </div>

                <!-- ملاحظات إدارية -->
                <div class="glass-effect rounded-2xl p-6">
                    <h4 class="text-white font-semibold mb-3">ملاحظات إدارية</h4>
                    <ul class="list-disc pr-5 text-white/70 text-xs space-y-1" id="tp_notes">
                        <!-- ديناميكي -->
                    </ul>
                </div>
            </div>
        </div>

        <!-- مودال إضافة/تعديل معلم -->
        <div id="teacherFormModal"
             class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 hidden">
            <div class="w-full max-w-xl bg-neutralDark/95 border border-white/10 rounded-3xl p-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 id="teacherFormTitle" class="text-2xl font-bold text-white">إضافة معلم جديد</h3>
                        <p class="text-white/60 text-sm">أدخل بيانات المعلم الأساسية والمؤهلات.</p>
                    </div>
                    <button onclick="closeTeacherForm()"
                            class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center">
                        <i class="fas fa-times text-white text-sm"></i>
                    </button>
                </div>

                <form id="teacherForm" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-white/70 text-xs mb-1">اسم المعلم</label>
                            <input type="text" id="tf_name"
                                   class="w-full rounded-2xl bg-white/5 border border-white/10 px-3 py-2 text-sm text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary">
                        </div>
                        <div>
                            <label class="block text-white/70 text-xs mb-1">الكود الوظيفي</label>
                            <input type="text" id="tf_code"
                                   class="w-full rounded-2xl bg-white/5 border border-white/10 px-3 py-2 text-sm text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-white/70 text-xs mb-1">التخصص</label>
                            <select id="tf_subject"
                                    class="w-full rounded-2xl bg-white/5 border border-white/10 px-3 py-2 text-sm text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary">
                                <option class="bg-neutralDark" value="">اختر التخصص</option>
                                <option class="bg-neutralDark" value="math">رياضيات</option>
                                <option class="bg-neutralDark" value="arabic">لغة عربية</option>
                                <option class="bg-neutralDark" value="english">لغة إنجليزية</option>
                                <option class="bg-neutralDark" value="science">علوم</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-white/70 text-xs mb-1">المؤهل العلمي</label>
                            <input type="text" id="tf_degree"
                                   class="w-full rounded-2xl bg-white/5 border border-white/10 px-3 py-2 text-sm text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary"
                                   placeholder="مثال: بكالوريوس تربية - رياضيات">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-white/70 text-xs mb-1">سنوات الخبرة</label>
                            <input type="number" id="tf_experience"
                                   class="w-full rounded-2xl bg-white/5 border border-white/10 px-3 py-2 text-sm text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary"
                                   placeholder="مثال: 8">
                        </div>
                        <div>
                            <label class="block text-white/70 text-xs mb-1">الحالة</label>
                            <select id="tf_status"
                                    class="w-full rounded-2xl bg-white/5 border border-white/10 px-3 py-2 text-sm text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary">
                                <option class="bg-neutralDark" value="active">على رأس العمل</option>
                                <option class="bg-neutralDark" value="vacation">إجازة</option>
                                <option class="bg-neutralDark" value="inactive">موقوف</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-white/70 text-xs mb-1">الشهادات (افصل بين الشهادات بـ - )</label>
                        <textarea id="tf_certs" rows="2"
                                  class="w-full rounded-2xl bg-white/5 border border-white/10 px-3 py-2 text-sm text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary"
                                  placeholder="بكالوريوس تربية - دبلوم تربوي - دورة استراتيجيات التدريس الحديثة"></textarea>
                    </div>

                    <div>
                        <label class="block text-white/70 text-xs mb-1">ملاحظات إدارية (افصل بـ - إذا أكثر من ملاحظة)</label>
                        <textarea id="tf_notes" rows="2"
                                  class="w-full rounded-2xl bg_WHITE/5 border border-white/10 px-3 py-2 text-sm text-white focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary"
                                  placeholder="ملاحظات أداء، التزام، تطوير مهني..."></textarea>
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <p class="text-white/40 text-[11px]">* واجهة فقط، اربطها لاحقاً مع API للمعلمين.</p>
                        <div class="flex gap-2">
                            <button type="button" onclick="closeTeacherForm()"
                                    class="px-4 py-2 rounded-2xl bg-white/5 hover:bg-white/10 text-xs">
                                إلغاء
                            </button>
                            <button type="submit"
                                    class="px-5 py-2 rounded-2xl bg-secondary hover:bg-secondary/80 text-xs font-semibold text-neutralDark">
                                حفظ
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        // ستايل عناصر القائمة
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

        // تأثير الكروت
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

        // بيانات المعلمين
        const teachersData = [
            {
                id: 1,
                name: 'أ. خالد العيسى',
                code: 'TCH-2025-001',
                subject: 'math',
                subjectLabel: 'رياضيات',
                degree: 'بكالوريوس تربية - رياضيات',
                experience: 8,
                status: 'active',
                statusLabel: 'على رأس العمل',
                subjectsTeach: [
                    { name: 'رياضيات', grades: '10 - 11', sessions: 10 }
                ],
                certifications: [
                    'دورة استراتيجيات التدريس الحديثة',
                    'دورة استخدام التقنية في التعليم'
                ],
                notes: [
                    'ملتزم بخطط الدروس ومواعيد الاختبارات.',
                    'مرشح للإشراف على الأنشطة العلمية.'
                ]
            },
            {
                id: 2,
                name: 'أ. سمية منصور',
                code: 'TCH-2025-002',
                subject: 'english',
                subjectLabel: 'لغة إنجليزية',
                degree: 'بكالوريوس آداب - إنجليزي',
                experience: 6,
                status: 'active',
                statusLabel: 'على رأس العمل',
                subjectsTeach: [
                    { name: 'اللغة الإنجليزية', grades: '9 - 10', sessions: 12 }
                ],
                certifications: [
                    'IELTS Academic',
                    'دورة مهارات التحدث والاستماع'
                ],
                notes: [
                    'تفاعل ممتاز مع الطلاب في الأنشطة الشفوية.',
                    'تحتاج إلى دعم إضافي في الطلاب ذوي المستوى المتدني.'
                ]
            },
            {
                id: 3,
                name: 'أ. محمود الزبيدي',
                code: 'TCH-2025-003',
                subject: 'arabic',
                subjectLabel: 'لغة عربية',
                degree: 'بكالوريوس تربية - لغة عربية',
                experience: 12,
                status: 'vacation',
                statusLabel: 'إجازة',
                subjectsTeach: [
                    { name: 'اللغة العربية', grades: '11 - 12', sessions: 8 }
                ],
                certifications: [
                    'دورة بناء الاختبارات التحصيلية',
                    'دورة مهارات القراءة الناقدة'
                ],
                notes: [
                    'في إجازة سنوية حتى نهاية الفصل الحالي.'
                ]
            }
        ];

        function getTeacherStatusClass(status) {
            if (status === 'active') return 'bg-primary/15 text-secondary';
            if (status === 'vacation') return 'bg-white/5 text-white/80';
            if (status === 'inactive') return 'bg-white/5 text-white/60';
            return 'bg-primary/15 text-secondary';
        }

        function renderTeachersTable() {
            const tbody = document.getElementById('teachersTable');
            const countSpan = document.getElementById('teachersCount');
            const search = document.getElementById('teacherSearch')?.value.trim() || '';
            const subFilter = document.getElementById('subjectFilter')?.value || '';
            const statusFilter = document.getElementById('teacherStatusFilter')?.value || '';

            let filtered = [...teachersData];

            if (search) {
                filtered = filtered.filter(t =>
                    t.name.includes(search) ||
                    t.code.includes(search)
                );
            }

            if (subFilter) {
                filtered = filtered.filter(t => t.subject === subFilter);
            }

            if (statusFilter) {
                filtered = filtered.filter(t => t.status === statusFilter);
            }

            tbody.innerHTML = '';

            filtered.forEach((t, index) => {
                const tr = document.createElement('tr');
                tr.className = 'hover:bg-white/5 transition';

                tr.innerHTML = `
                    <td class="py-3">${index + 1}</td>
                    <td class="py-3 font-semibold">${t.name}</td>
                    <td class="py-3 text-white/70">${t.code}</td>
                    <td class="py-3 text-white/70">${t.subjectLabel}</td>
                    <td class="py-3 text-white/70">${t.degree}</td>
                    <td class="py-3">
                        <span class="px-3 py-1 rounded-full bg-primary/20 text-secondary font-semibold text-xs">
                            ${t.experience} سنوات
                        </span>
                    </td>
                    <td class="py-3">
                        <span class="px-3 py-1 rounded-full ${getTeacherStatusClass(t.status)} text-xs">
                            ${t.statusLabel}
                        </span>
                    </td>
                    <td class="py-3">
                        <div class="flex gap-2">
                            <button class="px-3 py-1 rounded-2xl bg-white/5 hover:bg-white/10 text-[11px]"
                                    onclick="openTeacherProfile('${t.code}')">
                                ملف
                            </button>
                            <button class="px-3 py-1 rounded-2xl bg-primary/30 hover:bg-primary/50 text-[11px]"
                                    onclick="openTeacherForm('edit','${t.code}')">
                                تعديل
                            </button>
                            <button class="px-3 py-1 rounded-2xl bg-white/5 hover:bg-white/10 text-[11px] text-red-300"
                                    onclick="confirmDeleteTeacher('${t.code}')">
                                حذف
                            </button>
                        </div>
                    </td>
                `;
                tbody.appendChild(tr);
            });

            if (countSpan) {
                countSpan.textContent = 'عدد المعلمين: ' + filtered.length;
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            renderTeachersTable();

            document.getElementById('teacherSearch')?.addEventListener('input', renderTeachersTable);
            document.getElementById('subjectFilter')?.addEventListener('change', renderTeachersTable);
            document.getElementById('teacherStatusFilter')?.addEventListener('change', renderTeachersTable);
            document.getElementById('addTeacherBtn')?.addEventListener('click', () => {
                openTeacherForm('add');
            });
        });

        // ملف المعلم
        function openTeacherProfile(code) {
            const t = teachersData.find(x => x.code === code);
            if (!t) return;

            document.getElementById('teacherProfileName').textContent = 'ملف المعلم - ' + t.name;
            document.getElementById('tp_name').textContent = t.name;
            document.getElementById('tp_subjectLabel').textContent = 'التخصص: ' + t.subjectLabel;
            document.getElementById('tp_code').textContent = 'الكود الوظيفي: ' + t.code;
            document.getElementById('tp_experience').textContent = t.experience;
            document.getElementById('tp_subjectCount').textContent = (t.subjectsTeach || []).length;

            const subjBody = document.querySelector('#tp_subjectsTable tbody');
            subjBody.innerHTML = '';
            (t.subjectsTeach || []).forEach(s => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td class="py-2">${s.name}</td>
                    <td class="py-2 text-white/70">${s.grades}</td>
                    <td class="py-2">
                        <span class="px-2 py-1 rounded-full bg-secondary/10 text-secondary font-semibold">
                            ${s.sessions} حصص
                        </span>
                    </td>
                `;
                subjBody.appendChild(tr);
            });

            const certsList = document.getElementById('tp_certifications');
            certsList.innerHTML = '';
            (t.certifications || []).forEach(c => {
                const li = document.createElement('li');
                li.textContent = c;
                certsList.appendChild(li);
            });

            const notesList = document.getElementById('tp_notes');
            notesList.innerHTML = '';
            (t.notes || []).forEach(n => {
                const li = document.createElement('li');
                li.textContent = n;
                notesList.appendChild(li);
            });

            document.getElementById('teacherProfilePanel').classList.remove('hidden');
        }

        function closeTeacherProfile() {
            document.getElementById('teacherProfilePanel').classList.add('hidden');
        }

        // إضافة / تعديل / حذف
        let teacherFormMode = 'add';
        let currentTeacherCode = null;

        function openTeacherForm(mode, code = null) {
            teacherFormMode = mode;
            currentTeacherCode = code;

            const modal = document.getElementById('teacherFormModal');
            const title = document.getElementById('teacherFormTitle');
            document.getElementById('teacherForm').reset();

            if (mode === 'add') {
                title.textContent = 'إضافة معلم جديد';
            } else {
                title.textContent = 'تعديل بيانات المعلم';
                const t = teachersData.find(x => x.code === code);
                if (t) {
                    document.getElementById('tf_name').value = t.name;
                    document.getElementById('tf_code').value = t.code;
                    document.getElementById('tf_subject').value = t.subject;
                    document.getElementById('tf_degree').value = t.degree;
                    document.getElementById('tf_experience').value = t.experience;
                    document.getElementById('tf_status').value = t.status;
                    document.getElementById('tf_certs').value = (t.certifications || []).join(' - ');
                    document.getElementById('tf_notes').value = (t.notes || []).join(' - ');
                }
            }

            modal.classList.remove('hidden');
        }

        function closeTeacherForm() {
            document.getElementById('teacherFormModal').classList.add('hidden');
        }

        document.getElementById('teacherForm')?.addEventListener('submit', function (e) {
            e.preventDefault();

            const name = document.getElementById('tf_name').value.trim();
            const code = document.getElementById('tf_code').value.trim();
            const subject = document.getElementById('tf_subject').value;
            const degree = document.getElementById('tf_degree').value.trim();
            const experience = parseInt(document.getElementById('tf_experience').value || '0');
            const status = document.getElementById('tf_status').value;
            const certsText = document.getElementById('tf_certs').value.trim();
            const notesText = document.getElementById('tf_notes').value.trim();

            if (!name || !code || !subject) {
                alert('يرجى تعبئة الحقول الأساسية: الاسم، الكود، التخصص.');
                return;
            }

            const subjectLabel =
                subject === 'math' ? 'رياضيات' :
                subject === 'arabic' ? 'لغة عربية' :
                subject === 'english' ? 'لغة إنجليزية' :
                subject === 'science' ? 'علوم' : 'غير محدد';

            const statusLabel =
                status === 'active' ? 'على رأس العمل' :
                status === 'vacation' ? 'إجازة' :
                status === 'inactive' ? 'موقوف' : 'غير محدد';

            const certsArr = certsText ? certsText.split('-').map(x => x.trim()).filter(Boolean) : [];
            const notesArr = notesText ? notesText.split('-').map(x => x.trim()).filter(Boolean) : [];

            if (teacherFormMode === 'add') {
                teachersData.push({
                    id: teachersData.length + 1,
                    name,
                    code,
                    subject,
                    subjectLabel,
                    degree,
                    experience,
                    status,
                    statusLabel,
                    subjectsTeach: [],
                    certifications: certsArr,
                    notes: notesArr
                });
            } else if (teacherFormMode === 'edit') {
                const idx = teachersData.findIndex(x => x.code === currentTeacherCode);
                if (idx !== -1) {
                    teachersData[idx] = {
                        ...teachersData[idx],
                        name,
                        code,
                        subject,
                        subjectLabel,
                        degree,
                        experience,
                        status,
                        statusLabel,
                        certifications: certsArr,
                        notes: notesArr
                    };
                }
            }

            closeTeacherForm();
            renderTeachersTable();
        });

        function confirmDeleteTeacher(code) {
            const t = teachersData.find(x => x.code === code);
            if (!t) return;
            if (confirm('هل أنت متأكد من حذف المعلم: ' + t.name + ' ؟')) {
                const idx = teachersData.findIndex(x => x.code === code);
                if (idx !== -1) {
                    teachersData.splice(idx, 1);
                    renderTeachersTable();
                }
            }
        }
    </script>
</body>
</html>
