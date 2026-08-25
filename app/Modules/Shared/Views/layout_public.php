<!DOCTYPE html>
<html lang="pt" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Primary Meta Tags -->
    <title><?php echo htmlspecialchars($title ?? "IMGD - Igreja Ministério da Graça de Deus | Matola, Moçambique"); ?>
    </title>
    <meta name="description"
        content="<?php echo htmlspecialchars($description ?? 'Igreja Ministério da Graça de Deus em Matola. Comunidade cristã, pregações, mensagens, eventos e ação social. Junte-se a nós!'); ?>">
    <meta name="keywords"
        content="igreja, Matola, Moçambique, cristão, pregação, Apóstolo Jeque, IMGD, Ministério da Graça de Deus">
    <meta name="google-site-verification" content="CgPpUhREoU4hbKrEnEmsO4coQxVutuBQzLYmmPIKvx4" />

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>">
    <meta property="og:title"
        content="<?php echo htmlspecialchars($title ?? "IMGD - Igreja Ministério da Graça de Deus"); ?>">
    <meta property="og:description"
        content="<?php echo htmlspecialchars($description ?? 'Igreja Ministério da Graça de Deus em Matola'); ?>">
    <meta property="og:image" content="/assets/img/logo.png">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title"
        content="<?php echo htmlspecialchars($title ?? "IMGD - Igreja Ministério da Graça de Deus"); ?>">
    <meta name="twitter:description"
        content="<?php echo htmlspecialchars($description ?? 'Igreja Ministério da Graça de Deus em Matola'); ?>">
    <meta name="twitter:image" content="/assets/img/logo.png">

    <!-- Canonical -->
    <link rel="canonical" href="<?php echo "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>">

    <!-- Schema.org -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "PlaceOfWorship",
        "name": "Igreja Ministério da Graça de Deus",
        "description": "Igreja cristã em Matola, Moçambique",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Av. Joaquim Chissano, nº 58",
            "addressLocality": "Matola",
            "addressRegion": "Maputo",
            "addressCountry": "MZ"
        },
        "url": "https://www.imgd.org.mz",
        "sameAs": [
            "https://web.facebook.com/www.imgdjeque.org.mz",
            "https://youtube.com/@imgdvideos",
            "https://www.instagram.com/apostolojeque"
        ]
    }
    </script>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/assets/img/logo.png">

    <!-- Preload -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" href="/assets/img/logo.webp" as="image">

    <!-- Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400;1,600&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&family=Space+Mono:wght@400;700&display=swap"
        rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="/assets/css/public.css">

    <!-- Tailwind (utility layer only, design via custom CSS) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Cormorant Garamond', 'Georgia', 'serif'],
                        body: ['DM Sans', 'system-ui', 'sans-serif'],
                        mono: ['Space Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-[#f8f6f2] text-[#1c1a12] min-h-screen flex flex-col">

    <!-- Header -->
    <?php include __DIR__ . '/partials/header.php'; ?>

    <!-- Main -->
    <main class="flex-grow">
        <?php echo $content ?? ''; ?>
    </main>

    <!-- Footer -->
    <?php include_once __DIR__ . '/partials/footer.php'; ?>

    <!-- Scripts (carregado antes do Alpine.js: define window.contactForm,
         que o Alpine precisa de encontrar já pronto quando arrancar) -->
    <script src="/assets/js/public.js" defer></script>

    <!-- Alpine.js -->
    <script src="https://unpkg.com/alpinejs@3.13.0/dist/cdn.min.js" defer></script>

    <!-- Swiper -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js" crossorigin="anonymous"></script>

    <!-- Nav scroll behavior inline -->
    <script>
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('main-nav');
            if (nav) {
                nav.classList.toggle('scrolled', window.scrollY > 60);
            }
        });
    </script>
</body>

</html>