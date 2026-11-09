# ربط MCP بقاعدة MySQL في Laragon

## ما تم إعداده

الملف `.mcp.json` في جذر مساحة العمل يعرّف خادم MCP باسم `laragon-mysql`:

```json
{
  "mcpServers": {
    "laragon-mysql": {
      "command": "npx",
      "args": ["-y", "@benborla29/mcp-server-mysql"],
      "env": {
        "MYSQL_HOST": "127.0.0.1",
        "MYSQL_PORT": "3306",
        "MYSQL_USER": "root",
        "MYSQL_PASS": "",
        "MYSQL_DB": "mawthoq",
        "ALLOW_INSERT_OPERATION": "false",
        "ALLOW_UPDATE_OPERATION": "false",
        "ALLOW_DELETE_OPERATION": "false"
      }
    }
  }
}
```

- الخادم هو نفس خادم MySQL 8.0.30 الذي يشغّله Laragon على المنفذ **3306**.
- الوصول للقراءة فقط: أي محاولة كتابة عبر MCP مرفوضة من الخادم نفسه.
- كلمة مرور root فارغة كما هي في تثبيت Laragon الحالي على هذا الجهاز. إن
  غيّرتها، عدّل `MYSQL_PASS` في الملف.

## المشروع يستخدم نفس الخادم

بعد هذا الإعداد، انتقل تطبيق Laravel بالكامل من النسخة المعزولة (3307) إلى
خادم Laragon:

| الإعداد | القيمة |
|---|---|
| `DB_HOST` | 127.0.0.1 |
| `DB_PORT` | 3306 |
| `DB_DATABASE` | `mawthoq` |
| قاعدة الاختبارات | `mawthoq_test` |

تم إنشاء القاعدتين وتشغيل `php artisan migrate:fresh --seed` ثم نجحت جميع
الاختبارات (56 اختباراً) على هذا الخادم.

## الاستخدام

1. شغّل MySQL من لوحة Laragon (أو تأكد أنه يعمل).
2. أعد تشغيل عميل MCP (أو نافذة المحادثة) ليقرأ `.mcp.json`.
3. اسأل عن الجداول أو نفّذ استعلامات قراءة، مثل:
   `SELECT status, COUNT(*) FROM devices GROUP BY status;`
4. إن لم يظهر الخادم، تحقق يدوياً:

```bash
npx -y @benborla29/mcp-server-mysql --help
mysql --protocol=TCP -h 127.0.0.1 -P 3306 -u root -e "SHOW TABLES FROM mawthoq;"
```

## ملاحظات أمان

- `.mcp.json` لا يحتوي أي أسرار إنتاج، فقط اتصال محلي بكلمة مرور فارغة.
- لا تُشغّل عمليات الكتابة عبر MCP على بيانات حقيقية؛ الأعلام الثلاثة مغلقة
  عمداً. عمليات الكتابة يجب أن تمر عبر كود التطبيق المختبر.
- النسخة المحلية السابقة على المنفذ 3307 ما زالت على القرص في `.localdb/`
  (مستثناة من git) ويمكن حذفها إن لم تعد لازمة.
