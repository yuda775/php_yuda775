-- Membuat database testdb
CREATE DATABASE IF NOT EXISTS testdb;
USE testdb;

-- Membuat tabel person
CREATE TABLE person (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  umur INT
);

-- Membuat tabel hobi
CREATE TABLE hobi (
  id INT PRIMARY KEY AUTO_INCREMENT,
  person_id INT NOT NULL,
  hobi VARCHAR(100) NOT NULL,
  FOREIGN KEY (person_id) REFERENCES person(id)
);
