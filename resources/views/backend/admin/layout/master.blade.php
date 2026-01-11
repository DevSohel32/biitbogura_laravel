<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'BIIT Admin Dashboard')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
      <body class="min-h-screen bg-light">
        @include('backend.admin.layout.sidebar')
        @include('backend.admin.layout.nav')
       <main class="ml-64 pt-16">
          @yield('content')
        </main>
      </body>


    <span
      id="recharts_measurement_span"
      aria-hidden="true"
      style="
        position: absolute;
        top: -20000px;
        left: 0px;
        padding: 0px;
        margin: 0px;
        border: none;
        white-space: pre;
        font-size: 12px;
        letter-spacing: normal;
      "
      >0</span
    >

</html>
