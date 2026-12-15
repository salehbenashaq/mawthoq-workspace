@extends('layouts.app')

@section('title', 'لوحة الجهات المختصة')

@section('content')
<div class="container dashboard-wrap">
    <div class="authority-banner" style="margin-bottom:18px">
    <div class="page-head">
        <div>
            <span class="eyebrow" style="margin-bottom:8px">إدارة المنصة</span>
            <h1>لوحة الجهات المختصة</h1>
            <p class="muted">مراجعة ملفات المحلات، بلاغات السرقة، والمعاملات المعلقة. هذه المنطقة مخصصة للحسابات الإدارية فقط.</p>
        </div>
        <span class="badge approved plain">حساب إداري</span>
    </div>
    </div>

    @php
        $arrow = '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>';
    @endphp

    <div class="grid stats" style="gap:12px">
        <a class="stat" href="#accounts" title="الانتقال إلى أحدث الحسابات">
            <span class="stat-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="3.6"/><path d="M4.5 20a7.5 7.5 0 0 1 15 0"/></svg>
            </span>
            <b>{{ $stats['users'] }}</b><span class="stat-label">الحسابات</span>
            <span class="stat-cta">أحدث الحسابات {!! $arrow !!}</span>
        </a>
        <a class="stat" href="#device-record" title="فتح سجل جهاز بالـIMEI">
            <span class="stat-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="7" y="2" width="10" height="20" rx="2.5"/><path d="M11 18h2"/></svg>
            </span>
            <b>{{ $stats['devices'] }}</b><span class="stat-label">الأجهزة المسجلة</span>
            <span class="stat-cta">فتح سجل جهاز {!! $arrow !!}</span>
        </a>
        <a class="stat danger" href="#theft" title="الانتقال إلى بلاغات السرقة">
            <span class="stat-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3 3 20h18z"/><path d="M12 9v5M12 17h.01"/></svg>
            </span>
            <b>{{ $stats['stolen'] }}</b><span class="stat-label">أجهزة مسروقة</span>
            <span class="stat-cta">بلاغات السرقة {!! $arrow !!}</span>
        </a>
        <a class="stat warn" href="#transactions" title="الانتقال إلى المعاملات المعلقة">
            <span class="stat-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            </span>
            <b>{{ $stats['pending'] }}</b><span class="stat-label">معاملات قيد التعليق</span>
            <span class="stat-cta">مراجعة المعاملات {!! $arrow !!}</span>
        </a>
        <a class="stat warn" href="#transactions" title="الانتقال إلى النزاعات المفتوحة">
            <span class="stat-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3v18"/><path d="M4 7h16"/><path d="M6 7l-3 7h6zM18 7l-3 7h6z"/></svg>
            </span>
            <b>{{ $stats['disputed'] }}</b><span class="stat-label">نزاعات مفتوحة</span>
            <span class="stat-cta">مراجعة النزاعات {!! $arrow !!}</span>
        </a>
        <a class="stat warn" href="#identities" title="الانتقال إلى طلبات توثيق الهوية">
            <span class="stat-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2.5"/><circle cx="9" cy="11" r="2"/><path d="M6 16c.6-1.6 1.7-2.3 3-2.3s2.4.7 3 2.3"/><path d="M15 10h3M15 13h3"/></svg>
            </span>
            <b>{{ $stats['identity_pending'] }}</b><span class="stat-label">هويات قيد المراجعة</span>
            <span class="stat-cta">طلبات التوثيق {!! $arrow !!}</span>
        </a>
        <div class="stat blue static">
            <span class="stat-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l4 2"/></svg>
            </span>
            <b>{{ $stats['holding_hours'] }}</b><span class="stat-label">ساعات التعليق</span>
            <span class="stat-cta">سياسة المنصة</span>
        </div>
    </div>

    <div class="card anchor-target" style="margin-top:18px" id="device-record">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-wrap:wrap">
            <div>
                <h2 style="font-size:19px;margin-bottom:4px">سجل جهاز بالـIMEI</h2>
                <p class="muted" style="margin:0">اعرض المالك الحالي وسجل الملكية الكامل لأي جهاز مسجّل.</p>
            </div>
            <span class="badge plain">بحث مباشر</span>
        </div>
        <form class="lookup-form" method="GET" action="{{ route('authority.devices') }}">
            <div class="field-group">
                <label class="field" for="authority-imei">رقم IMEI</label>
                <input id="authority-imei" name="imei" type="text" inputmode="numeric" autocomplete="off"
                       placeholder="356938035643809" required>
            </div>
            <button class="btn" type="submit">فتح السجل</button>
        </form>
    </div>

    <div class="section-head anchor-target" id="identities">
        <div>
            <h2>طلبات توثيق الهوية</h2>
            <p class="muted">{{ $identities->count() }} طلب بانتظار مطابقة الرقم مع صورة الوثيقة.</p>
        </div>
        <span class="badge plain">مراجعة بشرية</span>
    </div>
    <div class="card">
        @if ($identities->isEmpty())
            <div class="empty">
                <span class="empty-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2.5"/><circle cx="9" cy="11" r="2"/><path d="M6 16c.6-1.6 1.7-2.3 3-2.3s2.4.7 3 2.3"/><path d="M15 10h3M15 13h3"/></svg>
                </span>
                <b>لا توجد هويات بانتظار المراجعة</b>
                <span>كل طلبات التوثيق تمت معالجتها. تظهر الطلبات الجديدة هنا فور التسجيل.</span>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr><th>الحساب</th><th>الوثيقة</th><th>الرقم المدخل</th><th>أُرسل في</th><th>القرار</th></tr>
                    </thead>
                    <tbody>
                    @foreach ($identities as $identity)
                        <tr>
                            <td data-label="الحساب">
                                <strong>{{ $identity->full_name }}</strong>
                                <div class="muted small">{{ $identity->email }}</div>
                            </td>
                            <td style="white-space:nowrap" data-label="الوثيقة">
                                <a class="doc-link" href="{{ route('identity.document', $identity) }}" target="_blank" rel="noopener">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M14 3h5v5"/><path d="M19 3 9 13"/><path d="M19 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h5"/></svg>
                                    عرض الصورة
                                </a>
                                <div class="muted small">{{ \App\Support\Labels::identityType($identity->identity_document_type) }}</div>
                            </td>
                            <td class="mono" style="color:var(--deep);font-weight:700" data-label="الرقم المدخل">{{ $identity->national_id_or_passport }}</td>
                            <td class="muted" data-label="أُرسل في">{{ $identity->identity_submitted_at?->format('Y-m-d H:i') }}</td>
                            <td style="min-width:340px" data-label="القرار">
                                <form class="review-form" method="POST" action="{{ route('authority.identities.review', $identity) }}">
                                    @csrf @method('PATCH')
                                    <div class="review-line">
                                        <select name="decision" aria-label="قرار الهوية">
                                            <option value="approved">اعتماد</option>
                                            <option value="rejected">رفض</option>
                                        </select>
                                        <label class="checkline">
                                            <input type="checkbox" name="number_matches" value="1">
                                            الرقم مطابق للصورة
                                        </label>
                                    </div>
                                    <div class="review-line">
                                        <input type="text" name="notes" placeholder="سبب الرفض (يظهر للمستخدم)" aria-label="ملاحظات">
                                        <button class="btn small" type="submit">حفظ القرار</button>
                                    </div>
                                    <p class="help">الاعتماد يتطلب تأشير «الرقم مطابق»، والرفض يتطلب كتابة السبب.</p>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="section-head">
        <div>
            <h2>قرارات التوثيق الأخيرة</h2>
            <p class="muted">ما حُفظ من اعتماد أو رفض، مع السبب المكتوب لصاحب الحساب.</p>
        </div>
        <span class="badge plain">سجل محفوظ</span>
    </div>
    <div class="card">
        @if ($identityDecisions->isEmpty())
            <div class="empty">
                <span class="empty-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 3h14v18l-7-4-7 4z"/><path d="m9 10 2 2 4-4"/></svg>
                </span>
                <b>لا توجد قرارات توثيق بعد</b>
                <span>بعد اعتماد أو رفض أي طلب سيظهر هنا قرارك مع سببه والتاريخ.</span>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr><th>الحساب</th><th>الرقم المدخل</th><th>القرار</th><th>السبب / الملاحظة</th><th>المراجع</th><th>الوثيقة</th></tr>
                    </thead>
                    <tbody>
                    @foreach ($identityDecisions as $decision)
                        @php
                            $approved = $decision->identity_status->value === 'verified';
                        @endphp
                        <tr>
                            <td data-label="الحساب">
                                <strong>{{ $decision->full_name }}</strong>
                                <div class="muted small">{{ $decision->email }}</div>
                            </td>
                            <td class="mono" data-label="الرقم المدخل">{{ $decision->national_id_or_passport ?? '—' }}</td>
                            <td data-label="القرار">
                                <div class="decision-cell">
                                    <span class="badge {{ $approved ? 'approved' : 'rejected' }}">
                                        {{ $approved ? 'معتمد' : 'مرفوض' }}
                                    </span>
                                    @if ($decision->is_verified)
                                        <span class="muted small">الحساب موثّق</span>
                                    @endif
                                </div>
                            </td>
                            <td data-label="السبب">
                                <div class="decision-note">
                                    @if (filled($decision->identity_review_notes))
                                        <b>{{ $approved ? 'ملاحظة' : 'سبب الرفض' }}:</b> {{ $decision->identity_review_notes }}
                                    @else
                                        {{ $approved ? 'اعتُمد الرقم بعد مطابقته مع صورة الوثيقة.' : 'لم يُكتب سبب.' }}
                                    @endif
                                </div>
                            </td>
                            <td class="muted small" data-label="المراجع" style="white-space:nowrap">
                                {{ $decision->identityReviewer?->full_name ?? 'حساب إداري' }}
                                <div>{{ $decision->identity_reviewed_at?->format('Y-m-d H:i') }}</div>
                            </td>
                            <td data-label="الوثيقة">
                                @if ($decision->id_document_path)
                                    <a class="doc-link" href="{{ route('identity.document', $decision) }}" target="_blank" rel="noopener">عرض</a>
                                @else
                                    <span class="muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="section-head">
        <div>
            <h2>ملفات المحلات قيد المراجعة</h2>
            <p class="muted">{{ $shops->count() }} ملف بانتظار قرار.</p>
        </div>
    </div>
    <div class="card">
        @if ($shops->isEmpty())
            <div class="empty">
                <span class="empty-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 9h16l-1 11H5z"/><path d="M8 9V6a4 4 0 0 1 8 0v3"/></svg>
                </span>
                <b>لا توجد ملفات بانتظار الاعتماد</b>
                <span>ستظهر هنا ملفات المحلات الجديدة فور تسجيلها.</span>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr><th>المحل</th><th>المالك</th><th>السجل التجاري</th><th>الطلب</th></tr>
                    </thead>
                    <tbody>
                    @foreach ($shops as $shop)
                        <tr>
                            <td data-label="المحل"><strong>{{ $shop->shop_name }}</strong></td>
                            <td data-label="المالك">
                                {{ $shop->owner_name }}
                                <div class="muted small">{{ $shop->user?->email }}</div>
                            </td>
                            <td class="mono" data-label="السجل التجاري">{{ $shop->commercial_register_number }}</td>
                            <td style="white-space:nowrap" data-label="الإجراء">
                                <form class="inline" method="POST" action="{{ route('authority.shops.review', $shop) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="decision" value="approved">
                                    <button class="btn small" type="submit">اعتماد</button>
                                </form>
                                <form class="inline" method="POST" action="{{ route('authority.shops.review', $shop) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="decision" value="rejected">
                                    <button class="btn small danger" type="submit">رفض</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="section-head anchor-target" id="theft">
        <div>
            <h2>بلاغات السرقة النشطة</h2>
            <p class="muted">{{ $reports->count() }} بلاغ يحتاج قراراً.</p>
        </div>
    </div>
    <div class="card">
        @if ($reports->isEmpty())
            <div class="empty">
                <span class="empty-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3 3 20h18z"/><path d="M12 9v5M12 17h.01"/></svg>
                </span>
                <b>لا توجد بلاغات نشطة</b>
                <span>أي بلاغ سرقة جديد سيظهر هنا للمراجعة.</span>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr><th>الجهاز</th><th>التفاصيل</th><th>رقم المحضر</th><th>القرار</th></tr>
                    </thead>
                    <tbody>
                    @foreach ($reports as $report)
                        <tr>
                            <td data-label="الجهاز"><strong>{{ $report->device?->brand }} {{ $report->device?->model }}</strong></td>
                            <td style="max-width:300px" data-label="التفاصيل">{{ \Illuminate\Support\Str::limit($report->incident_details, 90) }}</td>
                            <td class="mono" data-label="رقم المحضر">{{ $report->police_report_number ?? '—' }}</td>
                            <td style="min-width:300px" data-label="الإجراء">
                                <form method="POST" action="{{ route('authority.theft.resolve', $report) }}">
                                    @csrf @method('PATCH')
                                    <div class="form-row">
                                        <select name="decision" aria-label="قرار البلاغ">
                                            <option value="resolved">تأكيد السرقة</option>
                                            <option value="rejected">رفض البلاغ</option>
                                        </select>
                                        <input type="text" name="notes" placeholder="ملاحظات (اختياري)" aria-label="ملاحظات">
                                        <button class="btn small" type="submit">تنفيذ</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="section-head anchor-target" id="transactions">
        <div>
            <h2>المعاملات المعلقة والنزاعات</h2>
            <p class="muted">{{ $transactions->count() }} معاملة تحتاج مراجعة.</p>
        </div>
    </div>
    <div class="card">
        @if ($transactions->isEmpty())
            <div class="empty">
                <span class="empty-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 8h13l-3-3"/><path d="M20 16H7l3 3"/></svg>
                </span>
                <b>لا توجد معاملات تحتاج مراجعة</b>
                <span>المعاملات المعلقة والنزاعات ستظهر هنا.</span>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr><th>الجهاز</th><th>المشتري</th><th>الحالة</th><th>نهاية التعليق</th><th>إجراء</th></tr>
                    </thead>
                    <tbody>
                    @foreach ($transactions as $transaction)
                        <tr>
                            <td data-label="الجهاز"><strong>{{ $transaction->device?->brand }} {{ $transaction->device?->model }}</strong></td>
                            <td data-label="المشتري">{{ $transaction->buyer_full_name }}</td>
                            <td data-label="الحالة"><span class="badge {{ $transaction->status->value }}">{{ \App\Support\Labels::status($transaction->status->value) }}</span></td>
                            <td class="muted" data-label="نهاية التعليق">{{ $transaction->holding_expires_at?->format('Y-m-d H:i') }}</td>
                            <td style="min-width:280px" data-label="الإجراء">
                                @if ($transaction->status->value === 'pending')
                                    <form class="inline" method="POST" action="{{ route('authority.transactions.dispute', $transaction) }}">
                                        @csrf
                                        <button class="btn small danger" type="submit">فتح نزاع</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('authority.transactions.resolve', $transaction) }}">
                                        @csrf
                                        <div class="form-row">
                                            <select name="outcome" aria-label="قرار النزاع">
                                                <option value="completed">إتمام النقل</option>
                                                <option value="cancelled">إلغاء المعاملة</option>
                                            </select>
                                            <input type="text" name="notes" placeholder="سبب القرار" aria-label="سبب القرار">
                                            <button class="btn small" type="submit">حفظ</button>
                                        </div>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="section-head anchor-target" id="accounts">
        <div>
            <h2>أحدث الحسابات</h2>
            <p class="muted">
                آخر 10 حسابات مسجلة. معتمد {{ $stats['users_verified'] }} من {{ $stats['users'] }} حساباً.
            </p>
        </div>
    </div>
    <div class="card">
        @if ($accounts->isEmpty())
            <div class="empty">
                <span class="empty-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="3.6"/><path d="M4.5 20a7.5 7.5 0 0 1 15 0"/></svg>
                </span>
                <b>لا توجد حسابات بعد</b>
                <span>ستظهر هنا آخر الحسابات المسجلة في المنصة.</span>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr><th>الاسم</th><th>البريد</th><th>النوع</th><th>التوثيق</th><th>إجراء</th></tr>
                    </thead>
                    <tbody>
                    @foreach ($accounts as $account)
                        @php
                            $identity = ($account->identity_status ?? \App\Enums\IdentityStatus::Unsubmitted)->value;
                            $approved = $identity === 'verified';
                        @endphp
                        <tr>
                            <td data-label="الاسم"><strong>{{ $account->full_name }}</strong></td>
                            <td class="muted" data-label="البريد">{{ $account->email }}</td>
                            <td data-label="النوع">{{ \App\Support\Labels::userType($account->user_type->value) }}</td>
                            <td data-label="التوثيق">
                                <span class="badge {{ $approved ? 'approved' : 'unregistered' }}">{{ $approved ? 'معتمد' : 'غير معتمد' }}</span>
                            </td>
                            <td data-label="إجراء">
                                @if ($identity === 'pending')
                                    <a class="btn small ghost" href="#identities">مراجعة الطلب</a>
                                @elseif ($approved)
                                    <span class="muted small">✓ لا إجراء مطلوب</span>
                                @elseif ($identity === 'rejected')
                                    <span class="muted small">بانتظار إعادة رفع الوثيقة</span>
                                @elseif ($identity === 'unsubmitted')
                                    <span class="muted small">لم تُرفع الهوية بعد</span>
                                @else
                                    <span class="muted small">لا إجراء مطلوب</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
