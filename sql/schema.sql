DROP DATABASE IF EXISTS donornexa;
CREATE DATABASE donornexa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE donornexa;

SET time_zone = '+05:00';

CREATE TABLE cities (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    city_name  VARCHAR(80)  NOT NULL,
    province   VARCHAR(60)  NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_city (city_name, province)
) ENGINE=InnoDB;

CREATE TABLE blood_groups (
    code VARCHAR(3) NOT NULL,
    PRIMARY KEY (code)
) ENGINE=InnoDB;

INSERT INTO blood_groups (code) VALUES
('A+'),('A-'),('B+'),('B-'),('AB+'),('AB-'),('O+'),('O-');

CREATE TABLE blood_compatibility (
    donor_group     VARCHAR(3) NOT NULL,
    recipient_group VARCHAR(3) NOT NULL,
    PRIMARY KEY (donor_group, recipient_group),
    CONSTRAINT fk_bc_donor FOREIGN KEY (donor_group)
        REFERENCES blood_groups (code) ON DELETE CASCADE,
    CONSTRAINT fk_bc_recipient FOREIGN KEY (recipient_group)
        REFERENCES blood_groups (code) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO blood_compatibility (donor_group, recipient_group) VALUES
('O-','O-'),('O-','O+'),('O-','A-'),('O-','A+'),('O-','B-'),('O-','B+'),('O-','AB-'),('O-','AB+'),
('O+','O+'),('O+','A+'),('O+','B+'),('O+','AB+'),
('A-','A-'),('A-','A+'),('A-','AB-'),('A-','AB+'),
('A+','A+'),('A+','AB+'),
('B-','B-'),('B-','B+'),('B-','AB-'),('B-','AB+'),
('B+','B+'),('B+','AB+'),
('AB-','AB-'),('AB-','AB+'),
('AB+','AB+');

CREATE TABLE users (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name          VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('admin','hospital','donor') NOT NULL,
    status        ENUM('active','pending','blocked') NOT NULL DEFAULT 'active',
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email),
    KEY idx_users_role_status (role, status)
) ENGINE=InnoDB;

