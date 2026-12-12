USE `project2`;
SET NAMES utf8mb4;

INSERT INTO `product` (`pID`, `pName`, `pPrice`, `pImage`) VALUES
(1, 'bamford玫瑰', 2800, 'p1.jpg'),
(2, 'diptyque茉莉', 2100, 'p2.jpg'),
(3, 'byredo旋轉木馬', 2600, 'p3.jpg'),
(4, 'kerzon盧森堡公園', 1600, 'p4.jpg'),
(5, 'fornasetti雞尾酒', 6400, 'p5.jpg'),
(6, 'miller harris巴黎菸草', 2100, 'p6.jpg'),
(7, 'fornasetti紅唇女伶之吻', 6400, 'p7.jpg'),
(8, 'floraiku薰香木', 2900, 'p8.jpg'),
(9, 'malin+goetz大麻草', 2150, 'p9.jpg'),
(10, 'miller harris虹瑩瓣雨', 2800, 'p10.jpg');

INSERT INTO `account` (`cID`, `account`, `password`, `cName`, `cPhone`, `cAddress`, `email`, `sex`, `birthday`) VALUES
(1, 'demo_member', 'demo-only', 'Demo User', '0000000000', 'Synthetic test address', 'demo@example.com', 'unspecified', '2000-01-01');

INSERT INTO `list` (`cID`, `pName`, `pPrice`, `pNum`) VALUES
(1, 'bamford玫瑰', 2800, 1);

INSERT INTO `message` (`mID`, `cName`, `subject`, `message`, `time`) VALUES
(1, 'Demo User', 'Sample comment', 'Synthetic demo comment for local testing.', '2025-01-01 12:00:00');