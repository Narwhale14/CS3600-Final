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
(5,'David','Bowie','208-555-0105','david.bowie@test.com'),
(6,'Stevie','Nicks','208-555-0106','stevie.nicks@test.com'),
(7,'Jimi','Hendrix','509-555-0107','jimi.hendrix@test.com'),
(8,'Janis','Joplin','509-555-0108','janis.joplin@test.com'),
(9,'Roy','Orbison','208-555-0109','roy.orbison@test.com'),
(10,'Aretha','Franklin','208-555-0110','aretha.franklin@test.com'),
(11,'Buddy','Holly','208-555-0111','buddy.holly@test.com'),
(12,'Otis','Redding','509-555-0112','otis.redding@test.com'),
(13,'Patsy','Cline','509-555-0113','patsy.cline@test.com');

INSERT INTO `dealership` (`dealership_id`,`name`,`city`,`state`,`latitude`,`longitude`) VALUES
(1,'Cars4Days','Moscow','ID','46.732400','-117.000200'),
(2,'Downtown Auto','Spokane','WA','47.658800','-117.426000'),
(3,'Palouse Motors','Pullman','WA','46.729800','-117.181700'),
(4,'Clearwater Auto Group','Lewiston','ID','46.400400','-117.001200'),
(5,'Lakeside Exotics','Coeur d''Alene','ID','47.677700','-116.780500'),
(6,'Touge Imports','Spokane Valley','WA','47.673200','-117.239400');

INSERT INTO `salesperson` (`user_id`,`dealership_id`) VALUES
(2,1),
(3,2),
(4,3),
(5,4),
(6,1),
(7,2),
(8,3),
(9,4),
(10,5),
(11,5),
(12,6),
(13,6);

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
('DEMO0000000000022','Honda','Accord',2003,162000,5995.00,'Available','Moscow','ID',7,'/images/2003_accord_ex.jpeg','Red','Gas','Automatic','2003 Honda Accord EX Coupe','Dependable two-door commuter with a sunroof and alloy wheels. New brakes and tires this fall.',3,'Clean','Gray','FWD','2026-12-08 00:00:00',6),

-- Available vehicles: Downtown Auto
('DEMO0000000000004','Mazda','Mazda3',2022,27500,23995.00,'Available','Spokane','WA',5,'/images/mazda3.jpg','Red','Gas','Automatic','2022 Mazda3 Preferred','Comfortable sedan with premium interior and excellent handling.',1,'Clean','Black','FWD','2026-12-01 00:00:00',3),
('DEMO0000000000005','Dodge','Challenger',2020,48000,31995.00,'Available','Spokane','WA',7,'/images/challenger.jpg','Black','Gas','Automatic','2020 Dodge Challenger R/T','V8 muscle car with spacious interior and strong performance.',2,'Clean','Black','RWD','2026-12-03 00:00:00',3),
('DEMO0000000000023','BMW','325i',2005,138000,6995.00,'Available','Spokane','WA',5,'/images/2005_bmw_325i.jpg','Silver','Gas','Automatic','2005 BMW 325i Sport Sedan','Smooth inline-six with sport package wheels. Cooling system recently replaced, service records included.',3,'Clean','Gray','RWD','2026-12-08 00:00:00',7),
('DEMO0000000000032','Honda','Fit',2020,54000,15995.00,'Available','Spokane','WA',6,'/images/honda_fit_2020.avif','Orange','Gas','Automatic','2020 Honda Fit Sport','Roomy subcompact hatchback with fold-flat Magic Seat rear seats and excellent fuel economy.',1,'Clean','Black','FWD','2026-12-10 00:00:00',7),

-- Available vehicles: Palouse Motors
('DEMO0000000000006','Subaru','WRX',2020,52000,24995.00,'Available','Pullman','WA',5,'/images/wrx.jpg','Blue','Gas','Manual','2020 Subaru WRX Premium','Turbocharged sport sedan with a six-speed manual transmission.',2,'Clean','Black','AWD','2026-12-01 00:00:00',4),
('DEMO0000000000007','Honda','Civic',2021,38500,21995.00,'Available','Pullman','WA',6,'/images/civic_hatchback.jpg','Gray','Gas','Automatic','2021 Honda Civic Hatchback','Practical hatchback with excellent fuel economy and cargo space.',1,'Clean','Gray','FWD','2026-12-02 00:00:00',4),
('DEMO0000000000008','Toyota','GR86',2023,12500,29995.00,'Available','Pullman','WA',7,'/images/gr86.jpg','White','Gas','Manual','2023 Toyota GR86 Premium','Lightweight sports coupe with a six-speed manual transmission.',1,'Clean','Black','RWD','2026-12-03 00:00:00',4),
('DEMO0000000000009','Toyota','Highlander',2022,32000,34995.00,'Available','Pullman','WA',9,'/images/highlander.jpg','White','Hybrid','Automatic','2022 Toyota Highlander Hybrid','Three-row family SUV with excellent fuel efficiency.',1,'Clean','Beige','AWD','2026-12-04 00:00:00',4),
('DEMO0000000000010','Subaru','Forester',2022,29500,26995.00,'Available','Pullman','WA',10,'/images/forester.jpg','Green','Gas','Automatic','2022 Subaru Forester Premium','All-wheel drive crossover with roof rails and spacious cargo area.',1,'Clean','Gray','AWD','2026-12-05 00:00:00',4),
('DEMO0000000000011','Ford','F-250',2020,72500,42995.00,'Available','Pullman','WA',12,'/images/f250.jpg','White','Diesel','Automatic','2020 Ford F-250 Super Duty','Heavy-duty diesel pickup equipped for towing and hauling.',2,'Clean','Gray','4WD','2026-12-06 00:00:00',4),
('DEMO0000000000033','Toyota','Camry',2026,6500,33995.00,'Available','Pullman','WA',5,'/images/2026_camry_hybrid.jpeg','Red','Hybrid','Automatic','2026 Toyota Camry XSE Hybrid','Redesigned Camry with a standard hybrid powertrain, sport-tuned suspension, and black alloy wheels. Over 45 mpg combined.',1,'Clean','Black','FWD','2026-12-10 00:00:00',8),

