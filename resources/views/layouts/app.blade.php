<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Список задач')</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f7f7f9;
            color: #1f2937;
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            background: #fff;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.06);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            background: #f3f4f6;
            color: #111827;
            text-decoration: none;
            cursor: pointer;
        }
        .btn-primary {
            background: #2563eb;
            border-color: #2563eb;
            color: #fff;
        }
        .btn-danger {
            background: #dc2626;
            border-color: #dc2626;
            color: #fff;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            vertical-align: top;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 999px;
            font-size: 12px;
            background: #e5e7eb;
            white-space: nowrap;
        }
        .badge-new { background: #dbeafe; color: #1e40af; }
        .badge-in_progress { background: #fef3c7; color: #92400e; }
        .badge-done { background: #dcfce7; color: #166534; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; }
        input, textarea, select {
            width: 100%;
            padding: 8px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            box-sizing: border-box;
        }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .alert-success {
            margin-bottom: 16px;
            padding: 10px 12px;
            border-radius: 6px;
            background: #dcfce7;
            color: #166534;
        }
        .errors {
            margin-bottom: 16px;
            padding: 10px 12px;
            border-radius: 6px;
            background: #fee2e2;
            color: #991b1b;
        }
        .pagination { margin-top: 18px; }
        .filters {
            display: grid;
            grid-template-columns: 1fr 200px auto;
            gap: 8px;
            margin-bottom: 18px;
        }
        @media (max-width: 640px) {
            .container { margin: 16px; padding: 16px; }
            .header { flex-direction: column; align-items: flex-start; gap: 8px; }
            .filters { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="container">
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="errors">
            <strong>Проверьте форму:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>
</body>
</html>
