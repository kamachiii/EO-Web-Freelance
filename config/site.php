<?php

/*
 * Data situs yang jarang berubah.
 * Teks berasal dari klien. Jangan menambah klaim, angka, nama klien,
 * testimoni, atau sertifikasi yang tidak berasal dari klien.
 * Konten yang akan dikelola klien (layanan, segmen, banner) tersimpan di database.
 */
return [

    'name' => 'MR Global Events & Solutions',

    'headline' => 'Push Your Limits, Build Your Team',

    'subheadline' => 'Mitra profesional terpercaya untuk penyelenggaraan Corporate Outbound, Team Building, Adventure Experience, & MICE yang energik dan berdampak nyata.',

    'whatsapp' => [
        'number' => '6285771239861',
        'display' => '+62 8577-123-9861',
        'default_message' => 'Halo, saya ingin berkonsultasi mengenai acara yang saya rencanakan.',
    ],

    // Email sudah dikonfirmasi klien.
    'email' => 'mrayaglobal@gmail.com',

    // Basecamp di Bogor; alamat lengkap belum ada dari klien.
    'basecamp' => 'Bogor',

    'service_areas' => [
        'Bogor',
        'Puncak',
        'Jabodetabek',
        'Sukabumi',
        'Bandung',
        'Seluruh Indonesia',
    ],

    // Area ditampilkan bertingkat, bukan daftar datar yang saling tumpang tindih.
    'service_area_groups' => [
        ['label' => 'Basis operasional', 'areas' => ['Bogor & Puncak']],
        ['label' => 'Jangkauan rutin', 'areas' => ['Jabodetabek', 'Sukabumi', 'Bandung']],
        ['label' => 'Skala nasional', 'areas' => ['Seluruh Indonesia']],
    ],

    'service_area_summary' => 'Berbasis di Bogor & Puncak. Acara dapat digelar di Jabodetabek, Sukabumi, Bandung, dan seluruh Indonesia sesuai kebutuhan Anda.',

    'supporting_summary' => 'Tenda, videotron, backdrop dan photobooth, hiburan, MUA, merchandise, konsumsi, dan dokumentasi.',

    'target_clients' => [
        'Perusahaan Swasta',
        'Instansi Pemerintah',
        'Komunitas & Organisasi',
        'Universitas',
        'Sekolah',
    ],

    /*
     * Foto stok sementara sampai foto klien tersedia.
     * Banner di database tetap menang atas nilai ini, sehingga klien bisa
     * mengganti foto hero dari dashboard di Fase 3.
     */
    // Foto: Dwi Rizqi F, Pexels 35529785 (Jawa Barat). Lisensi Pexels, gratis komersial, tanpa wajib kredit.
    'hero_image' => [
        'desktop' => 'images/hero/hero-desktop.webp',
        'mobile' => 'images/hero/hero-mobile.webp',
        'alt' => 'Ilustrasi dua pendaki saling membantu menapaki jalur batang bambu di hutan lebat.',
        'width' => 960,
        'height' => 800,
        'mobile_width' => 900,
        'mobile_height' => 514,
    ],

    'service_images' => [
        // Foto: Ivu Visual, Pexels 40338267 (lokasi tidak tertera di Pexels; fotografer memotret di Jawa Timur).
        'outbound-fun-games-team-building' => [
            'file' => 'images/services/outbound-fun-games-team-building.webp',
            'variants' => [480, 720],
            'alt' => 'Ilustrasi tiga peserta berjalan kompak di atas bakiak panjang dalam permainan tim di lapangan rumput.',
        ],
        // Foto: Dio Hasbi Saniskoro, Pexels 3280130 (Jawa Barat).
        'capacity-building' => [
            'file' => 'images/services/capacity-building.webp',
            'variants' => [480, 720],
            'alt' => 'Ilustrasi sekelompok peserta menumpuk tangan bersama sebagai tanda kekompakan tim.',
        ],
        // Foto: Thérésa Hedges, Pexels 6379672 (lokasi tidak tertera; tanpa orang di foto).
        'inflatable-games' => [
            'file' => 'images/services/inflatable-games.webp',
            'variants' => [480, 720],
            'alt' => 'Ilustrasi seluncuran balon tiup berwarna biru, kuning, dan merah muda dengan menara istana.',
        ],
        // Foto: Dwi Rizqi F, Pexels 35529784 (Jawa Barat).
        'amazing-race-treasure-hunt' => [
            'file' => 'images/services/amazing-race-treasure-hunt.webp',
            'variants' => [480, 720],
            'alt' => 'Ilustrasi rombongan peserta menyeberangi jembatan besi di tengah hutan.',
        ],
        // Foto: Nurul Sakinah Ridwan, Pexels 35875316 (Jawa Barat, Gunung Papandayan).
        'trekking-hiking' => [
            'file' => 'images/services/trekking-hiking.webp',
            'variants' => [480, 720],
            'alt' => 'Ilustrasi rombongan pendaki berjalan di jalur batu berkabut menuju puncak gunung.',
        ],
        // Foto: Manula Adventure, Pexels 17468708 (Yogyakarta).
        'extreme-water-adventure' => [
            'file' => 'images/services/extreme-water-adventure.webp',
            'variants' => [480, 720],
            'alt' => 'Ilustrasi peserta rafting mengacungkan dayung di perahu biru saat melewati jeram.',
        ],
        // Foto: Tom Fisk, Pexels 3941292 (Banten).
        'special-program-custom-event-mice' => [
            'file' => 'images/services/special-program-custom-event-mice.webp',
            'variants' => [480, 720],
            'alt' => 'Ilustrasi kerumunan penonton menikmati acara panggung di malam hari.',
        ],
    ],

    'og_image' => [
        'file' => 'images/og/og-default.jpg',
        'width' => 1200,
        'height' => 630,
    ],

    'about' => [
        // Arti nama merek. Klien meminta pendefinisian "Mitra Raya" di halaman Tentang.
        'name_meaning' => 'MR dalam MR Global Events & Solutions adalah singkatan dari Mitra Raya.',

        // Intro memakai "Mitra Raya Global Events & Solutions" tanpa "PT".
        // Frasa "di bawah naungan PT Mitra Raya Global" tidak dipakai sampai
        // klien mengonfirmasi badan hukum.
        'intro' => [
            'Mitra Raya Global Events & Solutions hadir sebagai perusahaan event organizer (full-service) terpercaya yang siap menangani berbagai kebutuhan acara Anda: mulai dari corporate gathering, outbound, team building, hingga MICE berskala nasional.',
            'Kami percaya bahwa sebuah acara yang sukses tidak hanya diukur dari kemeriahannya di atas kertas, melainkan dari kejujuran, transparansi, dan eksekusi yang bisa diandalkan. Lebih dari sekadar menyelenggarakan acara, kami berkomitmen untuk menghadirkan pengalaman berkesan yang tertata, aman, dan sesuai tujuan Anda.',
        ],
    ],

    'vision' => 'Menjadi perusahaan Event Organizer pilihan utama yang jujur, terpercaya, dan profesional melalui penyelenggaraan event berstandar tinggi.',

    'mission' => [
        [
            'title' => 'Integritas & Kejujuran',
            'text' => 'Menjalankan setiap kerja sama, perencanaan anggaran, dan operasional acara dengan prinsip transparansi penuh dan kejujuran kepada klien maupun vendor.',
        ],
        [
            'title' => 'Solusi Menyeluruh (Full-Service)',
            'text' => 'Menyediakan layanan terpadu dari A sampai Z, mulai dari konsep program, pengelolaan lapangan, logistik, konsumsi, merchandise, hingga dokumentasi secara profesional.',
        ],
        [
            'title' => 'Standar Keamanan & Kualitas',
            'text' => 'Mengutamakan keselamatan dan kenyamanan peserta melalui pengelolaan program adventure dan outbound yang terstruktur serta didukung oleh tim berpengalaman.',
        ],
    ],

    // Tiga pilar "Mengapa Memilih Kami".
    'pillars' => [
        [
            'title' => 'Personnel',
            'text' => 'Didukung oleh tim, fasilitator, game master, dan kru lapangan berpengalaman yang ahli dalam mengelola dinamika kelompok dan keselamatan peserta.',
        ],
        [
            'title' => 'Program',
            'text' => 'Konsep kegiatan yang fleksibel dan dapat disesuaikan, mulai dari outbound, team building, fun games, offroad, rafting, hingga MICE korporat.',
        ],
        [
            'title' => 'Prices',
            'text' => 'Estimasi biaya transparan dan kompetitif yang disusun mengikuti kebutuhan, jumlah peserta, fasilitas, serta anggaran perusahaan Anda.',
        ],
    ],

    // Judul dan deskripsi meta tiap halaman.
    'seo' => [
        'home' => [
            'title' => 'MR Global Events & Solutions | Outbound & Team Building Bogor',
            'description' => 'Event organizer outbound, team building, adventure, dan MICE. Berbasis di Bogor & Puncak; acara dapat digelar di Jabodetabek, Sukabumi, Bandung, dan seluruh Indonesia.',
        ],
        'about' => [
            'title' => 'Tentang Kami | MR Global Events & Solutions',
            'description' => 'Siapa kami, visi, dan misi MR Global Events & Solutions, event organizer full-service untuk acara perusahaan, instansi, komunitas, dan sekolah.',
        ],
        'services' => [
            'title' => 'Layanan Outbound & Team Building Bogor | MR Global',
            'description' => 'Outbound, team building, capacity building, inflatable games, amazing race, trekking, water adventure, hingga MICE. Minta penawaran.',
        ],
        'supporting_services' => [
            'title' => 'Layanan Pendukung Acara | MR Global Events & Solutions',
            'description' => 'Tenda dan alat pesta, videotron, backdrop dan photobooth, hiburan, MUA, merchandise, konsumsi, dan dokumentasi untuk melengkapi acara Anda.',
        ],
        'contact' => [
            'title' => 'Kontak dan Konsultasi Gratis | MR Global Events & Solutions',
            'description' => 'Konsultasi gratis via WhatsApp, atau kirim pesan untuk meminta penawaran acara perusahaan, instansi, komunitas, dan sekolah.',
        ],
        'gallery' => [
            'title' => 'Galeri Foto Kegiatan | MR Global Events & Solutions',
            'description' => 'Foto dokumentasi kegiatan outbound, team building, adventure, dan MICE bersama MR Global Events & Solutions.',
        ],
        'portfolio' => [
            'title' => 'Portofolio Event | MR Global Events & Solutions',
            'description' => 'Dokumentasi dan cerita event yang ditangani MR Global Events & Solutions, dari outbound dan team building hingga MICE.',
        ],
        'posts' => [
            'title' => 'Artikel dan Panduan Event | MR Global Events & Solutions',
            'description' => 'Panduan merencanakan outbound, team building, gathering, dan MICE dari MR Global Events & Solutions.',
        ],
        'packages' => [
            'title' => 'Paket Layanan Event | MR Global Events & Solutions',
            'description' => 'Pilihan paket layanan event MR Global Events & Solutions. Minta penawaran sesuai jumlah peserta dan kebutuhan acara.',
        ],
        'privacy' => [
            'title' => 'Penanganan Data | MR Global Events & Solutions',
            'description' => 'Data yang diisi di formulir kontak MR Global Events & Solutions dan ke mana data itu pergi.',
        ],
    ],

    // Halaman dan section konten tampil otomatis begitu admin menambah dan
    // mengaktifkan isinya; tanpa isi aktif, menu dan halamannya tersembunyi.
    // Flag ini hanya tombol darurat untuk mematikannya.
    'features' => [
        'testimonials' => true,
        'portfolio' => true,
        'gallery' => true,
        'packages' => true,
        'blog' => true,
        'seasonal_spotlight' => true,
        'map' => false,          // alamat lengkap basecamp belum ada
        'schema_email' => true,  // email sudah dikonfirmasi klien
    ],
];
