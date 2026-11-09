@extends('layouts.app')

@section('title', 'فحص جهاز قبل الشراء')

@section('content')
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-copy" data-reveal>
                <span class="hero-badge">
                    <span class="pulse-dot" aria-hidden="true"></span>
                    سجل ملكية وطني للأجهزة · فحص بلا حساب
                </span>

                <h1>اعرف سجل الجهاز<br><span class="ink-accent">قبل أن تدفع.</span></h1>

                <p class="hero-lead">
                    سجّل جهازك مرة واحدة، وبِع بفترة تعليق تحميك، وافحص أي جهاز عبر IMEI
                    قبل الشراء. الحقيقة كاملة في سجل واحد لا يُنسى.
                </p>

                <div class="hero-actions">
                    <a class="btn light" href="#check">
                        افحص IMEI الآن
                        <svg class="arrow" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
                    </a>
                    @guest
                        <a class="btn outline-light" href="{{ route('register') }}">أنشئ حساباً موثّقاً</a>
                    @else
                        <a class="btn outline-light" href="{{ route('dashboard') }}">افتح لوحتي</a>
                    @endguest
                </div>

                <ul class="hero-facts">
                    <li><b>بلا حساب</b><span>فحص فوري للجميع</span></li>
                    <li><b>24–72 ساعة</b><span>فترة تعليق قابلة للإلغاء</span></li>
                    <li><b>هوية موثّقة</b><span>رقم يطابق صورة الوثيقة</span></li>
                </ul>
            </div>

            <div class="hero-visual" data-reveal>
                <div class="record-card" aria-hidden="true">
                    <div class="record-top">
                        <span class="record-brand">MOUTHOQ · DEVICE RECORD</span>
                        <span class="badge clean">سجل نظيف</span>
                    </div>

                    <div class="record-device">
                        <span class="device-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="7" y="2" width="10" height="20" rx="2.5"/><path d="M11 18h2"/></svg>
                        </span>
                        <div>
                            <b>iPhone 15 Pro</b>
                            <span>Apple · 256GB · أسود تيتانيوم</span>
                        </div>
                    </div>

                    <dl class="record-rows">
                        <div class="record-row"><dt>رقم IMEI</dt><dd class="mono">356938035643809</dd></div>
                        <div class="record-row"><dt>المالك الحالي</dt><dd>صالح أ***</dd></div>
                        <div class="record-row"><dt>بلاغات السرقة</dt><dd style="color:var(--success)">لا يوجد</dd></div>
                        <div class="record-row"><dt>آخر نقل ملكية</dt><dd>قبل 8 أشهر</dd></div>
                    </dl>

                    <div class="record-foot">
                        <span class="stamp">موثّق</span>
                        <small>سجل ثابت · لا يُحذف بأثر رجعي</small>
                    </div>
                </div>

                <div class="floating-note">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                    تم التحقق قبل الشراء
                </div>
            </div>
        </div>

        <div class="container hero-strip" data-reveal>
            <div><b>IMEI واحد</b><span>سجل واحد لكل جهاز</span></div>
            <div><b>4 حالات</b><span>نظيف · معلق · مسروق · غير مسجل</span></div>
            <div><b>مراجعة بشرية</b><span>لا توثيق آلي أعمى</span></div>
            <div><b>0 بيانات هوية</b><span>لا تُعرض للعامة أبداً</span></div>
        </div>
    </section>

    <section class="section" id="check">
        <div class="container">
            <div class="section-index"><b>01</b> الفحص العام</div>

            <div class="section-head" style="margin-top:0">
                <div>
                    <h2>افحص الجهاز الآن</h2>
                    <p class="muted" style="margin-top:6px">اكتب الرقم المكوّن من 15 خانة، أو اطلبه من البائع أمامك.</p>
                </div>
                <span class="badge plain">لا يتطلب حساباً</span>
            </div>

            <div class="check-grid">
                <div class="card check-card">
                    <form method="POST" action="{{ route('check-imei') }}">
                        @csrf
                        <label class="field" for="imei">رقم IMEI</label>
                        <input id="imei" name="imei" type="text" inputmode="numeric" autocomplete="off"
                               aria-describedby="imei-help"
                               placeholder="490154203237518" value="{{ old('imei') }}" required>
                        <p class="help" id="imei-help">للعثور على الرقم: افتح تطبيق الاتصال واكتب <span dir="ltr">*#06#</span>.</p>

                        <div style="margin-top:16px">
                            <button class="btn" type="submit" style="width:100%">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                                فحص الجهاز
                            </button>
                        </div>
                    </form>

                    @if ($result)
                        <div class="lookup-result {{ \App\Support\Labels::lookupTone($result['status']) }}" role="status">
                            <strong>{{ \App\Support\Labels::status($result['status']) }}</strong>
                            <div class="imei">{{ $result['imei'] }}</div>
                            <p>{{ $result['message'] }}</p>

                            @if ($result['device'])
                                <div style="margin-top:14px;display:grid;gap:2px">
                                    <div class="record-row" style="border-top:0;padding-top:0">
                                        <span>الجهاز</span>
                                        <b>{{ $result['device']['brand'] }} {{ $result['device']['model'] }}</b>
                                    </div>
                                    @if (! empty($result['owner_name']))
                                        <div class="record-row">
                                            <span>اسم المالك</span>
                                            <b>{{ $result['owner_name'] }}</b>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endif

                    <p class="notice" style="margin-top:18px;margin-bottom:0">
                        الفحص لا يكشف رقم الهوية أو الهاتف، ويُسجَّل كل استعلام لمنع التخمين.
                    </p>
                </div>

                <div class="card check-card">
                    <h3>ماذا تعني النتيجة؟</h3>
                    <p class="muted small" style="margin-bottom:4px">أربع حالات فقط، بلا مصطلحات غامضة.</p>

                    <div class="legend">
                        <div class="legend-row">
                            <span class="badge clean">سجل نظيف</span>
                            <p>الجهاز مسجل، ولا يوجد عليه بلاغ سرقة نشط، ولا نقل ملكية جارٍ.</p>
                        </div>
                        <div class="legend-row">
                            <span class="badge pending_transfer">معلق</span>
                            <p>توجد معاملة نقل ملكية داخل فترة التعليق. انتظر اكتمالها قبل الدفع.</p>
                        </div>
                        <div class="legend-row">
                            <span class="badge stolen">مسروق</span>
                            <p>بلاغ سرقة نشط. امتنع عن الشراء وأبلغ الجهات المختصة فوراً.</p>
                        </div>
                        <div class="legend-row">
                            <span class="badge unregistered">غير مسجل</span>
                            <p>لا يوجد سجل ملكية لهذا الرقم في موثوق بعد. سجّله إن كان جهازك.</p>
                        </div>
                    </div>

                    <div class="aside-note" style="margin-top:16px">
                        <h3>سجّل جهازك قبل أن تحتاج إثباته</h3>
                        <p>التسجيل يفتح سجل ملكية باسمك، ويحميك عند البيع أو عند الإبلاغ عن سرقة.</p>
                        @guest
                            <a class="btn light small" href="{{ route('register') }}">ابدأ التسجيل</a>
                        @else
                            <a class="btn light small" href="{{ route('dashboard') }}">لوحة حسابي</a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section alt" id="how">
        <div class="container">
            <div class="section-index"><b>02</b> كيف تعمل المنصة</div>

            <div class="section-head" style="margin-top:0">
                <div>
                    <h2>ثلاث خطوات، وسجل لا يُنسى</h2>
                    <p class="muted" style="margin-top:6px">من التسجيل إلى النقل، كل خطوة موثّقة ومراجعة.</p>
                </div>
            </div>

            <ol class="process">
                <li data-reveal>
                    <span class="process-index">01</span>
                    <div>
                        <h3>تسجيل الجهاز باسمك</h3>
                        <p>ارفع وثيقة هويتك مرة واحدة، ثم سجّل الجهاز برقم IMEI. يُفتح سجل ملكية أول باسمك، ويظهر الجهاز في لوحتك.</p>
                    </div>
                </li>
                <li data-reveal>
                    <span class="process-index">02</span>
                    <div>
                        <h3>بيع بفترة تعليق محمية</h3>
                        <p>تبدأ عملية النقل ببيانات المشتري، ويبقى الجهاز معلقاً بين 24 و72 ساعة قابلة للإلغاء قبل أن يُكتمل النقل تلقائياً.</p>
                    </div>
                </li>
                <li data-reveal>
                    <span class="process-index">03</span>
                    <div>
                        <h3>حماية مستمرة بالبلاغات</h3>
                        <p>أي بلاغ سرقة نشط يمنع البيع والنقل فوراً، ويظهر تحذيراً واضحاً لكل من يفحص الجهاز قبل الشراء.</p>
                    </div>
                </li>
            </ol>
        </div>
    </section>

    <section class="section" id="roles">
        <div class="container">
            <div class="section-index"><b>03</b> لمن صُمّمت</div>

            <div class="section-head" style="margin-top:0">
                <div>
                    <h2>حساب لكل دور، وصلاحيات لا تتداخل</h2>
                    <p class="muted" style="margin-top:6px">لا يرى أحد ما لا يخصه، ولا يقرر إلا من يملك الصلاحية.</p>
                </div>
            </div>

            <div class="role-grid">
                <article class="role-card" data-reveal>
                    <span class="role-watermark" aria-hidden="true">01</span>
                    <span class="role-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="3.6"/><path d="M4.5 20a7.5 7.5 0 0 1 15 0"/></svg>
                    </span>
                    <h3>للأفراد</h3>
                    <p>سجّل أجهزتك، تابع سجل الملكية، وبِع بفترة تعليق تحميك من النزاعات المفاجئة.</p>
                </article>

                <article class="role-card" data-reveal>
                    <span class="role-watermark" aria-hidden="true">02</span>
                    <span class="role-icon" style="background:var(--warn-soft);color:var(--warn)" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 9h16l-1 11H5z"/><path d="M8 9V6a4 4 0 0 1 8 0v3"/></svg>
                    </span>
                    <h3>للمحلات</h3>
                    <p>ملف تجاري يُراجع من الجهة المختصة، ومخزون أجهزة موثّق وجاهز للبيع بثقة.</p>
                </article>

                <article class="role-card" data-reveal>
                    <span class="role-watermark" aria-hidden="true">03</span>
                    <span class="role-icon" style="background:var(--info-soft);color:var(--info)" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2.5 4.5 6v5.5c0 4.8 3.2 8.3 7.5 9.9 4.3-1.6 7.5-5.1 7.5-9.9V6z"/><path d="m9 11.8 2.1 2.1 4-4.2"/></svg>
                    </span>
                    <h3>للجهات المختصة</h3>
                    <p>مراجعة الهويات والمحلات، بلاغات السرقة، النزاعات، وسجل أي جهاز من لوحة واحدة.</p>
                </article>
            </div>

            <div class="cta-panel" data-reveal>
                <div>
                    <h2>سجّل جهازك قبل أن تحتاج إثبات ملكيته.</h2>
                    <p>سجل موثّق يسبق النزاع، والفحص العام يحمي المشتري قبل الدفع. التسجيل يحتاج وثيقة هويتك فقط.</p>
                </div>
                @guest
                    <a class="btn dark" href="{{ route('register') }}">
                        أنشئ حسابك الموثّق
                        <svg class="arrow" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
                    </a>
                @else
                    <a class="btn dark" href="{{ route('dashboard') }}">اذهب إلى لوحتي</a>
                @endguest
            </div>
        </div>
    </section>
@endsection
