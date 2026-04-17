<?php
// Default values — override by setting $page_* before including
$page_title       = $page_title       ?? 'Wicaksana Digital - Service Laptop, Komputer & Solusi IT Terpercaya';
$page_description = $page_description ?? 'Wicaksana Digital: service laptop, komputer, harddisk & elektronik, jual beli laptop, instalasi jaringan, CCTV & pembuatan website. Berdiri 2023, dipercaya 80+ pelanggan.';
$page_keywords    = $page_keywords    ?? 'service laptop, service komputer, jual beli laptop, instalasi jaringan, CCTV, pembuatan website, IT borongan, wicaksana digital';
$page_canonical   = $page_canonical   ?? 'https://wicaksanadigital.com/';
$page_og_image    = $page_og_image    ?? 'https://wicaksanadigital.com/assets/img/og-image.jpg';
$base_url         = 'https://wicaksanadigital.com';
?>
<!DOCTYPE html>
<html lang="id" prefix="og: https://ogp.me/ns#">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Primary SEO -->
    <title><?= htmlspecialchars($page_title) ?></title>
    <meta name="description" content="<?= htmlspecialchars($page_description) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($page_keywords) ?>">
    <meta name="author" content="Wicaksana Digital">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= htmlspecialchars($page_canonical) ?>">

    <!-- Open Graph / Social -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= htmlspecialchars($page_canonical) ?>">
    <meta property="og:title" content="<?= htmlspecialchars($page_title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($page_description) ?>">
    <meta property="og:image" content="<?= htmlspecialchars($page_og_image) ?>">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="Wicaksana Digital">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($page_title) ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($page_description) ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($page_og_image) ?>">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="/assets/img/favicon.svg">
    <link rel="shortcut icon" href="/favicon.ico">

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50:  '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        },
                        accent: {
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">

    <!-- JSON-LD: LocalBusiness Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "@id": "<?= $base_url ?>/#business",
        "name": "Wicaksana Digital",
        "url": "<?= $base_url ?>",
        "logo": "<?= $base_url ?>/assets/img/logo.png",
        "image": "<?= $base_url ?>/assets/img/og-image.jpg",
        "description": "Toko IT terpercaya sejak 2023. Service laptop, komputer, harddisk, peralatan elektronik, jual beli laptop, instalasi jaringan, CCTV, dan pembuatan website. Dipercaya 80+ pelanggan.",
        "telephone": "+62895361262940",
        "email": "wicaksanadigital@gmail.com",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Graha Harapan Regency, Blok G3 No 3, Babelan Kota, Kec. Babelan",
            "addressLocality": "Kabupaten Bekasi",
            "addressRegion": "Jawa Barat",
            "postalCode": "17610",
            "addressCountry": "ID"
        },
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": "-7.XXXXXX",
            "longitude": "110.XXXXXX"
        },
        "openingHoursSpecification": [
            {
                "@type": "OpeningHoursSpecification",
                "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"],
                "opens": "08:00",
                "closes": "17:00"
            }
        ],
        "priceRange": "$$",
        "currenciesAccepted": "IDR",
        "paymentAccepted": "Cash, Transfer Bank",
        "hasOfferCatalog": {
            "@type": "OfferCatalog",
            "name": "Layanan Wicaksana Digital",
            "itemListElement": [
                {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Service Laptop & Komputer"}},
                {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Jual Beli Laptop Kantor"}},
                {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "IT Borongan"}},
                {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Instalasi Jaringan"}},
                {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Pemasangan CCTV"}},
                {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Pembuatan Website"}}
            ]
        }
    }
    </script>
</head>
<body class="font-sans text-gray-800 antialiased" style="background-color: #9cadc4;">
