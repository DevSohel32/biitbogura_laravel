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


<body class="flex h-screen bg-gray-50">
    @include('fontend.student.layout.sidebar')
    <main id="main-content" class="flex-1 flex flex-col transition-all duration-300 ml-[280px]">
        <div class="flex-1 overflow-y-auto">
            <!-- ============   header section ================ -->
            @include('fontend.student.layout.header')
            <!-- ============   header section end ================ -->
            <div class="flex-1 overflow-y-auto">
                  @yield('content')

            </div>
        </div>
    </main>
</body>
<!-- main script -->
<script src="script/main.js"></script>

</html>
