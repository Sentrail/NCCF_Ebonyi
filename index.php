<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NCCF Ebonyi State - One Big Family</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Chart.js for Impact Data -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts: Montserrat (Sans) & Merriweather (Serif for Quotes/Headings) -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Merriweather:ital,wght@0,300;0,700;1,400&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        nccf: {
                            green: '#16a34a',
                            darkGreen: '#15803d',
                            amber: '#d97706',
                            light: '#f8fafc',
                            slate: '#1e293b'
                        }
                    },
                    fontFamily: {
                        sans: ['Montserrat', 'sans-serif'],
                        serif: ['Merriweather', 'serif'],
                    }
                }
            }
        }
    </script>

    <style>
        /* SPA View Transitions */
        .page-view { display: none; opacity: 0; transition: opacity 0.4s ease-in-out; }
        .page-view.active { display: block; opacity: 1; }
        
        /* Navigation active state */
        .nav-link.active { border-bottom: 2px solid #d97706; color: #d97706; }
        
        /* Hero Slideshow Fade */
        .slide { position: absolute; inset: 0; opacity: 0; transition: opacity 1s ease-in-out; }
        .slide.active { opacity: 1; }

        /* Masonry Grid Simulation */
        .masonry-grid { column-count: 1; column-gap: 1.5rem; }
        @media (min-width: 640px) { .masonry-grid { column-count: 2; } }
        @media (min-width: 1024px) { .masonry-grid { column-count: 3; } }
        .masonry-item { break-inside: avoid; margin-bottom: 1.5rem; }
    </style>
</head>
<body class="bg-nccf-light text-nccf-slate font-sans antialiased flex flex-col min-h-screen">

    <script>
        // Centralized Configuration (Simulating config.php)
        const siteConfig = {
            chairman: {
                name: "Bro. Israel Fabian",
                title: "State Chairman",
                image: "https://placehold.co/400x500/16a34a/ffffff?text=State+Chairman",
                admonition: "Grace and peace be multiplied unto you, beloved corps members. As you step foot into Ebonyi, the 'Salt of the Nation', know that God has strategically positioned you here for a divine purpose. This Family House is your spiritual fortress, a place of refining, and a home where barracks discipline meets unconditional love. Embrace the process, serve with diligence, and let us build the Kingdom together."
            },
            secretary: {
                name: "Bro. Enukwuegu Glory",
                title: "State Secretary",
                image: "https://placehold.co/150x150/d97706/ffffff?text=Secretary",
                greeting: "Welcome to the Family! My office is dedicated to ensuring your administrative, spiritual, and physical welfare needs are meticulously met during your service year. Do not hesitate to reach out."
            },
            heroImages: [
                "https://placehold.co/800x600/15803d/ffffff?text=Worship+at+the+Lodge",
                "https://placehold.co/800x600/d97706/ffffff?text=Rural+Rugged+Medical+Outreach",
                "https://placehold.co/800x600/1e293b/ffffff?text=MDDD+Drama+Ministration"
            ]
        };
    </script>

    <!-- HEADER -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 md:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo & Brand -->
                <div class="flex items-center gap-3 cursor-pointer" onclick="navigateTo('home')">
                    <div class="w-12 h-12 bg-nccf-darkGreen text-white rounded-full flex items-center justify-center text-2xl shadow-lg">
                        <i class="fa-solid fa-cross"></i>
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold text-nccf-darkGreen font-serif tracking-tight">NCCF Ebonyi</h1>
                        <p class="text-xs font-semibold text-nccf-amber uppercase tracking-widest">One Big Family</p>
                    </div>
                </div>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex space-x-8 items-center">
                    <button onclick="navigateTo('home')" class="nav-link active font-semibold text-gray-600 hover:text-nccf-green transition py-2" data-target="home">Home</button>
                    <button onclick="navigateTo('lodge')" class="nav-link font-semibold text-gray-600 hover:text-nccf-green transition py-2" data-target="lodge">The Family House</button>
                    <button onclick="navigateTo('gallery')" class="nav-link font-semibold text-gray-600 hover:text-nccf-green transition py-2" data-target="gallery">Rural Rugged</button>
                    <button onclick="navigateTo('portal')" class="bg-nccf-amber hover:bg-yellow-600 text-white px-6 py-2.5 rounded-md font-bold shadow-md transition transform hover:-translate-y-0.5">Pay Capitation</button>
                </nav>

                <!-- Mobile Menu Button -->
                <button class="md:hidden text-2xl text-nccf-green" id="mobileMenuBtn">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Nav Menu -->
        <div id="mobileMenu" class="hidden bg-white border-t border-gray-100 px-4 py-4 space-y-4 shadow-lg absolute w-full left-0">
            <button onclick="navigateTo('home'); closeMobileMenu()" class="block w-full text-left font-semibold text-gray-700 py-2">Home</button>
            <button onclick="navigateTo('lodge'); closeMobileMenu()" class="block w-full text-left font-semibold text-gray-700 py-2">The Family House</button>
            <button onclick="navigateTo('gallery'); closeMobileMenu()" class="block w-full text-left font-semibold text-gray-700 py-2">Rural Rugged</button>
            <button onclick="navigateTo('portal'); closeMobileMenu()" class="block w-full text-center bg-nccf-amber text-white px-4 py-3 rounded-md font-bold mt-4">Pay Capitation</button>
        </div>
    </header>

    <!-- MAIN CONTENT AREA -->
    <main class="flex-grow">

        <!-- VIEW: HOME (index.php) -->
        <div id="home" class="page-view active">
            
            <!-- Hero Section -->
            <section class="relative bg-nccf-slate text-white overflow-hidden">
                <div class="absolute inset-0 z-0" id="heroSlideshow">
                    <!-- Slides injected via JS -->
                </div>
                <!-- Dark Overlay -->
                <div class="absolute inset-0 bg-black bg-opacity-70 z-10"></div>
                
                <div class="relative z-20 container mx-auto px-4 py-24 md:py-32 flex flex-col md:flex-row items-center">
                    <div class="w-full md:w-3/5 text-center md:text-left pr-0 md:pr-12">
                        <span class="inline-block py-1 px-3 rounded-full bg-nccf-green bg-opacity-20 text-nccf-green font-bold text-sm mb-4 border border-nccf-green">2026 Service Year</span>
                        <h2 class="text-4xl md:text-6xl font-serif font-bold mb-4 leading-tight">Welcome to the <span class="text-nccf-amber">Family House.</span></h2>
                        <p class="text-lg md:text-xl text-gray-300 mb-8 font-light max-w-2xl">Building the Kingdom in the Salt of the Nation. A place of refuge, spiritual growth, and rugged evangelism for Jesus Corpers in Ebonyi State.</p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                            <button onclick="navigateTo('lodge')" class="bg-nccf-green hover:bg-nccf-darkGreen text-white px-8 py-3.5 rounded-md font-bold shadow-lg transition flex items-center justify-center gap-2">
                                <i class="fa-solid fa-map-location-dot"></i> Locate the House
                            </button>
                            <button onclick="navigateTo('portal')" class="bg-transparent border-2 border-white hover:bg-white hover:text-nccf-slate text-white px-8 py-3.5 rounded-md font-bold transition">
                                Pay Capitation
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Executive Admonition (Chairman) -->
            <section class="py-20 bg-white">
                <div class="container mx-auto px-4 max-w-6xl">
                    <div class="flex flex-col md:flex-row items-center gap-12">
                        <!-- Left: Portrait -->
                        <div class="w-full md:w-1/3 relative">
                            <div class="absolute inset-0 bg-nccf-darkGreen transform translate-x-4 translate-y-4 rounded-lg"></div>
                            <img id="chairmanImage" src="" alt="State Chairman" class="relative z-10 rounded-lg shadow-xl w-full object-cover aspect-[4/5] border-4 border-white">
                            <div class="absolute -bottom-6 -left-6 z-20 bg-nccf-amber text-white p-4 rounded-lg shadow-lg">
                                <p class="font-bold text-xl font-serif" id="chairmanName">Name</p>
                                <p class="text-sm font-semibold uppercase tracking-wider" id="chairmanTitle">Title</p>
                            </div>
                        </div>
                        
                        <!-- Right: Admonition -->
                        <div class="w-full md:w-2/3 md:pl-10 mt-10 md:mt-0">
                            <i class="fa-solid fa-quote-left text-6xl text-gray-100 mb-6 block"></i>
                            <h3 class="text-3xl font-serif font-bold text-nccf-darkGreen mb-6 border-b-2 border-nccf-amber inline-block pb-2">Words of Admonition</h3>
                            <p id="chairmanText" class="text-xl leading-relaxed text-gray-700 font-serif italic border-l-4 border-gray-200 pl-6">
                                <!-- Injected via JS -->
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Executive Support (Secretary) -->
            <section class="py-12 bg-nccf-light border-y border-gray-200">
                <div class="container mx-auto px-4 max-w-4xl">
                    <div class="bg-white rounded-xl shadow-md p-6 md:p-8 flex flex-col md:flex-row items-center gap-6 border-t-4 border-nccf-darkGreen">
                        <img id="secImage" src="" alt="Secretary" class="w-24 h-24 rounded-full border-2 border-nccf-amber object-cover shadow-sm">
                        <div class="text-center md:text-left">
                            <h4 class="text-xl font-bold font-serif text-nccf-slate" id="secName">Name</h4>
                            <p class="text-nccf-darkGreen font-semibold text-sm mb-3 uppercase tracking-wide" id="secTitle">Title</p>
                            <p class="text-gray-600 italic" id="secGreeting">Greeting</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Units Showcase -->
            <section class="py-20 bg-white">
                <div class="container mx-auto px-4 max-w-6xl">
                    <div class="text-center mb-16">
                        <h3 class="text-3xl font-serif font-bold text-nccf-slate mb-4">Our Core Units</h3>
                        <p class="text-gray-600 max-w-2xl mx-auto">The operational arms that drive the vision of NCCF Ebonyi forward, ensuring smooth administration and profound spiritual impact.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <!-- MDDD -->
                        <div class="bg-nccf-light rounded-xl p-8 border border-gray-100 shadow-sm hover:shadow-xl transition transform hover:-translate-y-2 group">
                            <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-2xl mb-6 group-hover:bg-blue-600 group-hover:text-white transition">
                                <i class="fa-solid fa-music"></i>
                            </div>
                            <h4 class="text-xl font-bold font-serif mb-3">MDDD</h4>
                            <p class="text-gray-600 text-sm leading-relaxed">Music and Drama Directors. The vibrant spiritual engine leading the fellowship in high praises, deep worship, and impactful stage ministrations.</p>
                        </div>
                        
                        <!-- Transport -->
                        <div class="bg-nccf-light rounded-xl p-8 border border-gray-100 shadow-sm hover:shadow-xl transition transform hover:-translate-y-2 group">
                            <div class="w-16 h-16 bg-nccf-amber bg-opacity-20 text-nccf-amber rounded-full flex items-center justify-center text-2xl mb-6 group-hover:bg-nccf-amber group-hover:text-white transition">
                                <i class="fa-solid fa-bus"></i>
                            </div>
                            <h4 class="text-xl font-bold font-serif mb-3">Transport Unit</h4>
                            <p class="text-gray-600 text-sm leading-relaxed">The logistical backbone. Ensuring safe conveyance of corps members to the lodge, and navigating rugged terrains during our rural outreaches.</p>
                        </div>

                        <!-- Welfare -->
                        <div class="bg-nccf-light rounded-xl p-8 border border-gray-100 shadow-sm hover:shadow-xl transition transform hover:-translate-y-2 group">
                            <div class="w-16 h-16 bg-nccf-darkGreen bg-opacity-20 text-nccf-green rounded-full flex items-center justify-center text-2xl mb-6 group-hover:bg-nccf-green group-hover:text-white transition">
                                <i class="fa-solid fa-bowl-food"></i>
                            </div>
                            <h4 class="text-xl font-bold font-serif mb-3">Welfare Unit</h4>
                            <p class="text-gray-600 text-sm leading-relaxed">Demonstrating the love of Christ practically. Managing the lodge kitchen, ensuring hospitality, and catering to the physical needs of the brethren.</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <?php
$lgas = [
    ['name' => 'Ishielu',      'img' => 'assets/lga/Ishielu.png',      'left' => '41.5%', 'top' => '36.5%', 'w' => '18%', 'z' => 6],
    ['name' => 'Ohaukwu',      'img' => 'assets/lga/Ohaukwu.png',      'left' => '56%', 'top' => '27%', 'w' => '13.5%', 'z' => 7],
    ['name' => 'Ebonyi',       'img' => 'assets/lga/Ebonyi.png',       'left' => '62%', 'top' => '26%', 'w' => '11%', 'z' => 8],
    ['name' => 'Izzi',         'img' => 'assets/lga/Izzi.png',         'left' => '77%', 'top' => '25%', 'w' => '23%', 'z' => 9],
    ['name' => 'Abakaliki',    'img' => 'assets/lga/Abakaliki.png',    'left' => '72%', 'top' => '51%', 'w' => '30%', 'z' => 10],
    ['name' => 'Ezza North',   'img' => 'assets/lga/Ezza-North.png',   'left' => '53%', 'top' => '52.5%', 'w' => '14%', 'z' => 9],
    ['name' => 'Ezza South',   'img' => 'assets/lga/Ezza-South.png',   'left' => '56%', 'top' => '64.5%', 'w' => '20%', 'z' => 8],
    ['name' => 'Ikwo',         'img' => 'assets/lga/Ikwo.png',         'left' => '69%', 'top' => '68%', 'w' => '28%', 'z' => 7],
    ['name' => 'Onicha',       'img' => 'assets/lga/Onicha.png',       'left' => '46%', 'top' => '66%', 'w' => '24.5%', 'z' => 7],
    ['name' => 'Ohaozara',     'img' => 'assets/lga/Ohaozara.png',     'left' => '39.5%', 'top' => '76%', 'w' => '19%', 'z' => 6],
    ['name' => 'Ivo',          'img' => 'assets/lga/Ivo.png',          'left' => '28.5%', 'top' => '85%', 'w' => '15%', 'z' => 5],
    ['name' => 'Afikpo South', 'img' => 'assets/lga/Afikpo-South.png', 'left' => '41%', 'top' => '90%', 'w' => '15%', 'z' => 5],
    ['name' => 'Afikpo North', 'img' => 'assets/lga/Afikpo-North.png', 'left' => '50%', 'top' => '87%', 'w' => '10%', 'z' => 5],
];

$lgaDetails = [
    'Abakaliki' => [
        'title' => 'NCCF Abakaliki Lodge',
        'intro' => 'This page shows the NCCF presence in Abakaliki LGA. Replace this text with the real lodge summary, leadership and fellowship information.',
        'location' => 'Exact lodge address and directions for Abakaliki LGA.',
        'amenities' => ['Main hall', 'Prayer room', 'Kitchen', 'Water source', 'Restrooms'],
        'buildings' => ['Lodge building', 'Fellowship hall', 'Welfare area'],
        'facilities' => ['Bible study space', 'Counseling room', 'Visitors’ area'],
    ],
    'Afikpo North' => [
        'title' => 'NCCF Afikpo North Lodge',
        'intro' => 'This page shows the NCCF presence in Afikpo North. Replace with the real lodge details.',
        'location' => 'Exact lodge address and directions for Afikpo North LGA.',
        'amenities' => ['Main hall', 'Prayer room', 'Kitchen', 'Water source', 'Restrooms'],
        'buildings' => ['Lodge building', 'Fellowship hall', 'Welfare area'],
        'facilities' => ['Bible study space', 'Counseling room', 'Visitors’ area'],
    ],
    'Afikpo South' => [
        'title' => 'NCCF Afikpo South Lodge',
        'intro' => 'This page shows the NCCF presence in Afikpo South. Replace with the real lodge details.',
        'location' => 'Exact lodge address and directions for Afikpo South LGA.',
        'amenities' => ['Main hall', 'Prayer room', 'Kitchen', 'Water source', 'Restrooms'],
        'buildings' => ['Lodge building', 'Fellowship hall', 'Welfare area'],
        'facilities' => ['Bible study space', 'Counseling room', 'Visitors’ area'],
    ],
    'Ebonyi' => [
        'title' => 'NCCF Ebonyi Lodge',
        'intro' => 'This page shows the NCCF presence in Ebonyi LGA. Replace with the real lodge details.',
        'location' => 'Exact lodge address and directions for Ebonyi LGA.',
        'amenities' => ['Main hall', 'Prayer room', 'Kitchen', 'Water source', 'Restrooms'],
        'buildings' => ['Lodge building', 'Fellowship hall', 'Welfare area'],
        'facilities' => ['Bible study space', 'Counseling room', 'Visitors’ area'],
    ],
    'Ezza North' => [
        'title' => 'NCCF Ezza North Lodge',
        'intro' => 'This page shows the NCCF presence in Ezza North. Replace with the real lodge details.',
        'location' => 'Exact lodge address and directions for Ezza North LGA.',
        'amenities' => ['Main hall', 'Prayer room', 'Kitchen', 'Water source', 'Restrooms'],
        'buildings' => ['Lodge building', 'Fellowship hall', 'Welfare area'],
        'facilities' => ['Bible study space', 'Counseling room', 'Visitors’ area'],
    ],
    'Ezza South' => [
        'title' => 'NCCF Ezza South Lodge',
        'intro' => 'This page shows the NCCF presence in Ezza South. Replace with the real lodge details.',
        'location' => 'Exact lodge address and directions for Ezza South LGA.',
        'amenities' => ['Main hall', 'Prayer room', 'Kitchen', 'Water source', 'Restrooms'],
        'buildings' => ['Lodge building', 'Fellowship hall', 'Welfare area'],
        'facilities' => ['Bible study space', 'Counseling room', 'Visitors’ area'],
    ],
    'Ishielu' => [
        'title' => 'NCCF Ishielu Lodge',
        'intro' => 'This page shows the NCCF presence in Ishielu. Replace with the real lodge details.',
        'location' => 'Exact lodge address and directions for Ishielu LGA.',
        'amenities' => ['Main hall', 'Prayer room', 'Kitchen', 'Water source', 'Restrooms'],
        'buildings' => ['Lodge building', 'Fellowship hall', 'Welfare area'],
        'facilities' => ['Bible study space', 'Counseling room', 'Visitors’ area'],
    ],
    'Ikwo' => [
        'title' => 'NCCF Ikwo Lodge',
        'intro' => 'This page shows the NCCF presence in Ikwo. Replace with the real lodge details.',
        'location' => 'Exact lodge address and directions for Ikwo LGA.',
        'amenities' => ['Main hall', 'Prayer room', 'Kitchen', 'Water source', 'Restrooms'],
        'buildings' => ['Lodge building', 'Fellowship hall', 'Welfare area'],
        'facilities' => ['Bible study space', 'Counseling room', 'Visitors’ area'],
    ],
    'Ivo' => [
        'title' => 'NCCF Ivo Lodge',
        'intro' => 'This page shows the NCCF presence in Ivo. Replace with the real lodge details.',
        'location' => 'Exact lodge address and directions for Ivo LGA.',
        'amenities' => ['Main hall', 'Prayer room', 'Kitchen', 'Water source', 'Restrooms'],
        'buildings' => ['Lodge building', 'Fellowship hall', 'Welfare area'],
        'facilities' => ['Bible study space', 'Counseling room', 'Visitors’ area'],
    ],
    'Izzi' => [
        'title' => 'NCCF Izzi Lodge',
        'intro' => 'This page shows the NCCF presence in Izzi. Replace with the real lodge details.',
        'location' => 'Exact lodge address and directions for Izzi LGA.',
        'amenities' => ['Main hall', 'Prayer room', 'Kitchen', 'Water source', 'Restrooms'],
        'buildings' => ['Lodge building', 'Fellowship hall', 'Welfare area'],
        'facilities' => ['Bible study space', 'Counseling room', 'Visitors’ area'],
    ],
    'Ohaozara' => [
        'title' => 'NCCF Ohaozara Lodge',
        'intro' => 'This page shows the NCCF presence in Ohaozara. Replace with the real lodge details.',
        'location' => 'Exact lodge address and directions for Ohaozara LGA.',
        'amenities' => ['Main hall', 'Prayer room', 'Kitchen', 'Water source', 'Restrooms'],
        'buildings' => ['Lodge building', 'Fellowship hall', 'Welfare area'],
        'facilities' => ['Bible study space', 'Counseling room', 'Visitors’ area'],
    ],
    'Ohaukwu' => [
        'title' => 'NCCF Ohaukwu Lodge',
        'intro' => 'This page shows the NCCF presence in Ohaukwu. Replace with the real lodge details.',
        'location' => 'Exact lodge address and directions for Ohaukwu LGA.',
        'amenities' => ['Main hall', 'Prayer room', 'Kitchen', 'Water source', 'Restrooms'],
        'buildings' => ['Lodge building', 'Fellowship hall', 'Welfare area'],
        'facilities' => ['Bible study space', 'Counseling room', 'Visitors’ area'],
    ],
    'Onicha' => [
        'title' => 'NCCF Onicha Lodge',
        'intro' => 'This page shows the NCCF presence in Onicha. Replace with the real lodge details.',
        'location' => 'Exact lodge address and directions for Onicha LGA.',
        'amenities' => ['Main hall', 'Prayer room', 'Kitchen', 'Water source', 'Restrooms'],
        'buildings' => ['Lodge building', 'Fellowship hall', 'Welfare area'],
        'facilities' => ['Bible study space', 'Counseling room', 'Visitors’ area'],
    ],
];
?>

<!-- EBONYI LGA IMAGE MAP SECTION -->
<section id="ebonyi-lga-map" class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900">Ebonyi State NCCF Lodges</h2>
            <p class="mt-3 text-slate-600 max-w-2xl mx-auto">
                Click any Local Government Area to view detailed NCCF lodge information for that location.
            </p>
        </div>

        <div class="bg-white rounded-3xl shadow-xl p-8 md:p-3 border border-slate-200">
            <div class="relative mx-auto w-full max-w-xl aspect-[472/380] overflow-visible">
                <?php foreach ($lgas as $lga): ?>
                    <button
                        type="button"
                        class="absolute -translate-x-1/2 -translate-y-1/2 group focus:outline-none"
                        style="left: <?= htmlspecialchars($lga['left']) ?>; top: <?= htmlspecialchars($lga['top']) ?>; width: <?= htmlspecialchars($lga['w']) ?>; z-index: <?= (int)$lga['z'] ?>;"
                        data-lga="<?= htmlspecialchars($lga['name']) ?>"
                        onclick="openLgaModal('<?= htmlspecialchars($lga['name']) ?>')"
                    >
                        <img
                            src="<?= htmlspecialchars($lga['img']) ?>"
                            alt="<?= htmlspecialchars($lga['name']) ?> LGA"
                            class="w-full h-auto object-contain drop-shadow-sm transition-transform duration-200 group-hover:scale-[1.03]"
                        >
                    </button>
                <?php endforeach; ?>

                <div class="absolute left-1/2 bottom-0 -translate-x-1/2 translate-y-full pt-3 text-center">
                    <p class="text-sm md:text-base font-semibold text-slate-700">13 Local Government Areas</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MODAL -->
<div id="lgaModal" class="fixed inset-0 hidden z-50 overflow-y-auto">
    <div class="absolute inset-0 bg-slate-950/70" onclick="closeLgaModal()"></div>

    <div class="relative min-h-screen flex items-center justify-center px-4 py-10">
        <div class="w-full max-w-4xl bg-white rounded-3xl shadow-2xl overflow-hidden">
            <div class="flex items-start justify-between gap-4 p-6 md:p-8 border-b border-slate-200">
                <div>
                    <h3 id="modalTitle" class="text-2xl md:text-3xl font-bold text-slate-900"></h3>
                    <p id="modalLocation" class="mt-2 text-slate-600"></p>
                </div>
                <button
                    type="button"
                    onclick="closeLgaModal()"
                    class="shrink-0 inline-flex items-center justify-center w-10 h-10 rounded-full bg-slate-100 text-slate-700 hover:bg-slate-200"
                    aria-label="Close modal"
                >
                    ✕
                </button>
            </div>

            <div class="p-6 md:p-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div>
                    <h4 class="text-lg font-semibold text-slate-900">Overview</h4>
                    <p id="modalIntro" class="mt-3 text-slate-600 leading-7"></p>

                    <div class="mt-6">
                        <h4 class="text-lg font-semibold text-slate-900">Amenities</h4>
                        <ul id="modalAmenities" class="mt-3 space-y-2 text-slate-600"></ul>
                    </div>

                    <div class="mt-6">
                        <h4 class="text-lg font-semibold text-slate-900">Buildings</h4>
                        <ul id="modalBuildings" class="mt-3 space-y-2 text-slate-600"></ul>
                    </div>
                </div>

                <div>
                    <h4 class="text-lg font-semibold text-slate-900">Facilities and Services</h4>
                    <ul id="modalFacilities" class="mt-3 space-y-2 text-slate-600"></ul>

                    <div class="mt-6 rounded-2xl bg-slate-50 border border-slate-200 p-5">
                        <h4 class="text-lg font-semibold text-slate-900">Location Details</h4>
                        <p id="modalExtra" class="mt-3 text-slate-600 leading-7"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const lgaDetails = <?php echo json_encode($lgaDetails, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;

    function renderList(items) {
        return items.map(item => `<li class="flex items-start gap-2">
            <span class="mt-2 w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
            <span>${item}</span>
        </li>`).join('');
    }

    function openLgaModal(lgaName) {
        const data = lgaDetails[lgaName];
        if (!data) return;

        document.getElementById('modalTitle').textContent = data.title;
        document.getElementById('modalLocation').textContent = data.location;
        document.getElementById('modalIntro').textContent = data.intro;
        document.getElementById('modalAmenities').innerHTML = renderList(data.amenities || []);
        document.getElementById('modalBuildings').innerHTML = renderList(data.buildings || []);
        document.getElementById('modalFacilities').innerHTML = renderList(data.facilities || []);
        document.getElementById('modalExtra').textContent = data.location;

        document.getElementById('lgaModal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeLgaModal() {
        document.getElementById('lgaModal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeLgaModal();
    });
</script>

        <!-- VIEW: THE FAMILY HOUSE (lodge.php) -->
        <div id="lodge" class="page-view bg-white pb-20">
            <!-- Header Banner -->
            <div class="bg-nccf-darkGreen text-white py-16 border-b-4 border-nccf-amber">
                <div class="container mx-auto px-4 max-w-5xl text-center">
                    <h2 class="text-4xl font-serif font-bold mb-4">The Family House</h2>
                    <p class="text-xl text-green-100">Ntezi Abba, Abakaliki - A Home Away From Home</p>
                </div>
            </div>

            <div class="container mx-auto px-4 max-w-6xl mt-12 grid grid-cols-1 md:grid-cols-2 gap-12 items-start">
                
                <!-- Narrative Section -->
                <div class="space-y-8">
                    <div>
                        <h3 class="text-2xl font-bold font-serif text-nccf-slate flex items-center gap-2 mb-4">
                            <i class="fa-solid fa-fire text-nccf-amber"></i> The S.G. Elton Mandate
                        </h3>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            Decades ago, Pa S.G. Elton prophesied that a time would come when Nigerian youth, clad in the national service uniform, would carry the fire of revival to the remotest parts of this nation. NCCF Ebonyi stands as a direct, breathing fulfillment of that apostolic mandate.
                        </p>
                        <p class="text-gray-600 leading-relaxed">
                            We are not just a fellowship; we are an army. The Family House serves as our spiritual barracks where men and women are equipped before being deployed into the education, health, and rural sectors of Ebonyi State.
                        </p>
                    </div>

                    <div class="bg-nccf-light p-6 rounded-lg border border-gray-200 shadow-inner">
                        <h3 class="text-xl font-bold font-serif text-nccf-green mb-4">Barracks-Discipline Culture</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-3 text-gray-700">
                                <i class="fa-solid fa-check-circle text-nccf-green mt-1"></i>
                                <span><strong>Structured Routine:</strong> Mandatory morning devotions and scheduled fellowship hours to instill spiritual discipline.</span>
                            </li>
                            <li class="flex items-start gap-3 text-gray-700">
                                <i class="fa-solid fa-check-circle text-nccf-green mt-1"></i>
                                <span><strong>High Security & Safety:</strong> Secure perimeter with strict curfews, highly rated (4.8 stars) by past corps members.</span>
                            </li>
                            <li class="flex items-start gap-3 text-gray-700">
                                <i class="fa-solid fa-check-circle text-nccf-green mt-1"></i>
                                <span><strong>Military & NYSC Synergy:</strong> Excellent, respectful relationships with local military personnel and NYSC state officials.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Interactive Map Context -->
                <div>
                    <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                        <div class="p-6 bg-slate-50 border-b border-gray-100 flex justify-between items-center">
                            <div>
                                <h3 class="font-bold font-serif text-lg text-slate-800">Location & Amenities</h3>
                                <div class="flex items-center gap-1 text-yellow-500 text-sm mt-1">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-stroke"></i>
                                    <span class="text-gray-600 ml-1 font-semibold">4.8 Rating</span>
                                </div>
                            </div>
                            <i class="fa-solid fa-house-chimney text-3xl text-gray-300"></i>
                        </div>
                        
                        <!-- Map Placeholder / Embed Simulation -->
                        <div class="w-full h-64 bg-gray-200 relative">
                            <!-- In a real deployment, this is a Google Maps iframe -->
                            <img src="https://placehold.co/800x400/e2e8f0/64748b?text=Google+Maps+Embed:+Ntezi+Abba" alt="Map" class="w-full h-full object-cover">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <button class="bg-white text-nccf-slate font-bold py-2 px-6 rounded-full shadow-lg hover:text-nccf-green transition flex items-center gap-2" onclick="alert('Navigating to Google Maps: 83MQ+2HP, Ntezi Abba, Abakaliki')">
                                    <i class="fa-brands fa-google"></i> Open in Maps
                                </button>
                            </div>
                        </div>

                        <div class="p-6">
                            <h4 class="font-semibold text-gray-800 mb-3">Facility Highlights:</h4>
                            <div class="grid grid-cols-2 gap-4 text-sm text-gray-600">
                                <div class="flex items-center gap-2"><i class="fa-solid fa-wheelchair text-nccf-green"></i> Accessible Parking</div>
                                <div class="flex items-center gap-2"><i class="fa-solid fa-restroom text-nccf-green"></i> Clean Restrooms</div>
                                <div class="flex items-center gap-2"><i class="fa-solid fa-plug text-nccf-green"></i> Power Generator</div>
                                <div class="flex items-center gap-2"><i class="fa-solid fa-droplet text-nccf-green"></i> Running Water</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- VIEW: RURAL RUGGED GALLERY (gallery.php) -->
        <div id="gallery" class="page-view bg-nccf-light pb-20">
            <!-- Header Banner -->
            <div class="bg-nccf-slate text-white py-16">
                <div class="container mx-auto px-4 max-w-5xl text-center">
                    <h2 class="text-4xl font-serif font-bold mb-4">Rural Rugged Impact</h2>
                    <p class="text-xl text-gray-400">Taking Christ and Care to the Hinterlands of Ebonyi</p>
                </div>
            </div>

            <div class="container mx-auto px-4 max-w-6xl mt-12">
                
                <!-- Chart Section -->
                <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-200 mb-12 flex flex-col md:flex-row items-center gap-8">
                    <div class="w-full md:w-1/3">
                        <h3 class="text-2xl font-bold font-serif text-nccf-slate mb-3">Impact Metrics</h3>
                        <p class="text-gray-600 mb-4 text-sm">Through our medical unit and evangelism teams, we track the communities reached and lives touched. The growth signifies the expanding grace upon the fellowship.</p>
                        <div class="bg-green-50 text-nccf-darkGreen p-4 rounded-lg border border-green-100 font-semibold flex items-center justify-between">
                            <span>Total Treated (2024)</span>
                            <span class="text-2xl">1,500+</span>
                        </div>
                    </div>
                    <div class="w-full md:w-2/3">
                        <div class="chart-container">
                            <canvas id="impactChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Masonry Gallery Simulation (PHP Array Driven conceptually) -->
                <div class="masonry-grid" id="galleryContainer">
                    <!-- Gallery Items Injected via JS -->
                </div>

            </div>
        </div>

        <!-- VIEW: SECURE PORTAL (portal.php) -->
        <div id="portal" class="page-view bg-slate-50 pb-20">
            <div class="bg-nccf-green py-12">
                <div class="container mx-auto px-4 text-center">
                    <h2 class="text-3xl font-serif font-bold text-white mb-2">Secure Contribution Portal</h2>
                    <p class="text-green-100">"Bring ye all the tithes into the storehouse..."</p>
                </div>
            </div>

            <div class="container mx-auto px-4 mt-8 max-w-xl">
                <div class="bg-white rounded-xl shadow-xl border border-gray-200 overflow-hidden">
                    <div class="p-6 bg-gray-50 border-b border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-2 text-gray-700 font-semibold">
                            <i class="fa-solid fa-lock text-green-600"></i> Secure Checkout
                        </div>
                        <div class="flex gap-2 text-2xl text-gray-400">
                            <i class="fa-brands fa-cc-mastercard"></i>
                            <i class="fa-brands fa-cc-visa"></i>
                        </div>
                    </div>
                    
                    <div class="p-8">
                        <form id="paymentForm" class="space-y-5">
                            
                            <!-- Error Alert Container -->
                            <div id="formError" class="hidden bg-red-50 border-l-4 border-red-500 text-red-700 p-4 text-sm mb-4">
                                <p class="font-bold">Validation Error</p>
                                <p id="errorMessage">Invalid input.</p>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Full Name</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fa-solid fa-user text-gray-400"></i>
                                    </div>
                                    <input type="text" id="payName" required class="pl-10 w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-nccf-green focus:border-transparent outline-none transition" placeholder="e.g. John Doe">
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">NYSC State Code</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fa-solid fa-id-card text-gray-400"></i>
                                    </div>
                                    <input type="text" id="payCode" required class="pl-10 w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-nccf-green focus:border-transparent outline-none transition uppercase" placeholder="EB/23A/1234">
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Format: EB/XX[A-C]/XXXX (e.g., EB/23B/0567)</p>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Payment Type</label>
                                <div class="relative">
                                    <select id="payType" required class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-nccf-green focus:border-transparent outline-none transition appearance-none">
                                        <option value="" disabled selected>Select Contribution Type...</option>
                                        <option value="capitation">Capitation (1 Month Allowance)</option>
                                        <option value="tithe">Tithe</option>
                                        <option value="freewill">Freewill Offering</option>
                                        <option value="rural">Rural Rugged Donation</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Amount (NGN)</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-500 font-bold">
                                        ₦
                                    </div>
                                    <input type="number" id="payAmount" required min="100" class="pl-8 w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-nccf-green focus:border-transparent outline-none transition" placeholder="33000">
                                </div>
                            </div>

                            <button type="submit" id="submitBtn" class="w-full bg-nccf-green hover:bg-nccf-darkGreen text-white font-bold py-4 rounded-lg shadow-md transition transform hover:-translate-y-0.5 mt-6 flex justify-center items-center gap-2">
                                <i class="fa-solid fa-shield-halved"></i> Process Payment
                            </button>
                        </form>

                        <!-- Success Modal State -->
                        <div id="successState" class="hidden text-center py-8">
                            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fa-solid fa-check text-4xl text-nccf-green"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-800 mb-2">Payment Successful</h3>
                            <p class="text-gray-600 mb-6">Thank you for your contribution to the kingdom. A receipt has been sent to your registered email.</p>
                            <button onclick="resetForm()" class="text-nccf-green font-bold hover:underline">Make another payment</button>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-6 flex justify-center items-center gap-4 text-gray-400 text-sm">
                    <span><i class="fa-solid fa-lock"></i> 256-bit Encryption</span>
                    <span>|</span>
                    <span>Powered by Paystack API</span>
                </div>
            </div>
        </div>

    </main>

    <!-- FOOTER -->
    <footer class="bg-nccf-slate text-gray-300 py-12 border-t-4 border-nccf-darkGreen mt-auto">
        <div class="container mx-auto px-4 max-w-6xl grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 bg-white text-nccf-green rounded-full flex items-center justify-center font-bold">
                        <i class="fa-solid fa-cross"></i>
                    </div>
                    <h3 class="text-xl font-serif font-bold text-white">NCCF Ebonyi</h3>
                </div>
                <p class="text-sm text-gray-400 leading-relaxed mb-4">Building the Kingdom in the Salt of the Nation. One Big Family, under God, deployed for service.</p>
                <div class="flex gap-4">
                    <a href="#" class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center hover:bg-nccf-green transition"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center hover:bg-nccf-green transition"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#" class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center hover:bg-nccf-green transition"><i class="fa-brands fa-instagram"></i></a>
                </div>
            </div>
            
            <div>
                <h4 class="text-lg font-bold text-white mb-4 border-b border-gray-700 pb-2 inline-block">Quick Links</h4>
                <ul class="space-y-2 text-sm">
                    <li><button onclick="navigateTo('home')" class="hover:text-nccf-amber transition">Home</button></li>
                    <li><button onclick="navigateTo('lodge')" class="hover:text-nccf-amber transition">The Family House</button></li>
                    <li><button onclick="navigateTo('gallery')" class="hover:text-nccf-amber transition">Rural Rugged Impact</button></li>
                    <li><button onclick="navigateTo('portal')" class="hover:text-nccf-amber transition">Pay Capitation</button></li>
                </ul>
            </div>

            <div>
                <h4 class="text-lg font-bold text-white mb-4 border-b border-gray-700 pb-2 inline-block">Contact Us</h4>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-start gap-3">
                        <i class="fa-solid fa-location-dot mt-1 text-nccf-amber"></i>
                        <span>83MQ+2HP, Ntezi Abba,<br>Abakaliki 480106,<br>Ebonyi State, Nigeria</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-envelope text-nccf-amber"></i>
                        <span>info@nccfebonyi.org.ng</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="container mx-auto px-4 max-w-6xl mt-8 pt-8 border-t border-gray-700 text-center text-sm text-gray-500">
            &copy; 2026 Nigeria Christian Corpers' Fellowship, Ebonyi State. All Rights Reserved.
        </div>
    </footer>

    <!-- APPLICATION LOGIC -->
    <script>
        // --- Initialization & Data Population ---
        document.addEventListener('DOMContentLoaded', () => {
            // Populate Config Data
            document.getElementById('chairmanName').textContent = siteConfig.chairman.name;
            document.getElementById('chairmanTitle').textContent = siteConfig.chairman.title;
            document.getElementById('chairmanText').textContent = siteConfig.chairman.admonition;
            document.getElementById('chairmanImage').src = siteConfig.chairman.image;
            
            document.getElementById('secName').textContent = siteConfig.secretary.name;
            document.getElementById('secTitle').textContent = siteConfig.secretary.title;
            document.getElementById('secGreeting').textContent = siteConfig.secretary.greeting;
            document.getElementById('secImage').src = siteConfig.secretary.image;

            initHeroSlideshow();
            initGallery();
            initChart();
        });

        // --- SPA Routing Logic ---
        function navigateTo(targetId) {
            // Hide all views
            document.querySelectorAll('.page-view').forEach(el => el.classList.remove('active'));
            // Show target
            document.getElementById(targetId).classList.add('active');
            
            // Update nav active states (Desktop)
            document.querySelectorAll('.nav-link').forEach(el => {
                if(el.getAttribute('data-target') === targetId) {
                    el.classList.add('active');
                } else {
                    el.classList.remove('active');
                }
            });
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // --- Mobile Menu Toggle ---
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        function closeMobileMenu() {
            mobileMenu.classList.add('hidden');
        }

        // --- Hero Slideshow ---
        function initHeroSlideshow() {
            const container = document.getElementById('heroSlideshow');
            siteConfig.heroImages.forEach((src, index) => {
                const img = document.createElement('img');
                img.src = src;
                img.className = `slide w-full h-full object-cover ${index === 0 ? 'active' : ''}`;
                container.appendChild(img);
            });

            let currentSlide = 0;
            const slides = container.querySelectorAll('.slide');
            if(slides.length > 1) {
                setInterval(() => {
                    slides[currentSlide].classList.remove('active');
                    currentSlide = (currentSlide + 1) % slides.length;
                    slides[currentSlide].classList.add('active');
                }, 5000); // Change every 5 seconds
            }
        }

        // --- PHP Array-Driven Gallery Simulation ---
        function initGallery() {
            // Simulating a PHP associative array fetched from a database
            const galleryData = [
                { img: "https://placehold.co/600x800/16a34a/ffffff?text=Medical+Checkup", title: "Free Medical Checkups", desc: "Providing vital signs monitoring and malaria testing in Afikpo North." },
                { img: "https://placehold.co/600x400/d97706/ffffff?text=Drug+Dispensation", title: "Pharmacy Unit", desc: "Dispensing free prescribed medications to the elderly." },
                { img: "https://placehold.co/600x600/1e293b/ffffff?text=Open+Air+Crusade", title: "Evangelism", desc: "Evening open-air crusade bringing the message of salvation." },
                { img: "https://placehold.co/600x500/15803d/ffffff?text=Welfare+Distribution", title: "Relief Materials", desc: "Distributing clothing and food items to indigent families." },
                { img: "https://placehold.co/600x700/b45309/ffffff?text=Childrens+Ministry", title: "Children's Ministry", desc: "Engaging the kids with educational materials and Bible stories." }
            ];

            const container = document.getElementById('galleryContainer');
            galleryData.forEach(item => {
                const html = `
                    <div class="masonry-item bg-white rounded-xl shadow-md overflow-hidden border border-gray-100 group">
                        <div class="overflow-hidden">
                            <img src="${item.img}" alt="${item.title}" class="w-full h-auto transform group-hover:scale-105 transition duration-500">
                        </div>
                        <div class="p-5">
                            <h4 class="font-bold font-serif text-nccf-slate mb-2">${item.title}</h4>
                            <p class="text-sm text-gray-600">${item.desc}</p>
                        </div>
                    </div>
                `;
                container.innerHTML += html;
            });
        }

        // --- Chart.js Initialization ---
        function initChart() {
            const ctx = document.getElementById('impactChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['2021', '2022', '2023', '2024'],
                    datasets: [{
                        label: 'Villages Reached',
                        data: [3, 4, 6, 8],
                        borderColor: '#d97706', // Amber
                        backgroundColor: 'rgba(217, 119, 6, 0.1)',
                        borderWidth: 3,
                        pointBackgroundColor: '#16a34a',
                        pointRadius: 6,
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 2 } }
                    }
                }
            });
        }

        // --- Form Validation & Submission (Simulating PHP POST) ---
        const form = document.getElementById('paymentForm');
        const errorContainer = document.getElementById('formError');
        const errorMessage = document.getElementById('errorMessage');
        const successState = document.getElementById('successState');
        const submitBtn = document.getElementById('submitBtn');

        form.addEventListener('submit', (e) => {
            e.preventDefault(); // Prevent actual page reload
            errorContainer.classList.add('hidden');
            
            const stateCode = document.getElementById('payCode').value.trim();
            
            // Regex for EB/XX[A-C]/XXXX
            const codeRegex = /^EB\/\d{2}[A-C]\/\d{4}$/i;

            if (!codeRegex.test(stateCode)) {
                errorMessage.textContent = "Invalid State Code format. Please use the format EB/23A/1234.";
                errorContainer.classList.remove('hidden');
                return;
            }

            // Simulate Server Processing Delay
            submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Processing...';
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-75');

            setTimeout(() => {
                form.classList.add('hidden');
                successState.classList.remove('hidden');
                // Reset button state for future
                submitBtn.innerHTML = '<i class="fa-solid fa-shield-halved"></i> Process Payment';
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-75');
            }, 1500);
        });

        function resetForm() {
            form.reset();
            successState.classList.add('hidden');
            form.classList.remove('hidden');
        }
    </script>
</body>
</html>