-- Available vehicles: Clearwater Auto Group
('DEMO0000000000012','Ford','Expedition',2021,58000,39995.00,'Available','Lewiston','ID',8,'/images/expedition.jpg','Silver','Gas','Automatic','2021 Ford Expedition XLT','Full-size SUV with third-row seating and towing capability.',2,'Clean','Black','4WD','2026-12-01 00:00:00',5),
('DEMO0000000000013','Jeep','Grand Cherokee',2021,47500,28995.00,'Available','Lewiston','ID',9,'/images/grand_cherokee.jpg','Black','Gas','Automatic','2021 Jeep Grand Cherokee Limited','Comfortable SUV with leather seating and four-wheel drive.',2,'Clean','Black','4WD','2026-12-02 00:00:00',5),
('DEMO0000000000014','Kia','Telluride',2023,22000,36995.00,'Available','Lewiston','ID',9,'/images/telluride.jpg','Green','Gas','Automatic','2023 Kia Telluride EX','Spacious three-row SUV with advanced driver assistance features.',1,'Clean','Beige','AWD','2026-12-03 00:00:00',5),
('DEMO0000000000015','Mazda','CX-5',2023,19500,27995.00,'Available','Lewiston','ID',10,'/images/cx5.jpg','Red','Gas','Automatic','2023 Mazda CX-5 Preferred','Compact crossover with a premium interior and responsive handling.',1,'Clean','Black','AWD','2026-12-04 00:00:00',5),
('DEMO0000000000016','RAM','1500',2021,55000,32995.00,'Available','Lewiston','ID',11,'/images/ram1500.jpg','Black','Gas','Automatic','2021 RAM 1500 Big Horn','Crew cab pickup with towing package and comfortable interior.',2,'Clean','Gray','4WD','2026-12-05 00:00:00',5),
('DEMO0000000000017','Isuzu','NPR',2019,98500,34995.00,'Available','Lewiston','ID',13,'/images/isuzu_npr.jpg','White','Diesel','Automatic','2019 Isuzu NPR HD Box Truck','Commercial box truck suitable for deliveries and business operations.',2,'Clean','Gray','RWD','2026-12-06 00:00:00',5),
('DEMO0000000000034','Toyota','Land Cruiser FJ',2026,4800,36995.00,'Available','Lewiston','ID',10,'/images/toyota_fj_2022.jpeg','Gray','Gas','Automatic','2026 Toyota Land Cruiser FJ','Compact body-on-frame SUV with part-time four-wheel drive and a 2.7L four-cylinder. Roof rails and off-road wheels.',1,'Clean','Black','4WD','2026-12-10 00:00:00',9),

-- Available vehicles: Lakeside Exotics
('DEMO0000000000024','Audi','R8',2023,3200,229995.00,'Available','Coeur d''Alene','ID',7,'/images/audi_r8_gt.jpeg','Black','Gas','Automatic','2023 Audi R8 V10 GT RWD','Limited-production V10 with carbon aero, satin black finish, and red accents. Garage kept and never tracked.',1,'Clean','Black','RWD','2026-12-07 00:00:00',10),
('DEMO0000000000025','Chevrolet','Corvette',2026,650,259995.00,'Available','Coeur d''Alene','ID',7,'/images/corvette_zr1x_2026.jpeg','Black','Hybrid','Automatic','2026 Chevrolet Corvette ZR1X','Twin-turbo V8 paired with an electric front axle for over 1,200 horsepower. Carbon aero package, delivery miles only.',1,'Clean','Black','AWD','2026-12-09 00:00:00',11),
('DEMO0000000000026','Porsche','944',1982,121000,16995.00,'Available','Coeur d''Alene','ID',7,'/images/porsche_944_1981.jpeg','Red','Gas','Manual','1982 Porsche 944','First model year 944 with the original five-speed manual. Timing belt and water pump recently done.',4,'Clean','Black','RWD','2026-12-08 00:00:00',10),
('DEMO0000000000035','Rolls-Royce','Phantom',2025,900,649995.00,'Available','Coeur d''Alene','ID',5,'/images/2025_rolls_royce_phantom_dragon.jpg','Black','Gas','Automatic','2025 Rolls-Royce Phantom Dragon Edition','Bespoke Dragon edition Phantom with satin black paint and custom wheels. Twin-turbo V12 with under 1,000 miles.',1,'Clean','Black','RWD','2026-12-10 00:00:00',11),

