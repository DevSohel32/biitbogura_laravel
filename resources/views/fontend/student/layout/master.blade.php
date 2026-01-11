<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>
      BIIT Student Dashboard - Bangladesh Institute of Information Technology
      Bogura
    </title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="" />
    <link
      href="css2?family=Poppins:wght@400;500;600;700&amp;family=Inter:wght@400;500;600&amp;family=Roboto:wght@400;500;600&amp;display=swap"
      rel="stylesheet"
    />
    <!-- Remix Icon -->
    <link href="{{ asset('dist-fontend/font/remixicon.css') }}" rel="stylesheet" />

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
<script src="{{ asset('dist-fontend/js/main.js') }}"></script>

</html>
