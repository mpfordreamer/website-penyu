<?php

// Public content metadata copied from the selected reference, independent of legacy inquiry settings.
$contactPhone = '+6281338585755';
$whatsappNumber = preg_replace('/\D/', '', $contactPhone);

return [
    'name' => 'Bulih Bali',
    'title' => 'Bulih Bali Turtle Conservation Nusa Penida',
    'source_url' => 'https://www.bulihbalinusapenida.org/',
    'contact_email' => 'bulihbalinusapenida@gmail.com',
    'contact_phone' => $contactPhone,
    'whatsapp_url' => preg_match('/\A[1-9][0-9]{7,14}\z/', $whatsappNumber) ? 'https://wa.me/'.$whatsappNumber : null,
    'hero_image' => 'images/bulih-hero-high-res.jpg',
    'hero_alt' => ['en' => 'Sea turtle swimming over a reef with divers in the background', 'id' => 'Penyu berenang di atas terumbu dengan penyelam di latar belakang'],
    'hero_fallback_image' => 'images/bulih-hero.avif',
    'hero_fallback_alt' => ['en' => 'Sea turtle swimming over a reef with divers in the background', 'id' => 'Penyu berenang di atas terumbu dengan penyelam di latar belakang'],
    'visit_planning_photo' => [
        'path' => 'images/visit-planning.jpeg',
        'width' => 738,
        'height' => 375,
        'alt' => ['en' => 'Sea turtle swim ming underwater in blue water.', 'id' => 'Penyu berenang di bawah air berwarna biru.'],
    ],
    'contact_address' => 'Ped, Kec. Nusa Penida, Kabupaten Klungkung, Bali 80771',
    'gallery' => [
        'https://www.bulihbalinusapenida.org/wp-content/uploads/2025/03/1000549705.jpg',
        'https://www.bulihbalinusapenida.org/wp-content/uploads/2025/03/1001148828.jpg',
        'https://www.bulihbalinusapenida.org/wp-content/uploads/2025/03/bksda-bali-lepasliarkan-5-penyu-sisik-di-nusa-peni-800-2025-02-27-085254_0.jpg',
        'https://www.bulihbalinusapenida.org/wp-content/uploads/2025/03/TVwzKSXis9xWu6Nas8Qxb1sCSFrkXdFAMoWm1Kk3.jpg',
        'https://www.bulihbalinusapenida.org/wp-content/uploads/2025/03/WhatsApp-Image-2025-03-08-at-15.00.34.jpeg',
        'https://www.bulihbalinusapenida.org/wp-content/uploads/2025/03/WhatsApp-Image-2025-03-08-at-15.00.33-3.jpeg',
        'https://www.bulihbalinusapenida.org/wp-content/uploads/2025/03/WhatsApp-Image-2025-03-08-at-15.00.33.jpeg',
        'https://www.bulihbalinusapenida.org/wp-content/uploads/2025/03/WhatsApp-Image-2025-03-08-at-15.00.33-1.jpeg',
        'https://www.bulihbalinusapenida.org/wp-content/uploads/2025/03/WhatsApp-Image-2025-03-08-at-15.00.31.jpeg',
        'https://www.bulihbalinusapenida.org/wp-content/uploads/2025/03/WhatsApp-Image-2025-03-08-at-15.00.32-2.jpeg',
        'https://www.bulihbalinusapenida.org/wp-content/uploads/2025/03/WhatsApp-Image-2025-03-08-at-15.00.31-2.jpeg',
        'https://www.bulihbalinusapenida.org/wp-content/uploads/2025/03/WhatsApp-Image-2025-03-08-at-15.00.31-1.jpeg',
        'https://www.bulihbalinusapenida.org/wp-content/uploads/2025/03/WhatsApp-Image-2025-03-08-at-15.00.32-3.jpeg',
        'https://www.bulihbalinusapenida.org/wp-content/uploads/2025/03/WhatsApp-Image-2025-03-08-at-15.00.33-2.jpeg',
        'images/bulih-hero-high-res.jpg',
    ],
    'gallery_sizes' => [
        [1200, 800], [500, 375], [800, 460], [955, 716], [1200, 1600],
        [720, 540], [720, 960], [720, 960], [720, 960], [720, 404],
        [720, 540], [720, 960], [720, 540], [555, 317], [1920, 1280],
    ],
    'gallery_alt' => [
        'en' => [
            'Sea turtle at the water’s edge on a beach',
            'A group holding sea turtles on the beach',
            'People gathered behind sea turtles on the sand',
            'A group beside sea turtles on the beach',
            'A person holding a turtle in a blue pool',
            'People wading in shallow water with turtles',
            'A person standing among turtles in a pool',
            'A person beside turtle eggs and hatchlings in a sand enclosure',
            'A green iguana resting on a branch',
            'A person beside turtle eggs in a sand enclosure',
            'A crowd wading in shallow coastal water',
            'A visitor holding a snake indoors',
            'A turtle conservation banner on the beach',
            'Two sea turtles beside the water',
            'Divers swimming beside a sea turtle over a reef',
        ],
        'id' => [
            'Penyu di tepi air pada sebuah pantai',
            'Rombongan memegang penyu di pantai',
            'Orang-orang berkumpul di belakang penyu di atas pasir',
            'Rombongan di samping penyu di pantai',
            'Seseorang memegang penyu di kolam biru',
            'Orang-orang berjalan di perairan dangkal bersama penyu',
            'Seseorang berdiri di antara penyu di kolam',
            'Seseorang di samping telur penyu dan tukik dalam area berpasir',
            'Iguana hijau beristirahat di dahan',
            'Seseorang di samping telur penyu dalam area berpasir',
            'Rombongan berjalan di perairan pantai yang dangkal',
            'Pengunjung memegang ular di dalam ruangan',
            'Spanduk konservasi penyu di pantai',
            'Dua penyu di tepi air',
            'Penyelam berenang di samping penyu di atas terumbu',
        ],
    ],
    'credits' => [
        [
            'name' => 'Bulih Bali',
            'url' => 'https://www.bulihbalinusapenida.org/',
        ],
        [
            'name' => 'Purple Dive Nusa Penida',
            'url' => 'https://www.purpledivepenida.com/post/can-you-see-turtles-while-diving-nusa-penida',
        ],
        [
            'name' => 'Balai KSDA Bali',
            'url' => 'https://ksda-bali.go.id/media/p/pelepasliaran-5-ekor-penyu-sisik-eretmochelys-imbricata-di-wilayah-nusa-penida',
        ],
    ],
];

