CREATE DATABASE IF NOT EXISTS giua_ky_php CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE giua_ky_php;

CREATE TABLE IF NOT EXISTS khoavien (
    MaKhoaVien VARCHAR(3) PRIMARY KEY,
    TenKhoaVien VARCHAR(30) NOT NULL,
    Phone VARCHAR(10) NOT NULL,
    Email VARCHAR(30) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS sinhvien (
    MaSV VARCHAR(10) PRIMARY KEY,
    MaKhoaVien VARCHAR(3) NOT NULL,
    Lop VARCHAR(10) NOT NULL,
    HoTen VARCHAR(50) NOT NULL,
    NgaySinh VARCHAR(30) NOT NULL,
    CONSTRAINT fk_sinhvien_khoavien FOREIGN KEY (MaKhoaVien) REFERENCES khoavien(MaKhoaVien)
) ENGINE=InnoDB;

INSERT IGNORE INTO khoavien (MaKhoaVien, TenKhoaVien, Phone, Email) VALUES
('CNT', 'Công nghệ thông tin', '0238000001', 'cntt@example.test'),
('KTE', 'Kinh tế', '0238000002', 'kinhte@example.test'),
('NNG', 'Ngoại ngữ', '0238000003', 'ngoaingu@example.test'),
('TUD', 'Toán ứng dụng', '0238000004', 'toan@example.test'),
('DTV', 'Điện tử viễn thông', '0238000005', 'dientu@example.test');

INSERT IGNORE INTO sinhvien (MaSV, MaKhoaVien, Lop, HoTen, NgaySinh) VALUES
('SV001', 'CNT', '65K1-CNTT', 'Nguyễn Minh Anh', '2006-02-15'),
('SV002', 'CNT', '65K2-CNTT', 'Trần Quang Huy', '2006-06-20'),
('SV003', 'KTE', '65K1-KT', 'Lê Thu Trang', '2006-03-08'),
('SV004', 'NNG', '65K1-NN', 'Phạm Ngọc Linh', '2006-11-12'),
('SV005', 'TUD', '65K1-TUD', 'Đỗ Hoàng Nam', '2006-07-04');

