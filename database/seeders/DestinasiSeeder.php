<?php

namespace Database\Seeders;

use App\Models\Destinasi;
use App\Models\Kabupaten;
use App\Models\KategoriWisata;
use App\Models\Kecamatan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Data awal 90 destinasi wisata Bali (sumber: Inventarisasi 90 Tempat Wisata Bali.csv).
 *
 * Foto: taruh di database/seeders/foto/destinasi/ dengan nama sesuai slug nama destinasi,
 * misalnya "pantai-pandawa.jpg" (boleh .jpg, .jpeg, .png, atau .webp).
 * Foto yang belum ada dilewati dan dilaporkan di terminal saat seeding.
 *
 * Aman dijalankan berulang: destinasi dicari berdasarkan nama, jadi tidak dobel.
 */
class DestinasiSeeder extends Seeder
{
    /** Format: [nama, kabupaten/kota, kecamatan, kategori wisata, link Google Maps, deskripsi] */
    private const DATA = [
            ['Pantai Pandawa', 'Badung', 'Kuta Selatan', 'Pantai', 'https://maps.app.goo.gl/dr72wVnp2gyvVg9Z9',
             'Pantai berpasir putih yang diapit tebing kapur. Dikenal dengan panorama laut dan patung tokoh Pandawa.'],
            ['Pantai Melasti', 'Badung', 'Kuta Selatan', 'Pantai', 'https://maps.app.goo.gl/3VkEYs1tjeQqu8hj6',
             'Pantai dengan pasir putih dan tebing kapur tinggi. Memiliki pemandangan pesisir yang menjadi daya tarik fotografi.'],
            ['Kawasan Luar Pura Uluwatu', 'Badung', 'Kuta Selatan', 'Pura', 'https://maps.app.goo.gl/qVHx7dik4ChT6ZLT7',
             'Kompleks pura yang berada di atas tebing menghadap Samudra Hindia. Terkenal dengan panorama matahari terbenam dan pertunjukan Tari Kecak.'],
            ['Garuda Wisnu Kencana (GWK)', 'Badung', 'Kuta Selatan', 'Buatan', 'https://maps.app.goo.gl/j65mqGNM47QB5j9s9',
             'Taman budaya dengan patung Garuda Wisnu Kencana berukuran monumental. Menyelenggarakan pertunjukan seni dan kegiatan budaya.'],
            ['Waterbom Bali', 'Badung', 'Kuta', 'Buatan', 'https://maps.app.goo.gl/pB6AeAwmqa6tRB9J8',
             'Taman rekreasi air dengan berbagai seluncuran dan wahana permainan untuk pengunjung berbagai usia.'],
            ['Alas Pala Sangeh', 'Badung', 'Abiansemal', 'Hutan', 'https://maps.app.goo.gl/2EyajHYq8487SvEq9',
             'Kawasan hutan pala yang menjadi habitat kera ekor panjang. Di dalamnya terdapat Pura Bukit Sari.'],
            ['Taman Ayun', 'Badung', 'Mengwi', 'Pura', 'https://maps.app.goo.gl/gbgb9FU9n8UaNKWt6',
             'Kompleks pura kerajaan Mengwi yang dikenal dengan arsitektur tradisional Bali, halaman bertingkat, dan kolam di sekelilingnya.'],
            ['Air Terjun Nungnung', 'Badung', 'Petang', 'Air Terjun', 'https://maps.app.goo.gl/5MYpDxbrSnW43Gei6',
             'Air terjun yang berada di kawasan dataran tinggi dengan lingkungan hutan tropis dan aliran air yang deras.'],
            ['Pantai Tanjung Benoa', 'Badung', 'Kuta Selatan', 'Pantai', 'https://maps.app.goo.gl/x4j6BGRjLYFiTckN9',
             'Kawasan pesisir yang terkenal dengan aktivitas wisata bahari seperti parasailing, banana boat, dan snorkeling.'],
            ['Pantai Kelan', 'Badung', 'Kuta', 'Pantai', 'https://maps.app.goo.gl/UpZDckWPSUVGpJh57',
             'Pantai ini memiliki hamparan pasir putih dan pemandangan matahari terbenam. Keunikan lainnya adalah lokasinya yang berdekatan dengan Bandara Internasional I Gusti Ngurah Rai sehingga pengunjung dapat melihat pesawat yang sedang lepas landas maupun mendarat.'],
            ['Desa Wisata Penglipuran', 'Bangli', 'Bangli', 'Desa Wisata', 'https://maps.app.goo.gl/71tt3yuFehrVfM2R8',
             'Desa tradisional dengan tata ruang khas Bali, rumah tradisional, serta lingkungan yang terjaga kebersihannya.'],
            ['Gunung Batur', 'Bangli', 'Kintamani', 'Gunung', 'https://maps.app.goo.gl/N95jxbTtWWSv78iZ6',
             'Gunung berapi aktif yang menjadi tujuan pendakian dan menawarkan pemandangan kaldera.'],
            ['Danau Batur', 'Bangli', 'Kintamani', 'Danau', 'https://maps.app.goo.gl/5STh3MH7kJbeH9Np9',
             'Danau vulkanik yang berada di dalam kawasan kaldera Gunung Batur dan dikelilingi perbukitan.'],
            ['Desa Trunyan', 'Bangli', 'Kintamani', 'Desa Wisata', 'https://maps.app.goo.gl/BxhQd73sP4j9XB2o8',
             'Desa tradisional Bali Aga yang dikenal dengan tradisi pemakaman khas di bawah pohon Taru Menyan.'],
            ['Museum Geopark Batur', 'Bangli', 'Kintamani', 'Museum', 'https://maps.app.goo.gl/Z63U8rZ9qa4T36hB9',
             'Museum yang memberikan informasi mengenai sejarah geologi, aktivitas vulkanik, dan kekayaan alam Geopark Batur.'],
            ['Penelokan Kintamani', 'Bangli', 'Kintamani', 'Gunung', 'https://maps.app.goo.gl/gai57UgFS8eH1SMu7',
             'Titik panorama yang menyuguhkan pemandangan Gunung Batur dan Danau Batur dari ketinggian.'],
            ['Air Terjun Tukad Cepung', 'Bangli', 'Tembuku', 'Air Terjun', 'https://maps.app.goo.gl/nztWkmKEvNAru3Pe6',
             'Air terjun yang berada di antara tebing berbentuk ceruk. Sinar matahari yang menembus celah tebing menjadi daya tarik utamanya.'],
            ['Air Terjun Goa Giri Campuhan', 'Bangli', 'Tembuku', 'Air Terjun', 'https://maps.app.goo.gl/N21DKRAyNrExhWLq7',
             'Air terjun dengan dua aliran yang berada di kawasan lembah dan dapat dicapai melalui jalur trekking.'],
            ['Air Terjun Kuning', 'Bangli', 'Bangli', 'Air Terjun', 'https://maps.app.goo.gl/Z9Q4MaBJgyrgMV6C6',
             'Air terjun yang dikelilingi vegetasi hijau dan menawarkan suasana alam yang relatif tenang.'],
            ['Desa Wisata Pengotan', 'Bangli', 'Bangli', 'Desa Wisata', 'https://maps.app.goo.gl/8uxbPCiB1Q8ptxZQ6',
             'Desa tradisional yang memiliki rumah adat dan tradisi masyarakat Bali yang masih dipertahankan.'],
            ['Pantai Lovina', 'Buleleng', 'Buleleng', 'Pantai', 'https://maps.app.goo.gl/tWQzX8rKaztCGfa86',
             'Pantai dengan pasir berwarna gelap yang terkenal sebagai lokasi pengamatan lumba-lumba di habitat alaminya.'],
            ['Danau Buyan', 'Buleleng', 'Sukasada', 'Danau', 'https://maps.app.goo.gl/BVUyVgKcJE8BtEdY7',
             'Danau yang dikelilingi hutan dan perbukitan dengan suasana sejuk. Menjadi lokasi rekreasi alam dan fotografi.'],
            ['Danau Tamblingan', 'Buleleng', 'Banjar', 'Danau', 'https://maps.app.goo.gl/TYn1qqLHnMeLqFc18',
             'Danau alami yang dikelilingi hutan dan pura-pura tradisional. Kawasan ini memiliki suasana alam yang relatif tenang.'],
            ['Air Terjun Gitgit', 'Buleleng', 'Sukasada', 'Air Terjun', 'https://maps.app.goo.gl/2e4sARg51kYcfAhB8',
             'Air terjun dengan ketinggian sekitar 48 meter yang dikelilingi pepohonan hijau dan jalur trekking.'],
            ['Taman Nasional Bali Barat', 'Buleleng', 'Gerokgak', 'Hutan', 'https://maps.app.goo.gl/Qz531h4psbXhJBrH8',
             'Kawasan konservasi dengan ekosistem hutan, savana, dan habitat satwa liar, termasuk jalak Bali.'],
            ['Pulau Menjangan', 'Buleleng', 'Gerokgak', 'Pantai', 'https://maps.app.goo.gl/7RkX8vcFU6xsyrib9',
             'Pulau yang terkenal dengan keindahan terumbu karang dan kegiatan menyelam serta snorkeling.'],
            ['Pemandian Air Sanih', 'Buleleng', 'Kubutambahan', 'Buatan', 'https://maps.app.goo.gl/CArAWMWD5x5fDgVR7',
             'Kolam pemandian dengan sumber air alami yang berada tidak jauh dari garis pantai.'],
            ['Museum Buleleng', 'Buleleng', 'Buleleng', 'Museum', 'https://maps.app.goo.gl/S5xqSQt7smk56sBP6',
             'Museum yang menyimpan koleksi benda bersejarah dan warisan budaya masyarakat Buleleng.'],
            ['Gedong Kirtya', 'Buleleng', 'Buleleng', 'Museum', 'https://maps.app.goo.gl/fx11NwVegBiKpKQh8',
             'Pusat dokumentasi lontar Bali yang menyimpan naskah kuno mengenai sastra, pengobatan tradisional, dan pengetahuan lokal.'],
            ['Air Terjun Banyuwana Amertha', 'Buleleng', 'Sukasada', 'Air Terjun', 'https://maps.app.goo.gl/awJMUhiRqthBZcNt8',
             'Kompleks air terjun di kawasan hutan tropis dengan beberapa aliran air dan kolam alami.'],
            ['Goa Gajah', 'Gianyar', 'Blahbatuh', 'Pura', 'https://maps.app.goo.gl/uCxVdzZkWC7fBLS6A',
             'Situs arkeologi berupa kompleks gua dan peninggalan purbakala yang diperkirakan berasal dari abad ke-11.'],
            ['Yeh Pulu', 'Gianyar', 'Blahbatuh', 'Buatan', 'https://maps.app.goo.gl/LqugRN9SYUxAFTov8',
             'Situs relief batu yang menggambarkan kehidupan masyarakat Bali pada masa lampau.'],
            ['Bali Safari and Marine Park', 'Gianyar', 'Blahbatuh', 'Taman', 'https://maps.app.goo.gl/Cj5qea7s1zooq3ao9',
             'Taman rekreasi satwa yang menyediakan pengalaman pengamatan berbagai jenis satwa dan kegiatan edukasi konservasi.'],
            ['Tirta Empul', 'Gianyar', 'Tampaksiring', 'Pura', 'https://maps.app.goo.gl/fen37pdqiYZQWy3v9',
             'Kompleks pura dengan sumber mata air suci yang digunakan dalam tradisi penyucian diri atau melukat.'],
            ['Pura Gunung Kawi Sebatu', 'Gianyar', 'Tegallalang', 'Pura', 'https://maps.app.goo.gl/jJjvp2HpXAWjZjYRA',
             'Tempat suci umat Hindu yang memiliki nilai spiritual dan budaya. Pura ini dikenal dengan keberadaan mata air suci, kolam ikan, serta tempat melukat yang digunakan untuk ritual penyucian diri.'],
            ['Bali Bird Park', 'Gianyar', 'Sukawati', 'Taman', 'https://maps.app.goo.gl/QYTAsgDpLQiWSw4t8',
             'Bali Bird Park merupakan taman wisata edukasi dan konservasi satwa yang memiliki koleksi lebih dari 1.300 burung dari sekitar 250 spesies. Pengunjung dapat mengenal berbagai jenis burung dari Indonesia dan negara lain, menyaksikan pertunjukan burung, serta mempelajari upaya konservasi dan penangkaran satwa.'],
            ['Air Terjun Tegenungan', 'Gianyar', 'Sukawati', 'Air Terjun', 'https://maps.app.goo.gl/anYusqnXW4TF6P4D7',
             'Air terjun dengan aliran air yang cukup deras dan dikelilingi kawasan hijau.'],
            ['Pasar Seni Sukawati', 'Gianyar', 'Sukawati', 'Buatan', 'https://maps.app.goo.gl/kmyKKP3uw3FfShiP8',
             'Pasar yang menjual berbagai produk kerajinan, pakaian, lukisan, dan cendera mata khas Bali.'],
            ['Air Terjun Goa Rang Reng', 'Gianyar', 'Gianyar', 'Air Terjun', 'https://maps.app.goo.gl/8rrehit3AJk1NTMS9',
             'Air terjun dan kawasan aliran sungai yang memiliki nilai alam serta digunakan dalam aktivitas spiritual masyarakat setempat.'],
            ['Museum Puri Lukisan', 'Gianyar', 'Ubud', 'Museum', 'https://maps.app.goo.gl/BGHQwCBTeXnfPHrc8',
             'Museum seni yang menampilkan perkembangan seni lukis dan seni rupa Bali melalui koleksi karya seniman lokal.'],
            ['Pantai Medewi', 'Jembrana', 'Pekutatan', 'Pantai', 'https://maps.app.goo.gl/GLP95aqjdpscGRRq7',
             'Pantai yang terkenal dengan ombak panjang dan menjadi salah satu lokasi selancar di Bali bagian barat.'],
            ['Bunut Bolong', 'Jembrana', 'Pekutatan', 'Hutan', 'https://maps.app.goo.gl/tn2F3Qx8bccXWH27A',
             'Pohon beringin besar yang memiliki lubang pada bagian batang sehingga dapat dilalui kendaraan.'],
            ['Pantai Perancak', 'Jembrana', 'Jembrana', 'Pantai', 'https://maps.app.goo.gl/43XkXbmvEEMCC7Nm9',
             'Pantai pesisir yang dikenal dengan perahu nelayan, aktivitas masyarakat pesisir, dan pemandangan matahari terbenam.'],
            ['Teluk Gilimanuk', 'Jembrana', 'Melaya', 'Pantai', 'https://maps.app.goo.gl/q98rzAZB4Jk2TnDK6',
             'Kawasan perairan yang memiliki potensi wisata bahari, termasuk snorkeling dan penyelaman.'],
            ['Museum Manusia Purba Gilimanuk', 'Jembrana', 'Melaya', 'Museum', 'https://maps.app.goo.gl/BAJ2FGCVAHytg521A',
             'Museum yang menyimpan temuan arkeologi berupa peninggalan kehidupan manusia prasejarah di kawasan Gilimanuk.'],
            ['Pura Luhur Rambut Siwi', 'Jembrana', 'Mendoyo', 'Pura', 'https://maps.app.goo.gl/DH5U8DizuVMzSfdj7',
             'Pura yang berada di kawasan tebing pesisir dan dikenal sebagai tempat persembahyangan serta wisata spiritual.'],
            ['Pantai Baluk Rening', 'Jembrana', 'Negara', 'Pantai', 'https://maps.app.goo.gl/YtbdRereoWTJSwgq5',
             'Pantai dengan pasir berwarna gelap yang menjadi salah satu tujuan rekreasi masyarakat di Jembrana.'],
            ['Kebun Raya Jagatnatha', 'Jembrana', 'Negara', 'Taman', 'https://maps.app.goo.gl/Kmu13kKkerffKhby8',
             'Kawasan kebun raya yang menjadi tempat rekreasi dan pengenalan berbagai jenis tanaman.'],
            ['Bendungan Palasari', 'Jembrana', 'Melaya', 'Buatan', 'https://maps.app.goo.gl/o4cVwYEodgiPwWYS7',
             'Bendungan yang memiliki panorama perairan dan lingkungan perbukitan di sekitarnya.'],
            ['Desa Wisata Blimbingsari', 'Jembrana', 'Melaya', 'Desa Wisata', 'https://maps.app.goo.gl/fV1kasDk5SLviEZF7',
             'Desa wisata yang memiliki karakter budaya dan kehidupan masyarakat dengan tradisi Kristen Bali yang khas.'],
            ['Taman Soekasada Ujung', 'Karangasem', 'Karangasem', 'Taman', 'https://maps.app.goo.gl/XU6f2BRSUf7jUQXL7',
             'Kompleks taman kerajaan dengan bangunan berarsitektur Bali dan Eropa serta kolam yang luas.'],
            ['Tirta Gangga', 'Karangasem', 'Abang', 'Taman', 'https://maps.app.goo.gl/nNNr6wx8Cvay4Hnc9',
             'Taman air kerajaan yang terkenal dengan kolam, pancuran, patung, dan susunan batu pijakan di atas air.'],
            ['Puri Agung Karangasem', 'Karangasem', 'Karangasem', 'Buatan', 'https://maps.app.goo.gl/Ey1ubpNrXwWMPHmr8',
             'Kompleks puri peninggalan kerajaan Karangasem yang memperlihatkan perpaduan unsur arsitektur Bali, Eropa, dan Tiongkok.'],
            ['Pura Agung Besakih', 'Karangasem', 'Rendang', 'Pura', 'https://maps.app.goo.gl/S63EXyQhAbJnMKyu8',
             'Kompleks pura terbesar di Bali yang menjadi pusat kegiatan keagamaan Hindu dan memiliki latar Gunung Agung.'],
            ['Tenganan Pegringsingan', 'Karangasem', 'Manggis', 'Desa Wisata', 'https://maps.app.goo.gl/Pm8dLPZXn94LcfDc7',
             'Desa Bali Aga yang mempertahankan tradisi, tata ruang, dan kerajinan kain tenun gringsing.'],
            ['Museum Lontar Dukuh Penaban', 'Karangasem', 'Karangasem', 'Museum', 'https://maps.app.goo.gl/smCsnZeStCsHE9qT8',
             'Museum yang memperkenalkan lontar sebagai media penyimpanan pengetahuan, sastra, dan tradisi Bali.'],
            ['Pantai Candidasa', 'Karangasem', 'Manggis', 'Pantai', 'https://maps.app.goo.gl/uvrnXCyYhEa6sWPr6',
             'Kawasan pantai yang dikenal dengan panorama laut, pemandangan matahari terbenam, dan aktivitas wisata bahari.'],
            ['Pantai Amed', 'Karangasem', 'Abang', 'Pantai', 'https://maps.app.goo.gl/oXLakmw7d8tkTDQu9',
             'Kawasan pesisir yang terkenal dengan aktivitas snorkeling, menyelam, dan pemandangan Gunung Agung.'],
            ['Bukit Asah Desa Bugbug', 'Karangasem', 'Karangasem', 'Gunung', 'https://maps.app.goo.gl/zHPJZWgrZLJcsQn26',
             'Kawasan perbukitan yang menghadap laut dan menawarkan panorama pesisir serta area berkemah.'],
            ['Samsara Living Museum', 'Karangasem', 'Bebandem', 'Museum', 'https://maps.app.goo.gl/v7ZsqTXjkJegfzD19',
             'Destinasi edukasi budaya yang memperkenalkan siklus kehidupan masyarakat Bali melalui tradisi dan aktivitas budaya.'],
            ['Kelingking Beach', 'Klungkung', 'Nusa Penida', 'Pantai', 'https://maps.app.goo.gl/8Bm7XttSSQwLmqk2A',
             'Pantai dengan tebing berbentuk menyerupai kepala dinosaurus yang menjadi salah satu panorama ikonik Nusa Penida.'],
            ['Broken Beach (Pasih Uug)', 'Klungkung', 'Nusa Penida', 'Pantai', 'https://maps.app.goo.gl/QgLCR16nkyvyjSYu7',
             'Formasi tebing melingkar dengan lubang alami yang membentuk jalur masuk air laut.'],
            ['Angel\'s Billabong', 'Klungkung', 'Nusa Penida', 'Pantai', 'https://maps.app.goo.gl/Qk1U3oqxeG1pLb8G6',
             'Kolam alami di antara bebatuan karang yang terbentuk dari proses alam dan berhadapan langsung dengan laut.'],
            ['Crystal Bay', 'Klungkung', 'Nusa Penida', 'Pantai', 'https://maps.app.goo.gl/zByPtcRBAxMCQyUZ9',
             'Pantai dengan air laut jernih yang menjadi lokasi berenang, snorkeling, dan menikmati pemandangan matahari terbenam.'],
            ['Pantai Atuh', 'Klungkung', 'Nusa Penida', 'Pantai', 'https://maps.app.goo.gl/aquHFVtvrv9t5DfcA',
             'Pantai yang dikelilingi tebing tinggi dan formasi batuan karang dengan pemandangan laut lepas.'],
            ['Pura Goa Giri Putri', 'Klungkung', 'Nusa Penida', 'Pura', 'https://maps.app.goo.gl/bD4ANzFTsb5Cr3td6',
             'Goa kapur yang di dalamnya terdapat tempat persembahyangan umat Hindu dan ruang gua yang luas.'],
            ['Pura Goa Lawah', 'Klungkung', 'Dawan', 'Pura', 'https://maps.app.goo.gl/zL6UhgpfAoBJyjnZA',
             'Pura yang memiliki gua alami dengan ribuan kelelawar dan menjadi salah satu pura penting di Bali.'],
            ['Pantai Watu Klotok', 'Klungkung', 'Klungkung', 'Pantai', 'https://maps.app.goo.gl/S3JWevkjdvZjpMGeA',
             'Pantai dengan hamparan pasir gelap dan panorama laut yang juga memiliki hubungan dengan aktivitas keagamaan masyarakat setempat.'],
            ['Desa Wisata Kamasan', 'Klungkung', 'Klungkung', 'Desa Wisata', 'https://maps.app.goo.gl/Xkp6CNMjvdGRey528',
             'Desa yang dikenal sebagai pusat seni lukis klasik wayang Kamasan dan kerajinan tradisional.'],
            ['Hutan Mangrove Jungutbatu', 'Klungkung', 'Nusa Penida', 'Hutan', 'https://maps.app.goo.gl/Gr29nf3aabW7sFCV8',
             'Kawasan hutan mangrove yang menjadi habitat berbagai biota pesisir dan dapat dijelajahi menggunakan perahu.'],
            ['Tanah Lot', 'Tabanan', 'Kediri', 'Pura', 'https://maps.app.goo.gl/xpLekFJVQSqVgBnM9',
             'Kompleks pura yang berada di atas batu karang di tepi laut. Menjadi salah satu lokasi terkenal untuk menikmati matahari terbenam.'],
            ['Pura Ulun Danu Beratan', 'Tabanan', 'Baturiti', 'Pura', 'https://maps.app.goo.gl/EXfiYVZm1AFvRF5AA',
             'Kompleks pura yang berada di tepi Danau Beratan dan terkenal dengan pemandangan bangunan pura yang tampak seolah mengapung di atas air.'],
            ['Jatiluwih', 'Tabanan', 'Penebel', 'Sawah/Terasering', 'https://maps.app.goo.gl/oQcpBtrq1Wu2atem6',
             'Kawasan persawahan terasering yang menjadi bagian dari Warisan Budaya Dunia UNESCO karena sistem irigasi tradisional Subak.'],
            ['Alas Kedaton', 'Tabanan', 'Marga', 'Hutan', 'https://maps.app.goo.gl/TQkmfxtvBcRcsERr7',
             'Kawasan hutan yang dihuni kelompok kera ekor panjang dan kelelawar kalong.'],
            ['Kebun Raya Eka Karya Bali', 'Tabanan', 'Baturiti', 'Taman', 'https://maps.app.goo.gl/kZNgJE1cBLiLAd517',
             'Kebun raya yang memiliki koleksi tanaman dari berbagai wilayah dan berfungsi sebagai kawasan konservasi, penelitian, serta rekreasi.'],
            ['Air Terjun Blahmantung', 'Tabanan', 'Pupuan', 'Air Terjun', 'https://maps.app.goo.gl/3bNTKfA3NyjfaxFq7',
             'Air terjun yang berada di kawasan perkebunan dan hutan dengan suasana alam yang sejuk.'],
            ['Pantai Kedungu', 'Tabanan', 'Kediri', 'Pantai', 'https://maps.app.goo.gl/5QYzzGgj5pSuFUvH8',
             'Pantai dengan karakter pasir gelap dan ombak yang dimanfaatkan untuk aktivitas berselancar.'],
            ['Pantai Soka', 'Tabanan', 'Selemadeg', 'Pantai', 'https://maps.app.goo.gl/v9RZ86diB23E92Eb7',
             'Pantai dengan hamparan pasir gelap, batuan karang, dan pemandangan pesisir yang menjadi tempat rekreasi.'],
            ['Taman Kupu-Kupu Bali', 'Tabanan', 'Tabanan', 'Taman', 'https://maps.app.goo.gl/B8XxC3fAikj5gvPm8',
             'Taman konservasi yang memperkenalkan berbagai jenis kupu-kupu serta tahapan metamorfosisnya.'],
            ['Taman Pujaan Bangsa Margarana', 'Tabanan', 'Marga', 'Buatan', 'https://maps.app.goo.gl/VVcQD84UBZssqNUK6',
             'Kompleks monumen untuk mengenang perjuangan rakyat Bali dalam peristiwa Puputan Margarana.'],
            ['Pantai Sanur', 'Kota Denpasar', 'Denpasar Selatan', 'Pantai', 'https://maps.app.goo.gl/oWtX4dpidtTh4i898',
             'Pantai yang terkenal dengan pemandangan matahari terbit, pasir pantai, dan aktivitas wisata bahari.'],
            ['Monumen Bajra Sandhi', 'Kota Denpasar', 'Denpasar Selatan', 'Buatan', 'https://maps.app.goo.gl/Utc8egFcxPNg7Xup9',
             'Monumen perjuangan rakyat Bali yang menyimpan diorama sejarah perjuangan masyarakat Bali melawan penjajahan.'],
            ['Museum Bali', 'Kota Denpasar', 'Denpasar Timur', 'Museum', 'https://maps.app.goo.gl/fh3Q5Wah1gHuw4zG6',
             'Museum yang menyimpan koleksi benda etnografi dan peninggalan kebudayaan Bali.'],
            ['Museum Le Mayeur', 'Kota Denpasar', 'Denpasar Selatan', 'Museum', 'https://maps.app.goo.gl/wvFsp3HhUsmoeU118',
             'Museum yang menyimpan karya lukisan Adrien-Jean Le Mayeur serta koleksi yang berkaitan dengan kehidupan dan keseniannya di Bali.'],
            ['Taman Werdhi Budaya Art Centre', 'Kota Denpasar', 'Denpasar Timur', 'Buatan', 'https://maps.app.goo.gl/u3vxN2VyJsRYFiio8',
             'Pusat kesenian yang digunakan untuk pementasan, pameran, dan kegiatan budaya, termasuk Pesta Kesenian Bali.'],
            ['Pantai Mertasari', 'Kota Denpasar', 'Denpasar Selatan', 'Pantai', 'https://maps.app.goo.gl/g5cACpAQmYpd98nA8',
             'Pantai yang menjadi kawasan rekreasi masyarakat dan menawarkan pemandangan laut serta aktivitas wisata pesisir.'],
            ['Taman Inspirasi Mertasari', 'Kota Denpasar', 'Denpasar Selatan', 'Taman', 'https://maps.app.goo.gl/N9BqG87zvJeWn2Jf6',
             'Kawasan rekreasi tepi pantai dengan pemandangan laut, ruang terbuka, dan vegetasi pesisir.'],
            ['Hutan Mangrove Ngurah Rai', 'Kota Denpasar', 'Denpasar Selatan', 'Hutan', 'https://maps.app.goo.gl/Vx3xjFRtoHFLi4wZ6',
             'Kawasan konservasi mangrove yang berfungsi menjaga ekosistem pesisir dan menjadi lokasi edukasi lingkungan.'],
            ['Taman Kota Lumintang', 'Kota Denpasar', 'Denpasar Utara', 'Taman', 'https://maps.app.goo.gl/7cEdCN56YwUaDcU37',
             'Ruang terbuka hijau yang digunakan masyarakat untuk rekreasi, olahraga, dan kegiatan publik.'],
            ['Desa Budaya Kertalangu', 'Kota Denpasar', 'Denpasar Timur', 'Desa Wisata', 'https://maps.app.goo.gl/yB4yMb6MJy2XkNVf6',
             'Kawasan wisata yang memperkenalkan budaya Bali, kegiatan pertanian, dan aktivitas masyarakat pedesaan.'],
    ];

