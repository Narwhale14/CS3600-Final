-- WheelSteal demonstration data for wheelsteal_corrected_schema.sql
-- Use only after creating the tables from schema.sql in a fresh database.
-- Demo VINs are synthetic identifiers, not genuine manufacturer VINs.
USE `WheelSteal`;

INSERT INTO `body_type` VALUES (1,'Body Type',NULL),(2,'Car',1),(3,'SUV',1),(4,'Truck',1),(5,'Sedan',2),(6,'Hatchback',2),(7,'Coupe',2),(8,'Full-Size SUV',3),(9,'Mid-Size SUV',3),(10,'Compact SUV',3),(11,'Pickup',4),(12,'Heavy-Duty Pickup',4),(13,'Commercial Truck',4);

INSERT INTO `user` (`user_id`,`first_name`,`last_name`,`phone`,`email`) VALUES
(1,'Frank','Sinatra','208-555-0101','frank.sinatra@test.com'),
(2,'Elvis','Presley','208-555-0102','elvis.presley@test.com'),
(3,'Johnny','Cash','509-555-0103','johnny.cash@test.com'),
(4,'Freddie','Mercury','509-555-0104','freddie.mercury@test.com'),
(5,'David','Bowie','208-555-0105','david.bowie@test.com');

INSERT INTO `dealership` (`dealership_id`,`name`,`city`,`state`) VALUES
(1,'Cars4Days','Moscow','ID'),
(2,'Downtown Auto','Spokane','WA'),
(3,'Palouse Motors','Pullman','WA'),
(4,'Clearwater Auto Group','Lewiston','ID');

INSERT INTO `salesperson` (`user_id`,`dealership_id`) VALUES
(2,1),
(3,2),
(4,3),
(5,4);

INSERT INTO `car` (`vin`,`make`,`model`,`year`,`mileage`,`listing_price`,`status`,`city`,`state`,`body_type_id`,`image_url`,`exterior_color`,`fuel_type`,`transmission`,`title`,`description`,`owners`,`papers`,`interior_color`,`drivetrain`,`created_at`,`salesperson_id`) VALUES
('D8FD4F95CD58111F1','Honda','Civic',2022,28500,24500.00,'Available','Moscow','ID',5,'/images/civic.jpg','Blue','Gas','Automatic','2022 Honda Civic - Clean, Low Miles','One owner, no accidents. Regular oil changes and new tires last spring. Great on gas.',1,'Clean','Black','FWD','2026-10-31 00:00:00',2),
('D8FD50686D58111F1','Ford','Mustang',2020,36000,29995.00,'Available','Pullman','WA',7,'/images/mustang.jpg','Red','Gas','Manual','2020 Ford Mustang 6-Speed Manual','Fun to drive manual. Recently serviced, clean title. Some light scratches on the rear bumper.',2,'Clean','Black','RWD','2026-10-31 00:00:00',2),
('D8FD50924D58111F1','Volkswagen','Golf',2019,54000,17995.00,'Available','Spokane','WA',6,'/images/golf.jpg','White','Gas','Automatic','2019 VW Golf Hatchback','Reliable daily driver with plenty of cargo space. Heated seats and Apple CarPlay.',3,'Rebuilt','Gray','FWD','2026-10-31 00:00:00',3),
('D8FD50A3CD58111F1','Toyota','RAV4',2022,31000,28995.00,'Available','Moscow','ID',10,'/images/rav4.jpg','Gray','Hybrid','Automatic','2022 Toyota RAV4 Hybrid AWD','Gets around 40 mpg. All-wheel drive, perfect for winter. Still under factory warranty.',1,'Clean','Black','AWD','2026-10-31 00:00:00',2),
('D8FD50B36D58111F1','Honda','CR-V',2021,46000,25995.00,'Available','Coeur d''Alene','ID',10,'/images/crv.jpg','Black','Gas','Automatic','2021 Honda CR-V - Great Family SUV','Spacious and comfortable. Backup camera, lane assist, and all-weather floor mats included.',1,'Clean','Beige','AWD','2026-10-31 00:00:00',3),
('D8FD510EAD58111F1','Chevrolet','Tahoe',2020,67000,38995.00,'Available','Spokane','WA',8,'/images/tahoe.jpg','Black','Gas','Automatic','2020 Chevy Tahoe - Seats 8','Third-row seating and towing package. Runs great, minor wear on the interior.',2,'Clean','Black','4WD','2026-10-31 00:00:00',3),
('D8FD51202D58111F1','Ford','F-150',2021,49000,34995.00,'Available','Lewiston','ID',11,'/images/f150.jpg','Blue','Gas','Automatic','2021 Ford F-150 Crew Cab','Bed liner and tow hitch. Well maintained, service records available.',1,'Clean','Gray','4WD','2026-10-31 00:00:00',2),
('D8FD5132ED58111F1','Chevrolet','Silverado 2500HD',2019,81000,36500.00,'Available','Spokane','WA',12,'/images/silverado.jpg','Silver','Diesel','Automatic','2019 Silverado 2500HD Duramax Diesel','Heavy-duty diesel, ready for work. Gooseneck hitch installed. Mostly highway miles.',3,'Clean','Gray','4WD','2026-10-31 00:00:00',3),
('D8FD51446D58111F1','Toyota','Tacoma',2022,33000,32995.00,'Available','Pullman','WA',11,'/images/tacoma.jpg','Green','Gas','Automatic','2022 Toyota Tacoma TRD','Off-road package. No rust, garage kept.',1,'Clean','Black','4WD','2026-10-31 00:00:00',2),
('DEMO0000000000001','Toyota','Camry',2021,42000,22995.00,'Sold','Moscow','ID',5,'/images/camry.jpg','Silver','Gas','Automatic','2021 Toyota Camry SE','Comfortable commuter with low maintenance costs. Recently detailed.',1,'Clean','Beige','FWD','2026-10-31 00:00:00',2),

