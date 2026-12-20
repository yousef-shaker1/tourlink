<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tour Link - منصة شركات السياحة</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-cyan-50 text-gray-800 min-h-screen font-sans">

    <!-- Navigation -->
    <nav class="bg-white/80 backdrop-blur-md shadow-sm fixed top-0 right-0 left-0 z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent">Tour Link</span>
                </div>
                <div class="hidden md:flex items-center gap-8">
                    <a href="#features" class="text-gray-600 hover:text-blue-600 transition-colors">المميزات</a>
                    <a href="#how-it-works" class="text-gray-600 hover:text-blue-600 transition-colors">كيف يعمل</a>
                    <a href="#pricing" class="text-gray-600 hover:text-blue-600 transition-colors">الأسعار</a>
                    <button class="bg-blue-600 text-white px-6 py-2 rounded-full hover:bg-blue-700 transition-colors font-medium">ابدأ الآن</button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="pt-32 pb-20 px-6">
        <div class="container mx-auto">
            <div class="flex flex-col lg:flex-row items-center gap-12">
                <div class="flex-1 text-center lg:text-right">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-gray-900 mb-6 leading-tight">
                        منصة <span class="bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent">Tour Link</span>
                        <br>لشركات السياحة
                    </h1>
                    <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                        اجمع كل رحلات شركتك السياحية في منصة واحدة. أنشئ رابط خاص بشركتك، أضف رحلاتك، ودع العملاء يحجزون بسهولة.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <button class="bg-gradient-to-r from-blue-600 to-cyan-500 text-white px-8 py-4 rounded-full text-lg font-semibold hover:shadow-lg hover:shadow-blue-500/30 transition-all">
                            ابدأ مجاناً
                        </button>
                        <button class="border-2 border-blue-600 text-blue-600 px-8 py-4 rounded-full text-lg font-semibold hover:bg-blue-50 transition-all">
                            تعرف على المزيد
                        </button>
                    </div>
                </div>
                <div class="flex-1">
                    <div class="relative">
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-cyan-400 rounded-3xl blur-3xl opacity-30"></div>
                        <div class="relative bg-white rounded-3xl shadow-2xl p-8 border border-gray-100">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-3 h-3 rounded-full bg-red-400"></div>
                                <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                                <div class="w-3 h-3 rounded-full bg-green-400"></div>
                            </div>
                            <div class="space-y-4">
                                <div class="bg-gradient-to-r from-blue-50 to-cyan-50 p-4 rounded-xl">
                                    <div class="text-sm text-gray-500 mb-1">رابط شركتك</div>
                                    <div class="text-blue-600 font-bold">alahram.tourlink.com</div>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-xl">
                                    <div class="text-sm text-gray-500 mb-1">الرحلات النشطة</div>
                                    <div class="text-2xl font-bold text-gray-800">24 رحلة</div>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-xl">
                                    <div class="text-sm text-gray-500 mb-1">الحجوزات هذا الشهر</div>
                                    <div class="text-2xl font-bold text-green-600">156 حجز</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 px-6 bg-white">
        <div class="container mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">مميزات Tour Link</h2>
                <p class="text-xl text-gray-600">كل ما تحتاجه لإدارة شركتك السياحية</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-gradient-to-br from-blue-50 to-white p-8 rounded-2xl border border-blue-100 hover:shadow-xl transition-shadow">
                    <div class="w-14 h-14 bg-blue-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">رابط خاص بشركتك</h3>
                    <p class="text-gray-600">احصل على رابط مخصص مثل company.tourlink.com لعرض رحلاتك بشكل احترافي</p>
                </div>
                <!-- Feature 2 -->
                <div class="bg-gradient-to-br from-cyan-50 to-white p-8 rounded-2xl border border-cyan-100 hover:shadow-xl transition-shadow">
                    <div class="w-14 h-14 bg-cyan-500 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">لوحة تحكم متكاملة</h3>
                    <p class="text-gray-600">أضف رحلاتك، أدر الحجوزات، وتابع إحصائياتك من لوحة تحكم سهلة الاستخدام</p>
                </div>
                <!-- Feature 3 -->
                <div class="bg-gradient-to-br from-green-50 to-white p-8 rounded-2xl border border-green-100 hover:shadow-xl transition-shadow">
                    <div class="w-14 h-14 bg-green-500 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">حجز سهيل للعملاء</h3>
                    <p class="text-gray-600">العملاء يحجزون الرحلات مباشرة من رابطك بكل سهولة وسرعة</p>
                </div>
                <!-- Feature 4 -->
                <div class="bg-gradient-to-br from-purple-50 to-white p-8 rounded-2xl border border-purple-100 hover:shadow-xl transition-shadow">
                    <div class="w-14 h-14 bg-purple-500 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">تقارير وإحصائيات</h3>
                    <p class="text-gray-600">تابع أداء شركتك من خلال تقارير مفصلة وإحصائيات دقيقة</p>
                </div>
                <!-- Feature 5 -->
                <div class="bg-gradient-to-br from-orange-50 to-white p-8 rounded-2xl border border-orange-100 hover:shadow-xl transition-shadow">
                    <div class="w-14 h-14 bg-orange-500 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">متجاوب مع الجوال</h3>
                    <p class="text-gray-600">لوحة التحكم وصفحة العرض تعمل بشكل ممتاز على جميع الأجهزة</p>
                </div>
                <!-- Feature 6 -->
                <div class="bg-gradient-to-br from-pink-50 to-white p-8 rounded-2xl border border-pink-100 hover:shadow-xl transition-shadow">
                    <div class="w-14 h-14 bg-pink-500 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">دعم فني متواصل</h3>
                    <p class="text-gray-600">فريق دعم متاح لمساعدتك في أي وقت</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-20 px-6 bg-gradient-to-br from-blue-50 to-cyan-50">
        <div class="container mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">كيف يعمل Tour Link؟</h2>
                <p class="text-xl text-gray-600">ثلاث خطوات بسيطة للبدء</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-20 h-20 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-3xl font-bold">1</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">سجّل حسابك</h3>
                    <p class="text-gray-600">أنشئ حسابك في دقائق واختر اسم لشركتك</p>
                </div>
                <div class="text-center">
                    <div class="w-20 h-20 bg-cyan-500 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-3xl font-bold">2</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">أضف رحلاتك</h3>
                    <p class="text-gray-600">أضف رحلاتك مع الصور والتفاصيل والأسعار</p>
                </div>
                <div class="text-center">
                    <div class="w-20 h-20 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-3xl font-bold">3</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">ابدأ استقبال الحجوزات</h3>
                    <p class="text-gray-600">شارك رابطك وابدأ في استقبال الحجوزات مباشرة</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 px-6 bg-gradient-to-r from-blue-600 to-cyan-500">
        <div class="container mx-auto text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">جاهز للبدء؟</h2>
            <p class="text-xl text-blue-100 mb-8">انضم إلى مئات شركات السياحة التي تستخدم Tour Link</p>
            <button class="bg-white text-blue-600 px-10 py-4 rounded-full text-lg font-bold hover:shadow-xl transition-all">
                ابدأ مجاناً الآن
            </button>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 px-6">
        <div class="container mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="flex items-center gap-2 mb-6 md:mb-0">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold">Tour Link</span>
                </div>
                <div class="text-gray-400 text-sm">
                    © 2024 Tour Link. جميع الحقوق محفوظة.
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
