<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DSS SAW - Employee Performance</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --sidebar-bg: #212529;
            --sidebar-text: #adb5bd;
            --main-bg: #f8f9fa;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--main-bg);
            overflow-x: hidden;
        }
        #sidebar {
            min-width: 250px;
            max-width: 250px;
            background-color: var(--sidebar-bg);
            color: #fff;
            transition: all 0.3s;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            z-index: 1000;
        }
        #sidebar.active { margin-left: -250px; }
        #sidebar .sidebar-header { padding: 20px; background: #1a1e21; text-align: center; border-bottom: 1px solid #343a40; }
        #sidebar ul.components { padding: 20px 0; }
        #sidebar ul li a {
            padding: 12px 25px;
            display: block;
            color: var(--sidebar-text);
            text-decoration: none;
            transition: all 0.2s;
            font-size: 1.05rem;
        }
        #sidebar ul li a:hover, #sidebar ul li.active > a { color: #fff; background: var(--primary-color); }
        #sidebar ul li a i { margin-right: 12px; width: 22px; text-align: center; }
        #content {
            width: calc(100% - 250px);
            padding: 30px;
            margin-left: 250px;
            transition: all 0.3s;
        }
        .navbar { background: #fff; box-shadow: 0 2px 15px rgba(0,0,0,0.05); padding: 15px 30px; margin-bottom: 30px; border-radius: 10px; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); transition: transform 0.2s; margin-bottom: 25px; }
        .card:hover { transform: translateY(-3px); }
        .card-title { font-weight: 700; color: #333; }
        .btn-primary { border-radius: 8px; padding: 10px 20px; font-weight: 600; box-shadow: 0 3px 10px rgba(13,110,253,0.2); }
        .table { background: #fff; border-radius: 12px; overflow: hidden; }
        .table thead th { background-color: #f1f3f5; border-bottom: none; color: #495057; font-weight: 600; text-transform: uppercase; font-size: 0.85rem; padding: 15px; }
        .table tbody td { padding: 15px; vertical-align: middle; border-bottom: 1px solid #f1f3f5; }
        .table-hover tbody tr:hover { background-color: #f8f9fa; }
        .badge { padding: 6px 12px; border-radius: 6px; font-weight: 500; }
        @media (max-width: 991.98px) {
            #sidebar { margin-left: -250px; }
            #sidebar.active { margin-left: 0; }
            #content { width: 100%; margin-left: 0; }
        }
    </style>
</head>
<body>
    <div id="wrapper" class="d-flex w-100 h-100">
