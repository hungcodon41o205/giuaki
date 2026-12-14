CREATE DATABASE IF NOT EXISTS gki CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gki;
CREATE TABLE khoavien (MaKhoaVien VARCHAR(3) PRIMARY KEY, TenKhoaVien VARCHAR(30), Phone VARCHAR(10), Email VARCHAR(30));
CREATE TABLE sinhvien (MaSV VARCHAR(10) PRIMARY KEY, MaKhoaVien VARCHAR(3), Lop VARCHAR(10), HoTen VARCHAR(50), NgaySinh VARCHAR(30), FOREIGN KEY (MaKhoaVien) REFERENCES khoavien(MaKhoaVien));
INSERT INTO khoavien VALUES
('CNT','CNTT','0123456789','cnt@gmail.com'),('KTE','Kinh tế','0123456789','kte@gmail.com'),('SPH','Sư phạm','0123456789','sp@gmail.com'),('LUA','Luật','0123456789','l@gmail.com'),('NNA','Ngoại ngữ','0123456789','nn@gmail.com');
INSERT INTO sinhvien VALUES
('SV01','CNT','K1','Nguyễn Văn An','2005-01-01'),('SV02','CNT','K1','Nguyễn Văn Bình','2005-01-01'),('SV03','KTE','K2','Trần Văn Nam','2005-01-01'),('SV04','SPH','K3','Lê Thị Hoa','2005-01-01'),('SV05','LUA','K4','Phạm Văn Hùng','2005-01-01');
