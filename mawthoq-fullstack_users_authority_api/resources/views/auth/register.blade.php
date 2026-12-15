@extends('layouts.app')

@section('title', 'إنشاء حساب')

@section('content')
    <div class="register-wrap">
        <div class="register-head">
            <span class="eyebrow">حساب جديد</span>
            <h1 style="margin-top:12px">أنشئ حسابك الموثّق في موثوق</h1>
            <p class="lead" style="margin:0">
                خطوة واحدة: بياناتك الأساسية، ثم صورة الهوية أو الإقامة أو الجواز مع رقمها.
                نطابق الرقم مع الصورة قبل اعتماد التوثيق، حتى يكون سجل الملكية باسم صاحبه الحقيقي.
            </p>
        </div>

        <div class="register-grid">
            <form class="card register-form" method="POST" action="{{ route('register') }}"
                  enctype="multipart/form-data" novalidate>
                @csrf

                <div class="form-section" style="margin-top:0;padding-top:0;border-top:0">
                    <h3><span class="step-chip">1</span> نوع الحساب</h3>
                    <p class="muted" style="margin-bottom:12px">اختر طريقة استخدامك للمنصة، ويمكنك إضافة محل لاحقاً.</p>

                    <div class="choice-grid">
                        <label class="choice">
                            <input type="radio" name="user_type" value="individual"
                                   @checked(old('user_type', 'individual') === 'individual')>
                            <span class="choice-body">
                                <span class="feature-icon" aria-hidden="true">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="3.6"/><path d="M4.5 20a7.5 7.5 0 0 1 15 0"/></svg>
                                </span>
                                <b>حساب فرد</b>
                                <span>لتسجيل أجهزتك، بيعها بأمان، وفحص الأجهزة قبل الشراء.</span>
                            </span>
                        </label>

                        <label class="choice">
                            <input type="radio" name="user_type" value="shop_owner"
                                   @checked(old('user_type') === 'shop_owner')>
                            <span class="choice-body">
                                <span class="feature-icon" aria-hidden="true">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 9h16l-1 11H5z"/><path d="M8 9V6a4 4 0 0 1 8 0v3"/></svg>
                                </span>
                                <b>حساب محل</b>
                                <span>لأصحاب متاجر الأجهزة، مع ملف تجاري يُعتمد من الجهة المختصة.</span>
                            </span>
                        </label>
                    </div>
                </div>

                <div class="form-section">
                    <h3><span class="step-chip">2</span> بيانات الحساب</h3>
                    <p class="muted" style="margin-bottom:12px">تُستخدم للدخول وللتواصل معك أثناء مراجعة الهوية.</p>

                    <div class="form-grid">
                        <div class="full">
                            <label class="field" for="full_name">الاسم الكامل كما في الهوية</label>
                            <input id="full_name" name="full_name" type="text" value="{{ old('full_name') }}"
                                   placeholder="الاسم الثلاثي" autocomplete="name" required>
                            @error('full_name')<div class="error-text">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label class="field" for="email">البريد الإلكتروني</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}"
                                   placeholder="name@example.com" autocomplete="email" required>
                            @error('email')<div class="error-text">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label class="field" for="phone_number">رقم الجوال</label>
                            <input id="phone_number" name="phone_number" type="text" value="{{ old('phone_number') }}"
                                   placeholder="05xxxxxxxx" inputmode="tel" autocomplete="tel" required>
                            @error('phone_number')<div class="error-text">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label class="field" for="password">كلمة المرور</label>
                            <input id="password" name="password" type="password" placeholder="8 أحرف على الأقل"
                                   autocomplete="new-password" required>
                            @error('password')<div class="error-text">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label class="field" for="password_confirmation">تأكيد كلمة المرور</label>
                            <input id="password_confirmation" name="password_confirmation" type="password"
                                   placeholder="أعد كتابة كلمة المرور" autocomplete="new-password" required>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px">
                        <h3 style="margin:0"><span class="step-chip">3</span> توثيق الهوية</h3>
                        <span class="badge pending">إلزامي</span>
                    </div>
                    <p class="muted" style="margin-bottom:14px">
                        نطلب صورة الوثيقة ورقمها معاً، ثم يتحقق موظف الجهة من أن الرقم مكتوب على الصورة نفسها.
                    </p>

                    <div class="form-grid">
                        <div>
                            <label class="field" for="identity_document_type">نوع الوثيقة</label>
                            <select id="identity_document_type" name="identity_document_type" required>
                                <option value="national_id" @selected(old('identity_document_type', 'national_id') === 'national_id')>هوية وطنية</option>
                                <option value="iqama" @selected(old('identity_document_type') === 'iqama')>إقامة</option>
                                <option value="passport" @selected(old('identity_document_type') === 'passport')>جواز سفر</option>
                            </select>
                            @error('identity_document_type')<div class="error-text">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label class="field" for="national_id_or_passport">رقم الوثيقة</label>
                            <input id="national_id_or_passport" name="national_id_or_passport" type="text"
                                   value="{{ old('national_id_or_passport') }}" placeholder="10 أرقام للهوية أو الإقامة"
                                   inputmode="numeric" maxlength="32" required>
                            <div class="help">اكتب الرقم كما يظهر على الوثيقة تماماً، دون مسافات.</div>
                            @error('national_id_or_passport')<div class="error-text">{{ $message }}</div>@enderror
                        </div>

                        <div class="full">
                            <label class="upload" id="upload-box" for="id_document">
                                <input id="id_document" name="id_document" type="file"
                                       accept="image/jpeg,image/png,image/webp,application/pdf" required>
                                <span class="upload-icon" aria-hidden="true">
                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 16V4"/><path d="m7 9 5-5 5 5"/><path d="M4 16v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3"/></svg>
                                </span>
                                <b>ارفع صورة واضحة للهوية أو الإقامة أو الجواز</b>
                                <span class="muted">JPG أو PNG أو WEBP أو PDF — بحد أقصى 5 ميجابايت</span>
                                <span class="upload-file" id="id_document_name">لم يتم اختيار ملف بعد</span>
                                <img class="upload-preview" id="id_document_preview" alt="معاينة الوثيقة" hidden>
                            </label>
                            <div class="help">
                                تأكد أن الصورة تُظهر الوجه والرقم بوضوح، وأن الرقم المدخل أعلاه هو نفسه المكتوب عليها.
                            </div>
                            @error('id_document')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <details class="shop-details" id="shop-details">
                    <summary>بيانات المحل — لحسابات المحلات فقط</summary>

                    <div class="form-grid" style="margin-top:14px">
                        <div>
                            <label class="field" for="shop_name">اسم المحل</label>
                            <input id="shop_name" name="shop[shop_name]" type="text" value="{{ old('shop.shop_name') }}"
                                   placeholder="اسم المتجر كما في السجل">
                            @error('shop.shop_name')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label class="field" for="shop_owner_name">اسم صاحب المحل</label>
                            <input id="shop_owner_name" name="shop[owner_name]" type="text" value="{{ old('shop.owner_name') }}"
                                   placeholder="الاسم كما في السجل التجاري">
                            @error('shop.owner_name')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label class="field" for="commercial_register_number">رقم السجل التجاري</label>
                            <input id="commercial_register_number" name="shop[commercial_register_number]" type="text"
                                   value="{{ old('shop.commercial_register_number') }}" placeholder="1010xxxxxx" inputmode="numeric">
                            @error('shop.commercial_register_number')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label class="field" for="shop_phone">هاتف المحل</label>
                            <input id="shop_phone" name="shop[phone]" type="text" value="{{ old('shop.phone') }}"
                                   placeholder="011xxxxxxx" inputmode="tel">
                            @error('shop.phone')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label class="field" for="shop_email">بريد المحل</label>
                            <input id="shop_email" name="shop[email]" type="email" value="{{ old('shop.email') }}"
                                   placeholder="shop@example.com">
                            @error('shop.email')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                        <div class="full">
                            <label class="upload" for="commercial_register_document">
                                <input id="commercial_register_document" name="shop[commercial_register_document]" type="file"
                                       accept="image/jpeg,image/png,image/webp,application/pdf">
                                <span class="upload-icon" aria-hidden="true">
                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 3h5v5"/><path d="M19 3 9 13"/><path d="M19 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h5"/></svg>
                                </span>
                                <b>ارفع صورة السجل التجاري</b>
                                <span class="muted">JPG أو PNG أو WEBP أو PDF — بحد أقصى 5 ميجابايت</span>
                                <span class="upload-file" id="commercial_register_name">لم يتم اختيار ملف بعد</span>
                            </label>
                            @error('shop.commercial_register_document')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </details>

                <label class="terms" style="margin-top:20px">
                    <input type="checkbox" name="terms" value="1" @checked(old('terms')) required>
                    <span>
                        أُقر بأن البيانات صحيحة، وأن رقم الوثيقة المدخل يطابق الصورة المرفقة، وأوافق على
                        مراجعة الوثيقة من الجهة المختصة لغرض توثيق الحساب فقط.
                    </span>
                </label>
                @error('terms')<div class="error-text">{{ $message }}</div>@enderror

                <div style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;margin-top:20px">
                    <button class="btn" type="submit">إنشاء الحساب وإرسال الوثيقة</button>
                    <span class="muted small">لديك حساب؟ <a href="{{ route('login') }}">تسجيل الدخول</a></span>
                </div>
            </form>

            <aside>
                <div class="card tight side-card">
                    <h3>ما الذي نطلبه؟</h3>
                    <ul class="side-list">
                        <li>صورة واضحة للهوية الوطنية أو الإقامة أو صفحة الجواز.</li>
                        <li>رقم الوثيقة نفسه مكتوباً في النموذج.</li>
                        <li>رقم جوال فعّال للتواصل عند الحاجة.</li>
                        <li>السجل التجاري فقط إذا كان الحساب لمحل.</li>
                    </ul>
                </div>

                <div class="card tight side-card">
                    <h3>ماذا يحدث بعد الإرسال؟</h3>
                    <div class="steps-mini">
                        <div>يُحفظ الملف على مساحة خاصة لا يمكن الوصول إليها إلا للجهة المختصة.</div>
                        <div>يراجع موظف الجهة الصورة ويقارن الرقم بها حرفياً.</div>
                        <div>يصلك تنبيه بالاعتماد أو الرفض مع سبب واضح وإمكانية إعادة الرفع.</div>
                    </div>
                </div>

                <div class="card tight side-card" style="background:var(--mint);border-color:var(--line);box-shadow:none">
                    <h3 style="font-size:13.5px">خصوصية الوثيقة</h3>
                    <p class="notice" style="margin:0">
                        لا تظهر صورة الهوية في الفحص العام ولا لأي مستخدم آخر، ولا تُستخدم إلا للتحقق من الهوية
                        ومطابقة الرقم.
                    </p>
                </div>
            </aside>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const input = document.getElementById('id_document');
            const box = document.getElementById('upload-box');
            const name = document.getElementById('id_document_name');
            const preview = document.getElementById('id_document_preview');

            if (!input) return;

            input.addEventListener('change', function () {
                const file = input.files && input.files[0];

                if (!file) return;

                name.textContent = file.name + ' — ' + (file.size / 1024 / 1024).toFixed(1) + ' ميجابايت';
                box.classList.add('has-file');

                if (file.type.indexOf('image/') === 0) {
                    preview.src = URL.createObjectURL(file);
                    preview.hidden = false;
                } else {
                    preview.hidden = true;
                }
            });

            const registerInput = document.getElementById('commercial_register_document');
            const registerName = document.getElementById('commercial_register_name');

            if (registerInput && registerName) {
                registerInput.addEventListener('change', function () {
                    const file = registerInput.files && registerInput.files[0];
                    if (!file) return;
                    registerName.textContent = file.name + ' — ' + (file.size / 1024 / 1024).toFixed(1) + ' ميجابايت';
                });
            }

            const shopDetails = document.getElementById('shop-details');

            function toggleShopDetails() {
                if (!shopDetails) return;

                const selected = document.querySelector('input[name="user_type"]:checked');
                const isShop = selected !== null && selected.value === 'shop_owner';

                shopDetails.hidden = !isShop;
                shopDetails.querySelectorAll('input, select, textarea').forEach(function (field) {
                    field.disabled = !isShop;
                });

                if (isShop) {
                    shopDetails.setAttribute('open', 'open');
                } else {
                    shopDetails.removeAttribute('open');
                }
            }

            document.querySelectorAll('input[name="user_type"]').forEach(function (radio) {
                radio.addEventListener('change', toggleShopDetails);
            });

            toggleShopDetails();
        })();
    </script>
@endpush
