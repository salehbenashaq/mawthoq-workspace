@extends('layouts.app')

@section('title', 'إعادة رفع وثيقة الهوية')

@section('content')
    @php
        $status = $user->identity_status->value;
    @endphp

    <div class="register-wrap" style="max-width:760px">
        <div class="register-head">
            <span class="eyebrow">توثيق الهوية</span>
            <h1 style="margin-top:12px">إعادة رفع وثيقة الهوية</h1>
            <p class="lead" style="margin:0">
                حسابك موجود، لكن التوثيق لم يُعتمد بعد. ارفع صورة أوضح وتأكد أن الرقم الذي تكتبه
                هو نفسه المطبوع على الوثيقة، ثم يعود الطلب إلى قائمة المراجعة.
            </p>
        </div>

        @if ($status === 'rejected' && $user->identity_review_notes)
            <div class="flash error" role="alert" style="margin-bottom:16px">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg>
                <span>سبب الرفض السابق: {{ $user->identity_review_notes }}</span>
            </div>
        @endif

        <form class="card" method="POST" action="{{ route('identity.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-grid">
                <div>
                    <label class="field" for="identity_document_type">نوع الوثيقة</label>
                    <select id="identity_document_type" name="identity_document_type" required>
                        <option value="national_id" @selected(old('identity_document_type', $user->identity_document_type ?? 'national_id') === 'national_id')>هوية وطنية</option>
                        <option value="iqama" @selected(old('identity_document_type', $user->identity_document_type) === 'iqama')>إقامة</option>
                        <option value="passport" @selected(old('identity_document_type', $user->identity_document_type) === 'passport')>جواز سفر</option>
                    </select>
                    @error('identity_document_type')<div class="error-text">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label class="field" for="national_id_or_passport">رقم الوثيقة</label>
                    <input id="national_id_or_passport" name="national_id_or_passport" type="text"
                           value="{{ old('national_id_or_passport', $user->national_id_or_passport) }}"
                           inputmode="numeric" maxlength="32" required>
                    <div class="help">يُقارن هذا الرقم مع الصورة، فلا تكتب رقماً مختلفاً.</div>
                    @error('national_id_or_passport')<div class="error-text">{{ $message }}</div>@enderror
                </div>

                <div class="full">
                    <label class="upload" id="upload-box" for="id_document">
                        <input id="id_document" name="id_document" type="file"
                               accept="image/jpeg,image/png,image/webp,application/pdf" required>
                        <span class="upload-icon" aria-hidden="true">
                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 16V4"/><path d="m7 9 5-5 5 5"/><path d="M4 16v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3"/></svg>
                        </span>
                        <b>ارفع صورة واحدة واضحة للوجه والرقم</b>
                        <span class="muted">JPG أو PNG أو WEBP أو PDF — بحد أقصى 5 ميجابايت</span>
                        <span class="upload-file" id="id_document_name">لم يتم اختيار ملف بعد</span>
                        <img class="upload-preview" id="id_document_preview" alt="معاينة الوثيقة" hidden>
                    </label>
                    @error('id_document')<div class="error-text">{{ $message }}</div>@enderror
                </div>
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;margin-top:20px">
                <button class="btn" type="submit">إرسال للمراجعة</button>
                <a class="btn ghost" href="{{ route('dashboard') }}">رجوع إلى لوحتي</a>
            </div>
        </form>

        <div class="card flat" style="margin-top:16px;background:var(--mint);border-color:var(--line);box-shadow:none">
            <p class="notice" style="margin:0">
                وثيقتك السابقة تُحذف عند رفع الجديدة، ولا يظهر أي منهما للعامة أو لمستخدم آخر.
            </p>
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
        })();
    </script>
@endpush