CREATE TABLE donors (
    user_id             INT UNSIGNED NOT NULL,
    blood_group         VARCHAR(3)   NOT NULL,
    dob                 DATE         NOT NULL,
    weight              DECIMAL(5,2) NOT NULL,
    city_id             INT UNSIGNED NOT NULL,
    phone               VARCHAR(12)  NOT NULL,
    cnic                VARCHAR(15)  NULL,
    last_donation_date  DATE         NULL,
    is_available        TINYINT(1)   NOT NULL DEFAULT 1,
    photo               VARCHAR(255) NULL,
    total_donations     INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_donor_phone (phone),
    KEY idx_donor_group_city (blood_group, city_id),
    KEY idx_donor_available (is_available),
    CONSTRAINT chk_donor_weight CHECK (weight >= 30 AND weight <= 250),
    CONSTRAINT fk_donor_user  FOREIGN KEY (user_id)
        REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_donor_group FOREIGN KEY (blood_group)
        REFERENCES blood_groups (code) ON UPDATE CASCADE,
    CONSTRAINT fk_donor_city  FOREIGN KEY (city_id)
        REFERENCES cities (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE hospitals (
    user_id             INT UNSIGNED NOT NULL,
    hospital_name       VARCHAR(150) NOT NULL,
    licence_no          VARCHAR(60)  NOT NULL,
    licence_file        VARCHAR(255) NOT NULL,
    city_id             INT UNSIGNED NOT NULL,
    address             VARCHAR(255) NULL,
    verification_status ENUM('pending','verified','rejected') NOT NULL DEFAULT 'pending',
    trust_score         INT NOT NULL DEFAULT 100,
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_hospital_licence (licence_no),
    KEY idx_hospital_verif (verification_status),
    CONSTRAINT chk_trust CHECK (trust_score BETWEEN 0 AND 100),
    CONSTRAINT fk_hosp_user FOREIGN KEY (user_id)
        REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_hosp_city FOREIGN KEY (city_id)
        REFERENCES cities (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE blood_requests (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    hospital_id     INT UNSIGNED NOT NULL,
    blood_group     VARCHAR(3)   NOT NULL,
    units_needed    TINYINT UNSIGNED NOT NULL,
    units_fulfilled TINYINT UNSIGNED NOT NULL DEFAULT 0,
    urgency         ENUM('critical','urgent','normal') NOT NULL DEFAULT 'normal',
    required_by     DATETIME     NOT NULL,
    ward            VARCHAR(80)  NULL,
    notes           VARCHAR(500) NULL,
    status          ENUM('open','fulfilled','cancelled','expired') NOT NULL DEFAULT 'open',
    pool_size       SMALLINT UNSIGNED NOT NULL DEFAULT 5,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_req_status_required (status, required_by),
    KEY idx_req_hospital (hospital_id),
    KEY idx_req_group_urgency (blood_group, urgency),
    CONSTRAINT chk_units CHECK (units_needed BETWEEN 1 AND 20),
    CONSTRAINT chk_fulfilled CHECK (units_fulfilled <= units_needed),
    CONSTRAINT fk_req_hospital FOREIGN KEY (hospital_id)
        REFERENCES hospitals (user_id) ON DELETE CASCADE,
    CONSTRAINT fk_req_group FOREIGN KEY (blood_group)
        REFERENCES blood_groups (code) ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE request_matches (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    request_id    INT UNSIGNED NOT NULL,
    donor_id      INT UNSIGNED NOT NULL,
    score         DECIMAL(6,2) NOT NULL DEFAULT 0,
    status        ENUM('notified','accepted','declined','no_response','donated')
                  NOT NULL DEFAULT 'notified',
    decline_reason VARCHAR(255) NULL,
    notified_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    responded_at  DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_match (request_id, donor_id),
    KEY idx_match_donor_status (donor_id, status),
    KEY idx_match_request_score (request_id, score),
    CONSTRAINT fk_match_req FOREIGN KEY (request_id)
        REFERENCES blood_requests (id) ON DELETE CASCADE,
    CONSTRAINT fk_match_donor FOREIGN KEY (donor_id)
        REFERENCES donors (user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE donations (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    match_id    INT UNSIGNED NOT NULL,
    units       TINYINT UNSIGNED NOT NULL DEFAULT 1,
    donated_on  DATE NOT NULL,
    verified_by INT UNSIGNED NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_donation_match (match_id),
    KEY idx_donation_date (donated_on),
    CONSTRAINT chk_don_units CHECK (units BETWEEN 1 AND 2),
    CONSTRAINT fk_don_match FOREIGN KEY (match_id)
        REFERENCES request_matches (id) ON DELETE CASCADE,
    CONSTRAINT fk_don_verifier FOREIGN KEY (verified_by)
        REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE blood_inventory (
    hospital_id     INT UNSIGNED NOT NULL,
    blood_group     VARCHAR(3)   NOT NULL,
    units_available INT UNSIGNED NOT NULL DEFAULT 0,
    updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
                    ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (hospital_id, blood_group),
    CONSTRAINT fk_inv_hosp FOREIGN KEY (hospital_id)
        REFERENCES hospitals (user_id) ON DELETE CASCADE,
    CONSTRAINT fk_inv_group FOREIGN KEY (blood_group)
        REFERENCES blood_groups (code) ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE notifications (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id    INT UNSIGNED NOT NULL,
    message    VARCHAR(255) NOT NULL,
    is_read    TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_notif_user_read (user_id, is_read),
    CONSTRAINT fk_notif_user FOREIGN KEY (user_id)
        REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE audit_logs (
    id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id    INT UNSIGNED NULL,
    action     VARCHAR(60)  NOT NULL,
    entity     VARCHAR(60)  NOT NULL,
    entity_id  INT UNSIGNED NULL,
    old_value  TEXT NULL,
    new_value  TEXT NULL,
    ip_address VARCHAR(45) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_audit_user (user_id),
    KEY idx_audit_entity (entity, entity_id),
    KEY idx_audit_created (created_at),
    CONSTRAINT fk_audit_user FOREIGN KEY (user_id)
        REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE settings (
    setting_key   VARCHAR(60)  NOT NULL,
    setting_value VARCHAR(255) NOT NULL,
    PRIMARY KEY (setting_key)
) ENGINE=InnoDB;

INSERT INTO settings (setting_key, setting_value) VALUES
('cooldown_days',        '90'),
('min_age',              '18'),
('max_age',              '60'),
('min_weight',           '50'),
('initial_pool_size',    '5'),
('critical_pool_growth', '5'),
('max_open_critical',    '3');

CREATE TABLE login_attempts (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    email        VARCHAR(150) NOT NULL,
    ip_address   VARCHAR(45)  NOT NULL,
    attempted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_attempt_email_time (email, attempted_at)
) ENGINE=InnoDB;

CREATE TABLE remember_tokens (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id    INT UNSIGNED NOT NULL,
    selector   CHAR(24)     NOT NULL,
    token_hash CHAR(64)     NOT NULL,
    expires_at DATETIME     NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_selector (selector),
    CONSTRAINT fk_rt_user FOREIGN KEY (user_id)
        REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE OR REPLACE VIEW v_eligible_donors AS
SELECT
    d.user_id,
    u.name,
    d.blood_group,
    d.city_id,
    c.city_name,
    d.phone,
    d.last_donation_date,
    d.total_donations,
    TIMESTAMPDIFF(YEAR, d.dob, CURDATE()) AS age,
    d.weight,
    COALESCE(DATEDIFF(CURDATE(), d.last_donation_date), 9999) AS days_since_last
FROM donors d
JOIN users  u ON u.id = d.user_id
JOIN cities c ON c.id = d.city_id
WHERE u.status = 'active'
  AND u.role   = 'donor'
  AND d.is_available = 1
  AND d.weight >= (SELECT CAST(setting_value AS UNSIGNED) FROM settings WHERE setting_key = 'min_weight')
  AND TIMESTAMPDIFF(YEAR, d.dob, CURDATE()) BETWEEN
        (SELECT CAST(setting_value AS UNSIGNED) FROM settings WHERE setting_key = 'min_age')
    AND (SELECT CAST(setting_value AS UNSIGNED) FROM settings WHERE setting_key = 'max_age')
  AND (d.last_donation_date IS NULL
       OR DATEDIFF(CURDATE(), d.last_donation_date) >=
          (SELECT CAST(setting_value AS UNSIGNED) FROM settings WHERE setting_key = 'cooldown_days'));

CREATE OR REPLACE VIEW v_public_emergencies AS
SELECT
    r.id,
    r.blood_group,
    ci.city_name,
    r.urgency,
    r.required_by,
    (r.units_needed - r.units_fulfilled) AS units_remaining
FROM blood_requests r
JOIN hospitals h ON h.user_id = r.hospital_id
JOIN cities ci   ON ci.id = h.city_id
WHERE r.status = 'open'
  AND r.required_by > NOW();

DELIMITER $$

CREATE TRIGGER trg_donation_after_insert
AFTER INSERT ON donations
FOR EACH ROW
BEGIN
    DECLARE v_donor INT UNSIGNED;
    SELECT donor_id INTO v_donor FROM request_matches WHERE id = NEW.match_id;

    UPDATE donors
       SET last_donation_date = NEW.donated_on,
           total_donations    = total_donations + 1
     WHERE user_id = v_donor;

    UPDATE request_matches
       SET status = 'donated'
     WHERE id = NEW.match_id;
END$$

CREATE TRIGGER trg_request_before_update
BEFORE UPDATE ON blood_requests
FOR EACH ROW
BEGIN
    IF NEW.units_fulfilled > NEW.units_needed THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Over-allocation: units_fulfilled exceeds units_needed';
    END IF;
END$$

DELIMITER ;

DELIMITER $$

CREATE PROCEDURE sp_accept_match (
    IN  p_match_id INT UNSIGNED,
    IN  p_donor_id INT UNSIGNED,
    OUT p_result   VARCHAR(30)
)
proc: BEGIN
    DECLARE v_req_id   INT UNSIGNED;
    DECLARE v_needed   TINYINT UNSIGNED;
    DECLARE v_fulfil   TINYINT UNSIGNED;
    DECLARE v_accepted INT DEFAULT 0;
    DECLARE v_status   VARCHAR(20);
    DECLARE v_mstatus  VARCHAR(20);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        SET p_result = 'error';
    END;

    START TRANSACTION;

    SELECT request_id, status INTO v_req_id, v_mstatus
      FROM request_matches
     WHERE id = p_match_id AND donor_id = p_donor_id
     FOR UPDATE;

    IF v_mstatus <> 'notified' THEN
        ROLLBACK; SET p_result = 'not_pending'; LEAVE proc;
    END IF;

    SELECT units_needed, units_fulfilled, status
      INTO v_needed, v_fulfil, v_status
      FROM blood_requests
     WHERE id = v_req_id
     FOR UPDATE;

    IF v_status <> 'open' THEN
        ROLLBACK; SET p_result = 'closed'; LEAVE proc;
    END IF;

    SELECT COUNT(*) INTO v_accepted
      FROM request_matches
     WHERE request_id = v_req_id AND status IN ('accepted','donated');

    IF (v_fulfil + v_accepted) >= v_needed THEN
        ROLLBACK; SET p_result = 'full'; LEAVE proc;
    END IF;

    UPDATE request_matches
       SET status = 'accepted', responded_at = NOW()
     WHERE id = p_match_id;

    COMMIT;
    SET p_result = 'accepted';
END$$

DELIMITER ;