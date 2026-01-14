<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preload" as="image" href="/assets/bg.jpg">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>Life Style Project - Coaching e Desenvolvimento Pessoal</title>
    <style>
        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.4);
            z-index: 0;
        }

        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px rgba(255, 255, 255, 0.8) inset !important;
            -webkit-text-fill-color: #000000 !important;
            box-shadow: 0 0 0 1000px rgba(255, 255, 255, 0.8) inset !important;
            opacity: 0.8 !important;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-40%);
            }
        }

        .animate-bounce {
            animation: bounce 3s normal;
        }
    </style>

</head>

<body class="relative bg-[url('/assets/bg.jpg')] bg-cover bg-no-repeat bg-[position:70%_center] md:bg-top p-10 md:p-20 min-h-screen overflow-x-hidden">
    <header class="relative z-10 w-full flex justify-center md:justify-start">
        <img src="/assets/logo.png" alt="Logo Life Style Project" class="h-9 md:h-14 w-auto animate-bounce">
    </header>

    <main class="relative z-10">
        <?php require "views/{$view}.view.php"; ?>
    </main>

</body>

</html>