-- Available vehicles: Touge Imports
('DEMO0000000000027','Toyota','Supra',1982,148000,17995.00,'Available','Spokane Valley','WA',7,'/images/1982_supra_mk2.jpg','White','Gas','Manual','1982 Toyota Celica Supra Mk2','Second-generation Supra with the inline-six, pop-up headlights, and a five-speed manual. Original alloys and sunroof.',4,'Clean','Burgundy','RWD','2026-12-07 00:00:00',12),
('DEMO0000000000028','Honda','NSX',1997,61000,174995.00,'Available','Spokane Valley','WA',7,'/images/1997_na2_nsx_type_s.jpeg','Red','Gas','Manual','1997 Honda NSX Type S (NA2)','Right-hand drive Japanese-market Type S with the 3.2L V6 and six-speed manual. Full aero kit, GT wing, Recaro seats, and big brakes.',3,'Clean','Black','RWD','2026-12-08 00:00:00',13),
('DEMO0000000000029','Honda','Civic',1999,87000,44995.00,'Available','Spokane Valley','WA',6,'/images/1999_civic_type_r.jpeg','Yellow','Gas','Manual','1999 Honda Civic Type R (EK9)','Right-hand drive EK9 with red Recaro seats and white aftermarket wheels. High-revving B16B and a limited-slip differential.',3,'Clean','Red','FWD','2026-12-08 00:00:00',12),
('DEMO0000000000030','Nissan','Skyline',1999,68000,214995.00,'Available','Spokane Valley','WA',7,'/images/1999_skyline_gtr_r34.jpeg','Blue','Gas','Manual','1999 Nissan Skyline GT-R (R34)','Bayside Blue R34 legally imported under the 25-year rule with a US title. Twin-turbo RB26, six-speed manual, aftermarket exhaust and wheels.',3,'Clean','Black','AWD','2026-12-09 00:00:00',13),
('DEMO0000000000031','Mitsubishi','3000GT',1992,89000,21995.00,'Available','Spokane Valley','WA',7,'/images/mitsubishi_3000gt_vr4_1992.jpg','Red','Gas','Manual','1992 Mitsubishi 3000GT VR-4','Twin-turbo V6 with all-wheel drive and active aero. Five-speed manual with a recent timing belt service.',3,'Clean','Gray','AWD','2026-12-09 00:00:00',12),
('DEMO0000000000036','Mazda','MX-5 Miata',1994,142000,12995.00,'Available','Spokane Valley','WA',7,'/images/miata_rx7_fd.jpeg','Red','Gas','Manual','1994 Mazda Miata with RX-7 FD Front','NA Miata converted with an FD RX-7 style front end, vented hood, and widened fenders. Five-speed manual and soft top.',4,'Clean','Beige','RWD','2026-12-10 00:00:00',13),

-- Historical sold vehicles
('DEMO0000000000018','Honda','Accord',2020,48000,21995.00,'Sold','Moscow','ID',5,'/images/accord.jpg','Silver','Gas','Automatic','2020 Honda Accord Sport','Reliable midsize sedan with a comfortable interior.',2,'Clean','Black','FWD','2026-11-01 00:00:00',2),
('DEMO0000000000019','Tesla','Model 3',2021,36500,25995.00,'Sold','Spokane','WA',5,'/images/model3.jpg','White','EV','Automatic','2021 Tesla Model 3 Long Range','Electric sedan with all-wheel drive and long-range battery.',1,'Clean','Black','AWD','2026-11-02 00:00:00',3),
('DEMO0000000000020','Subaru','Outback',2019,68000,19995.00,'Sold','Pullman','WA',9,'/images/outback.jpg','Blue','Gas','Automatic','2019 Subaru Outback Premium','Versatile all-wheel drive vehicle with roof rails.',2,'Clean','Gray','AWD','2026-11-03 00:00:00',4),
('DEMO0000000000021','Chevrolet','Colorado',2022,31000,29995.00,'Sold','Lewiston','ID',11,'/images/colorado.jpg','Black','Gas','Automatic','2022 Chevrolet Colorado Z71','Midsize pickup with off-road package and towing equipment.',1,'Clean','Black','4WD','2026-11-04 00:00:00',5);

INSERT INTO `purchase` (`user_id`,`vin`,`purchase_date`) VALUES
(1,'DEMO0000000000001','2026-10-31 00:00:00'),
(1,'DEMO0000000000018','2026-11-15 00:00:00'),
(1,'DEMO0000000000019','2026-11-21 00:00:00'),
(1,'DEMO0000000000020','2026-11-28 00:00:00'),
(1,'DEMO0000000000021','2026-12-07 00:00:00');

-- No saved favorites are seeded: customers can save cars after login.
-- password_hash is NULL for imported demo customers. Registration/login must
-- populate a hash using PHP password_hash(), never a plaintext password.
