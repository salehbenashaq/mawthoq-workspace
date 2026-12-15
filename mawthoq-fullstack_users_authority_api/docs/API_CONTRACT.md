# عقود واجهات API — منصة موثوق

المصادقة: `Authorization: Bearer <token>` من Laravel Sanctum.
كل الاستجابات JSON، والأخطاء: 401 غير مُصادق، 403 غير مصرح، 422 تحقق أو
قاعدة عمل، 429 تجاوز المعدل.

- `user_type`: `individual` | `shop_owner` | `authority_admin`
- `device.status`: `clean` | `stolen` | `pending_transfer`
- `transaction.status`: `pending` | `completed` | `cancelled` | `disputed`
- `theft_report.status`: `active` | `resolved` | `rejected`

> كل المسارات أدناه منفذة ومغطاة باختبارات.
>
> **التوثيق التفاعلي:** `/docs/api` (Swagger UI) و`/docs/openapi.json`
> (OpenAPI 3.0.3) — 33 مساراً و36 عملية.

---

## المصادقة

| الطريقة | المسار | الوصف |
|---|---|---|
| POST | `/api/register` | فرد أو محل؛ يعيد 201 مع `challenge_id` ويرسل رمز تأكيد الحساب |
| POST | `/api/register/verify` | `challenge_id`, `code`, `device_name?`؛ يعيد `{user, token, first_login}` |
| POST | `/api/register/resend` | `challenge_id`؛ إعادة إرسال رمز الحساب الجديد |
| POST | `/api/login` | `email`, `password`, `device_name?`؛ الحساب المؤكد يعيد `{user, token}` مباشرة، وغير المؤكد يعيد 202 مع تحدي تحقق |
| POST | `/api/logout` | يحذف التوكن الحالي |
| GET | `/api/profile` | الحساب + `shop` إن وُجد |
| POST | `/api/forgot-password` | `email`؛ يرسل رمز الاستعادة ويعيد رسالة موحّدة |
| POST | `/api/reset-password` | `email`, `code`, `password`, `password_confirmation` |

تسجيل محل (`multipart/form-data`):

```json
{
  "full_name": "محمد التميمي",
  "email": "shop@example.com",
  "password": "Secret1234",
  "password_confirmation": "Secret1234",
  "user_type": "shop_owner",
  "shop[shop_name]": "محل التميمي",
  "shop[owner_name]": "محمد التميمي",
  "shop[commercial_register_number]": "CR-100200",
  "shop[phone]": "0501111111",
  "shop[email]": "shop-contact@example.com",
  "shop[commercial_register_document]": "<file>"
}
```

`authority_admin` مرفوض في التسجيل العام دائماً (422).

### تأكيد الحساب الجديد

```json
POST /api/register
// 201
{ "data": { "challenge_id": 12, "email": "user@example.com", "expires_in": 600 } }

POST /api/register/verify
{ "challenge_id": 12, "code": "123456" }

// 200
{ "data": { "user": { }, "token": "<sanctum-token>", "first_login": true } }
```

- الحساب الجديد لا يدخل قبل تأكيد الرمز المرسل إلى بريده.
- بعد 5 محاولات خاطئة يجب طلب رمز جديد، والرمز يُستهلك مرة واحدة.
- الحساب المسجل المؤكد يدخل مباشرة عبر `POST /api/login` دون رمز.
- الحساب الجديد غير المؤكد لا يصله توكن من `/api/login`؛ يعيد 202 مع `challenge_id` ويجب تأكيد الرمز عبر `/api/register/verify`.

### استعادة كلمة المرور

```json
POST /api/forgot-password
{ "email": "user@example.com" }

POST /api/reset-password
{
  "email": "user@example.com",
  "code": "123456",
  "password": "NewSecret1234",
  "password_confirmation": "NewSecret1234"
}
```

- البريد الموجود وغير الموجود يعيدان نفس الاستجابة (200) لمنع كشف الحسابات.
- طلب متكرر خلال المهلة يعيد 429، والرمز صالح 10 دقائق ويُستهلك مرة واحدة.
- لا يعيد API أي توكن استعادة، ولا يفتح رمز الاستعادة جلسة تلقائياً.
- بعد النجاح تُحذف كل توكنات Sanctum، ويجب تسجيل الدخول من جديد.
- تسجيل حساب جديد يرسل بريداً ترحيبياً بالعربية؛ وتعطّل البريد لا يلغي الحساب.

---

## الأجهزة

| الطريقة | المسار | الوصف |
|---|---|---|
| GET | `/api/devices` | أجهزة المستخدم (صفحات 20) |
| POST | `/api/devices` | `imei`, `brand`, `model`, `color?` → 201 |
| GET | `/api/devices/{id}` | جهاز يملكه المستخدم أو أي جهاز للجهة المختصة |
| GET | `/api/devices/{id}/history` | سجل الملكية الكامل |

- IMEI: 15 رقماً + Luhn. التكرار → 422 `imei`.
- جهاز عليه بلاغ سرقة نشط → 422.
- جهاز مستخدم آخر → 403.
- في سجل الملكية يرى المالك رقم هويته فقط؛ أرقام المالكين السابقين محجوبة عنه ولا يراها إلا الجهة المختصة.
- لا يوجد حذف جهاز؛ السجل يُحفظ دائماً.

---

## الاستعلام العام

`POST /api/check-imei` — بلا حساب، 10 محاولات/دقيقة لكل IP.

```json
{ "imei": "490154203237518" }
```

| الحالة | المعنى |
|---|---|
| `clean` | مسجل بلا بلاغ نشط، مع `owner_name` مُقنّع |
| `stolen` | بلاغ سرقة نشط، بلا أي بيانات مالك |
| `pending_transfer` | نقل ملكية معلق |
| `unregistered` | غير مسجل |

