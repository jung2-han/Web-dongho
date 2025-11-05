-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 26, 2025 at 04:49 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecommerce_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `product_id`, `quantity`) VALUES
(91, 8, 5, 1);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Đồng hồ nam', ''),
(2, 'Đồng hồ nữ', '');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `total_amount` decimal(10,2) NOT NULL,
  `shipping_address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_date`, `status`, `total_amount`, `shipping_address`) VALUES
(1, 1, '2025-09-14 23:32:29', 'processing', 3200000.00, NULL),
(2, 1, '2025-09-14 23:55:12', 'pending', 7700000.00, 'Hà Nội'),
(3, 1, '2025-09-14 23:55:24', 'delivered', 5200000.00, 'Hà Nội'),
(4, 1, '2025-09-14 23:59:15', 'shipped', 5200000.00, 'Hà Nội'),
(5, 1, '2025-09-15 00:02:45', 'pending', 3200000.00, 'Hà Nội'),
(6, 1, '2025-09-15 00:04:25', 'pending', 3200000.00, 'Hà Nội'),
(7, 1, '2025-09-15 00:20:24', 'cancelled', 3200000.00, 'Hà Nội'),
(8, 1, '2025-09-15 00:20:36', 'delivered', 5200000.00, 'Hà Nội'),
(9, 1, '2025-09-15 00:23:42', 'shipped', 5200000.00, 'Hà Nội'),
(10, 1, '2025-09-15 00:47:50', 'processing', 6400000.00, 'Hà Nội'),
(11, 1, '2025-09-15 00:48:06', 'pending', 5200000.00, 'Hà Nội'),
(12, 1, '2025-09-15 01:27:08', 'pending', 13600000.00, 'Hà Nam'),
(13, 1, '2025-09-15 01:27:48', 'pending', 3200000.00, 'Hà Nam'),
(14, 1, '2025-09-15 01:35:00', 'pending', 13600000.00, 'Hà Nam'),
(15, 1, '2025-09-15 01:35:50', 'pending', 4500000.00, 'Hà Nam'),
(16, 1, '2025-09-15 11:07:34', 'pending', 3200000.00, NULL),
(17, 1, '2025-09-15 11:15:57', 'delivered', 15600000.00, NULL),
(18, 1, '2025-09-15 12:56:20', 'pending', 8400000.00, NULL),
(19, 1, '2025-09-15 13:01:53', 'shipped', 4700000.00, NULL),
(20, 1, '2025-09-15 13:24:58', 'pending', 8400000.00, NULL),
(21, 1, '2025-09-15 21:19:17', 'pending', 44800000.00, NULL),
(22, 1, '2025-09-15 21:33:01', 'cancelled', 15600000.00, NULL),
(23, 1, '2025-09-16 16:03:09', 'cancelled', 9700000.00, NULL),
(24, 1, '2025-09-16 23:08:58', 'delivered', 46800000.00, 'Tây Hồ'),
(25, 2, '2025-09-17 11:39:19', 'delivered', 5200000.00, 'Tây Hồ'),
(26, 6, '2025-09-26 20:14:35', 'pending', 1000000.00, 'Tây Hồ'),
(27, 1, '2025-09-26 20:15:28', 'delivered', 1500000.00, 'Tây Hồ');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 3, 1, 3200000.00),
(2, 2, 3, 1, 3200000.00),
(3, 2, 2, 1, 4500000.00),
(4, 3, 4, 1, 5200000.00),
(5, 4, 4, 1, 5200000.00),
(6, 5, 3, 1, 3200000.00),
(7, 6, 3, 1, 3200000.00),
(8, 7, 3, 1, 3200000.00),
(9, 8, 4, 1, 5200000.00),
(10, 9, 4, 1, 5200000.00),
(11, 10, 3, 2, 3200000.00),
(12, 11, 4, 1, 5200000.00),
(13, 12, 4, 2, 5200000.00),
(14, 12, 3, 1, 3200000.00),
(15, 13, 3, 1, 3200000.00),
(16, 14, 3, 1, 3200000.00),
(17, 14, 4, 2, 5200000.00),
(18, 15, 2, 1, 4500000.00),
(19, 16, 3, 1, 0.00),
(20, 17, 4, 3, 0.00),
(21, 18, 4, 1, 0.00),
(22, 18, 3, 1, 0.00),
(23, 19, 3, 1, 0.00),
(24, 19, 1, 1, 0.00),
(25, 20, 4, 1, 0.00),
(26, 20, 3, 1, 0.00),
(27, 21, 4, 8, 0.00),
(28, 21, 3, 1, 0.00),
(29, 22, 4, 3, 0.00),
(30, 23, 4, 1, 0.00),
(31, 23, 2, 1, 0.00),
(32, 24, 4, 9, 0.00),
(33, 25, 4, 1, 0.00),
(34, 26, 5, 1, 0.00),
(35, 27, 1, 1, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(20,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `image_url` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `stock`, `image_url`, `category_id`) VALUES
(1, 'Casio MTP-1302', 'Dây thép, kính cứng', 1500000.00, 19, 'casio-mtp-1302.jpg', 1),
(2, 'Citizen Eco-Drive', 'Năng lượng ánh sáng', 4500000.00, 15, 'citizen-eco-drive.jpg', 1),
(3, 'Daniel Wellington Petite', 'Thanh lịch', 3200000.00, 11, 'daniel-wellington-petite.jpg', 2),
(4, 'Seiko 5 Sports', 'Đòng hồ đẹp, đậm chất nam tính.', 5200000.00, 22, 'seiko-5-sports.jpg', 1),
(5, 'Casio', 'Đồng hồ tuổi thơ', 1000000.00, 31, '68cda0c0b890f.jpg', 1),
(6, 'Rolex', 'Đồng hồ dành cho giới quý tộc', 99999999.99, 5, '68d514fde86eb.jpg', 1),
(7, 'Seiko SARY132 Presage Watch 40.5mm', 'Đồng hồ nữ nổi tiếng', 13750000.00, 10, '68d515fcd817b.webp', 2),
(8, 'Seiko SARY132 Presage Watch 40.5mm', 'Thương hiệu đồng hồ nữ nổi tiếng ', 17750000.00, 12, '68d5168b77250.jpg', 2),
(9, 'Rolex Submariner 40 116610LV ‘Hulk’ Mặt Số Xanh Lá 116610LV-0002', 'Rolex Submariner 40 phiên bản 116610LV, được mệnh danh là “Hulk” trong cộng đồng yêu thích đồng hồ cao cấp, đại diện cho sự kết hợp hoàn hảo giữa tính năng thể thao và vẻ đẹp thời thượng. Rolex 116610LV nổi bật với thiết kế mặt số xanh lá độc đáo, tạo nên dấu ấn khác biệt so với các phiên bản Submariner truyền thống.', 445000000.00, 2, '68d690b5ad881.png', 1),
(10, 'Tag Heuer Aquaracer Professional 200 Solargraph Watch 34mm', 'Trải nghiệm vẻ đẹp vĩnh cửu của cực quang với chiếc TAG Heuer Aquaracer theo chủ đề màu xanh cực này, được trang bị bộ máy Solargraph của chúng tôi. Được chế tác dành cho nhà thám hiểm hiện đại, chiếc đồng hồ 34 mm này là một công cụ đa năng dễ dàng chuyển đổi từ thiên nhiên hoang dã sang cảnh quan thành phố.\r\n\r\nVỏ và dây đeo bằng thép không gỉ tông màu bạc. Vành bezel bằng thép không gỉ tông màu bạc xoay một chiều. Mặt số màu xanh lá cây với kim và vạch chỉ giờ tông màu bạc. Vạch chỉ phút xung quanh vành ngoài. Kiểu mặt số: Analog. Kim và vạch chỉ giờ phát quang. Hiển thị ngày ở vị trí 3 giờ. Bộ máy thạch anh. Mặt kính sapphire chống trầy xước. Núm vặn vặn chặt. Nắp lưng chắc chắn. Hình dạng vỏ tròn, kích thước vỏ: 34 mm. Khóa gập có chốt an toàn. Chống nước ở độ sâu 200 mét / 660 feet. Chức năng: ngày, giờ, phút, giây. Dòng Aquaracer. Kiểu đồng hồ thể thao. Nhãn đồng hồ: Swiss Made.', 65527000.00, 8, '68d6933fefe84.webp', 2),
(11, 'Omega Constellation Sedna 18K Gold Diamonds Watch 25mm', 'Mẫu 25 mm này được chế tác bằng Vàng Sedna™ 18K và có vành bezel lát kim cương sáng bóng. Mặt số màu hồng bạc PVD được tạo họa tiết Supernova đặc biệt thông qua quá trình khắc điện hóa, trong khi các chi tiết khác bao gồm kim và ngôi sao bằng Vàng Sedna™ 18K, cùng các vạch chỉ giờ bằng kim cương trong giá đỡ Vàng Sedna™ 18K.\r\n\r\nKích thước vỏ: 25mm\r\nChất liệu vỏ: Vàng Sedna™\r\nMàu vỏ: Vàng hồng\r\nVấu: 16 mm\r\nĐộ dày: 8,1 mm\r\nKhả năng chống nước của vỏ: 3 ATM\r\nPha lê: Pha lê Sapphire có lớp phủ chống phản quang ở cả hai mặt\r\nChất liệu dây đeo: Vàng Sedna™\r\nMàu dây đeo: Vàng hồng\r\nMàu mặt số: Hoa hồng bạc với Kim cương\r\nBộ máy: Thạch anh', 633955000.00, 2, '68d697a115b9d.webp', 2),
(12, 'Swarovski Crystalline Lustre Watch 33mm', 'Với màu sắc vui tươi, chiếc đồng hồ nổi bật này sẽ làm bừng sáng từng giờ trong ngày của bạn. Vỏ 33mm được làm bằng thép không gỉ, trong khi bên dưới mặt kính sapphire hình vòm, mặt đồng hồ được làm giàu với khoảng 3.460 viên pha lê có tông màu xanh lam rực rỡ. Sự thanh lịch hơn được tạo nên thông qua logo thiên nga Swarovski mang tính biểu tượng ở vị trí 12 giờ, cũng như viên pha lê bổ sung được đặt trong núm điều chỉnh của đồng hồ. Chiếc đồng hồ sản xuất tại Thụy Sĩ này có khả năng chống nước ở độ sâu 50m và được trình bày trên dây đeo bằng da bê Ý màu xanh lam.\r\nKích thước vỏ: 33 mm x 33 mm\r\nChiều dài dây đồng hồ: 16,5 cm\r\nChất liệu: Pha lê, Thép không gỉ\r\nMàu sắc: Xanh lam\r\nKiểu khóa: Khóa\r\nChất liệu dây đeo: Da bê Ý\r\nSản xuất tại: Thụy Sĩ\r\nCơ chế: Bộ máy Quartz', 13750000.00, 20, '68d69b4c138d9.webp', 2),
(13, 'Rado Captain Cook Automatic 43mm', 'Captain Cook Chronograph đeo mặt kính sapphire chống trầy xước hình hộp đặc trưng với phương pháp xử lý chống phản chiếu trên cả hai mặt. Vỏ đồng mỏng, đầy phong cách, đường kính 43 mm, có lớp khảm gốm công nghệ cao màu xanh lam bóng trên viền, bổ sung cho mặt số màu xanh tia nắng. Các con số, điểm đánh dấu và hình tam giác được xử lý bằng Super-LumiNova&reg;. Bên trong, bộ chuyển động tự động R801 mới, mỏng hơn, với 37 chân kính, 5 kim và khả năng dự trữ năng lượng 59 giờ nhờ cơ chế chống từ tính Nivachron. dây tóc, vượt quá yêu cầu kiểm tra tiêu chuẩn từ 3 đến 5 vị trí để có độ chính xác cao hơn. Mẫu này đi kèm dây đeo vải có sọc vàng ở giữa cũng như dây đeo da màu xanh lam và dây đeo vải bổ sung màu xanh đậm.\r\nTổng quan\r\nCó thể khắc: Không\r\nTên sản phẩm: Đồng hồ bấm giờ tự động Captain Cook\r\nMã hàng: R3214620\r\nSự chuyển động\r\nLoại chuyển động: Tự động\r\nDự trữ năng lượng chuyển động: 59 giờ\r\nSố tham chiếu chuyển động: 03.801.222\r\nTrường hợp\r\nChất liệu vỏ: Đồng, Gốm công nghệ cao, Titan\r\nĐộ dày vỏ: 14,8 mm\r\nKhả năng chống nước của vỏ: 30 bar (300 m)\r\nMàu vỏ (web): màu\r\nKích thước vỏ: 43,0 mm\r\nVỏ pha lê: Tinh thể sapphire có lớp phủ chống phản chiếu ở cả hai mặt\r\nQuay số\r\nMàu quay số: Xanh lam\r\nVòng đeo tay\r\nChất liệu vòng đeo tay: Vải', 117206000.00, 6, '68d69d7536b5b.webp', 1),
(14, 'Chopard Alpine Eagle XL Chrono 295387-9001 Watch 44mm', 'Thanh lịch nhưng vẫn thể thao, Alpine Eagle XL Chrono mới là phiên bản hiện đại của St. Moritz ra mắt năm 1980, chiếc đồng hồ đầu tiên được thiết kế bởi Karl-Friedrich Scheufele, hiện là Đồng chủ tịch của Chopard. Thể hiện niềm đam mê của người sáng tạo ra nó đối với dãy Alps và lấy cảm hứng từ sự cao quý của đại bàng, chiếc đồng hồ này được chế tác bằng vàng hồng 18k và titan gốm, có bộ máy bấm giờ tích hợp được chứng nhận đồng hồ bấm giờ với tính năng flyback. Alpine Eagle tôn vinh những chú đại bàng ngày nay - những người đầy tham vọng luôn vượt qua chính mình mỗi ngày và có tầm nhìn là nguồn cảm hứng cho những người đồng cấp. Quyết đoán và tiên phong, họ vươn lên với những thách thức của ngày mai với sự hăng hái và theo bản năng nhận thức được tầm quan trọng của các vấn đề môi trường.\r\n\r\nKim loại Vàng hồng 18k và titan\r\nĐường kính vỏ 44\r\nĐộ dày 13,15 mm\r\nMặt số màu đen tuyệt đối thu được thông qua xử lý mạ điện - thiết kế hoàn thiện lấy cảm hứng từ mống mắt đại bàng - số La Mã mạ vàng và các chỉ số được phủ Super-LumiNova\r\nChống nước 100 mét\r\nMặt sau vỏ bằng tinh thể sapphire trong suốt\r\nChất liệu núm điều chỉnh Vàng hồng 18k\r\nKiểu núm điều chỉnh vặn chặt\r\nMặt trước bằng kính sapphire chống trầy xước chống lóa\r\nBộ máy CHOPARD 03.05-C\r\nKiểu lên dây cót bộ máy cơ tự lên dây cót\r\nChức năng ngày, giây nhỏ, giờ và phút, bộ đếm 12 giờ, bộ đếm 30 phút nhảy, kim giây bấm giờ\r\nChức năng bấm giờ phức tạp, chức năng flyback\r\nDự trữ năng lượng Dự trữ năng lượng khoảng 60 giờ\r\nChứng nhận Đồng hồ bấm giờ được chứng nhận (COSC)\r\nTần số 4 Hz (28.800 dao động mỗi giờ)\r\nKích thước bộ máy Ø 28,80 mm\r\nĐộ dày chuyển động 7,60 mm\r\nSố lượng bộ phận chuyển động 310 Chân kính 45\r\nLoại khóa khóa chốt\r\nChất liệu khóa titan\r\nDây đeo da bê màu đen (mờ)', 1108260000.00, 1, '68d69dbe46947.webp', 1),
(15, 'Michael Kors Maritime Black Limited Edition Watch 45mm', 'Đồng hồ Michael Kors\' Limited Edition 45mm Maritime có mặt số skeleton đen và vàng, vỏ carbon rèn, vành trên cùng có đốm vàng, chuyển động ba kim và dây đeo silicon màu đen. Chỉ với 500 chiếc được sản xuất, sản phẩm đặc biệt này sẽ không tồn tại lâu!\r\n\r\nChi tiết sản phẩm\r\nKích thước vỏ: 45MM\r\nChuyển động: Tự động ba kim\r\nNền tảng: MARITIME\r\nChất liệu dây đeo: Silicone\r\nMàu dây đeo: Đen\r\nKhả năng chống nước của vỏ: 20 ATM\r\nChất liệu vỏ: Sợi carbon, Thép không gỉ\r\nMàu vỏ: Đen, Vàng\r\nMàu mặt số: Đen\r\nChiều rộng dây đeo: 22MM\r\nKhóa: Khóa dây đeo một chấu\r\nChu vi bên trong dây đeo: 200+/- 5MM\r\nLoại pha lê: Khoáng chất\r\nLoại pin: Không có pin', 13030000.00, 22, '68d6a04fa42f7.webp', 1),
(16, 'Swatch Clear Water Chronograph Quartz Blue 40mm', 'Sự miêu tả\r\nVỏ thép không gỉ với vòng thép không gỉ.\r\nViền cố định bằng thép không gỉ với một vòng màu xanh dát.\r\nMặt số màu xanh lam với các kim có tông màu bạc sáng và vạch chỉ giờ bằng chữ số Ả Rập.\r\nĐiểm đánh dấu phút xung quanh vành ngoài.\r\nLoại quay số: Analog.\r\nBàn tay và điểm đánh dấu phát quang.\r\nHiển thị ngày ở vị trí 6 giờ.\r\nChronograph - ba mặt số phụ hiển thị: 60 giây, 60 phút và 1/10 giây.\r\nChuyển động thạch anh.\r\nTinh thể thủy tinh plexi.\r\nKéo/đẩy vương miện.\r\nVỏ sau chắc chắn.\r\nHình dạng vỏ tròn.\r\nKích thước vỏ: 40 mm.\r\nĐộ dày vỏ: 12 mm.\r\nChiều rộng dải: 22 mm.\r\nGấp qua khóa bằng chốt an toàn.\r\nChống nước ở độ sâu 30 mét / 100 feet.\r\nChức năng: đồng hồ bấm giờ, ngày, giờ, phút, giây.\r\nPhong cách đồng hồ giản dị.', 7391000.00, 26, '68d6a2826596b.webp', 1),
(17, 'Michael Kors Maritime Green Silicone Watch 42mm', 'Kích thước vỏ: 42MM, Bộ máy: Quartz Ba kim chỉ ngày, Nền tảng: MARITIME, Chất liệu dây đeo: Silicone, Màu dây đeo: Đen, Khả năng chống nước của vỏ: 20 ATM, Chất liệu vỏ: Thép không gỉ, Màu vỏ: Bạc, Màu mặt số: Xanh lá cây, Chiều rộng dây đeo: 22MM, Khóa: Dây đeo Deployant, Dây đeo, Chu vi bên trong: 200+/- 5MM, Loại tinh thể: Khoáng chất, Loại pin: SR626SW', 5820000.00, 22, '68d6a387a1c55.webp', 1),
(18, 'Swarovski Certa Watch 37mm', 'Chiếc đồng hồ Certa này kết hợp hoàn hảo phong cách đương đại với sự tinh tế đặc trưng của Swarovski. Vỏ tròn 30mm được làm bằng lớp hoàn thiện tông màu vàng hồng tuyệt đẹp và có vành được đính 30 viên pha lê. Bên dưới lớp kính khoáng, mặt số guilloché mê hồn được lộ ra, với logo thiên nga Swarovski ở vị trí 12 giờ, cùng với các vạch chỉ giờ được tạo ra từ pha lê tròn và pha lê baguette. Ngoài ra còn có một viên pha lê duy nhất được đặt trong núm điều chỉnh của đồng hồ. Để tạo phong cách cho cổ tay, chiếc đồng hồ được trình bày trên một vòng đeo tay bảy mắt xích với lớp hoàn thiện tông màu vàng hồng. Chiếc đồng hồ sản xuất tại Thụy Sĩ này có khả năng chống nước ở độ sâu 50m và được thiết kế để giúp bạn luôn đúng giờ cho những dịp hàng ngày với sự tinh tế tuyệt vời.\r\nKích thước vỏ: 1 1/8 inch x 1 1/8 inch\r\nChiều dài dây đeo đồng hồ: 5 1/2 inch\r\nChất liệu: Pha lê, PVD tông màu vàng hồng\r\nMàu sắc: Tông màu vàng hồng\r\nChất liệu dây đeo: Kim loại\r\nSản xuất tại: Thụy Sĩ\r\nCơ chế: Bộ máy Quartz', 11000000.00, 15, '68d6a446403be.webp', 2),
(19, 'Movado Bangles Gold-Tone Watch 24mm', 'Thiết kế hiện đại, điêu khắc thanh lịch. Đồng hồ Movado Intrigue dành cho nữ, vỏ thép không gỉ 24 mm, mặt số xà cừ trắng, mạ vàng PVD, bộ máy thạch anh Thụy Sĩ.', 20177000.00, 14, '68d6a4a146143.webp', 2),
(20, 'Bulova Classic Crystal Watch 27mm', 'Từ Bộ sưu tập cổ điển của Bulova, chiếc đồng hồ này có vỏ bằng thép không gỉ và vàng hồng hai tông màu, mặt số xà cừ trắng với 8 viên kim cương được đính và được tăng cường bằng các vạch chỉ giờ và kim màu vàng hồng. Các tính năng bổ sung bao gồm 24 viên kim cương đính trên vành, kính khoáng phẳng và dây đeo bằng thép không gỉ và vàng hồng hai tông màu với khóa gập ngắn có thể đẩy hai lần.\r\nBộ máy:: Thạch anh\r\nLoại kính:: Khoáng\r\nĐường kính vỏ:: 27 mm\r\nĐộ dày vỏ:: 0 mm\r\nKhả năng chống nước:: WR30/3Bar [Chống nước bắn]', 12280000.00, 11, '68d6a5406dddb.webp', 2);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `user_id`, `rating`, `comment`, `created_at`) VALUES
(1, 1, 1, 5, 'Đồng hồ Casio MTP-1302 rất đẹp và chắc chắn. Dây đeo kim loại chắc chắn, thiết kế sang trọng phù hợp đi làm.', '2025-09-17 04:01:49'),
(2, 2, 1, 4, 'Citizen Eco-Drive sử dụng năng lượng ánh sáng rất tiện lợi, thiết kế tinh tế!', '2025-09-18 09:00:00'),
(3, 3, 2, 5, 'Daniel Wellington Petite quá thanh lịch, phù hợp với các dịp đặc biệt!', '2025-09-18 09:05:00'),
(4, 4, 3, 3, 'Seiko 5 Sports đẹp nhưng dây đeo hơi nặng, cần cải thiện độ thoải mái.', '2025-09-18 09:10:00'),
(5, 1, 3, 4, 'Casio MTP-1302 bền bỉ, giá trị vượt trội so với giá tiền.', '2025-09-18 09:15:00'),
(6, 4, 1, 5, 'Rất ấn tượng với Seiko 5 Sports, chất lượng xứng đáng với thương hiệu!', '2025-09-18 09:20:00'),
(25, 4, 6, 5, 'Rất đẹp', '2025-09-19 18:18:19'),
(26, 5, 6, 5, 'đồng hồ mang lại tuổi thơ đáng đồng tiền', '2025-09-19 18:32:12');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expiry` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `full_name`, `address`, `phone`, `role`, `reset_token`, `reset_expiry`, `created_at`) VALUES
(1, 'Nguyễn Văn A', '$2y$10$bDrTHyQoh7oX5LIEyfzOpuHLEA/0H9e6UfJymKnI7.kzIAev1yCTG', 'duyih122@gmail.com', 'user', 'quê hai ngón', '0383177942', 'user', NULL, NULL, '2025-09-14 16:31:51'),
(2, 'jungha', '123456@Ab', 'tramy070720@icloud.com', 'Nguyễn Tấn Dũng', 'Hà Nội', '0988991233', 'user', NULL, NULL, '2025-09-15 06:28:39'),
(3, 'admin', '$2y$10$1yjHh/RIu0hhTDOFts/vsuHnPLuBFVlY05CUebVsvHqNj/1byXtPS', 'admin2@gmail.com', 'admin1', 'Hai ngón', '0383177942', 'admin', NULL, NULL, '2025-09-17 04:41:52'),
(5, 'jun1', '123456@Ab', 'jun1@gmail.com', NULL, NULL, NULL, 'user', NULL, NULL, '2025-09-19 17:06:16'),
(6, 'admin2', '$2y$10$QBmKNmPnoZBcK9tkBa.KQOJs3G39MptYLpyGnECXiA26y4ZZs46/6', 'admin3@gmail.com', 'admin3', 'Hà Nội', '0383177942', 'admin', NULL, NULL, '2025-09-19 18:14:44'),
(7, 'NEWUSER', '$2y$10$QCDwYwEfkJaQupVkZAJsP.lFUQ9XG8F4ZeDCGQxsB4AiUvzEQnvE6', 'email@example.test', 'Tester', 'Ha Noi', '0123456789', 'user', NULL, NULL, '2025-09-23 05:51:12'),
(8, 'admin4', '$2y$10$KUIBF.IPY9Z3T52a5B5vsOEG8M54u9AFc.4R6NSF97CzicXBmW8XC', 'admin4@gmail.com', 'Nguyễn Tấn Dũng', 'Hà Nội', '0383177942', 'admin', NULL, NULL, '2025-09-25 08:58:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_cart_item` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_orders_user_id` (`user_id`),
  ADD KEY `idx_orders_status` (`status`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_products_category` (`category_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carts_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
