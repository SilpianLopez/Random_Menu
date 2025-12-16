-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- 생성 시간: 25-12-16 14:57
-- 서버 버전: 10.4.32-MariaDB
-- PHP 버전: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- 데이터베이스: `menu_db`
--

-- --------------------------------------------------------

--
-- 테이블 구조 `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- 테이블의 덤프 데이터 `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(5, '분식'),
(4, '양식'),
(3, '일식'),
(2, '중식'),
(6, '치킨'),
(1, '한식');

-- --------------------------------------------------------

--
-- 테이블 구조 `menus`
--

CREATE TABLE `menus` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- 테이블의 덤프 데이터 `menus`
--

INSERT INTO `menus` (`id`, `category_id`, `name`) VALUES
(1, 1, '김치찌개'),
(2, 1, '된장찌개'),
(3, 1, '순두부찌개'),
(4, 1, '비빔밥'),
(5, 1, '불고기'),
(6, 1, '삼겹살'),
(7, 1, '냉면'),
(8, 1, '갈비탕'),
(9, 1, '설렁탕'),
(10, 1, '제육볶음'),
(11, 1, '김치볶음밥'),
(12, 1, '순대국'),
(13, 1, '칼국수'),
(14, 1, '떡볶이'),
(15, 1, '잡채'),
(16, 2, '짜장면'),
(17, 2, '짬뽕'),
(18, 2, '탕수육'),
(19, 2, '볶음밥'),
(20, 2, '깐풍기'),
(21, 2, '마파두부'),
(22, 2, '유산슬'),
(23, 2, '양장피'),
(24, 2, '동파육'),
(25, 2, '라조기'),
(26, 2, '팔보채'),
(27, 2, '칠리새우'),
(28, 2, '고추잡채'),
(29, 2, '깐쇼새우'),
(30, 2, '유니짜장'),
(31, 3, '초밥'),
(32, 3, '라멘'),
(33, 3, '우동'),
(34, 3, '돈카츠'),
(35, 3, '규동'),
(36, 3, '카레라이스'),
(37, 3, '오꼬노미야끼'),
(38, 3, '오니기리'),
(39, 3, '소바'),
(40, 3, '가츠동'),
(41, 3, '야키니쿠'),
(42, 3, '사시미'),
(43, 3, '텐동'),
(44, 3, '나베'),
(45, 3, '규카츠'),
(46, 4, '파스타'),
(47, 4, '피자'),
(48, 4, '스테이크'),
(49, 4, '리조또'),
(50, 4, '햄버거'),
(51, 4, '샐러드'),
(52, 4, '샌드위치'),
(53, 4, '그라탕'),
(54, 4, '오믈렛'),
(55, 4, '팬케이크'),
(56, 4, '브런치'),
(57, 4, '타코'),
(58, 4, '부리또'),
(59, 4, '파니니'),
(60, 4, '크림파스타'),
(61, 5, '떡볶이'),
(62, 5, '순대'),
(63, 5, '튀김'),
(64, 5, '김밥'),
(65, 5, '라면'),
(66, 5, '우동'),
(67, 5, '쫄면'),
(68, 5, '잔치국수'),
(69, 5, '만두'),
(70, 5, '어묵'),
(71, 5, '핫도그'),
(72, 5, '토스트'),
(73, 5, '라볶이'),
(74, 5, '김말이'),
(75, 5, '오뎅'),
(76, 6, '후라이드'),
(77, 6, '양념치킨'),
(78, 6, '간장치킨'),
(79, 6, '마늘치킨'),
(80, 6, '파닭'),
(81, 6, '반반치킨'),
(82, 6, '순살치킨'),
(83, 6, '뿌링클'),
(84, 6, '허니콤보'),
(85, 6, '핫윙'),
(86, 6, '치킨너겟'),
(87, 6, '치킨스틱'),
(88, 6, '통다리구이'),
(89, 6, '치킨텐더'),
(90, 6, '닭강정');

--
-- 덤프된 테이블의 인덱스
--

--
-- 테이블의 인덱스 `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- 테이블의 인덱스 `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- 덤프된 테이블의 AUTO_INCREMENT
--

--
-- 테이블의 AUTO_INCREMENT `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- 테이블의 AUTO_INCREMENT `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- 덤프된 테이블의 제약사항
--

--
-- 테이블의 제약사항 `menus`
--
ALTER TABLE `menus`
  ADD CONSTRAINT `menus_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
