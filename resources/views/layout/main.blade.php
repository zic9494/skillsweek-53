<!DOCTYPE html>
<head>
    <meta charset="utf-8"/>
    <title>無人咖啡廳</title>
    <link href="/css/app.css" rel="stylesheet">
</head>
<body>
    @vite(['resources/js/sec.js'])
    <div id="times_up"></div>
    <main>
        @yield("main")
    </main>
</body>