لا يُعاد رقم الهوية أو الهاتف في أي حالة. كل استعلام يُسجَّل في `audit_logs`.

---

## معاملات البيع

| الطريقة | المسار | الوصف |
|---|---|---|
| GET | `/api/transactions?role=seller\|purchases\|all&status=` | قائمة المعاملات |
| POST | `/api/transactions` | بدء بيع (البائع فقط) |
| GET | `/api/transactions/{id}` | بائع/مشتري/جهة مختصة فقط |
| POST | `/api/transactions/{id}/cancel` | إلغاء معاملة معلقة |

```json
POST /api/transactions
{
  "device_id": 12,
  "buyer_full_name": "أحمد علي",
  "buyer_national_id_or_passport": "1088888888",
  "buyer_phone": "0501234567",
  "sale_price": 2500,
  "holding_hours": 48
}
```

- `holding_hours` بين 24 و72 (وإلا 422)، والافتراضي من `settings`.
- لا OTP، ولا حساب للمشتري، ولا موافقة إلكترونية (كما في الوثيقة).
- الجهاز يصبح `pending_transfer`، ولا يمكن بدء بيع ثانٍ (422).
- عند انتهاء المهلة تُنفّذ `transactions:complete-expired` النقل تلقائياً:
  يُغلق سجل الملكية السابق ويُفتح سجل للمشتري، ويصبح الجهاز `clean`.
- بلاغ سرقة نشط يمنع الإتمام (422) وتبقى المعاملة معلقة.
- إتمام المعاملة مرتين لا ينتج سجلين (`lockForUpdate` + فحص الحالة).

---

## بلاغات السرقة

| الطريقة | المسار | الوصف |
|---|---|---|
| GET | `/api/theft-reports` | بلاغات المستخدم |
| POST | `/api/theft-reports` | `device_id`, `incident_details`, `police_report_number?`, `evidence?` |
| GET | `/api/theft-reports/{id}` | المُبلّغ أو الجهة المختصة |

- المالك فقط يستطيع الإبلاغ (422 لغيره)، وبلاغ نشط واحد لكل جهاز.
- الجهاز يصبح `stolen` ويظهر كذلك في الفحص العام.

---

## المحلات

| الطريقة | المسار | الوصف |
|---|---|---|
| GET | `/api/shops/profile` | الملف التجاري (404 إن لم يوجد) |
| GET | `/api/shops/devices` | أجهزة المحل |

---

## الإشعارات

| الطريقة | المسار | الوصف |
|---|---|---|
| GET | `/api/notifications` | القائمة + `meta.unread` |
| PATCH | `/api/notifications/{id}/read` | تعليم كمقروء |

---

## الجهات المختصة (`auth:sanctum` + `user.type:authority_admin`)

| الطريقة | المسار | الوصف |
|---|---|---|
| GET | `/api/admin/dashboard` | الإحصائيات |
| GET | `/api/admin/transactions?status=` | كل المعاملات |
| POST | `/api/admin/transactions/{id}/dispute` | فتح نزاع |
| POST | `/api/admin/transactions/{id}/resolve-dispute` | `outcome=completed\|cancelled` |
| GET | `/api/admin/theft-reports?status=` | كل البلاغات |
| PATCH | `/api/admin/theft-reports/{id}/resolve` | `decision=resolved\|rejected` |
| GET | `/api/admin/users?user_type=&verified=&q=` | الحسابات + رقم الهوية |
| PATCH | `/api/admin/users/{id}/verify` | اعتماد/رفض الهوية: `decision=approved\|rejected` و`number_matches` (لا توثيق يدوي بدون اعتماد الهوية) |
| GET | `/api/admin/shops?status=` | ملفات المحلات |
| PATCH | `/api/admin/shops/{id}/review` | `decision=approved\|rejected` |
| GET | `/api/admin/devices/{imei}/history` | سجل كامل بالـ IMEI |

كل حساب غير إداري يحصل على 403، والزائر على 401.

---

## واجهات الموقع (Blade)

| الطريقة | المسار | الوصف |
|---|---|---|
| GET | `/` | الصفحة العامة + نموذج فحص IMEI |
| POST | `/check-imei` | نفس منطق الفحص العام |
| GET/POST | `/login` | دخول مباشر للحساب المسجل |
| GET/POST | `/login/verify` | تأكيد رمز الحساب الجديد وإتمام الجلسة (+ `/login/resend`) |
| GET/POST | `/forgot-password` | طلب رمز الاستعادة |
| GET/POST | `/reset-password` | تعيين كلمة المرور باستخدام الرمز |
| POST | `/logout` | خروج |
| GET | `/dashboard` | لوحة المستخدم؛ الأجهزة والمعاملات مرقمة 8 لكل صفحة |
| GET | `/authority` | لوحة الجهات المختصة |
| PATCH | `/authority/shops/{shop}/review` | اعتماد/رفض محل |
| PATCH | `/authority/theft-reports/{report}/resolve` | تأكيد/رفض بلاغ |
| POST | `/authority/transactions/{transaction}/dispute` | فتح نزاع |
| POST | `/authority/transactions/{transaction}/resolve-dispute` | حل النزاع |
| PATCH | `/authority/identities/{user}/review` | اعتماد/رفض هوية حساب |
| GET | `/docs/api` | توثيق API تفاعلي بـ Swagger UI |
| GET | `/docs/openapi.json` | عقد OpenAPI 3.0.3 |

---

## غير منفذ بعد

`DELETE /api/devices/{id}` (يحتاج ضوابط حفظ السجل)، وتوليد عقد PDF.