-- Available vehicles: Cars4Days
('DEMO0000000000002','Hyundai','Elantra',2023,18500,22495.00,'Available','Moscow','ID',5,'/images/elantra.jpg','White','Gas','Automatic','2023 Hyundai Elantra SEL','Fuel-efficient commuter with modern safety features and low mileage.',1,'Clean','Black','FWD','2026-12-01 00:00:00',2),
('DEMO0000000000003','BMW','330i',2021,42000,28995.00,'Available','Moscow','ID',5,'/images/bmw330i.jpg','Black','Gas','Automatic','2021 BMW 330i xDrive','Luxury sport sedan with heated seats and all-wheel drive.',2,'Clean','Black','AWD','2026-12-02 00:00:00',2),

-- Available vehicles: Downtown Auto
('DEMO0000000000004','Mazda','Mazda3',2022,27500,23995.00,'Available','Spokane','WA',5,'/images/mazda3.jpg','Red','Gas','Automatic','2022 Mazda3 Preferred','Comfortable sedan with premium interior and excellent handling.',1,'Clean','Black','FWD','2026-12-01 00:00:00',3),
('DEMO0000000000005','Dodge','Challenger',2020,48000,31995.00,'Available','Spokane','WA',7,'/images/challenger.jpg','Black','Gas','Automatic','2020 Dodge Challenger R/T','V8 muscle car with spacious interior and strong performance.',2,'Clean','Black','RWD','2026-12-03 00:00:00',3),

-- Available vehicles: Palouse Motors
('DEMO0000000000006','Subaru','WRX',2020,52000,24995.00,'Available','Pullman','WA',5,'/images/wrx.jpg','Blue','Gas','Manual','2020 Subaru WRX Premium','Turbocharged sport sedan with a six-speed manual transmission.',2,'Clean','Black','AWD','2026-12-01 00:00:00',4),
('DEMO0000000000007','Honda','Civic',2021,38500,21995.00,'Available','Pullman','WA',6,'/images/civic_hatchback.jpg','Gray','Gas','Automatic','2021 Honda Civic Hatchback','Practical hatchback with excellent fuel economy and cargo space.',1,'Clean','Gray','FWD','2026-12-02 00:00:00',4),
('DEMO0000000000008','Toyota','GR86',2023,12500,29995.00,'Available','Pullman','WA',7,'/images/gr86.jpg','White','Gas','Manual','2023 Toyota GR86 Premium','Lightweight sports coupe with a six-speed manual transmission.',1,'Clean','Black','RWD','2026-12-03 00:00:00',4),
('DEMO0000000000009','Toyota','Highlander',2022,32000,34995.00,'Available','Pullman','WA',9,'/images/highlander.jpg','White','Hybrid','Automatic','2022 Toyota Highlander Hybrid','Three-row family SUV with excellent fuel efficiency.',1,'Clean','Beige','AWD','2026-12-04 00:00:00',4),
('DEMO0000000000010','Subaru','Forester',2022,29500,26995.00,'Available','Pullman','WA',10,'/images/forester.jpg','Green','Gas','Automatic','2022 Subaru Forester Premium','All-wheel drive crossover with roof rails and spacious cargo area.',1,'Clean','Gray','AWD','2026-12-05 00:00:00',4),
('DEMO0000000000011','Ford','F-250',2020,72500,42995.00,'Available','Pullman','WA',12,'/images/f250.jpg','White','Diesel','Automatic','2020 Ford F-250 Super Duty','Heavy-duty diesel pickup equipped for towing and hauling.',2,'Clean','Gray','4WD','2026-12-06 00:00:00',4),

