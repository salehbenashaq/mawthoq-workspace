@extends('layouts.app')

@section('title', 'سجل جهاز — لوحة الجهات')

@section('content')
<div class="container narrow dashboard-wrap">
    <a class="back-link" href="{{ route('authority') }}">العودة إلى لوحة الجهات</a>

    <div class="record-banner">
    <div class="page-head">
        <div>
            <span class="eyebrow">إدارة المنصة</span>
            <h1>سجل جهاز</h1>
            <p class="muted">ابحث برقم IMEI لعرض المالك الحالي، سجل الملكية الكامل، والمعاملات والبلاغات المرتبطة بالجهاز.</p>
        </div>
        <span class="badge approved plain">بيانات محمية</span>
    </div>
    </div>

    <div class="card" style="margin-top:18px">
        <form class="lookup-form" method="GET" action="{{ route('authority.devices') }}">
            <div class="field-group">
                <label class="field" for="imei">رقم IMEI</label>
                <input id="imei" name="imei" type="text" inputmode="numeric" autocomplete="off"
                       placeholder="356938035643809" value="{{ $raw }}" required>
            </div>
            <button class="btn" type="submit">بحث في السجل</button>
        </form>
    </div>

    @if ($error !== null)
        <div class="flash error" style="margin-top:18px">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg>
            <span>{{ $error }}</span>
        </div>
    @endif

    @if ($searched && $device !== null)
        <div class="card" style="margin-top:18px">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:14px;flex-wrap:wrap">
                <div>
                    <h2 style="font-size:22px;margin-bottom:6px">{{ $device->brand }} {{ $device->model }}</h2>
                    <div class="device-meta">
                        <span class="badge {{ $device->status->value }}">{{ \App\Support\Labels::status($device->status->value) }}</span>
                        <span class="mono">{{ $normalized }}</span>
                    </div>
                </div>
                <span class="badge plain">سُجّل {{ $device->created_at?->format('Y-m-d') }}</span>
            </div>

            @if ($device->activeTheftReport !== null)
                <div class="flash error" style="margin:16px 0 0">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3 3 20h18z"/><path d="M12 9v5M12 17h.01"/></svg>
                    <span>بلاغ سرقة نشط — رقم البلاغ: {{ $device->activeTheftReport->police_report_number ?? 'غير مذكور' }}</span>
                </div>
            @endif

            <div class="record-rows" style="margin-top:16px">
                <div class="record-row"><span>المالك الحالي</span><b>{{ $device->owner?->full_name ?? '—' }}</b></div>
                @if ($device->owner !== null)
                    <div class="record-row"><span>رقم الهوية / الجواز</span><b class="mono">{{ $device->owner->national_id_or_passport ?? '—' }}</b></div>
                    <div class="record-row"><span>جوال المالك</span><b dir="ltr">{{ $device->owner->phone_number ?? '—' }}</b></div>
                @endif
                <div class="record-row"><span>اللون</span><b>{{ $device->color ?? 'غير محدد' }}</b></div>
            </div>
        </div>

        <div class="grid two" style="margin-top:18px">
            <div class="card">
                <h2 style="font-size:19px">سجل الملكية</h2>
                <p class="muted" style="margin-bottom:16px">كل فترة ملكية محفوظة ولا تُحذف.</p>

                @if ($device->ownershipHistory->isEmpty())
                    <div class="empty" style="padding:18px 0">
                        <b>لا يوجد سجل ملكية</b>
                        <span>لم تُسجَّل أي فترة ملكية لهذا الجهاز بعد.</span>
                    </div>
                @else
                    <ol class="timeline">
                        @foreach ($device->ownershipHistory as $entry)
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
                                @if ($entry->transaction_id !== null)
                                    <div class="muted small" style="margin-top:3px">عبر معاملة #{{ $entry->transaction_id }}</div>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                @endif
            </div>

            <div class="card">
                <h2 style="font-size:19px">المعاملات والبلاغات</h2>

                @if ($device->transactions->isEmpty())
                    <div class="empty" style="padding:18px 0">
                        <b>لا توجد معاملات</b>
                        <span>لم تُسجَّل أي معاملة بيع على هذا الجهاز.</span>
                    </div>
                @else
                    <div class="record-rows">
                        @foreach ($device->transactions->sortByDesc('id') as $transaction)
                            <div class="record-row">
                                <span>{{ $transaction->buyer_full_name ?? 'مشترٍ' }}</span>
                                <b>
                                    <span class="badge {{ $transaction->status->value }}">{{ \App\Support\Labels::status($transaction->status->value) }}</span>
                                </b>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if ($device->theftReports->isNotEmpty())
                    <div class="section-head" style="margin:22px 0 10px">
                        <h2 style="font-size:16px;margin:0">بلاغات السرقة</h2>
                    </div>
                    <div class="record-rows">
                        @foreach ($device->theftReports as $report)
                            <div class="record-row">
                                <span>{{ $report->created_at?->format('Y-m-d') }}</span>
                                <b><span class="badge {{ $report->status->value }}">{{ \App\Support\Labels::status($report->status->value) }}</span></b>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @elseif ($searched && $device === null)
        <div class="empty" style="margin-top:18px;background:var(--paper);border:1px solid var(--line);border-radius:var(--radius)">
            <b>لا يوجد جهاز بهذا الرقم</b>
            <span>تأكد من رقم IMEI، أو أن الجهاز لم يُسجَّل في موثوق بعد.</span>
        </div>
    @endif
</div>
@endsection
