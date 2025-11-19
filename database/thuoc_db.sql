-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 12, 2025 lúc 09:54 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `thuoc_tay`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chi_tiet_don_hang`
--

CREATE TABLE `chi_tiet_don_hang` (
  `MaChiTiet` int(11) NOT NULL,
  `MaDonHang` int(11) NOT NULL,
  `MaThuoc` int(11) NOT NULL,
  `SoLuong` int(11) NOT NULL,
  `DonGia` decimal(10,2) DEFAULT NULL,
  `ThanhTien` decimal(12,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ct_doi_tuong`
--

CREATE TABLE `ct_doi_tuong` (
  `MaThuoc` int(11) NOT NULL,
  `MaDoiTuong` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ct_tac_dung_phu`
--

CREATE TABLE `ct_tac_dung_phu` (
  `MaThuoc` int(11) NOT NULL,
  `MaTacDungPhu` int(11) NOT NULL,
  `DoTuongPhuThuoc` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ct_thanh_phan`
--

CREATE TABLE `ct_thanh_phan` (
  `MaThuoc` int(11) NOT NULL,
  `MaThanhPhan` int(11) NOT NULL,
  `HamLuong` varchar(100) DEFAULT NULL,
  `Note` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `doi_tuong_su_dung`
--

CREATE TABLE `doi_tuong_su_dung` (
  `MaDoiTuong` int(11) NOT NULL,
  `TenDoiTuong` varchar(100) NOT NULL,
  `MoTa` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `don_hang`
--

CREATE TABLE `don_hang` (
  `MaDonHang` int(11) NOT NULL,
  `MaNguoiDung` int(11) NOT NULL,
  `NgayDatHang` datetime NOT NULL,
  `TongTien` decimal(12,2) DEFAULT NULL,
  `TrangThai` varchar(50) DEFAULT NULL,
  `PhuongThucThanhToan` varchar(100) DEFAULT NULL,
  `DiaChiGiaoHang` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nguoi_dung`
--

CREATE TABLE `nguoi_dung` (
  `MaNguoiDung` int(11) NOT NULL,
  `HoTen` varchar(150) NOT NULL,
  `Email` varchar(150) NOT NULL,
  `MatKhau` varchar(255) NOT NULL,
  `VaiTro` varchar(50) NOT NULL,
  `DiaChi` varchar(255) DEFAULT NULL,
  `SoDienThoai` varchar(20) DEFAULT NULL,
  `NgayTao` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhom_thuoc`
--

CREATE TABLE `nhom_thuoc` (
  `MaNhomThuoc` int(11) NOT NULL,
  `TenNhomThuoc` varchar(100) NOT NULL,
  `MoTa` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nuoc_san_xuat`
--

CREATE TABLE `nuoc_san_xuat` (
  `MaNuocSX` int(11) NOT NULL,
  `TenNuocSX` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tac_dung_phu`
--

CREATE TABLE `tac_dung_phu` (
  `MaTacDungPhu` int(11) NOT NULL,
  `TenTacDungPhu` varchar(150) NOT NULL,
  `MoTa` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thanh_phan`
--

CREATE TABLE `thanh_phan` (
  `MaThanhPhan` int(11) NOT NULL,
  `TenThanhPhan` varchar(100) NOT NULL,
  `MoTa` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thuoc`
--

CREATE TABLE `thuoc` (
  `MaThuoc` int(11) NOT NULL,
  `TenThuoc` varchar(150) NOT NULL,
  `MaNhomThuoc` int(11) NOT NULL,
  `MaNuocSX` int(11) DEFAULT NULL,
  `MaThuongHieu` int(11) DEFAULT NULL,
  `GiaBan` decimal(10,2) DEFAULT NULL,
  `DonViTinh` varchar(50) DEFAULT NULL,
  `MoTa` text DEFAULT NULL,
  `HinhAnh` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thuong_hieu`
--

CREATE TABLE `thuong_hieu` (
  `MaThuongHieu` int(11) NOT NULL,
  `TenThuongHieu` varchar(150) NOT NULL,
  `DiaChi` varchar(255) DEFAULT NULL,
  `QuocGia` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `chi_tiet_don_hang`
--
ALTER TABLE `chi_tiet_don_hang`
  ADD PRIMARY KEY (`MaChiTiet`),
  ADD KEY `MaDonHang` (`MaDonHang`),
  ADD KEY `MaThuoc` (`MaThuoc`);

--
-- Chỉ mục cho bảng `ct_doi_tuong`
--
ALTER TABLE `ct_doi_tuong`
  ADD PRIMARY KEY (`MaThuoc`,`MaDoiTuong`),
  ADD KEY `MaDoiTuong` (`MaDoiTuong`);

--
-- Chỉ mục cho bảng `ct_tac_dung_phu`
--
ALTER TABLE `ct_tac_dung_phu`
  ADD PRIMARY KEY (`MaThuoc`,`MaTacDungPhu`),
  ADD KEY `MaTacDungPhu` (`MaTacDungPhu`);

--
-- Chỉ mục cho bảng `ct_thanh_phan`
--
ALTER TABLE `ct_thanh_phan`
  ADD PRIMARY KEY (`MaThuoc`,`MaThanhPhan`),
  ADD KEY `MaThanhPhan` (`MaThanhPhan`);

--
-- Chỉ mục cho bảng `doi_tuong_su_dung`
--
ALTER TABLE `doi_tuong_su_dung`
  ADD PRIMARY KEY (`MaDoiTuong`);

--
-- Chỉ mục cho bảng `don_hang`
--
ALTER TABLE `don_hang`
  ADD PRIMARY KEY (`MaDonHang`),
  ADD KEY `MaNguoiDung` (`MaNguoiDung`);

--
-- Chỉ mục cho bảng `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  ADD PRIMARY KEY (`MaNguoiDung`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Chỉ mục cho bảng `nhom_thuoc`
--
ALTER TABLE `nhom_thuoc`
  ADD PRIMARY KEY (`MaNhomThuoc`);

--
-- Chỉ mục cho bảng `nuoc_san_xuat`
--
ALTER TABLE `nuoc_san_xuat`
  ADD PRIMARY KEY (`MaNuocSX`);

--
-- Chỉ mục cho bảng `tac_dung_phu`
--
ALTER TABLE `tac_dung_phu`
  ADD PRIMARY KEY (`MaTacDungPhu`);

--
-- Chỉ mục cho bảng `thanh_phan`
--
ALTER TABLE `thanh_phan`
  ADD PRIMARY KEY (`MaThanhPhan`);

--
-- Chỉ mục cho bảng `thuoc`
--
ALTER TABLE `thuoc`
  ADD PRIMARY KEY (`MaThuoc`),
  ADD KEY `MaNhomThuoc` (`MaNhomThuoc`),
  ADD KEY `MaNuocSX` (`MaNuocSX`),
  ADD KEY `MaThuongHieu` (`MaThuongHieu`);

--
-- Chỉ mục cho bảng `thuong_hieu`
--
ALTER TABLE `thuong_hieu`
  ADD PRIMARY KEY (`MaThuongHieu`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `chi_tiet_don_hang`
--
ALTER TABLE `chi_tiet_don_hang`
  MODIFY `MaChiTiet` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `doi_tuong_su_dung`
--
ALTER TABLE `doi_tuong_su_dung`
  MODIFY `MaDoiTuong` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `don_hang`
--
ALTER TABLE `don_hang`
  MODIFY `MaDonHang` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  MODIFY `MaNguoiDung` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `nhom_thuoc`
--
ALTER TABLE `nhom_thuoc`
  MODIFY `MaNhomThuoc` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `nuoc_san_xuat`
--
ALTER TABLE `nuoc_san_xuat`
  MODIFY `MaNuocSX` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `tac_dung_phu`
--
ALTER TABLE `tac_dung_phu`
  MODIFY `MaTacDungPhu` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `thanh_phan`
--
ALTER TABLE `thanh_phan`
  MODIFY `MaThanhPhan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `thuoc`
--
ALTER TABLE `thuoc`
  MODIFY `MaThuoc` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `thuong_hieu`
--
ALTER TABLE `thuong_hieu`
  MODIFY `MaThuongHieu` int(11) NOT NULL AUTO_INCREMENT;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `chi_tiet_don_hang`
--
ALTER TABLE `chi_tiet_don_hang`
  ADD CONSTRAINT `chi_tiet_don_hang_ibfk_1` FOREIGN KEY (`MaDonHang`) REFERENCES `don_hang` (`MaDonHang`),
  ADD CONSTRAINT `chi_tiet_don_hang_ibfk_2` FOREIGN KEY (`MaThuoc`) REFERENCES `thuoc` (`MaThuoc`);

--
-- Các ràng buộc cho bảng `ct_doi_tuong`
--
ALTER TABLE `ct_doi_tuong`
  ADD CONSTRAINT `ct_doi_tuong_ibfk_1` FOREIGN KEY (`MaThuoc`) REFERENCES `thuoc` (`MaThuoc`),
  ADD CONSTRAINT `ct_doi_tuong_ibfk_2` FOREIGN KEY (`MaDoiTuong`) REFERENCES `doi_tuong_su_dung` (`MaDoiTuong`);

--
-- Các ràng buộc cho bảng `ct_tac_dung_phu`
--
ALTER TABLE `ct_tac_dung_phu`
  ADD CONSTRAINT `ct_tac_dung_phu_ibfk_1` FOREIGN KEY (`MaThuoc`) REFERENCES `thuoc` (`MaThuoc`),
  ADD CONSTRAINT `ct_tac_dung_phu_ibfk_2` FOREIGN KEY (`MaTacDungPhu`) REFERENCES `tac_dung_phu` (`MaTacDungPhu`);

--
-- Các ràng buộc cho bảng `ct_thanh_phan`
--
ALTER TABLE `ct_thanh_phan`
  ADD CONSTRAINT `ct_thanh_phan_ibfk_1` FOREIGN KEY (`MaThuoc`) REFERENCES `thuoc` (`MaThuoc`),
  ADD CONSTRAINT `ct_thanh_phan_ibfk_2` FOREIGN KEY (`MaThanhPhan`) REFERENCES `thanh_phan` (`MaThanhPhan`);

--
-- Các ràng buộc cho bảng `don_hang`
--
ALTER TABLE `don_hang`
  ADD CONSTRAINT `don_hang_ibfk_1` FOREIGN KEY (`MaNguoiDung`) REFERENCES `nguoi_dung` (`MaNguoiDung`);

--
-- Các ràng buộc cho bảng `thuoc`
--
ALTER TABLE `thuoc`
  ADD CONSTRAINT `thuoc_ibfk_1` FOREIGN KEY (`MaNhomThuoc`) REFERENCES `nhom_thuoc` (`MaNhomThuoc`),
  ADD CONSTRAINT `thuoc_ibfk_2` FOREIGN KEY (`MaNuocSX`) REFERENCES `nuoc_san_xuat` (`MaNuocSX`),
  ADD CONSTRAINT `thuoc_ibfk_3` FOREIGN KEY (`MaThuongHieu`) REFERENCES `thuong_hieu` (`MaThuongHieu`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
