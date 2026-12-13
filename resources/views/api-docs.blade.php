<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EduLearn Service API — OpenAPI / Swagger UI</title>
    <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5/swagger-ui.css">
    <style>
        body {
            margin: 0;
            background: #faf9f6;
            color: #18181b;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        .topbar-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 12px 24px;
            background: #ffffff;
            border-bottom: 1px solid rgba(24, 24, 27, 0.1);
        }
        .topbar-title {
            font-size: 15px;
            font-weight: 600;
            letter-spacing: -0.01em;
        }
        .topbar-links {
            display: flex;
            gap: 16px;
            font-size: 13px;
        }
        .topbar-links a {
            color: #0f766e;
            text-decoration: none;
            font-weight: 500;
        }
        .topbar-links a:hover {
            text-decoration: underline;
        }
        .swagger-ui .topbar {
            display: none;
        }
    </style>
</head>
<body>
    <header class="topbar-bar">
        <div class="topbar-title">EduLearn Service API — OpenAPI 3.0 Documentation</div>
        <nav class="topbar-links" aria-label="API navigation">
            <a href="/api-demo">Web Client Demo</a>
            <a href="/api/openapi.yaml" target="_blank" rel="noopener">Raw openapi.yaml</a>
            <a href="/api/v1/health" target="_blank" rel="noopener">Health Check</a>
        </nav>
    </header>
    <main id="swagger-ui"></main>

    <script src="https://unpkg.com/swagger-ui-dist@5/swagger-ui-bundle.js"></script>
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            window.ui = SwaggerUIBundle({
                url: '/api/openapi.yaml',
                dom_id: '#swagger-ui',
                deepLinking: true,
                persistAuthorization: true,
                displayRequestDuration: true,
                filter: true,
            });
        });
    </script>
</body>
</html>
