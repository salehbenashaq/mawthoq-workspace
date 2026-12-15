@extends('layouts.app')

@section('title', 'سجل الجهاز — '.$device->brand.' '.$device->model)

@section('content')
<div class="container narrow dashboard-wrap">
    <a class="back-link" href="{{ route('dashboard') }}#devices">العودة إلى لوحة حسابي</a>

    <div class="record-banner">
    <div class="page-head">
        <div>
            <span class="eyebrow">سجل الجهاز</span>
            <h1>{{ $device->brand }} {{ $device->model }}</h1>
            <div class="device-meta">
                <span class="badge {{ $device->status->value }}">{{ \App\Support\Labels::status($device->status->value) }}</span>
                <span class="mono">{{ $device->identifiers->first()?->identifier_value }}</span>
            </div>
        </div>
        <span class="badge plain">محفوظ في موثوق</span>
    </div>
    </div>

    @if ($device->activeTheftReport !== null)
        <div class="flash error" style="margin-bottom:18px">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3 3 20h18z"/><path d="M12 9v5M12 17h.01"/></svg>
            <span>هذا الجهاز عليه بلاغ سرقة نشط. لا يمكن نقل ملكيته حتى يُغلق البلاغ من الجهة المختصة.</span>
        </div>
    @endif

    <div class="grid two">
        <div class="card">
            <h2 style="font-size:19px">بيانات الجهاز</h2>
            <div class="record-rows">
                <div class="record-row"><span>IMEI</span><b class="mono">{{ $device->identifiers->first()?->identifier_value ?? '—' }}</b></div>
                <div class="record-row"><span>الماركة</span><b>{{ $device->brand }}</b></div>
                <div class="record-row"><span>الطراز</span><b>{{ $device->model }}</b></div>
                <div class="record-row"><span>اللون</span><b>{{ $device->color ?? 'غير محدد' }}</b></div>
                <div class="record-row"><span>تاريخ التسجيل</span><b>{{ $device->created_at?->format('Y-m-d') }}</b></div>
                <div class="record-row"><span>المالك الحالي</span><b>{{ $device->owner?->full_name ?? '—' }}</b></div>
            </div>
        </div>

        <div class="card">
            <h2 style="font-size:19px">سجل الملكية</h2>
            <p class="muted" style="margin-bottom:16px">كل فترة ملكية تُحفظ بترتيبها الزمني ولا تُحذف.</p>

            @if ($history->isEmpty())
                <div class="empty" style="padding:18px 0">
                    <b>لا يوجد سجل ملكية بعد</b>
                    <span>سيظهر أول مالك هنا بمجرد اكتمال تسجيل الجهاز.</span>
                </div>
            @else
                <ol class="timeline">
                    @foreach ($history as $entry)
                        <li @class(['current' => $entry->ended_at === null])>
                            <div class="timeline-head">
                                <b>{{ $entry->owner_full_name }}</b>
                                @if ($entry->ended_at === null)
                                    <span class="badge clean plain">المالك الحالي</span>
                                @endif
                            </div>
                            <time>
                                من {{ $entry->started_at?->format('Y-m-d') }}
                                @if ($entry->ended_at !== null)
                                    إلى {{ $entry->ended_at?->format('Y-m-d') }}
                                @endif
                            </time>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>
    </div>

    <div class="card" style="margin-top:18px">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px">
            <h2 style="font-size:19px;margin:0">معاملات هذا الجهاز</h2>
            <span class="badge plain">{{ $device->transactions->count() }}</span>
        </div>

        @if ($device->transactions->isEmpty())
            <div class="empty" style="padding:18px 0">
                <b>لا توجد معاملات بيع</b>
                <span>عند بيع الجهاز ستظهر هنا حالة فترة التعليق ووقت الإتمام.</span>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr><th>المشتري</th><th>الحالة</th><th>فترة التعليق</th><th>الإتمام</th></tr>
                    </thead>
                    <tbody>
                    @foreach ($device->transactions->sortByDesc('id') as $transaction)
                        <tr>
                            <td data-label="المشتري"><strong>{{ $transaction->buyer_full_name }}</strong></td>
                            <td data-label="الحالة"><span class="badge {{ $transaction->status->value }}">{{ \App\Support\Labels::status($transaction->status->value) }}</span></td>
                            <td class="muted" data-label="فترة التعليق">{{ $transaction->holding_expires_at?->format('Y-m-d H:i') ?? '—' }}</td>
                            <td class="muted" data-label="الإتمام">{{ $transaction->completed_at?->format('Y-m-d H:i') ?? '—' }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
