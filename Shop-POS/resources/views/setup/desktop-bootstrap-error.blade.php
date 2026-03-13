<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Desktop Setup Error</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            color: #1f2933;
            margin: 0;
            padding: 2rem;
        }

        .panel {
            max-width: 720px;
            margin: 3rem auto;
            background: #fff;
            border: 1px solid #d9e2ec;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
        }

        h1 {
            margin-top: 0;
            font-size: 1.75rem;
        }

        p {
            line-height: 1.6;
        }

        code {
            display: block;
            margin-top: 1rem;
            padding: 0.75rem;
            background: #f5f7fb;
            border-radius: 8px;
            overflow-wrap: anywhere;
        }
    </style>
</head>
<body>
    <div class="panel">
        <h1>Desktop Setup Error</h1>
        <p>{{ $message }}</p>

        @if (!empty($error))
            <code>{{ $error }}</code>
        @endif
    </div>
</body>
</html>
