-- Fleet Vehicle Maintenance and Fuel Management System (Group 1)
-- Re-runnable: it drops everything first, so running it resets all data.
-- FK rule used everywhere: ON UPDATE CASCADE / ON DELETE RESTRICT. Every FK column is NOT NULL,
-- except Vehicle.Driver_id: a vehicle can sit unassigned until a driver is given to it.
-- One driver, one vehicle: Vehicle.Driver_id is UNIQUE, so a driver has at most one vehicle.
-- UNIQUE lets several rows hold NULL, so "one driver, one vehicle" still holds while any number of
-- vehicles wait in the pool: a driver can never take two vehicles, but a vehicle can be free.
-- Each assignment records the driver AND the vehicle it used (License_plate), so the history stays
-- correct even if a vehicle later gets a different driver.

DROP VIEW IF EXISTS vw_vehicle_cost_summary;
DROP VIEW IF EXISTS vw_overdue_services;
DROP PROCEDURE IF EXISTS sp_start_assignment;
DROP PROCEDURE IF EXISTS sp_complete_assignment;
DROP PROCEDURE IF EXISTS sp_complete_service;
DROP TABLE IF EXISTS Service;
DROP TABLE IF EXISTS Driver_Assignment;
DROP TABLE IF EXISTS Vehicle;
DROP TABLE IF EXISTS Maintenance_types;
DROP TABLE IF EXISTS Driver;

CREATE TABLE Driver (
    Driver_id   VARCHAR(3)  NOT NULL,
    Last_name   VARCHAR(20) NOT NULL,
    Middle_name VARCHAR(20),
    First_name  VARCHAR(20) NOT NULL,
    D_status    VARCHAR(20) NOT NULL DEFAULT 'Active',
    Email       VARCHAR(255),
    Phone_num   VARCHAR(11) NOT NULL,
    PRIMARY KEY (Driver_id),
    CONSTRAINT chk_d_status CHECK (D_status IN ('Active','On Leave','Suspended','Inactive'))
);

CREATE TABLE Maintenance_types (
    Maintenance_type_id VARCHAR(3)  NOT NULL,
    Name                VARCHAR(50) NOT NULL,
    PRIMARY KEY (Maintenance_type_id),
    CONSTRAINT uq_maintenance_name UNIQUE (Name)
);

