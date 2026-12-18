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

--  DEMO DATA - 20 rows per table
--  The rows cover every status the app supports. The vehicle totals below match the
--  completed assignments and services, so the dashboard and cost views have real data
--  from the first page load. Maintenance_types stays at 4 rows: it is a fixed lookup.

-- Driver (20)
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
('D12', 'Serrano', 'V', 'Isabel', 'Active', 'isabel.serrano@seafleet.com', '09275440561'),
('D13', 'Navarro', 'H', 'Gabriel', 'Active', 'gabriel.navarro@seafleet.com', '09175292423'),
('D14', 'Bautista', 'L', 'Trina', 'Active', 'trina.bautista@seafleet.com', '09278375710'),
('D15', 'Dizon', NULL, 'Emmanuel', 'On Leave', 'emmanuel.dizon@seafleet.com', '09562396987'),
('D16', 'Garcia', 'V', 'Nicole', 'Active', 'nicole.garcia@seafleet.com', '09664408072'),
('D17', 'Gonzales', 'S', 'Andrea', 'Inactive', 'andrea.gonzales@seafleet.com', '09180790481'),
('D18', 'Castillo', 'F', 'Miguel', 'Active', 'miguel.castillo@seafleet.com', '09957082668'),
('D19', 'Fernandez', 'R', 'Clarisse', 'Active', 'clarisse.fernandez@seafleet.com', '09664218028'),
('D20', 'Roxas', NULL, 'Lorenzo', 'Active', 'lorenzo.roxas@seafleet.com', '09171921859');

-- Maintenance_types (4) - fixed lookup values used by the Service form
INSERT INTO Maintenance_types (Maintenance_type_id, Name) VALUES
('OIL', 'Oil Change'),
('REP', 'Parts Repair'),
('MNT', 'Basic Maintenance'),
('INS', 'Inspection');

-- Vehicle (20)
-- The totals and mileage match the completed assignments and services seeded below. They are set
-- here because this script inserts data before it creates the triggers; from then on the triggers
-- keep them up to date whenever a run or service is completed, edited or deleted.
-- VSL-011 has no driver, so the dashboard's "Unassigned" case and the vehicle pool are visible.
INSERT INTO Vehicle (License_plate, Driver_id, vehicle_type, fuel_type, fuel_capacity, Total_fuel_cost, Total_maintenance_cost, Cur_mileage, V_status) VALUES
('VSL-001', 'D01', 'Cargo Ship', 'Marine Diesel', 50000, 150000, 165000, 450000, 'Active'),
('VSL-002', 'D02', 'Passenger Ferry', 'Marine Diesel', 5000, 80000, 5000, 65000, 'Active'),
('VSL-003', 'D03', 'Tugboat', 'Heavy Fuel Oil', 2000, 0, 0, 120000, 'In Repair'),
('VSL-004', 'D04', 'Fishing Trawler', 'Marine Diesel', 3000, 0, 0, 18000, 'Active'),
('VSL-005', 'D05', 'Oil Tanker', 'Heavy Fuel Oil', 80000, 250000, 0, 850000, 'Active'),
('VSL-006', 'D06', 'Research Vessel', 'Marine Gas Oil', 3000, 0, 13500, 14000, 'Active'),
('VSL-007', 'D07', 'Bulk Carrier', 'Heavy Fuel Oil', 39000, 12000, 0, 10500, 'In Repair'),
('VSL-008', 'D08', 'Dredger', 'Marine Diesel', 8000, 0, 20500, 39000, 'Active'),
('VSL-009', 'D09', 'Fishing Trawler', 'Marine Diesel', 3000, 30000, 19500, 19500, 'Active'),
('VSL-010', 'D10', 'Cargo Ship', 'Marine Diesel', 43500, 0, 0, 131000, 'Active'),
('VSL-011', NULL, 'Passenger Ferry', 'Marine Diesel', 7500, 0, 0, 54000, 'Active'),
('VSL-012', 'D12', 'LNG Carrier', 'LNG', 49000, 190000, 60000, 460000, 'Active'),
('VSL-013', 'D13', 'Fishing Trawler', 'Marine Diesel', 4000, 0, 0, 23000, 'Active'),
('VSL-014', 'D14', 'Passenger Ferry', 'Marine Diesel', 4500, 0, 12000, 22000, 'Active'),
('VSL-015', 'D15', 'Research Vessel', 'Marine Gas Oil', 3500, 0, 0, 11500, 'In Repair'),
('VSL-016', 'D16', 'Cargo Ship', 'Marine Diesel', 30000, 95000, 46500, 162000, 'Active'),
('VSL-017', 'D17', 'LNG Carrier', 'LNG', 53000, 0, 0, 17500, 'Inactive'),
('VSL-018', 'D18', 'Cargo Ship', 'Marine Diesel', 55000, 0, 93500, 208000, 'Active'),
('VSL-019', 'D19', 'Container Ship', 'Heavy Fuel Oil', 48500, 130000, 27500, 480000, 'Active'),
('VSL-020', 'D20', 'Supply Vessel', 'Marine Diesel', 5000, 0, 0, 21500, 'Active');

