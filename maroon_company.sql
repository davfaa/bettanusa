-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 16, 2025 at 03:52 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `maroon_company`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` int(11) NOT NULL,
  `image` varchar(100) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`, `category`, `stock`, `is_featured`) VALUES
(1, 'Cupang Halfmoon', 'Ikan cupang dengan ekor berbentuk setengah bulan yang elegan. Ikan cupang jenis Halfmoon memiliki grade A dengan ciri khas ekor berbentuk setengah lingkaran 180 derajat. Berasal dari Thailand dan pertama kali populer di awal 2000-an, ikan ini dikembangkan oleh breeder terkenal Suphachai Farm. Warna dan bentuknya menjadikan Halfmoon sebagai primadona dalam kontes ikan hias.', 525000, 'halfmoon1.jpg', 'Ikan Hias', 9, 0),
(2, 'Cupang Plakat', 'Ikan cupang tipe petarung dengan tubuh pendek dan kokoh. Plakat merupakan ikan cupang tipe petarung asal Thailand dengan grade B. Bentuk tubuhnya pendek dan kokoh, cocok untuk pertandingan. Dikenalkan luas oleh Anucha Betta Farm, jenis ini kini banyak dikembangkan untuk warna yang lebih menarik di luar fungsi aduan.', 450000, 'plakat1.jpg', 'Ikan Hias', 82, 0),
(3, 'Cupang Crowntail', 'Ikan cupang dengan sirip seperti mahkota tajam. Crowntail atau serit adalah cupang asal Indonesia (Jakarta) dengan grade B, yang memiliki sirip menyerupai mahkota tajam. Ditemukan oleh Ahmad Yusuf pada tahun 1997, jenis ini menjadi kebanggaan Indonesia di dunia internasional.', 420000, 'crowntail1.jpg', 'Ikan Hias', 16, 0),
(4, 'Cupang Double Tail', 'Memiliki dua ekor simetris yang unik dan menarik. Double Tail adalah cupang dengan grade A yang memiliki dua lobus ekor simetris. Berasal dari Amerika Serikat dan dikembangkan oleh Peter Goettner sejak 1980-an, bentuk uniknya membuat jenis ini sangat digemari oleh kolektor.', 480000, 'doubletail1.jpg', 'Ikan Hias', 5, 0),
(5, 'Cupang Giant', 'Ukuran tubuh lebih besar dari cupang biasa, hingga 12 cm. Dengan grade A dan ukuran tubuh yang bisa mencapai 12 cm, Giant Betta berasal dari Thailand dan dikembangkan sejak 2001 oleh Kampol Betta. Ikan ini merupakan hasil seleksi genetik dari Betta splendens untuk menghasilkan ukuran jumbo.', 675000, 'giant1.jpg', 'Ikan Hias', 54, 0),
(6, 'Cupang Fancy', 'Warna cerah dan corak acak yang memikat mata. Fancy Betta merupakan cupang bergrade A yang memiliki kombinasi warna cerah dan tidak beraturan. Asalnya dari Thailand, dan breeder Fancy Betta World berperan besar dalam pengembangannya.', 570000, 'fancy1.jpg', 'Ikan Hias', 10, 0),
(7, 'Cupang Koi', 'Mirip ikan koi mini dengan warna belang unik. Jenis Koi Betta memiliki grade A dan berasal dari Indonesia. Dengan pola warna menyerupai ikan koi Jepang, jenis ini mulai populer sejak 2015, dan dikembangkan oleh breeder lokal seperti Arifin dari Jakarta.', 600000, 'koi1.jpg', 'Ikan Hias', 41, 0),
(8, 'Cupang Nemo', 'Warna menyerupai ikan nemo dengan pola oranye dan putih. Cupang Nemo memiliki warna oranye dan putih menyerupai ikan Nemo. Bergrade A dan berasal dari Vietnam, jenis ini dikembangkan oleh Tan Betta dan menjadi populer sejak 2016 karena warnanya yang lucu dan cerah.', 630000, 'nemo1.jpg', 'Ikan Hias', 7, 0),
(9, 'Cupang Avatar', 'Warna gelap berkilau dengan aksen biru metalik. Avatar adalah cupang eksklusif dengan grade S. Warna dasar gelap berpadu kilau biru metalik menjadikannya sangat menarik. Asalnya dari Thailand dan dikembangkan oleh Avatar Galaxy Farm.', 750000, 'avatar1.jpg', 'Ikan Hias', 12, 0),
(10, 'Cupang Blue Rim', 'Tubuh putih bersih dengan pinggiran biru mencolok. Cupang Blue Rim memiliki tubuh putih mutiara dengan pinggiran biru terang. Bergrade B, jenis ini berasal dari Thailand dan diperkenalkan oleh breeder Siriwat Betta.', 555000, 'bluerim1.jpg', 'Ikan Hias', 9, 0),
(11, 'Cupang Black Samurai', 'Warna hitam pekat dengan sisik metalik seperti samurai. Jenis ini memiliki warna hitam pekat mengkilap dan mendapat grade S. Ditemukan di Indonesia oleh Black Star Betta sekitar tahun 2019, dan dinamai karena kesan anggun seperti baju zirah samurai.', 825000, 'samurai1.jpg', 'Ikan Hias', 5, 0),
(12, 'Cupang Hellboy', 'Cupang merah menyala dengan karakter agresif. Berwarna merah menyala dengan karakter agresif, Hellboy Betta adalah cupang grade S asal Thailand. Dikembangkan oleh RedFlame Breeder, jenis ini memiliki daya tarik yang kuat di pasar internasional.', 720000, 'hellboy1.jpg', 'Ikan Hias', 6, 0),
(13, 'Cupang Multicolor', 'Kombinasi lebih dari tiga warna dalam satu tubuh. Multicolor Betta merupakan jenis dengan kombinasi tiga atau lebih warna. Grade B, berasal dari Thailand dan dikembangkan oleh MultiFish Betta. Variasi warna yang tak terduga menjadi nilai jual utamanya.', 540000, 'multicolor1.jpg', 'Ikan Hias', 20, 0),
(14, 'Cupang Candy', 'Cupang dengan warna permen cerah seperti pink, biru dan ungu. Candy Betta memiliki warna seperti permen yang cerah dan kontras. Grade A, berasal dari Thailand, dan dikembangkan oleh Candy House Farm. Cocok untuk pemula maupun kolektor.', 585000, 'candy1.jpg', 'Ikan Hias', 13, 0),
(15, 'Cupang Galaxy', 'Bercak warna menyerupai galaksi dengan latar gelap. Dengan bercak-bercak warna menyerupai bintang di galaksi, cupang ini memiliki grade A. Asalnya dari Vietnam dan dikembangkan oleh Galaxy Koi Vietnam.', 660000, 'galaxy1.jpg', 'Ikan Hias', 11, 0),
(16, 'Cupang Copper', 'Bersinar seperti logam tembaga dengan efek metalik. Copper Betta memiliki warna metalik tembaga atau emas keperakan. Berasal dari Thailand dengan grade B, jenis ini dikembangkan oleh Siam Metal Betta.', 690000, 'copper1.jpg', 'Ikan Hias', 7, 0),
(17, 'Cupang Dragon', 'Sisik menonjol seperti naga dengan warna kuat. Jenis Dragon Betta terkenal dengan sisik tebal dan menonjol seperti naga. Bergrade S dan berasal dari Thailand, breeder Dragon Fire Breeder adalah salah satu pelopornya.', 705000, 'dragon1.jpg', 'Ikan Hias', 10, 0),
(18, 'Cupang Mustard Gas', 'Tubuh biru tua dengan sirip kuning terang. Cupang ini memiliki tubuh biru gelap dan sirip kuning cerah. Grade B, asalnya dari Amerika Serikat dan dikembangkan oleh MG Lines USA sejak awal 2000-an.', 615000, 'mustardgas1.jpg', 'Ikan Hias', 11, 0),
(19, 'Cupang Samurai Red', 'Varian samurai dengan dominasi merah darah. Dengan warna merah darah pekat dan grade S, cupang ini berasal dari Indonesia. Breeder Samurai Aquatics dikenal sebagai pengembang utama jenis ini.', 735000, 'samuraired1.jpg', 'Ikan Hias', 5, 0),
(20, 'Cupang Nemo Galaxy', 'Perpaduan warna nemo dan bercak galaksi yang eksotik. Merupakan hasil persilangan cupang Nemo dan Galaxy, menghasilkan warna bercak kombinasi unik. Berasal dari Vietnam, bergrade S, dan dikembangkan oleh Tan Betta Galaxy.', 780000, 'nemogalaxy1.jpg', 'Ikan Hias', 4, 0),
(21, 'Cupang Avatar Koi', 'Gabungan pola koi dan warna avatar yang futuristik. Gabungan warna dasar hitam dengan pola seperti koi menjadikan jenis ini langka dan eksklusif. Grade S, dikembangkan oleh Avatar Fancy Farm di Thailand.', 795000, 'avatarkoi1.jpg', 'Ikan Hias', 2, 0),
(22, 'Cupang Super Red', 'Warna merah merata dan menyala di seluruh tubuh. Super Red adalah jenis cupang dengan warna merah merata dari kepala hingga ekor. Bergrade A, berasal dari Thailand dan banyak dikembangkan oleh Red Glory Farm.', 525000, 'superred1.jpg', 'Ikan Hias', 2, 0),
(23, 'Cupang Super Black', 'Warna hitam pekat dari kepala hingga ekor. Dengan warna hitam pekat dan grade A, jenis ini berasal dari Thailand dan dikembangkan oleh Black Force Farm. Keindahan warna gelapnya sangat cocok untuk akuarium kontras.', 510000, 'superblack1.jpg', 'Ikan Hias', 5, 0),
(25, 'Cupang Bagan', 'Jenis cupang yang agresif dan mudah beradaptasi diberbagai cuaca', 250000, 'bagan1.jpg', 'Ikan Hias', 0, 0),
(26, 'Pelet Premium', 'Pakan Ikan Premium', 100000, 'pelet.jpg', 'Food', 22, 0),
(27, 'Casut Frozen', 'Cacing Sutra Instan Beku', 60000, 'casut.jpg', 'Food', 7, 0),
(28, 'Pakan Super Premium', 'Pakan cupang menyehatkan & membuat nafsu makan ikan, menyehatkan ikan dari dalam, mengandung spirulina ', 150000, 'peletsuper.jpg', 'Food', 10, 0),
(29, 'Aquarium Super', 'Full Sett SetUp Aquarium bertema hutan belantara cocok untuk ikan cupang asli indonesia', 1800000, 'aquarium.jpg', 'Aksesoris', 1, 0),
(30, 'Aquarium Minimalis', 'Aquarium Modern Minimalis cocok untuk space yang kurang namun tetap mempertahankan estetika', 450000, 'aquariummini.jpg', 'Aksesoris', 1, 0),
(31, 'Ekstrak Daun Ketapang', 'Ekstrak daun ketapang untuk membuat ph air nyaman bagi ikan ', 120000, 'ketapang.jpg', 'Vitamin', 13, 0),
(32, 'Methyline Blue', 'Obat biru atau Methyline Blue yang berfungsi sebagai meminimalisir dan mencegah pertumbuhan bakteri berbahaya bagi ikan', 130000, 'obatbiru.jpg', 'Vitamin', 15, 0),
(33, 'Tanaman Apu-Apu', 'Jenis Tumbuhan air untuk dekorasi permukaan air agar lebih realistis seperti di alam', 20000, 'ta.jpg', 'Aksesoris', 20, 0),
(34, 'Betta channoides', 'Betta channoides adalah spesies endemik dari Kabupaten Kutai, Kalimantan Timur. Pertama kali ditemukan tahun 1993, cupang ini dikenal dengan warna merah terang menyala dan sirip hitam transparan. Termasuk jenis mouthbrooder, di mana pejantan mengerami telur di dalam mulut. Sangat cocok untuk akuarium biotop air asam.', 65000, 'channoides.jpg', 'Endemik Indonesia', 6, 0),
(35, 'Betta albimarginata', 'Ditemukan di wilayah Kalimantan Timur pada tahun 1994. Ciri khas utamanya adalah garis putih tegas di tepi sirip ekor dan dorsal. Cupang ini hidup di sungai kecil dengan air hitam (blackwater). Termasuk dalam jenis cupang liar yang sangat diminati karena keindahan warnanya dan perawatan indukan jantannya terhadap telur.', 62000, 'albimarginata.jpg', 'Endemik Indonesia', 8, 0),
(36, 'Betta rutilans', 'Betta rutilans adalah cupang endemik dari rawa gambut Kalimantan Tengah. Namanya berarti “berkilau merah”, sesuai dengan warna tubuhnya yang merah bata. Ukurannya kecil dan cenderung pemalu. Habitat asli mereka adalah air gambut yang sangat asam dengan dedaunan kering.', 30000, 'rutilans.jpg', 'Endemik Indonesia', 10, 0),
(37, 'Betta picta', 'Dikenal sebagai \"Cupang Jawa\", Betta picta adalah satu-satunya spesies cupang asli dari Jawa Barat dan sebagian Sumatera. Warna tubuh abu-abu keperakan dengan pola titik-titik halus. Hidup di perairan tenang seperti sawah dan rawa dangkal. Cocok untuk pemula karena mudah dipelihara.', 25000, 'picta.jpg', 'Endemik Indonesia', 9, 0),
(38, 'Betta simorum', 'Cupang ini berasal dari rawa gambut di Sumatera, khususnya Provinsi Riau. Warna dasar tubuh gelap kecoklatan dengan kilauan kebiruan di siripnya. Termasuk jenis yang jarang ditemukan di pasaran. Betta simorum hidup di lingkungan air dengan pH sangat rendah dan suhu hangat.', 70000, 'simorum1.jpg', 'Endemik Indonesia', 5, 0),
(39, 'Betta imbellis', 'Betta imbellis atau \"Peaceful Betta\" adalah cupang liar asli Sumatera dan Kalimantan. Dibandingkan Betta splendens, ia lebih damai dan bisa hidup berkoloni. Warna tubuh gelap dengan kilau biru dan hijau metalik. Cocok untuk akuarium komunitas spesifik.', 28000, 'imbellis.jpg', 'Endemik Indonesia', 12, 0),
(40, 'Betta mandor', 'Asli dari Mandor, Kalimantan Barat. Cupang ini memiliki warna dasar gelap dengan kilauan tembaga di bagian tubuh dan sirip. Habitat aslinya adalah hutan rawa gambut dengan air hitam. Termasuk mouthbrooder, dan cukup langka di pasaran.', 58000, 'mandor.jpg', 'Endemik Indonesia', 4, 0),
(41, 'Betta persephone', 'Cupang liar misterius dari Kalimantan bagian selatan. Tubuhnya gelap seperti bayangan dengan sorotan biru elektrik di sirip. Dinamai berdasarkan mitologi Yunani karena penampilannya yang gelap dan tersembunyi. Suka bersembunyi di bawah daun dan batang kayu.', 75000, 'persephone.jpg', 'Endemik Indonesia', 3, 0),
(42, 'Betta burdigala', 'Cupang mini endemik rawa gambut Sumatera. Warna merah gelap pekat yang khas membuatnya sangat eksotis. Diperlukan air sangat lunak dan asam untuk memelihara spesies ini. Betta burdigala juga sangat jarang ditemukan di pasaran karena populasinya terbatas.', 88000, 'burdigala.jpg', 'Endemik Indonesia', 2, 0),
(43, 'Betta foerschi', 'Ditemukan di Kalimantan Tengah, Betta foerschi memiliki warna kombinasi coklat dan biru cerah di siripnya. Berasal dari habitat berair tenang dengan dedaunan lebat. Termasuk jenis mouthbrooder yang jantan sangat melindungi anak-anaknya setelah menetas.', 69000, 'foerschi.jpg', 'Endemik Indonesia', 6, 0);

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `rating` tinyint(1) NOT NULL DEFAULT 5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `city`, `photo`, `message`, `created_at`, `rating`) VALUES
(1, 'Pa didik', 'Unpak', 'Screenshot 2024-12-13 203357.png', 'Keren produknya', '2025-06-16 13:45:48', 5),
(2, 'Sri Handayani', 'Jasinga', 'aya.jpeg', 'Keren nyaaaa <3', '2025-06-16 13:46:51', 5),
(3, 'Abdul Fattah', 'Aceh', 'abdul.jpeg', 'Keren bangett min ikan ikannya', '2025-06-16 13:51:50', 3);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