CREATE TABLE Vehicle (
    License_plate          VARCHAR(7)  NOT NULL,
    Driver_id              VARCHAR(3)  NULL,   -- NULL = unassigned, free for any driver to take
    vehicle_type           VARCHAR(20),
    fuel_type              VARCHAR(20),
    fuel_capacity          INT         NOT NULL,
    Total_fuel_cost        INT         NOT NULL DEFAULT 0,
    Total_maintenance_cost INT         NOT NULL DEFAULT 0,
    Cur_mileage            INT         NOT NULL DEFAULT 0,
    V_status               VARCHAR(10) NOT NULL DEFAULT 'Active',
    PRIMARY KEY (License_plate),
    CONSTRAINT uq_vehicle_driver UNIQUE (Driver_id),
    CONSTRAINT fk_vehicle_driver FOREIGN KEY (Driver_id)
        REFERENCES Driver(Driver_id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_fuel_capacity CHECK (fuel_capacity > 0),
    CONSTRAINT chk_vehicle_totals CHECK (Total_fuel_cost >= 0 AND Total_maintenance_cost >= 0 AND Cur_mileage >= 0),
    CONSTRAINT chk_v_status CHECK (V_status IN ('Active','In Repair','Inactive'))
);

-- License_plate = the vehicle the run used (the driver's own vehicle when the run is created).
-- Current_fuel_cost = fuel spent on this run.
CREATE TABLE Driver_Assignment (
    Assignment_id     VARCHAR(3)   NOT NULL,
    Driver_id         VARCHAR(3)   NOT NULL,
    License_plate     VARCHAR(7)   NOT NULL,
    Cargo             VARCHAR(100),
    Start_Mileage     INT,
    End_Mileage       INT,
    Current_fuel_cost INT          NOT NULL DEFAULT 0,
    A_Status          VARCHAR(20)  NOT NULL DEFAULT 'Scheduled',
    PRIMARY KEY (Assignment_id),
    CONSTRAINT fk_assignment_driver FOREIGN KEY (Driver_id)
        REFERENCES Driver(Driver_id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_assignment_vehicle FOREIGN KEY (License_plate)
        REFERENCES Vehicle(License_plate) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_end_mileage CHECK (End_Mileage >= Start_Mileage),
    CONSTRAINT chk_fuel_cost   CHECK (Current_fuel_cost >= 0),
    CONSTRAINT chk_a_status    CHECK (A_Status IN ('Scheduled','Ongoing','Delayed','Completed','Cancelled')),
    CONSTRAINT chk_completed_needs_end CHECK (A_Status <> 'Completed' OR End_Mileage IS NOT NULL)
);

CREATE TABLE Service (
    Service_id          VARCHAR(3)  NOT NULL,
    License_plate       VARCHAR(7)  NOT NULL,
    Maintenance_type_id VARCHAR(3)  NOT NULL,
    Service_date_start  DATE        NOT NULL,
    Service_date_end    DATE,
    S_status            VARCHAR(20) NOT NULL DEFAULT 'Scheduled',
    Service_total_cost  INT         NOT NULL DEFAULT 0,
    PRIMARY KEY (Service_id),
    CONSTRAINT fk_service_vehicle FOREIGN KEY (License_plate)
        REFERENCES Vehicle(License_plate) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_service_type FOREIGN KEY (Maintenance_type_id)
        REFERENCES Maintenance_types(Maintenance_type_id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_service_dates CHECK (Service_date_end IS NULL OR Service_date_end >= Service_date_start),
    CONSTRAINT chk_service_cost  CHECK (Service_total_cost >= 0),
    CONSTRAINT chk_s_status      CHECK (S_status IN ('Scheduled','Ongoing','Delayed','Completed','Cancelled')),
    CONSTRAINT chk_completed_needs_end_date CHECK (S_status <> 'Completed' OR Service_date_end IS NOT NULL)
);

--  DUMMY DATA - Made by AI

-- Driver (50)
INSERT INTO Driver (Driver_id, Last_name, Middle_name, First_name, D_status, Email, Phone_num) VALUES
('D01', 'Ahab', 'Q', 'Ishmael', 'Active', 'captain.ahab@seafleet.com', '09171112222'),
('D02', 'Sparrow', 'J', 'Jack', 'Active', 'capt.jack@seafleet.com', '09183334444'),
('D03', 'Turner', 'W', 'William', 'On Leave', 'will.turner@seafleet.com', '09205556666'),
('D04', 'Arias', 'L', 'Elena', 'Active', 'elena.arias@seafleet.com', '09397778888'),
('D05', 'Lim', 'R', 'Marco', 'Suspended', 'marco.lim@seafleet.com', '09662094235'),
('D06', 'Aguilar', 'V', 'Liza', 'Active', 'liza.aguilar@seafleet.com', '09356067228'),
('D07', 'Lopez', 'B', 'Joaquin', 'On Leave', 'joaquin.lopez@seafleet.com', '09953823498'),
('D08', 'Aquino', NULL, 'Bea', 'Active', 'bea.aquino@seafleet.com', '09271694522'),
('D09', 'Ocampo', 'M', 'Rafael', 'Active', 'rafael.ocampo@seafleet.com', '09206210606'),
('D10', 'Ramos', 'C', 'Camille', 'Active', 'camille.ramos@seafleet.com', '09772871230'),
('D11', 'Morales', 'R', 'Dominic', 'Suspended', 'dominic.morales@seafleet.com', '09454528972'),
('D12', 'Serrano', 'V', 'Isabel', 'On Leave', 'isabel.serrano@seafleet.com', '09275440561'),
('D13', 'Navarro', 'H', 'Gabriel', 'Active', 'gabriel.navarro@seafleet.com', '09175292423'),
('D14', 'Bautista', 'L', 'Trina', 'Active', 'trina.bautista@seafleet.com', '09278375710'),
('D15', 'Dizon', NULL, 'Emmanuel', 'Active', 'emmanuel.dizon@seafleet.com', '09562396987'),
('D16', 'Garcia', 'V', 'Nicole', 'On Leave', 'nicole.garcia@seafleet.com', '09664408072'),
('D17', 'Ilagan', 'N', 'Paolo', 'Suspended', 'paolo.ilagan@seafleet.com', '09393679591'),
('D18', 'Gonzales', 'S', 'Andrea', 'Inactive', 'andrea.gonzales@seafleet.com', '09180790481'),
('D19', 'Castillo', 'F', 'Miguel', 'Active', 'miguel.castillo@seafleet.com', '09957082668'),
('D20', 'Fernandez', 'R', 'Clarisse', 'Suspended', 'clarisse.fernandez@seafleet.com', '09664218028'),
('D21', 'Roxas', NULL, 'Lorenzo', 'Active', 'lorenzo.roxas@seafleet.com', '09171921859'),
('D22', 'Fajardo', 'J', 'Patricia', 'Active', 'patricia.fajardo@seafleet.com', '09955707197'),
('D23', 'Macaraeg', 'R', 'Antonio', 'Suspended', 'antonio.macaraeg@seafleet.com', '09174418934'),
('D24', 'Castro', 'T', 'Maricel', 'On Leave', 'maricel.castro@seafleet.com', '09185007072'),
('D25', 'Diaz', 'G', 'Jericho', 'On Leave', 'jericho.diaz@seafleet.com', '09206273233'),
('D26', 'Perez', 'T', 'Katrina', 'Active', 'katrina.perez@seafleet.com', '09175438436'),
('D27', 'Rivera', 'M', 'Vincent', 'Active', 'vincent.rivera@seafleet.com', '09354017343'),
('D28', 'Valdez', NULL, 'Danica', 'On Leave', 'danica.valdez@seafleet.com', '09181437026'),
('D29', 'Manalo', 'V', 'Ramon', 'Active', 'ramon.manalo@seafleet.com', '09202154051'),
('D30', 'Evangelista', NULL, 'Joanna', 'Active', 'joanna.evangelista@seafleet.com', '09204446912'),
('D31', 'Jimenez', 'G', 'Francis', 'On Leave', 'francis.jimenez@seafleet.com', '09663374754'),
('D32', 'Reyes', 'M', 'Yvonne', 'Active', 'yvonne.reyes@seafleet.com', '09568683481'),
('D33', 'Tan', 'C', 'Leandro', 'Active', 'leandro.tan@seafleet.com', '09390352896'),
('D34', 'Domingo', 'H', 'Mikaela', 'On Leave', 'mikaela.domingo@seafleet.com', '09171191066'),
('D35', 'Lacson', 'C', 'Santiago', 'Active', 'santiago.lacson@seafleet.com', '09175543670'),
('D36', 'Dela Cruz', 'S', 'Rhea', 'Active', 'rhea.delacruz@seafleet.com', '09279046844'),
('D37', 'Magno', NULL, 'Dennis', 'Active', 'dennis.magno@seafleet.com', '09779667227'),
('D38', 'Katigbak', 'P', 'Aileen', 'Active', 'aileen.katigbak@seafleet.com', '09271582524'),
('D39', 'Cruz', 'P', 'Benedict', 'Inactive', 'benedict.cruz@seafleet.com', '09457835373'),
('D40', 'Hernandez', 'D', 'Carla', 'On Leave', 'carla.hernandez@seafleet.com', '09176754864'),
('D41', 'Mendoza', 'D', 'Ernesto', 'Active', 'ernesto.mendoza@seafleet.com', '09273214348'),
('D42', 'Padilla', 'P', 'Faith', 'Active', 'faith.padilla@seafleet.com', '09204673212'),
('D43', 'Torres', NULL, 'Gilbert', 'On Leave', 'gilbert.torres@seafleet.com', '09187434500'),
('D44', 'Villanueva', NULL, 'Hannah', 'Active', 'hannah.villanueva@seafleet.com', '09180848731'),
('D45', 'Soriano', 'A', 'Ignacio', 'Active', 'ignacio.soriano@seafleet.com', '09183965789'),
('D46', 'Pascual', 'G', 'Jasmine', 'Active', 'jasmine.pascual@seafleet.com', '09450983738'),
('D47', 'Salazar', 'N', 'Kenneth', 'Active', 'kenneth.salazar@seafleet.com', '09357633773'),
('D48', 'Santos', 'V', 'Lourdes', 'Active', 'lourdes.santos@seafleet.com', '09958164991'),
('D49', 'Flores', 'B', 'Mateo', 'Active', 'mateo.flores@seafleet.com', '09779096526'),
('D50', 'Guevarra', 'B', 'Noreen', 'Active', 'noreen.guevarra@seafleet.com', '09777999183');

-- Maintenance_types (4)
INSERT INTO Maintenance_types (Maintenance_type_id, Name) VALUES
('OIL', 'Oil Change'),
('REP', 'Parts Repair'),
('MNT', 'Basic Maintenance'),
('INS', 'Inspection');

-- Vehicle (50)
INSERT INTO Vehicle (License_plate, Driver_id, vehicle_type, fuel_type, fuel_capacity, Total_fuel_cost, Total_maintenance_cost, Cur_mileage, V_status) VALUES
('VSL-001', 'D01', 'Cargo Ship', 'Marine Diesel', 50000, 1500000, 300000, 450000, 'Active'),
('VSL-002', 'D02', 'Passenger Ferry', 'Marine Diesel', 5000, 80000, 25000, 65000, 'Active'),
('VSL-003', 'D20', 'Tugboat', 'Heavy Fuel Oil', 2000, 30000, 15000, 120000, 'In Repair'),
('VSL-004', 'D04', 'Fishing Trawler', 'Marine Diesel', 3000, 45000, 10000, 18000, 'Active'),
('VSL-005', 'D08', 'Oil Tanker', 'Heavy Fuel Oil', 80000, 2500000, 500000, 850000, 'Active'),
('VSL-006', 'D10', 'Research Vessel', 'Marine Gas Oil', 3000, 117500, 10500, 14000, 'Active'),
('VSL-007', 'D29', 'Bulk Carrier', 'Heavy Fuel Oil', 39000, 1474500, 184000, 402500, 'Active'),
('VSL-008', 'D21', 'Dredger', 'Marine Diesel', 8000, 243500, 76500, 39000, 'Active'),
('VSL-009', 'D06', 'Fishing Trawler', 'Marine Diesel', 3000, 100500, 15500, 19500, 'In Repair'),
('VSL-010', 'D30', 'Cargo Ship', 'Marine Diesel', 43500, 1738500, 434000, 131500, 'Active'),
('VSL-011', 'D37', 'Passenger Ferry', 'Marine Diesel', 7500, 282000, 68500, 54000, 'Active'),
('VSL-012', 'D43', 'LNG Carrier', 'LNG', 49000, 1944000, 424000, 461000, 'Active'),
('VSL-013', 'D23', 'Fishing Trawler', 'Marine Diesel', 4000, 88500, 36500, 23000, 'In Repair'),
('VSL-014', 'D22', 'Passenger Ferry', 'Marine Diesel', 4500, 144500, 36000, 22000, 'Active'),
('VSL-015', 'D24', 'Research Vessel', 'Marine Gas Oil', 3500, 133500, 31000, 11500, 'Active'),
('VSL-016', 'D38', 'Cargo Ship', 'Marine Diesel', 30000, 1062500, 224000, 170000, 'Active'),
('VSL-017', 'D42', 'LNG Carrier', 'LNG', 53000, 1070000, 187000, 761500, 'Inactive'),
('VSL-018', 'D03', 'Cargo Ship', 'Marine Diesel', 55000, 1741000, 222000, 208000, 'Active'),
('VSL-019', 'D25', 'Container Ship', 'Heavy Fuel Oil', 48500, 1212000, 180500, 626500, 'In Repair'),
('VSL-020', 'D14', 'Supply Vessel', 'Marine Diesel', 5000, 192500, 23500, 21500, 'In Repair'),
('VSL-021', 'D28', 'Bulk Carrier', 'Heavy Fuel Oil', 36000, 1250500, 191500, 541000, 'In Repair'),
('VSL-022', 'D15', 'Fishing Trawler', 'Marine Diesel', 2500, 85000, 14000, 6500, 'Active'),
('VSL-023', 'D32', 'Patrol Boat', 'Marine Gas Oil', 1500, 54500, 13500, 7500, 'Active'),
('VSL-024', 'D44', 'Container Ship', 'Heavy Fuel Oil', 51000, 1091000, 429000, 352500, 'Active'),
('VSL-025', 'D34', 'Container Ship', 'Heavy Fuel Oil', 77500, 1729000, 759000, 348500, 'Inactive'),
('VSL-026', 'D47', 'Cargo Ship', 'Marine Diesel', 33500, 961000, 271500, 214000, 'Active'),
('VSL-027', 'D48', 'Oil Tanker', 'Heavy Fuel Oil', 71500, 2254500, 342000, 852500, 'Active'),
('VSL-028', 'D50', 'Dredger', 'Marine Diesel', 8500, 296000, 65500, 60500, 'Active'),
('VSL-029', 'D49', 'Container Ship', 'Heavy Fuel Oil', 65000, 2162500, 251500, 949000, 'Active'),
('VSL-030', 'D31', 'Bulk Carrier', 'Heavy Fuel Oil', 46500, 1578500, 320000, 218000, 'Active'),
('VSL-031', 'D39', 'Dredger', 'Marine Diesel', 8500, 199500, 59500, 65500, 'In Repair'),
('VSL-032', 'D16', 'Fishing Trawler', 'Marine Diesel', 2500, 89500, 18000, 16500, 'Active'),
('VSL-033', 'D40', 'Research Vessel', 'Marine Gas Oil', 3500, 133000, 30000, 15500, 'Active'),
('VSL-034', 'D05', 'Dredger', 'Marine Diesel', 8000, 213500, 70000, 100000, 'Active'),
('VSL-035', 'D36', 'Tugboat', 'Marine Diesel', 1500, 31500, 15000, 16000, 'In Repair'),
('VSL-036', 'D12', 'Bulk Carrier', 'Heavy Fuel Oil', 66000, 2080000, 530000, 487000, 'Active'),
('VSL-037', 'D19', 'Dredger', 'Marine Diesel', 8500, 322000, 76500, 122500, 'In Repair'),
('VSL-038', 'D09', 'Passenger Ferry', 'Marine Diesel', 7000, 237500, 44000, 68500, 'Inactive'),
('VSL-039', 'D35', 'Patrol Boat', 'Marine Gas Oil', 1000, 29500, 6500, 10000, 'Active'),
('VSL-040', 'D13', 'Supply Vessel', 'Marine Diesel', 5500, 208000, 33000, 81000, 'Active'),
('VSL-041', 'D41', 'LNG Carrier', 'LNG', 66000, 1914000, 545500, 908000, 'Active'),
('VSL-042', 'D27', 'Patrol Boat', 'Marine Gas Oil', 2000, 51000, 7000, 12000, 'Active'),
('VSL-043', 'D07', 'Research Vessel', 'Marine Gas Oil', 2500, 57500, 14000, 10500, 'Active'),
('VSL-044', 'D45', 'Bulk Carrier', 'Heavy Fuel Oil', 46500, 1363500, 160000, 635000, 'Active'),
('VSL-045', 'D26', 'LNG Carrier', 'LNG', 40500, 1523500, 284500, 351500, 'Inactive'),
('VSL-046', 'D46', 'Bulk Carrier', 'Heavy Fuel Oil', 65000, 2539500, 385500, 810000, 'Active'),
('VSL-047', 'D11', 'Tugboat', 'Marine Diesel', 2000, 51000, 13000, 15000, 'Active'),
('VSL-048', 'D17', 'LNG Carrier', 'LNG', 45000, 1320500, 175000, 482000, 'Active'),
('VSL-049', 'D18', 'Supply Vessel', 'Marine Diesel', 4500, 92500, 33500, 17500, 'Active'),
('VSL-050', 'D33', 'Fishing Trawler', 'Marine Diesel', 3000, 72500, 16000, 38000, 'Active');

-- Driver_Assignment (50)
INSERT INTO Driver_Assignment (Assignment_id, Driver_id, License_plate, Cargo, Start_Mileage, End_Mileage, A_Status) VALUES
('A01', 'D01', 'VSL-001', 'Shipping Containers', 400000, 450000, 'Ongoing'),
('A02', 'D02', 'VSL-002', 'Commuters & Vehicles', 60000, 65000, 'Completed'),
('A03', 'D04', 'VSL-004', 'Fresh Catch (Seafood)', 15000, 18000, 'Ongoing'),
('A04', 'D08', 'VSL-005', 'Crude Oil', 800000, 850000, 'Completed'),
('A05', 'D02', 'VSL-002', 'Dry Goods', 55000, 60000, 'Completed'),
('A06', 'D42', 'VSL-017', 'Liquefied Natural Gas', 761500, NULL, 'Scheduled'),
('A07', 'D17', 'VSL-048', 'Liquefied Natural Gas', 406250, 452600, 'Completed'),
('A08', 'D33', 'VSL-050', 'Fresh Catch (Seafood)', 37850, 37850, 'Cancelled'),
('A09', 'D23', 'VSL-013', 'Fresh Catch (Seafood)', 23000, NULL, 'Scheduled'),
('A10', 'D38', 'VSL-016', 'Packaged Electronics', 140050, 162500, 'Completed'),
('A11', 'D31', 'VSL-030', 'Coal', 182300, 207000, 'Ongoing'),
('A12', 'D33', 'VSL-050', 'Fresh Catch (Seafood)', 38000, NULL, 'Scheduled'),
('A13', 'D09', 'VSL-038', 'Tourists & Luggage', 50600, 56200, 'Completed'),
('A14', 'D46', 'VSL-046', 'Iron Ore', 719150, 783300, 'Completed'),
('A15', 'D45', 'VSL-044', 'Coal', 470300, 486650, 'Ongoing'),
('A16', 'D32', 'VSL-023', 'Coastal Patrol', 5550, 6750, 'Completed'),
('A17', 'D40', 'VSL-033', 'Marine Biology Expedition', 11450, 12000, 'Ongoing'),
('A18', 'D16', 'VSL-032', 'Frozen Fish', 10750, 12750, 'Completed'),
('A19', 'D30', 'VSL-010', 'Construction Materials', 96200, 113800, 'Completed'),
('A20', 'D31', 'VSL-030', 'Grain', 178800, 196900, 'Completed'),
('A21', 'D10', 'VSL-006', 'Marine Biology Expedition', 11600, 13000, 'Completed'),
('A22', 'D19', 'VSL-037', 'Channel Dredging', 98600, 111500, 'Ongoing'),
('A23', 'D16', 'VSL-032', 'Tuna Haul', 16500, NULL, 'Scheduled'),
('A24', 'D22', 'VSL-014', 'Tourists & Luggage', 17650, 19200, 'Completed'),
('A25', 'D35', 'VSL-039', 'Coastal Patrol', 6650, 7700, 'Ongoing'),
('A26', 'D05', 'VSL-034', 'Sand Extraction', 99000, 99000, 'Cancelled'),
('A27', 'D42', 'VSL-017', 'Refined Petroleum', 607950, 671450, 'Completed'),
('A28', 'D27', 'VSL-042', 'Coastal Patrol', 10550, 11950, 'Ongoing'),
('A29', 'D25', 'VSL-019', 'Refrigerated Containers', 471550, 562700, 'Completed'),
('A30', 'D07', 'VSL-043', 'Seabed Mapping', 6800, 8250, 'Ongoing'),
('A31', 'D32', 'VSL-023', 'Search & Rescue Standby', 5750, 6800, 'Completed'),
('A32', 'D26', 'VSL-045', 'Liquefied Natural Gas', 297950, 318550, 'Completed'),
('A33', 'D21', 'VSL-008', 'Sand Extraction', 33950, 37050, 'Ongoing'),
('A34', 'D36', 'VSL-035', 'Harbor Towing', 15200, 15200, 'Cancelled'),
('A35', 'D17', 'VSL-048', 'LNG Bunkering', 304550, 382350, 'Completed'),
('A36', 'D29', 'VSL-007', 'Grain', 402500, NULL, 'Scheduled'),
('A37', 'D44', 'VSL-024', 'Mixed Containers', 281050, 282500, 'Completed'),
('A38', 'D03', 'VSL-018', 'Steel Coils', 167700, 171750, 'Completed'),
('A39', 'D26', 'VSL-045', 'Liquefied Natural Gas', 349500, 349500, 'Cancelled'),
('A40', 'D01', 'VSL-001', 'Construction Materials', 325250, 387250, 'Ongoing'),
('A41', 'D15', 'VSL-022', 'Tuna Haul', 5450, 6000, 'Completed'),
('A42', 'D21', 'VSL-008', 'Harbor Sediment Removal', 39000, NULL, 'Scheduled'),
('A43', 'D08', 'VSL-005', 'Crude Oil', 795700, 810250, 'Ongoing'),
('A44', 'D19', 'VSL-037', 'Channel Dredging', 121500, 121500, 'Cancelled'),
('A45', 'D12', 'VSL-036', 'Grain', 328900, 408850, 'Ongoing'),
('A46', 'D33', 'VSL-050', 'Tuna Haul', 26550, 30750, 'Completed'),
('A47', 'D09', 'VSL-038', 'Island Passengers', 66150, 66150, 'Cancelled'),
('A48', 'D18', 'VSL-049', 'Frozen Fish', 15400, 16300, 'Ongoing'),
('A49', 'D22', 'VSL-014', 'Commuters & Vehicles', 19850, 20700, 'Completed'),
('A50', 'D43', 'VSL-012', 'LNG Bunkering', 439650, 460650, 'Ongoing');

-- Service (50)
INSERT INTO Service (Service_id, License_plate, Maintenance_type_id, Service_date_start, Service_date_end, S_status, Service_total_cost) VALUES
('S01', 'VSL-001', 'INS', '2023-09-01', '2023-09-05', 'Completed', 45000),
('S02', 'VSL-001', 'REP', '2023-10-15', '2023-10-20', 'Completed', 120000),
('S03', 'VSL-002', 'MNT', '2023-10-20', '2023-10-21', 'Completed', 5000),
('S04', 'VSL-003', 'REP', '2023-11-01', NULL, 'Ongoing', 25000),
('S05', 'VSL-005', 'OIL', '2023-11-05', NULL, 'Ongoing', 35000),
('S06', 'VSL-001', 'MNT', '2023-01-26', '2023-01-30', 'Completed', 72500),
('S07', 'VSL-011', 'MNT', '2023-01-29', '2023-02-01', 'Completed', 13500),
('S08', 'VSL-042', 'OIL', '2023-01-31', '2023-02-01', 'Completed', 2000),
('S09', 'VSL-028', 'INS', '2023-02-21', '2023-02-25', 'Completed', 20500),
('S10', 'VSL-036', 'OIL', '2023-02-28', '2023-03-01', 'Completed', 19500),
('S11', 'VSL-002', 'INS', '2023-03-23', '2023-03-26', 'Completed', 12000),
('S12', 'VSL-031', 'REP', '2023-03-24', '2023-04-06', 'Completed', 46500),
('S13', 'VSL-001', 'MNT', '2023-04-07', '2023-04-10', 'Completed', 60000),
('S14', 'VSL-011', 'OIL', '2023-05-04', '2023-05-05', 'Completed', 4000),
('S15', 'VSL-038', 'OIL', '2023-05-11', '2023-05-12', 'Completed', 3000),
('S16', 'VSL-045', 'INS', '2023-05-16', '2023-05-22', 'Completed', 27500),
('S17', 'VSL-038', 'INS', '2023-05-18', '2023-05-23', 'Completed', 21000),
('S18', 'VSL-008', 'REP', '2023-05-20', '2023-06-08', 'Completed', 41500),
('S19', 'VSL-029', 'MNT', '2023-05-28', '2023-05-31', 'Completed', 53500),
('S20', 'VSL-037', 'REP', '2023-06-12', '2023-06-30', 'Completed', 93500),
('S21', 'VSL-022', 'INS', '2023-06-12', '2023-06-18', 'Completed', 16000),
('S22', 'VSL-013', 'INS', '2023-07-15', '2023-07-20', 'Completed', 16000),
('S23', 'VSL-023', 'MNT', '2023-07-22', '2023-07-25', 'Completed', 12000),
('S24', 'VSL-031', 'MNT', '2023-07-23', '2023-07-24', 'Completed', 6000),
('S25', 'VSL-003', 'REP', '2023-07-26', '2023-08-14', 'Completed', 32000),
('S26', 'VSL-048', 'INS', '2023-08-01', '2023-08-04', 'Completed', 119500),
('S27', 'VSL-035', 'REP', '2023-08-10', '2023-08-23', 'Completed', 17000),
('S28', 'VSL-003', 'MNT', '2023-08-15', '2023-08-18', 'Completed', 3500),
('S29', 'VSL-030', 'INS', '2023-08-15', '2023-08-18', 'Completed', 102000),
('S30', 'VSL-007', 'INS', '2023-08-22', '2023-08-23', 'Completed', 62500),
('S31', 'VSL-038', 'OIL', '2023-08-22', '2023-08-23', 'Completed', 5000),
('S32', 'VSL-033', 'MNT', '2023-08-30', '2023-09-01', 'Completed', 6000),
('S33', 'VSL-018', 'MNT', '2023-09-06', '2023-09-07', 'Completed', 93500),
('S34', 'VSL-038', 'MNT', '2023-10-06', '2023-10-08', 'Completed', 13000),
('S35', 'VSL-010', 'REP', '2023-10-06', '2023-10-21', 'Completed', 308000),
('S36', 'VSL-023', 'REP', '2023-10-17', '2023-10-25', 'Completed', 21000),
('S37', 'VSL-033', 'OIL', '2023-10-28', '2023-10-29', 'Completed', 1000),
('S38', 'VSL-046', 'INS', '2023-11-13', '2023-11-14', 'Completed', 86000),
('S39', 'VSL-040', 'MNT', '2023-12-03', NULL, 'Ongoing', 8000),
('S40', 'VSL-012', 'INS', '2023-12-07', NULL, 'Ongoing', 78000),
('S41', 'VSL-047', 'OIL', '2023-12-19', NULL, 'Scheduled', 4000),
('S42', 'VSL-016', 'MNT', '2023-12-20', NULL, 'Scheduled', 56000),
('S43', 'VSL-046', 'INS', '2023-12-24', NULL, 'Scheduled', 72500),
('S44', 'VSL-030', 'INS', '2023-12-30', NULL, 'Scheduled', 124500),
('S45', 'VSL-008', 'MNT', '2024-01-02', NULL, 'Scheduled', 4000),
('S46', 'VSL-032', 'INS', '2024-01-05', NULL, 'Scheduled', 5000),
('S47', 'VSL-020', 'MNT', '2024-01-12', NULL, 'Scheduled', 10000),
('S48', 'VSL-030', 'MNT', '2024-01-16', NULL, 'Scheduled', 43000),
('S49', 'VSL-027', 'MNT', '2024-01-19', NULL, 'Scheduled', 37500),
('S50', 'VSL-039', 'OIL', '2024-01-20', NULL, 'Scheduled', 1000);


-- A driver who is not Active can't have an Ongoing run, so those runs are marked Completed.
UPDATE Driver_Assignment da
JOIN Driver d ON d.Driver_id = da.Driver_id
SET da.A_Status = 'Completed'
WHERE da.A_Status = 'Ongoing' AND d.D_status <> 'Active';

-- Tidy-up for the queue rules: a driver (and so their one vehicle) runs one assignment at a time,
-- and the next ones wait as Scheduled.
-- 1) A driver with several Ongoing/Delayed runs keeps only the latest one (highest Start_Mileage) running;
--    the earlier ones are finished, because the ship has already moved past them.
UPDATE Driver_Assignment a
JOIN (SELECT Driver_id, MAX(Start_Mileage) AS latest_start
        FROM Driver_Assignment
       WHERE A_Status IN ('Ongoing','Delayed')
       GROUP BY Driver_id) m ON m.Driver_id = a.Driver_id
SET a.A_Status = 'Completed'
WHERE a.A_Status IN ('Ongoing','Delayed') AND a.Start_Mileage < m.latest_start;

-- 2) Runs that haven't finished have no end mileage yet, and queued (Scheduled) runs get their
--    start mileage when they start.
UPDATE Driver_Assignment SET End_Mileage = NULL   WHERE A_Status IN ('Scheduled','Ongoing','Delayed');
UPDATE Driver_Assignment SET Start_Mileage = NULL WHERE A_Status = 'Scheduled';

-- Triggers
DELIMITER |
CREATE TRIGGER trg_assignment_bi
BEFORE INSERT ON Driver_Assignment
FOR EACH ROW
BEGIN
    DECLARE v_driver_status  VARCHAR(20);
    DECLARE v_vehicle_status VARCHAR(10);
    DECLARE v_vehicle_driver VARCHAR(3);
    DECLARE v_mileage        INT;
    DECLARE v_running        INT;
    SELECT D_status INTO v_driver_status FROM Driver WHERE Driver_id = NEW.Driver_id;
    SELECT V_status, Cur_mileage, Driver_id INTO v_vehicle_status, v_mileage, v_vehicle_driver
      FROM Vehicle WHERE License_plate = NEW.License_plate;
    IF NEW.A_Status IN ('Scheduled','Ongoing','Delayed') THEN
        IF v_driver_status <> 'Active' THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Driver is not Active and cannot be assigned';
        END IF;
        IF v_vehicle_status IS NULL THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'That vehicle does not exist';
        ELSEIF v_vehicle_driver IS NULL THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'That vehicle has no driver assigned';
        ELSEIF v_vehicle_driver <> NEW.Driver_id THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'That vehicle does not belong to this driver';
        END IF;
        IF v_vehicle_status <> 'Active' THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Vehicle is not Active and cannot be assigned';
        END IF;
    END IF;
    IF NEW.A_Status IN ('Ongoing','Delayed') THEN
        SELECT COUNT(*) INTO v_running FROM Driver_Assignment
         WHERE (Driver_id = NEW.Driver_id OR License_plate = NEW.License_plate)
           AND A_Status IN ('Ongoing','Delayed');
        IF v_running > 0 THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'This driver or vehicle already has a running assignment. Finish it first, or save this one as Scheduled.';
        END IF;
        IF NEW.Start_Mileage IS NULL THEN
            SET NEW.Start_Mileage = v_mileage;
        END IF;
    END IF;
END|
DELIMITER ;

DELIMITER |
CREATE TRIGGER trg_assignment_bu
BEFORE UPDATE ON Driver_Assignment
FOR EACH ROW
BEGIN
    DECLARE v_driver_status  VARCHAR(20);
    DECLARE v_vehicle_status VARCHAR(10);
    DECLARE v_vehicle_driver VARCHAR(3);
    DECLARE v_mileage        INT;
    DECLARE v_running        INT;
    IF NEW.A_Status IN ('Ongoing','Delayed') THEN
        SELECT COUNT(*) INTO v_running FROM Driver_Assignment
         WHERE (Driver_id = NEW.Driver_id OR License_plate = NEW.License_plate)
           AND A_Status IN ('Ongoing','Delayed')
           AND Assignment_id <> NEW.Assignment_id;
        IF v_running > 0 THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'This driver or vehicle already has a running assignment. Finish it first.';
        END IF;
        IF OLD.A_Status NOT IN ('Ongoing','Delayed') THEN
            SELECT D_status INTO v_driver_status FROM Driver WHERE Driver_id = NEW.Driver_id;
            SELECT V_status, Cur_mileage, Driver_id INTO v_vehicle_status, v_mileage, v_vehicle_driver
              FROM Vehicle WHERE License_plate = NEW.License_plate;
            IF OLD.A_Status = 'Scheduled' THEN
                IF v_driver_status <> 'Active' THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Driver is not Active and cannot start this assignment';
                END IF;
                IF v_vehicle_driver IS NULL THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'That vehicle has no driver assigned, so the assignment cannot start';
                ELSEIF v_vehicle_driver <> NEW.Driver_id THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'That vehicle no longer belongs to this driver, so the assignment cannot start';
                END IF;
                IF v_vehicle_status <> 'Active' THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Vehicle is not Active and cannot start this assignment';
                END IF;
            END IF;
            IF NEW.Start_Mileage IS NULL THEN
                SET NEW.Start_Mileage = v_mileage;
            END IF;
        END IF;
    END IF;
END|
DELIMITER ;

DELIMITER |
CREATE TRIGGER trg_assignment_ai
AFTER INSERT ON Driver_Assignment
FOR EACH ROW
BEGIN
    IF NEW.A_Status = 'Completed' THEN
        UPDATE Vehicle
           SET Total_fuel_cost = Total_fuel_cost + NEW.Current_fuel_cost,
               Cur_mileage     = GREATEST(Cur_mileage, NEW.End_Mileage)
         WHERE License_plate = NEW.License_plate;
    END IF;
END|
DELIMITER ;

DELIMITER |
CREATE TRIGGER trg_assignment_au
AFTER UPDATE ON Driver_Assignment
FOR EACH ROW
BEGIN
    IF OLD.A_Status = 'Completed' THEN              -- reverse the old posting
        UPDATE Vehicle
           SET Total_fuel_cost = Total_fuel_cost - OLD.Current_fuel_cost
         WHERE License_plate = OLD.License_plate;
    END IF;
    IF NEW.A_Status = 'Completed' THEN              -- apply the new one
        UPDATE Vehicle
           SET Total_fuel_cost = Total_fuel_cost + NEW.Current_fuel_cost,
               Cur_mileage     = GREATEST(Cur_mileage, NEW.End_Mileage)
         WHERE License_plate = NEW.License_plate;
    END IF;
END|
DELIMITER ;

DELIMITER |
CREATE TRIGGER trg_assignment_ad
AFTER DELETE ON Driver_Assignment
FOR EACH ROW
BEGIN
    IF OLD.A_Status = 'Completed' THEN
        UPDATE Vehicle
           SET Total_fuel_cost = Total_fuel_cost - OLD.Current_fuel_cost
         WHERE License_plate = OLD.License_plate;
    END IF;
END|
DELIMITER ;

DELIMITER |
CREATE TRIGGER trg_service_ai
AFTER INSERT ON Service
FOR EACH ROW
BEGIN
    IF NEW.S_status = 'Completed' THEN
        UPDATE Vehicle
           SET Total_maintenance_cost = Total_maintenance_cost + NEW.Service_total_cost
         WHERE License_plate = NEW.License_plate;
    END IF;
END|
DELIMITER ;

DELIMITER |
CREATE TRIGGER trg_service_au
AFTER UPDATE ON Service
FOR EACH ROW
BEGIN
    IF OLD.S_status = 'Completed' THEN
        UPDATE Vehicle
           SET Total_maintenance_cost = Total_maintenance_cost - OLD.Service_total_cost
         WHERE License_plate = OLD.License_plate;
    END IF;
    IF NEW.S_status = 'Completed' THEN
        UPDATE Vehicle
           SET Total_maintenance_cost = Total_maintenance_cost + NEW.Service_total_cost
         WHERE License_plate = NEW.License_plate;
    END IF;
END|
DELIMITER ;

DELIMITER |
CREATE TRIGGER trg_service_ad
AFTER DELETE ON Service
FOR EACH ROW
BEGIN
    IF OLD.S_status = 'Completed' THEN
        UPDATE Vehicle
           SET Total_maintenance_cost = Total_maintenance_cost - OLD.Service_total_cost
         WHERE License_plate = OLD.License_plate;
    END IF;
END|
DELIMITER ;

DELIMITER |
-- Guard: a vehicle's driver can only be changed while the vehicle has no open runs (Scheduled,
-- Ongoing or Delayed). Finished runs keep their own record of the driver and the vehicle, so changing
-- the driver later doesn't touch their history or the vehicle's totals.
-- The comparison is NULL-safe (<=>): Driver_id may be NULL (unassigned), and plain <> would give NULL
-- there, which is not TRUE, letting a busy vehicle be unassigned without any check.
CREATE TRIGGER trg_vehicle_bu
BEFORE UPDATE ON Vehicle
FOR EACH ROW
BEGIN
    DECLARE v_runs INT;
    IF NOT (NEW.Driver_id <=> OLD.Driver_id) THEN
        SELECT COUNT(*) INTO v_runs FROM Driver_Assignment
         WHERE License_plate = OLD.License_plate AND A_Status IN ('Scheduled','Ongoing','Delayed');
        IF v_runs > 0 THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'This vehicle''s driver can''t be changed while it has Scheduled, Ongoing or Delayed assignments. Finish or cancel them first.';
        END IF;
    END IF;
END|
DELIMITER ;

DELIMITER |
-- Guard: a driver with a running assignment must stay Active. "Only an Active driver can run" is
-- checked when a run is created or started, but without this the rule could be broken afterwards by
-- editing the driver, leaving a non-Active driver with an Ongoing run.
CREATE TRIGGER trg_driver_bu
BEFORE UPDATE ON Driver
FOR EACH ROW
BEGIN
    DECLARE v_running INT;
    IF NEW.D_status <> 'Active' AND NOT (NEW.D_status <=> OLD.D_status) THEN
        SELECT COUNT(*) INTO v_running FROM Driver_Assignment
         WHERE Driver_id = OLD.Driver_id AND A_Status IN ('Ongoing','Delayed');
        IF v_running > 0 THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'This driver has an Ongoing or Delayed assignment, so their status can''t be changed. Finish the run first.';
        END IF;
    END IF;
END|
DELIMITER ;

-- Stored Procedures
DELIMITER |
CREATE PROCEDURE sp_start_assignment(IN p_assignment_id VARCHAR(3))
BEGIN
    DECLARE v_status VARCHAR(20);
    DECLARE v_driver VARCHAR(3);
    DECLARE v_plate  VARCHAR(7);
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;
    START TRANSACTION;
    SELECT A_Status, Driver_id, License_plate INTO v_status, v_driver, v_plate
      FROM Driver_Assignment WHERE Assignment_id = p_assignment_id FOR UPDATE;
    IF v_status IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Assignment not found';
    END IF;
    IF v_status <> 'Scheduled' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Only Scheduled assignments can be started';
    END IF;

    -- lock the driver and the vehicle so two people can't start two runs for them at the same moment
    SELECT Driver_id INTO v_driver FROM Driver WHERE Driver_id = v_driver FOR UPDATE;
    SELECT License_plate INTO v_plate FROM Vehicle WHERE License_plate = v_plate FOR UPDATE;
    UPDATE Driver_Assignment SET A_Status = 'Ongoing' WHERE Assignment_id = p_assignment_id;
    COMMIT;
END|
DELIMITER ;

DELIMITER |
CREATE PROCEDURE sp_complete_assignment(
    IN p_assignment_id VARCHAR(3),
    IN p_end_mileage   INT,
    IN p_fuel_cost     INT)
BEGIN
    DECLARE v_status VARCHAR(20);
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;
    START TRANSACTION;
    SELECT A_Status INTO v_status
      FROM Driver_Assignment WHERE Assignment_id = p_assignment_id FOR UPDATE;
    IF v_status IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Assignment not found';
    END IF;
    IF v_status NOT IN ('Ongoing','Delayed') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Only Ongoing or Delayed assignments can be completed';
    END IF;
    UPDATE Driver_Assignment
       SET End_Mileage       = p_end_mileage,
           Current_fuel_cost = p_fuel_cost,
           A_Status          = 'Completed'
     WHERE Assignment_id = p_assignment_id;
    COMMIT;
END|
DELIMITER ;

DELIMITER |
CREATE PROCEDURE sp_complete_service(
    IN p_service_id VARCHAR(3),
    IN p_total_cost INT)
BEGIN
    DECLARE v_status VARCHAR(20);
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;
    START TRANSACTION;
    SELECT S_status INTO v_status
      FROM Service WHERE Service_id = p_service_id FOR UPDATE;
    IF v_status IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Service not found';
    END IF;
    IF v_status NOT IN ('Ongoing','Delayed') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Only Ongoing or Delayed services can be completed';
    END IF;
    UPDATE Service
       SET Service_date_end   = GREATEST(CURDATE(), Service_date_start),
           Service_total_cost = p_total_cost,
           S_status           = 'Completed'
     WHERE Service_id = p_service_id;
    COMMIT;
END|
DELIMITER ;

-- Views
-- LEFT JOIN: a vehicle with no driver still appears (as 'Unassigned') instead of disappearing.
CREATE VIEW vw_vehicle_cost_summary AS
SELECT v.License_plate, v.vehicle_type, v.V_status,
       CASE WHEN d.Driver_id IS NULL THEN 'Unassigned'
            ELSE CONCAT_WS(' ', d.First_name, d.Middle_name, d.Last_name) END AS driver_name,
       v.Cur_mileage, v.Total_fuel_cost, v.Total_maintenance_cost,
       v.Total_fuel_cost + v.Total_maintenance_cost AS total_operating_cost,
       ROUND((v.Total_fuel_cost + v.Total_maintenance_cost) / NULLIF(v.Cur_mileage, 0), 2) AS cost_per_km
FROM Vehicle v
LEFT JOIN Driver d ON d.Driver_id = v.Driver_id;

CREATE VIEW vw_overdue_services AS
SELECT s.Service_id, s.License_plate, m.Name AS maintenance_type,
       s.Service_date_start AS scheduled_for,
       DATEDIFF(CURDATE(), s.Service_date_start) AS days_overdue,
       s.S_status
FROM Service s
JOIN Maintenance_types m ON m.Maintenance_type_id = s.Maintenance_type_id
WHERE s.S_status IN ('Scheduled','Delayed')
  AND s.Service_date_start < CURDATE();