-- Driver_Assignment (20)
-- Completed (8), Cancelled (3), Ongoing (3), Delayed (2), Scheduled (4).
-- Completed rows carry an end mileage and fuel cost; the other statuses leave End_Mileage NULL.
INSERT INTO Driver_Assignment (Assignment_id, Driver_id, License_plate, Cargo, Start_Mileage, End_Mileage, Current_fuel_cost, A_Status) VALUES
('A01', 'D01', 'VSL-001', 'Shipping Containers', 400000, 450000, 150000, 'Completed'),
('A02', 'D02', 'VSL-002', 'Commuters & Vehicles', 60000, 65000, 80000, 'Completed'),
('A03', 'D05', 'VSL-005', 'Crude Oil', 800000, 850000, 250000, 'Completed'),
('A04', 'D09', 'VSL-009', 'Fresh Catch (Seafood)', 10000, 19500, 30000, 'Completed'),
('A05', 'D12', 'VSL-012', 'Liquefied Natural Gas', 430000, 460000, 190000, 'Completed'),
('A06', 'D16', 'VSL-016', 'Packaged Electronics', 140000, 162000, 95000, 'Completed'),
('A07', 'D19', 'VSL-019', 'Refrigerated Containers', 450000, 480000, 130000, 'Completed'),
('A08', 'D07', 'VSL-007', 'Grain', 10000, 10500, 12000, 'Completed'),
('A09', 'D03', 'VSL-003', 'Fresh Catch (Seafood)', 120000, NULL, 0, 'Cancelled'),
('A10', 'D02', 'VSL-002', 'Dry Goods', 65000, NULL, 0, 'Cancelled'),
('A11', 'D17', 'VSL-017', 'Liquefied Natural Gas', 17500, NULL, 0, 'Cancelled'),
('A12', 'D01', 'VSL-001', 'Construction Materials', 450000, NULL, 0, 'Ongoing'),
('A13', 'D04', 'VSL-004', 'Fresh Catch (Seafood)', 18000, NULL, 0, 'Ongoing'),
('A14', 'D08', 'VSL-008', 'Sand Extraction', 39000, NULL, 0, 'Ongoing'),
('A15', 'D10', 'VSL-010', 'Marine Biology Expedition', 131000, NULL, 0, 'Delayed'),
('A16', 'D14', 'VSL-014', 'Tourists & Luggage', 22000, NULL, 0, 'Delayed'),
('A17', 'D06', 'VSL-006', 'Research Supplies', NULL, NULL, 0, 'Scheduled'),
('A18', 'D13', 'VSL-013', 'Steel Coils', NULL, NULL, 0, 'Scheduled'),
('A19', 'D18', 'VSL-018', 'Mixed Containers', NULL, NULL, 0, 'Scheduled'),
('A20', 'D20', 'VSL-020', 'Frozen Fish', NULL, NULL, 0, 'Scheduled');

-- Service (20)
-- Completed (11), Ongoing (2), Cancelled (1), Scheduled (4), Delayed (2).
-- Dates are relative to CURDATE(), so the overdue-service view stays meaningful.
INSERT INTO Service (Service_id, License_plate, Maintenance_type_id, Service_date_start, Service_date_end, S_status, Service_total_cost) VALUES
('S01', 'VSL-001', 'INS', CURDATE() - INTERVAL 100 DAY, CURDATE() - INTERVAL 96 DAY, 'Completed', 45000),
('S02', 'VSL-001', 'REP', CURDATE() - INTERVAL 80 DAY, CURDATE() - INTERVAL 75 DAY, 'Completed', 120000),
('S03', 'VSL-002', 'MNT', CURDATE() - INTERVAL 70 DAY, CURDATE() - INTERVAL 69 DAY, 'Completed', 5000),
('S04', 'VSL-003', 'REP', CURDATE() - INTERVAL 10 DAY, NULL, 'Ongoing', 25000),
('S05', 'VSL-005', 'OIL', CURDATE() - INTERVAL 5 DAY, NULL, 'Ongoing', 35000),
('S06', 'VSL-006', 'MNT', CURDATE() - INTERVAL 40 DAY, CURDATE() - INTERVAL 38 DAY, 'Completed', 13500),
('S07', 'VSL-008', 'INS', CURDATE() - INTERVAL 30 DAY, CURDATE() - INTERVAL 28 DAY, 'Completed', 20500),
('S08', 'VSL-009', 'OIL', CURDATE() - INTERVAL 20 DAY, CURDATE() - INTERVAL 19 DAY, 'Completed', 19500),
('S09', 'VSL-012', 'MNT', CURDATE() - INTERVAL 60 DAY, CURDATE() - INTERVAL 55 DAY, 'Completed', 60000),
('S10', 'VSL-014', 'INS', CURDATE() - INTERVAL 90 DAY, CURDATE() - INTERVAL 87 DAY, 'Completed', 12000),
('S11', 'VSL-016', 'REP', CURDATE() - INTERVAL 15 DAY, CURDATE() - INTERVAL 10 DAY, 'Completed', 46500),
('S12', 'VSL-018', 'MNT', CURDATE() - INTERVAL 8 DAY, CURDATE() - INTERVAL 7 DAY, 'Completed', 93500),
('S13', 'VSL-019', 'INS', CURDATE() - INTERVAL 25 DAY, CURDATE() - INTERVAL 24 DAY, 'Completed', 27500),
('S14', 'VSL-020', 'OIL', CURDATE() - INTERVAL 12 DAY, NULL, 'Cancelled', 4000),
('S15', 'VSL-004', 'MNT', CURDATE() - INTERVAL 7 DAY, NULL, 'Scheduled', 12000),
('S16', 'VSL-010', 'INS', CURDATE() - INTERVAL 3 DAY, NULL, 'Scheduled', 62500),
('S17', 'VSL-013', 'REP', CURDATE() + INTERVAL 5 DAY, NULL, 'Scheduled', 32000),
('S18', 'VSL-015', 'OIL', CURDATE() + INTERVAL 10 DAY, NULL, 'Scheduled', 3000),
('S19', 'VSL-007', 'MNT', CURDATE() - INTERVAL 14 DAY, NULL, 'Delayed', 8000),
('S20', 'VSL-017', 'INS', CURDATE() - INTERVAL 2 DAY, NULL, 'Delayed', 78000);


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
