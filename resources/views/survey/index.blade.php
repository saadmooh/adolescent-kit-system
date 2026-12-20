<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>استبيان حركة البناء الوطني - ولاية أدرار</title>
    <link rel="icon" type="image/png" href="{{ asset('images/el_binaa_logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Cairo', 'Tajawal', sans-serif;
            background-color: #faf6f0;
            color: #13312f;
        }

        [x-cloak] {
            display: none !important;
        }

        .desert-bg {
            background-image:
                radial-gradient(circle at 12% 18%, rgba(217, 119, 6, 0.10) 0%, transparent 38%),
                radial-gradient(circle at 88% 12%, rgba(15, 118, 110, 0.12) 0%, transparent 40%),
                radial-gradient(circle at 50% 90%, rgba(180, 83, 9, 0.07) 0%, transparent 45%);
        }

        .hero-gradient {
            background: linear-gradient(135deg, #0b3b37 0%, #0f625a 55%, #115e59 100%);
        }

        .pattern-overlay {
            background-image: radial-gradient(rgba(255, 255, 255, 0.14) 1px, transparent 1px);
            background-size: 20px 20px;
        }

        .card-soft {
            box-shadow: 0 20px 50px -15px rgba(11, 59, 55, 0.12), 0 4px 16px -4px rgba(11, 59, 55, 0.06);
        }

        @keyframes floatIn {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-float-in {
            animation: floatIn 0.35s ease-out both;
        }
    </style>
</head>
<body class="desert-bg min-h-screen antialiased selection:bg-amber-200 selection:text-teal-950">

    <!-- ترويسة علوية أنيقة مستوحاة من واحات أدرار -->
    <header class="hero-gradient relative overflow-hidden text-white">
        <div class="pattern-overlay absolute inset-0 opacity-40"></div>
        <div class="absolute -bottom-16 -left-16 h-56 w-56 rounded-full bg-amber-400/20 blur-3xl"></div>
        <div class="absolute -top-20 -right-12 h-64 w-64 rounded-full bg-emerald-300/15 blur-3xl"></div>

        <div class="relative mx-auto max-w-4xl px-4 pb-20 pt-8 sm:px-6 sm:pt-10">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-14 w-14 items-center justify-center overflow-hidden rounded-2xl border-2 border-amber-300/60 bg-white p-1 shadow-lg shadow-black/20">
                        <img src="{{ asset('images/el_binaa_logo.png') }}"
                             alt="شعار حركة البناء الوطني"
                             class="h-full w-full object-contain">
                    </div>
                </div>

                @auth
                    <a href="{{ route('survey.results') }}"
                       class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-4 py-2 text-xs font-bold text-white backdrop-blur-sm transition hover:bg-white/20">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                        </svg>
                        عرض النتائج
                    </a>
                @endauth
            </div>

            <div class="mt-8 text-center">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-300/30 bg-amber-400/15 px-3.5 py-1 text-xs font-bold text-amber-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-amber-300"></span>
                    استبيان إلكتروني سريع وآمن
                </span>
                <h1 class="mt-4 text-3xl font-black tracking-tight text-white sm:text-4xl">
                    آراء محبي ومنخرطي حركة البناء الوطني بولاية أدرار في سيرورة العملية الانتخابية ونتائجها
                </h1>
                <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-teal-100/90 sm:text-base">
                    اختر بلديتك من قائمة بلديات ولاية أدرار الـ 16 وحدّد الجنس وأدخل عمرك، ثم شاركنا تعليقك في خانات
                    الإيجابيات والسلبيات والملاحظات. تُحفظ إجاباتك مباشرة وبشكل آمن على خادمنا.
                </p>
            </div>
        </div>
    </header>

    <!-- المحتوى الرئيسي -->
    <main class="relative z-10 mx-auto -mt-12 max-w-3xl px-4 pb-16 sm:px-6"
          x-data="adrarSurvey({
              communes: @js($communes),
              dairas: @js($dairas),
              questions: @js($questions),
              ageMin: {{ (int) $ageConfig['min'] }},
              ageMax: {{ (int) $ageConfig['max'] }},
              submitUrl: @js(route('survey.store')),
              csrfToken: @js(csrf_token()),
          })"
          x-cloak>

        <!-- بطاقة الاستبيان الرئيسية -->
        <div class="card-soft overflow-hidden rounded-3xl border border-amber-900/10 bg-white">

            <!-- شريط المراحل -->
            <div class="border-b border-stone-100 bg-stone-50/70 px-6 py-5 sm:px-8">
                <div class="flex items-center justify-between gap-2">
                    <!-- المرحلة 1 -->
                    <button type="button"
                            @click="if (step === 2) step = 1"
                            class="flex items-center gap-2.5 text-right transition"
                            :class="step === 1 ? 'text-teal-800' : (step > 1 ? 'text-emerald-700 cursor-pointer' : 'text-stone-400')">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-black transition"
                              :class="step === 1 ? 'bg-teal-700 text-white shadow-md shadow-teal-700/30' : (step > 1 ? 'bg-emerald-100 text-emerald-700' : 'bg-stone-200 text-stone-500')">
                            <template x-if="step > 1">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                            </template>
                            <template x-if="step <= 1">
                                <span>1</span>
                            </template>
                        </span>
                        <span class="hidden text-xs font-bold sm:inline">البلدية والعمر</span>
                    </button>

                    <div class="h-1 flex-1 overflow-hidden rounded-full bg-stone-200">
                        <div class="h-full rounded-full bg-gradient-to-l from-teal-600 to-amber-500 transition-all duration-500"
                             :style="`width: ${step === 1 ? 35 : (step === 2 ? 75 : 100)}%`"></div>
                    </div>

                    <!-- المرحلة 2 -->
                    <div class="flex items-center gap-2.5"
                         :class="step === 2 ? 'text-teal-800' : (step > 2 ? 'text-emerald-700' : 'text-stone-400')">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-black transition"
                              :class="step === 2 ? 'bg-teal-700 text-white shadow-md shadow-teal-700/30' : (step > 2 ? 'bg-emerald-100 text-emerald-700' : 'bg-stone-200 text-stone-500')">
                            <template x-if="step > 2">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                            </template>
                            <template x-if="step <= 2">
                                <span>2</span>
                            </template>
                        </span>
                        <span class="hidden text-xs font-bold sm:inline">الأسئلة</span>
                    </div>

                    <div class="h-1 flex-1 overflow-hidden rounded-full bg-stone-200">
                        <div class="h-full rounded-full bg-gradient-to-l from-emerald-500 to-teal-600 transition-all duration-500"
                             :style="`width: ${step === 3 ? 100 : 0}%`"></div>
                    </div>

                    <!-- المرحلة 3 -->
                    <div class="flex items-center gap-2.5"
                         :class="step === 3 ? 'text-emerald-700' : 'text-stone-400'">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-black transition"
                              :class="step === 3 ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/30' : 'bg-stone-200 text-stone-500'">
                            3
                        </span>
                        <span class="hidden text-xs font-bold sm:inline">التأكيد</span>
                    </div>
                </div>
            </div>

            <!-- رسالة أخطاء عامة -->
            <div x-show="generalError"
                 x-transition
                 class="mx-6 mt-5 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800 sm:mx-8">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <span x-text="generalError"></span>
            </div>

            <!-- ===================== المرحلة 1: البلدية والعمر ===================== -->
            <section x-show="step === 1" class="animate-float-in p-6 sm:p-8">
                <div class="mb-7">
                    <h2 class="text-xl font-black text-teal-950">الخطوة الأولى: بياناتك الأساسية</h2>
                    <p class="mt-1 text-sm text-stone-500">حدد بلديتك ضمن ولاية أدرار وأدخل عمرك للانتقال إلى الأسئلة.</p>
                </div>

                <!-- اختيار البلدية -->
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <label class="text-sm font-bold text-teal-950">
                            البلدية (ولاية أدرار) <span class="text-rose-500">*</span>
                        </label>
                        <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-bold text-amber-800 ring-1 ring-amber-200">
                            16 بلدية &bull; 6 دوائر
                        </span>
                    </div>

                    <!-- البحث + القائمة المنسدلة السريعة -->
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="relative">
                            <svg class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                            <input type="text"
                                   x-model="searchQuery"
                                   placeholder="ابحث باسم البلدية أو الدائرة..."
                                   class="w-full rounded-2xl border border-stone-200 bg-stone-50/70 py-3 pl-4 pr-10 text-sm font-medium text-teal-950 placeholder:text-stone-400 transition focus:border-teal-600 focus:bg-white focus:outline-none focus:ring-4 focus:ring-teal-600/10">
                        </div>

                        <select x-model="selectedDaira"
                                class="w-full rounded-2xl border border-stone-200 bg-stone-50/70 px-4 py-3 text-sm font-medium text-teal-950 transition focus:border-teal-600 focus:bg-white focus:outline-none focus:ring-4 focus:ring-teal-600/10">
                            <option value="">كل الدوائر (6 دوائر)</option>
                            <template x-for="daira in dairas" :key="daira">
                                <option :value="daira" x-text="'دائرة ' + daira"></option>
                            </template>
                        </select>
                    </div>

                    <!-- شبكة بطاقات البلديات -->
                    <div class="grid max-h-72 grid-cols-2 gap-2.5 overflow-y-auto rounded-2xl border border-stone-100 bg-stone-50/50 p-3 sm:grid-cols-3">
                        <template x-for="commune in filteredCommunes" :key="commune.code">
                            <button type="button"
                                    @click="selectCommune(commune)"
                                    class="group relative flex flex-col items-start rounded-xl border p-3 text-right transition duration-150"
                                    :class="communeCode === commune.code
                                        ? 'border-teal-600 bg-teal-700 text-white shadow-md shadow-teal-700/20'
                                        : 'border-stone-200 bg-white text-teal-950 hover:border-teal-400 hover:bg-teal-50/50'">
                                <div class="flex w-full items-center justify-between gap-1">
                                    <span class="text-sm font-bold" x-text="commune.name"></span>
                                    <svg x-show="communeCode === commune.code" class="h-4 w-4 shrink-0 text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                </div>
                                <span class="mt-0.5 text-[11px] font-medium"
                                      :class="communeCode === commune.code ? 'text-teal-100' : 'text-stone-400'"
                                      x-text="'دائرة ' + commune.daira"></span>
                            </button>
                        </template>

                        <div x-show="filteredCommunes.length === 0" class="col-span-full py-6 text-center text-sm text-stone-400">
                            لم يتم العثور على بلدية مطابقة لبحثك.
                        </div>
                    </div>

                    <p x-show="errors.commune_code" x-text="errors.commune_code" class="text-xs font-bold text-rose-600"></p>
                </div>

                <!-- اختيار الجنس -->
                <div class="mt-8 border-t border-stone-100 pt-7">
                    <label class="text-sm font-bold text-teal-950">
                        الجنس <span class="text-rose-500">*</span>
                    </label>

                    <div class="mt-3 grid grid-cols-2 gap-3">
                        <button type="button"
                                @click="selectGender('male')"
                                class="flex items-center justify-center gap-2.5 rounded-2xl border-2 px-4 py-3.5 text-sm font-black transition active:scale-[0.98]"
                                :class="gender === 'male'
                                    ? 'border-teal-600 bg-teal-700 text-white shadow-md shadow-teal-700/20'
                                    : 'border-stone-200 bg-stone-50/70 text-teal-950 hover:border-teal-400 hover:bg-teal-50/50'">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                            <span>ذكر</span>
                        </button>

                        <button type="button"
                                @click="selectGender('female')"
                                class="flex items-center justify-center gap-2.5 rounded-2xl border-2 px-4 py-3.5 text-sm font-black transition active:scale-[0.98]"
                                :class="gender === 'female'
                                    ? 'border-teal-600 bg-teal-700 text-white shadow-md shadow-teal-700/20'
                                    : 'border-stone-200 bg-stone-50/70 text-teal-950 hover:border-teal-400 hover:bg-teal-50/50'">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                            <span>أنثى</span>
                        </button>
                    </div>
                    <p x-show="errors.gender" x-text="errors.gender" class="mt-2 text-xs font-bold text-rose-600"></p>
                </div>

                <!-- إدخال العمر -->
                <div class="mt-8 border-t border-stone-100 pt-7">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <label for="age-input" class="text-sm font-bold text-teal-950">
                            العمر (بالسنوات) <span class="text-rose-500">*</span>
                        </label>
                        <span x-show="ageGroupLabel"
                              x-text="ageGroupLabel"
                              class="rounded-full bg-teal-50 px-3 py-0.5 text-xs font-bold text-teal-800 ring-1 ring-teal-200"></span>
                    </div>

                    <div class="mt-3 flex items-center gap-3">
                        <button type="button"
                                @click="stepAge(-1)"
                                aria-label="إنقاص العمر"
                                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-stone-200 bg-stone-50 text-xl font-bold text-teal-900 transition hover:border-teal-500 hover:bg-teal-50 active:scale-95">
                            &minus;
                        </button>

                        <input id="age-input"
                               type="number"
                               x-model.number="age"
                               :min="ageMin"
                               :max="ageMax"
                               inputmode="numeric"
                               placeholder="أدخل عمرك (مثال: 22)"
                               class="h-12 w-full rounded-2xl border border-stone-200 bg-stone-50/70 px-4 text-center text-lg font-black text-teal-950 placeholder:text-sm placeholder:font-medium placeholder:text-stone-400 transition focus:border-teal-600 focus:bg-white focus:outline-none focus:ring-4 focus:ring-teal-600/10">

                        <button type="button"
                                @click="stepAge(1)"
                                aria-label="زيادة العمر"
                                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-stone-200 bg-stone-50 text-xl font-bold text-teal-900 transition hover:border-teal-500 hover:bg-teal-50 active:scale-95">
                            +
                        </button>
                    </div>
                    <p class="mt-2 text-xs text-stone-400">القيمة المسموح بها: من <span x-text="ageMin"></span> إلى <span x-text="ageMax"></span> سنة.</p>
                    <p x-show="errors.age" x-text="errors.age" class="mt-1 text-xs font-bold text-rose-600"></p>
                </div>

                <!-- زر الانتقال للأسئلة -->
                <div class="mt-8 flex items-center justify-between gap-4 border-t border-stone-100 pt-6">
                    <div class="text-xs text-stone-500">
                        <template x-if="selectedCommune">
                            <span>
                                المختار: <strong class="text-teal-800" x-text="selectedCommune.name"></strong>
                                <template x-if="age">
                                    <span> &bull; <strong class="text-teal-800" x-text="age + ' سنة'"></strong></span>
                                </template>
                            </span>
                        </template>
                        <template x-if="!selectedCommune">
                            <span>اختر بلديتك للمتابعة إلى الأسئلة</span>
                        </template>
                    </div>

                    <button type="button"
                            @click="goToQuestions()"
                            class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-l from-teal-700 to-teal-600 px-7 py-3.5 text-sm font-black text-white shadow-lg shadow-teal-700/25 transition hover:from-teal-800 hover:to-teal-700 active:scale-[0.98]">
                        عرض الأسئلة
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                        </svg>
                    </button>
                </div>
            </section>

            <!-- ===================== المرحلة 2: الأسئلة ===================== -->
            <section x-show="step === 2" class="animate-float-in p-6 sm:p-8">
                <!-- شريط ملخص البيانات المختارة -->
                <div class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-teal-200/70 bg-teal-50/70 px-4 py-3">
                    <div class="flex flex-wrap items-center gap-2 text-sm">
                        <span class="inline-flex items-center gap-1.5 rounded-xl bg-white px-3 py-1 font-bold text-teal-900 shadow-sm">
                            <svg class="h-4 w-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                            </svg>
                            <span x-text="selectedCommune ? selectedCommune.name : ''"></span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-xl bg-white px-3 py-1 font-bold text-teal-900 shadow-sm">
                            <span class="text-stone-400">الجنس:</span>
                            <span x-text="genderLabel"></span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-xl bg-white px-3 py-1 font-bold text-teal-900 shadow-sm">
                            <span class="text-stone-400">العمر:</span>
                            <span x-text="age + ' سنة'"></span>
                        </span>
                    </div>
                    <button type="button"
                            @click="step = 1"
                            class="text-xs font-bold text-teal-700 underline decoration-teal-300 underline-offset-4 transition hover:text-teal-900">
                        تعديل البيانات
                    </button>
                </div>

                <div class="mb-6">
                    <h2 class="text-xl font-black text-teal-950">الخطوة الثانية: تعليقك على الانتخابات المحلية والتشريعية الأخيرة</h2>
                    <p class="mt-1 text-sm text-stone-500">يرجى ملء خانات الإيجابيات والسلبيات، ويمكنك إضافة ملاحظاتك أو أي تعليق إضافي. الحقول التي تحمل <span class="font-bold text-rose-500">*</span> إلزامية.</p>
                </div>

                <!-- قائمة الأسئلة -->
                <div class="space-y-6">
                    <template x-for="(q, idx) in questions" :key="q.key">
                        <div class="rounded-2xl border p-5 transition"
                             :class="errors['answers.' + q.key]
                                 ? 'border-rose-300 bg-rose-50/30'
                                 : (q.badge === 'positives' ? 'border-emerald-200/90 bg-emerald-50/20'
                                 : (q.badge === 'negatives' ? 'border-rose-200/80 bg-rose-50/15'
                                 : (q.badge === 'notes' ? 'border-teal-200/80 bg-teal-50/15'
                                 : 'border-stone-200/80 bg-white')))">
                            <div class="flex items-start gap-3">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-xs font-black"
                                      :class="q.badge === 'positives' ? 'bg-emerald-100 text-emerald-800'
                                          : (q.badge === 'negatives' ? 'bg-rose-100 text-rose-800'
                                          : (q.badge === 'notes' ? 'bg-teal-100 text-teal-800'
                                          : 'bg-amber-100 text-amber-800'))"
                                      x-text="idx + 1"></span>
                                <div class="flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-base font-bold leading-snug text-teal-950">
                                            <span x-text="q.title"></span>
                                            <span x-show="q.required" class="text-rose-500">*</span>
                                        </h3>
                                        <span x-show="!q.required" class="rounded-full bg-stone-100 px-2 py-0.5 text-[11px] font-semibold text-stone-500">اختياري</span>
                                    </div>
                                    <p x-show="q.description" x-text="q.description" class="mt-1 text-xs text-stone-500"></p>
                                </div>
                            </div>

                            <!-- نوع: مقياس تقييم 1 - 5 -->
                            <div x-show="q.type === 'scale'" class="mt-5">
                                <div class="grid grid-cols-5 gap-2 sm:gap-3">
                                    <template x-for="n in [1, 2, 3, 4, 5]" :key="n">
                                        <button type="button"
                                                @click="setAnswer(q.key, n)"
                                                class="flex flex-col items-center justify-center rounded-2xl border-2 py-3.5 text-lg font-black transition active:scale-95"
                                                :class="answers[q.key] === n
                                                    ? 'border-teal-600 bg-teal-700 text-white shadow-md shadow-teal-700/20'
                                                    : 'border-stone-200 bg-stone-50 text-teal-900 hover:border-amber-400 hover:bg-amber-50'">
                                            <span x-text="n"></span>
                                        </button>
                                    </template>
                                </div>
                                <div class="mt-2 flex items-center justify-between text-[11px] font-semibold text-stone-500">
                                    <span x-text="q.min_label || 'الأقل'"></span>
                                    <span x-text="q.max_label || 'الأعلى'"></span>
                                </div>
                            </div>

                            <!-- نوع: اختيار واحد -->
                            <div x-show="q.type === 'single'" class="mt-4 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                                <template x-for="option in (q.options || [])" :key="option">
                                    <button type="button"
                                            @click="setAnswer(q.key, option)"
                                            class="flex items-center gap-3 rounded-xl border px-4 py-3 text-right text-sm font-semibold transition"
                                            :class="answers[q.key] === option
                                                ? 'border-teal-600 bg-teal-50 text-teal-950 ring-2 ring-teal-600/20'
                                                : 'border-stone-200 bg-stone-50/50 text-stone-700 hover:border-teal-300 hover:bg-white'">
                                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border-2 transition"
                                              :class="answers[q.key] === option ? 'border-teal-700 bg-teal-700' : 'border-stone-300 bg-white'">
                                            <span x-show="answers[q.key] === option" class="h-2 w-2 rounded-full bg-white"></span>
                                        </span>
                                        <span x-text="option"></span>
                                    </button>
                                </template>
                            </div>

                            <!-- نوع: اختيار متعدد -->
                            <div x-show="q.type === 'multiple'" class="mt-4 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                                <template x-for="option in (q.options || [])" :key="option">
                                    <button type="button"
                                            @click="toggleMultiAnswer(q.key, option)"
                                            class="flex items-center gap-3 rounded-xl border px-4 py-3 text-right text-sm font-semibold transition"
                                            :class="hasMultiAnswer(q.key, option)
                                                ? 'border-amber-500 bg-amber-50/80 text-teal-950 ring-2 ring-amber-500/20'
                                                : 'border-stone-200 bg-stone-50/50 text-stone-700 hover:border-amber-300 hover:bg-white'">
                                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-md border-2 transition"
                                              :class="hasMultiAnswer(q.key, option) ? 'border-amber-600 bg-amber-600 text-white' : 'border-stone-300 bg-white'">
                                            <svg x-show="hasMultiAnswer(q.key, option)" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                            </svg>
                                        </span>
                                        <span x-text="option"></span>
                                    </button>
                                </template>
                            </div>

                            <!-- نوع: نص مفتوح -->
                            <div x-show="q.type === 'text'" class="mt-4">
                                <textarea rows="4"
                                          x-model="answers[q.key]"
                                          maxlength="2000"
                                          :placeholder="q.placeholder || 'اكتب إجابتك هنا...'"
                                          class="w-full rounded-2xl border border-stone-200 bg-white p-4 text-sm font-medium leading-relaxed text-teal-950 placeholder:text-stone-400 transition focus:border-teal-600 focus:outline-none focus:ring-4 focus:ring-teal-600/10"></textarea>
                                <div class="mt-1 flex justify-end text-[11px] text-stone-400">
                                    <span x-text="(answers[q.key] || '').length + ' / 2000'"></span>
                                </div>
                            </div>

                            <p x-show="errors['answers.' + q.key]"
                               x-text="errors['answers.' + q.key]"
                               class="mt-3 text-xs font-bold text-rose-600"></p>
                        </div>
                    </template>
                </div>

                <!-- أزرار التحكم -->
                <div class="mt-8 flex flex-wrap items-center justify-between gap-3 border-t border-stone-100 pt-6">
                    <button type="button"
                            @click="step = 1"
                            class="inline-flex items-center gap-2 rounded-2xl border border-stone-200 bg-white px-5 py-3 text-sm font-bold text-stone-600 transition hover:border-stone-300 hover:bg-stone-50">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                        رجوع
                    </button>

                    <button type="button"
                            @click="submitSurvey()"
                            :disabled="submitting"
                            class="inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-l from-amber-600 to-amber-500 px-8 py-3.5 text-sm font-black text-white shadow-lg shadow-amber-600/25 transition hover:from-amber-700 hover:to-amber-600 active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-70">
                        <svg x-show="submitting" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        <span x-text="submitting ? 'جارٍ الحفظ على السيرفر...' : 'إرسال وحفظ البيانات'"></span>
                    </button>
                </div>
            </section>

            <!-- ===================== المرحلة 3: تم الحفظ بنجاح ===================== -->
            <section x-show="step === 3" class="animate-float-in p-8 text-center sm:p-12">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 ring-8 ring-emerald-50">
                    <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                </div>

                <h2 class="mt-6 text-2xl font-black text-teal-950">شكراً لك! تم حفظ إجاباتك بنجاح</h2>
                <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-stone-500">
                    تم تخزين مشاركتك في قاعدة بيانات السيرفر بأمان. يمكنك الاحتفاظ بالرقم المرجعي أدناه.
                </p>

                <div class="mx-auto mt-7 max-w-md rounded-2xl border border-stone-200 bg-stone-50 p-5 text-right">
                    <div class="flex items-center justify-between gap-3 border-b border-stone-200 pb-3">
                        <div>
                            <p class="text-[11px] font-bold text-stone-400">الرقم المرجعي</p>
                            <p class="mt-0.5 font-mono text-lg font-black tracking-wider text-teal-900" x-text="receipt?.reference_code"></p>
                        </div>
                        <button type="button"
                                @click="copyRef()"
                                class="rounded-xl border border-teal-200 bg-white px-3 py-1.5 text-xs font-bold text-teal-800 transition hover:bg-teal-50"
                                x-text="copied ? 'تم النسخ ✓' : 'نسخ الرقم'"></button>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                        <div>
                            <p class="text-[11px] font-bold text-stone-400">البلدية</p>
                            <p class="font-bold text-teal-950" x-text="receipt?.commune_name"></p>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-stone-400">الدائرة</p>
                            <p class="font-bold text-teal-950" x-text="receipt?.daira_name"></p>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-stone-400">الجنس</p>
                            <p class="font-bold text-teal-950" x-text="receipt?.gender_label || '—'"></p>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-stone-400">العمر</p>
                            <p class="font-bold text-teal-950" x-text="receipt?.age ? receipt.age + ' سنة' : ''"></p>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-stone-400">وقت التسجيل</p>
                            <p class="font-mono text-xs font-bold text-teal-950" dir="ltr" x-text="receipt?.submitted_at"></p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                    <button type="button"
                            @click="resetForm()"
                            class="rounded-2xl bg-teal-700 px-6 py-3 text-sm font-bold text-white shadow-md shadow-teal-700/20 transition hover:bg-teal-800">
                        تعبئة استبيان جديد
                    </button>
                </div>
            </section>
        </div>

        <!-- تذييل بسيط -->
        <footer class="mt-6 text-center text-xs text-stone-500">
            جميع البيانات تُرسل مشفّرة وتُخزّن محلياً على السيرفر الخاص بالمشروع &bull; ولاية أدرار (01)، الجزائر
        </footer>
    </main>

    <script>
        function adrarSurvey(config) {
            const initialAnswers = {};
            for (const q of config.questions) {
                initialAnswers[q.key] = q.type === 'multiple' ? [] : '';
            }

            return {
                step: 1,
                communes: config.communes,
                dairas: config.dairas,
                questions: config.questions,
                ageMin: config.ageMin,
                ageMax: config.ageMax,
                submitUrl: config.submitUrl,
                csrfToken: config.csrfToken,

                searchQuery: '',
                selectedDaira: '',
                communeCode: '',
                gender: '',
                age: '',
                answers: initialAnswers,

                errors: {},
                generalError: '',
                submitting: false,
                receipt: null,
                copied: false,

                get filteredCommunes() {
                    const q = this.searchQuery.trim();
                    return this.communes.filter((c) => {
                        const matchDaira = !this.selectedDaira || c.daira === this.selectedDaira;
                        const matchSearch = !q || c.name.includes(q) || c.daira.includes(q) || c.code.includes(q);
                        return matchDaira && matchSearch;
                    });
                },

                get selectedCommune() {
                    return this.communes.find((c) => c.code === this.communeCode) || null;
                },

                get ageGroupLabel() {
                    const a = Number(this.age);
                    if (!a || a < this.ageMin || a > this.ageMax) return '';
                    if (a <= 17) return 'فئة أقل من 18 سنة';
                    if (a <= 24) return 'فئة الشباب (18 – 24 سنة)';
                    if (a <= 34) return 'فئة 25 – 34 سنة';
                    if (a <= 49) return 'فئة 35 – 49 سنة';
                    return 'فئة 50 سنة فأكثر';
                },

                get genderLabel() {
                    if (this.gender === 'male') return 'ذكر';
                    if (this.gender === 'female') return 'أنثى';
                    return '';
                },

                selectCommune(commune) {
                    this.communeCode = commune.code;
                    delete this.errors.commune_code;
                },

                selectGender(val) {
                    this.gender = val;
                    delete this.errors.gender;
                },

                stepAge(delta) {
                    const current = Number(this.age) || 20;
                    const next = Math.min(this.ageMax, Math.max(this.ageMin, current + delta));
                    this.age = next;
                    delete this.errors.age;
                },

                setAnswer(key, value) {
                    this.answers[key] = value;
                    delete this.errors['answers.' + key];
                },

                hasMultiAnswer(key, option) {
                    return Array.isArray(this.answers[key]) && this.answers[key].includes(option);
                },

                toggleMultiAnswer(key, option) {
                    if (!Array.isArray(this.answers[key])) {
                        this.answers[key] = [];
                    }
                    const idx = this.answers[key].indexOf(option);
                    if (idx === -1) {
                        this.answers[key].push(option);
                    } else {
                        this.answers[key].splice(idx, 1);
                    }
                    delete this.errors['answers.' + key];
                },

                validateStep1() {
                    this.errors = {};
                    this.generalError = '';

                    if (!this.communeCode) {
                        this.errors.commune_code = 'يرجى اختيار البلدية من قائمة بلديات ولاية أدرار.';
                    }

                    if (!this.gender) {
                        this.errors.gender = 'يرجى اختيار الجنس (ذكر أو أنثى).';
                    }

                    const a = Number(this.age);
                    if (!this.age || !Number.isInteger(a) || a < this.ageMin || a > this.ageMax) {
                        this.errors.age = `يرجى إدخال عمر صحيح بين ${this.ageMin} و ${this.ageMax} سنة.`;
                    }

                    return Object.keys(this.errors).length === 0;
                },

                goToQuestions() {
                    if (this.validateStep1()) {
                        this.step = 2;
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                },

                validateStep2() {
                    this.errors = {};
                    this.generalError = '';

                    for (const q of this.questions) {
                        if (!q.required) continue;
                        const val = this.answers[q.key];
                        if (q.type === 'multiple') {
                            if (!Array.isArray(val) || val.length === 0) {
                                this.errors['answers.' + q.key] = 'يرجى اختيار إجابة واحدة على الأقل.';
                            }
                        } else if (val === '' || val === null || val === undefined || (typeof val === 'string' && val.trim() === '')) {
                            this.errors['answers.' + q.key] = 'هذا الحقل إلزامي، يرجى كتابة تعليقك.';
                        }
                    }

                    if (Object.keys(this.errors).length > 0) {
                        this.generalError = 'يرجى الإجابة عن جميع الأسئلة الإلزامية قبل الإرسال.';
                        return false;
                    }
                    return true;
                },

                async submitSurvey() {
                    if (!this.validateStep1()) {
                        this.step = 1;
                        return;
                    }
                    if (!this.validateStep2()) {
                        return;
                    }

                    this.submitting = true;
                    this.generalError = '';

                    try {
                        const response = await fetch(this.submitUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken,
                            },
                            body: JSON.stringify({
                                commune_code: this.communeCode,
                                gender: this.gender,
                                age: Number(this.age),
                                answers: this.answers,
                            }),
                        });

                        const data = await response.json();

                        if (!response.ok) {
                            if (data.errors) {
                                for (const [k, msgs] of Object.entries(data.errors)) {
                                    this.errors[k] = Array.isArray(msgs) ? msgs[0] : msgs;
                                }
                            }
                            this.generalError = data.message || 'تعذر حفظ البيانات، يرجى المحاولة مرة أخرى.';
                            return;
                        }

                        this.receipt = data;
                        this.step = 3;
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    } catch (e) {
                        this.generalError = 'حدث خطأ في الاتصال بالسيرفر، يرجى التحقق من الشبكة والمحاولة مجدداً.';
                    } finally {
                        this.submitting = false;
                    }
                },

                async copyRef() {
                    if (!this.receipt?.reference_code) return;
                    try {
                        await navigator.clipboard.writeText(this.receipt.reference_code);
                        this.copied = true;
                        setTimeout(() => { this.copied = false; }, 2000);
                    } catch (e) {}
                },

                resetForm() {
                    this.communeCode = '';
                    this.gender = '';
                    this.age = '';
                    this.searchQuery = '';
                    this.selectedDaira = '';
                    this.errors = {};
                    this.generalError = '';
                    this.receipt = null;
                    this.copied = false;
                    for (const q of this.questions) {
                        this.answers[q.key] = q.type === 'multiple' ? [] : '';
                    }
                    this.step = 1;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                },
            };
        }
    </script>
</body>
</html>
