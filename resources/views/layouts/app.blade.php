<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-site-verification" content="bWYqnYJtHyTiK8Vx6c_D3dH8030EwV7g4IePtb_XRRo" />

    <title>@yield('title', 'Technical India')</title>

    <script async src="https://www.googletagmanager.com/gtag/js?id=G-123ABC456D"></script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-SJTEGY9842"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-SJTEGY9842');
</script>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0A4DA2',
                        secondary: '#073B7A',
                    }
                }
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body{
            font-family:'Poppins',sans-serif;
            scroll-behavior:smooth;
        }

        .container-custom{
            max-width:1300px;
            margin:auto;
            padding-left:20px;
            padding-right:20px;
        }
    </style>
</head>

<body class="bg-white text-gray-800">

@include('partials.navbar')

<main class="pt-24">
    @yield('content')
</main>

@include('partials.footer')

<a href="https://wa.me/919999999999"
   target="_blank"
   class="fixed bottom-6 right-6 bg-green-500 text-white px-5 py-4 rounded-full shadow-2xl z-50">
   WhatsApp
</a>



</body>
</html>