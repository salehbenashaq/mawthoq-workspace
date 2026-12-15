<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>توثيق API — موثوق</title>
    <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5.17.14/swagger-ui.css">
    <style>
        body { margin: 0; background: #f6f4ed; font-family: Tahoma, Arial, sans-serif; }
        .docs-bar {
            display: flex; align-items: center; justify-content: space-between; gap: 16px;
            padding: 14px 22px; background: #123c32; color: #fff; flex-wrap: wrap;
        }
        .docs-bar a { color: #b9d8cd; text-decoration: none; font-size: 13px; }
        .docs-bar strong { font-size: 17px; }
        .docs-hint { color: #d8e7df; font-size: 12px; }
        .docs-shell { max-width: 1240px; margin: 0 auto; padding: 18px 14px 40px; }
        #swagger-ui { direction: ltr; background: #fff; border: 1px solid #e4dfd2; border-radius: 12px; padding: 8px 16px; }
    </style>
</head>
<body>
    <header class="docs-bar">
        <div>
            <strong>موثوق — توثيق API</strong>
            <div class="docs-hint">OpenAPI 3.0 · Laravel Sanctum · آخر تحديث يتزامن مع مسارات API</div>
        </div>
        <div>
            <a href="{{ route('home') }}">العودة إلى الموقع</a>
            &nbsp;·&nbsp;
            <a href="{{ route('docs.openapi') }}" target="_blank" rel="noopener">ملف OpenAPI JSON</a>
        </div>
    </header>

    <main class="docs-shell">
        <div id="swagger-ui">
            <noscript>يحتاج هذا التوثيق إلى JavaScript لعرض واجهة Swagger التفاعلية.</noscript>
        </div>
    </main>

    <script src="https://unpkg.com/swagger-ui-dist@5.17.14/swagger-ui-bundle.js"></script>
    <script>
        window.addEventListener('load', function () {
            if (typeof SwaggerUIBundle !== 'function') {
                document.getElementById('swagger-ui').textContent = 'تعذر تحميل واجهة Swagger. يمكنك قراءة ملف OpenAPI JSON مباشرة.';
                return;
            }

            SwaggerUIBundle({
                url: "{{ route('docs.openapi') }}",
                dom_id: '#swagger-ui',
                deepLinking: true,
                displayRequestDuration: true,
                persistAuthorization: true,
                filter: true,
                tryItOutEnabled: true,
                docExpansion: 'list',
                defaultModelsExpandDepth: 1,
                defaultModelExpandDepth: 1
            });
        });
    </script>
</body>
</html>
