<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Not Found | PawaDrive</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { display: flex; align-items: center; justify-content: center; min-height: 100vh; background: #f8fafc; }
        .error-page { text-align: center; padding: 40px; }
        .error-code { font-size: 120px; font-weight: 700; color: #94a3b8; line-height: 1; }
        .error-title { font-size: 24px; font-weight: 600; margin: 16px 0 8px; color: #1e293b; }
        .error-message { color: #64748b; font-size: 16px; margin-bottom: 32px; }
        .btn-home { display: inline-block; padding: 12px 32px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 8px; font-weight: 500; }
        .btn-home:hover { background: #1d4ed8; }
    </style>
</head>
<body>
    <div class="error-page">
        <div class="error-code">404</div>
        <div class="error-title">Page Not Found</div>
        <div class="error-message">The resource you're looking for doesn't exist.</div>
        <a href="{{ url('/') }}" class="btn-home">Return to Dashboard</a>
    </div>
</body>
</html>
