CREATE TABLE samochody (
    id INT AUTO_INCREMENT PRIMARY KEY,
    marka VARCHAR(50),
    model VARCHAR(50),
    rok INT,
    silnik VARCHAR(50),
    paliwo VARCHAR(30),
    skrzynia VARCHAR(30),
    cena DECIMAL(10,2),
    zdjecie VARCHAR(100)
);

CREATE TABLE rezerwacje (
    id INT AUTO_INCREMENT PRIMARY KEY,
    samochod_id INT,
    imie_nazwisko VARCHAR(100),
    email VARCHAR(100),
    telefon VARCHAR(20),
    data_od DATE,
    data_do DATE,
    koszt DECIMAL(10,2),
    FOREIGN KEY (samochod_id) REFERENCES samochody(id)
);

INSERT INTO samochody (marka, model, rok, silnik, paliwo, skrzynia, cena, zdjecie)
VALUES
('BMW', 'Seria 3', 2022, '2.0', 'Benzyna', 'Automatyczna', 250, 'auto1.jpg'),
('Audi', 'A4', 2021, '2.0', 'Diesel', 'Automatyczna', 230, 'auto2.jpg'),
('Mercedes', 'Klasa C', 2023, '2.0', 'Benzyna', 'Automatyczna', 300, 'auto3.jpg'),
('Toyota', 'Corolla', 2022, '1.8', 'Hybryda', 'Automatyczna', 180, 'auto4.jpg'),
('Volkswagen', 'Golf', 2021, '1.5', 'Benzyna', 'Manualna', 160, 'auto5.jpg'),
('Skoda', 'Octavia', 2022, '2.0', 'Diesel', 'Manualna', 190, 'auto6.jpg'),
('Ford', 'Focus', 2020, '1.5', 'Benzyna', 'Manualna', 150, 'auto7.jpg'),
('Opel', 'Astra', 2021, '1.2', 'Benzyna', 'Manualna', 140, 'auto8.jpg'),
('Hyundai', 'Tucson', 2023, '1.6', 'Hybryda', 'Automatyczna', 280, 'auto9.jpg'),
('Kia', 'Sportage', 2022, '1.6', 'Benzyna', 'Automatyczna', 260, 'auto10.jpg');