-- Available vehicles: Clearwater Auto Group
('DEMO0000000000012','Ford','Expedition',2021,58000,39995.00,'Available','Lewiston','ID',8,'/images/expedition.jpg','Silver','Gas','Automatic','2021 Ford Expedition XLT','Full-size SUV with third-row seating and towing capability.',2,'Clean','Black','4WD','2026-12-01 00:00:00',5),
('DEMO0000000000013','Jeep','Grand Cherokee',2021,47500,28995.00,'Available','Lewiston','ID',9,'/images/grand_cherokee.jpg','Black','Gas','Automatic','2021 Jeep Grand Cherokee Limited','Comfortable SUV with leather seating and four-wheel drive.',2,'Clean','Black','4WD','2026-12-02 00:00:00',5),
('DEMO0000000000014','Kia','Telluride',2023,22000,36995.00,'Available','Lewiston','ID',9,'/images/telluride.jpg','Green','Gas','Automatic','2023 Kia Telluride EX','Spacious three-row SUV with advanced driver assistance features.',1,'Clean','Beige','AWD','2026-12-03 00:00:00',5),
('DEMO0000000000015','Mazda','CX-5',2023,19500,27995.00,'Available','Lewiston','ID',10,'/images/cx5.jpg','Red','Gas','Automatic','2023 Mazda CX-5 Preferred','Compact crossover with a premium interior and responsive handling.',1,'Clean','Black','AWD','2026-12-04 00:00:00',5),
('DEMO0000000000016','RAM','1500',2021,55000,32995.00,'Available','Lewiston','ID',11,'/images/ram1500.jpg','Black','Gas','Automatic','2021 RAM 1500 Big Horn','Crew cab pickup with towing package and comfortable interior.',2,'Clean','Gray','4WD','2026-12-05 00:00:00',5),
('DEMO0000000000017','Isuzu','NPR',2019,98500,34995.00,'Available','Lewiston','ID',13,'/images/isuzu_npr.jpg','White','Diesel','Automatic','2019 Isuzu NPR HD Box Truck','Commercial box truck suitable for deliveries and business operations.',2,'Clean','Gray','RWD','2026-12-06 00:00:00',5),

-- Historical sold vehicles
('DEMO0000000000018','Honda','Accord',2020,48000,21995.00,'Sold','Moscow','ID',5,'/images/accord.jpg','Silver','Gas','Automatic','2020 Honda Accord Sport','Reliable midsize sedan with a comfortable interior.',2,'Clean','Black','FWD','2026-11-01 00:00:00',2),
('DEMO0000000000019','Tesla','Model 3',2021,36500,25995.00,'Sold','Spokane','WA',5,'/images/model3.jpg','White','EV','Automatic','2021 Tesla Model 3 Long Range','Electric sedan with all-wheel drive and long-range battery.',1,'Clean','Black','AWD','2026-11-02 00:00:00',3),
('DEMO0000000000020','Subaru','Outback',2019,68000,19995.00,'Sold','Pullman','WA',9,'/images/outback.jpg','Blue','Gas','Automatic','2019 Subaru Outback Premium','Versatile all-wheel drive vehicle with roof rails.',2,'Clean','Gray','AWD','2026-11-03 00:00:00',4),
('DEMO0000000000021','Chevrolet','Colorado',2022,31000,29995.00,'Sold','Lewiston','ID',11,'/images/colorado.jpg','Black','Gas','Automatic','2022 Chevrolet Colorado Z71','Midsize pickup with off-road package and towing equipment.',1,'Clean','Black','4WD','2026-11-04 00:00:00',5);

INSERT INTO `sale` (`sale_id`,`vin`,`customer_id`,`salesperson_id`,`sale_price`,`sale_date`) VALUES
(1,'DEMO0000000000001',1,2,22500.00,'2026-10-31'),
(2,'DEMO0000000000018',1,2,21000.00,'2026-11-15'),
(3,'DEMO0000000000019',1,3,25000.00,'2026-11-21'),
(4,'DEMO0000000000020',1,4,19250.00,'2026-11-28'),
(5,'DEMO0000000000021',1,5,29000.00,'2026-12-07');

-- No saved favorites are seeded: customers can save cars after login.
-- password_hash is NULL for imported demo customers. Registration/login must
-- populate a hash using PHP password_hash(), never a plaintext password.