    public function run(): void
    {
        $adaKolomAktif = Schema::hasColumn('destinasi', 'is_active');
        $tanpaFoto = [];

        foreach (self::DATA as [$nama, $namaKabupaten, $namaKecamatan, $namaKategori, $linkMaps, $deskripsi]) {
            $kabupaten = $this->kabupaten($namaKabupaten);
            $kecamatan = Kecamatan::firstOrCreate(['id_kabupaten' => $kabupaten->id_kabupaten, 'nama' => $namaKecamatan]);
            $kategori  = KategoriWisata::firstOrCreate(['nama' => $namaKategori]);

            $destinasi = Destinasi::firstOrNew(['nama' => $nama]);
            $destinasi->forceFill([
                'id_kecamatan'       => $kecamatan->id_kecamatan,
                'id_kategori_wisata' => $kategori->id_kategori_wisata,
                'deskripsi'          => $deskripsi,
                'link_maps'          => $linkMaps,
                'foto'               => $this->salinFoto($nama) ?? $destinasi->foto,
            ]);

            if ($adaKolomAktif) {
                $destinasi->is_active = true;
            }

            $destinasi->save();

            if (! $destinasi->foto) {
                $tanpaFoto[] = Str::slug($nama).'.jpg';
            }
        }

        $this->command?->info(count(self::DATA).' destinasi berhasil disimpan.');
        if ($tanpaFoto) {
            $this->command?->warn(count($tanpaFoto).' destinasi belum punya foto. Tambahkan ke database/seeders/foto/destinasi/:');
            $this->command?->line('  '.implode(', ', $tanpaFoto));
        }
    }

    /** Cari kabupaten dengan toleransi penulisan ("Badung", "Kabupaten Badung", "Kab. Badung"), buat bila belum ada. */
    private function kabupaten(string $nama): Kabupaten
    {
        $inti = trim(Str::after($nama, 'Kota '));

        return Kabupaten::whereIn('nama', [$nama, $inti, 'Kabupaten '.$inti, 'Kab. '.$inti, 'Kota '.$inti])->first()
            ?? Kabupaten::firstOrCreate(['nama' => $nama]);
    }

    /** Salin foto dari database/seeders/foto/destinasi ke storage publik. Mengembalikan path, atau null bila foto belum ada. */
    private function salinFoto(string $nama): ?string
    {
        $slug = Str::slug($nama);

        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ekstensi) {
            $sumber = database_path("seeders/foto/destinasi/{$slug}.{$ekstensi}");

            if (File::exists($sumber)) {
                $path = "destinasi/{$slug}.{$ekstensi}";
                Storage::disk('public')->put($path, File::get($sumber));

                return $path;
            }
        }

        return null;
    }
}       