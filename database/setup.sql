-- Creates the database used by the PHP code in AbelBank_app.
-- The table layout was worked out from the queries in that code.
CREATE DATABASE IF NOT EXISTS Banking_app CHARACTER SET utf8mb4;
USE Banking_app;

CREATE TABLE login (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(255) NOT NULL UNIQUE,
  passcode VARCHAR(255) NOT NULL, -- password hash
  usertype VARCHAR(20) NOT NULL,
  status VARCHAR(10) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE security_question (
  ID INT AUTO_INCREMENT PRIMARY KEY,
  security_question VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE account_holders (
  holder_id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(255) NOT NULL,
  Last_name VARCHAR(255) NOT NULL,
  address1 VARCHAR(255) NOT NULL,
  address2 VARCHAR(255) NOT NULL,
  state VARCHAR(255) NOT NULL,
  zip_code VARCHAR(20) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  email VARCHAR(255) NOT NULL,
  login_id INT NOT NULL UNIQUE,
  status VARCHAR(10) NOT NULL,
  FOREIGN KEY (login_id) REFERENCES login (id)
) ENGINE=InnoDB;

CREATE TABLE holders_detail (
  detail_id INT AUTO_INCREMENT PRIMARY KEY,
  holder_id INT NOT NULL,
  account_number BIGINT UNIQUE,
  account_type VARCHAR(20) NOT NULL,
  IFSC_code VARCHAR(20) NOT NULL,
  security_question_id INT NOT NULL,
  answer VARCHAR(255) NOT NULL, -- hash of the answer
  initial_deposit DECIMAL(12,2) NOT NULL DEFAULT 0,
  current_balance DECIMAL(12,2) NOT NULL DEFAULT 0,
  last_transaction_date DATE,
  last_transaction_amount DECIMAL(12,2),
  transaction_type VARCHAR(20),
  FOREIGN KEY (holder_id) REFERENCES account_holders (holder_id),
  FOREIGN KEY (security_question_id) REFERENCES security_question (ID)
) ENGINE=InnoDB;

CREATE TABLE account_activity (
  id INT AUTO_INCREMENT PRIMARY KEY,
  transaction_type VARCHAR(20) NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  detail_id INT NOT NULL,
  activity_date DATE NOT NULL,
  status VARCHAR(10) NOT NULL,
  FOREIGN KEY (detail_id) REFERENCES holders_detail (detail_id)
) ENGINE=InnoDB;

CREATE TABLE account_account_details (
  id INT AUTO_INCREMENT PRIMARY KEY,
  depositer_detail_id INT NOT NULL,
  recipient_detail_id INT NOT NULL,
  account_activity_id INT NOT NULL,
  status VARCHAR(10) NOT NULL,
  FOREIGN KEY (depositer_detail_id) REFERENCES holders_detail (detail_id),
  FOREIGN KEY (recipient_detail_id) REFERENCES holders_detail (detail_id),
  FOREIGN KEY (account_activity_id) REFERENCES account_activity (id)
) ENGINE=InnoDB;

INSERT INTO security_question (security_question) VALUES
  ('What was the name of your first pet?'),
  ('What city were you born in?'),
  ('What was the name of your first school?');
