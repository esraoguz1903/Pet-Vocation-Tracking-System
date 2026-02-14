-- Database: pet_vaccination_db

-- Table structure for table `owners`
CREATE TABLE IF NOT EXISTS `owners` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `pets`
CREATE TABLE IF NOT EXISTS `pets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `type` varchar(30) NOT NULL,
  `breed` varchar(50) DEFAULT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `birth_date` date DEFAULT NULL,
  `owner_id` int(11) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`owner_id`) REFERENCES `owners` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `vaccinations`
CREATE TABLE IF NOT EXISTS `vaccinations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pet_id` int(11) NOT NULL,
  `vaccine_name` varchar(100) NOT NULL,
  `app_date` date NOT NULL,
  `repeat_date` date DEFAULT NULL,
  `explanation` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data for owners
INSERT INTO `owners` (`name`, `lastname`, `phone`, `email`) VALUES
('John', 'Doe', '555-123-4567', 'john.doe@example.com'),
('Jane', 'Smith', '555-987-6543', 'jane.smith@example.com'),
('Michael', 'Johnson', '555-456-7890', 'michael.johnson@example.com'),
('Emily', 'Clark', '555-321-4567', 'emily.clark@example.com'),
('Robert', 'Taylor', '555-654-7891', 'robert.taylor@example.com'),
('Laura', 'Brown', '555-789-1234', 'laura.brown@example.com'),
('William', 'Davis', '555-111-2222', 'william.davis@example.com'),
('Olivia', 'Wilson', '555-222-3333', 'olivia.wilson@example.com'),
('Daniel', 'Martin', '555-333-4444', 'daniel.martin@example.com'),
('Sophia', 'Lee', '555-444-5555', 'sophia.lee@example.com');

-- Sample data for pets
INSERT INTO `pets` (`name`, `type`, `breed`, `gender`, `birth_date`, `owner_id`) VALUES
('Max', 'Dog', 'Golden Retriever', 'Male', '2020-05-15', 1),
('Bella', 'Cat', 'Siamese', 'Female', '2019-08-10', 1),
('Charlie', 'Dog', 'Beagle', 'Male', '2021-02-20', 2),
('Luna', 'Cat', 'Persian', 'Female', '2020-11-05', 3),
('Rocky', 'Dog', 'Bulldog', 'Male', '2022-01-25', 4),
('Milo', 'Cat', 'Maine Coon', 'Male', '2018-03-12', 4),
('Daisy', 'Dog', 'Poodle', 'Female', '2021-09-18', 5),
('Coco', 'Cat', 'Bengal', 'Female', '2020-07-09', 5),
('Buddy', 'Dog', 'Labrador', 'Male', '2019-04-22', 6),
('Chloe', 'Cat', 'Ragdoll', 'Female', '2017-12-01', 7);
-- Sample data for vaccinations
INSERT INTO `vaccinations` (`pet_id`, `vaccine_name`, `app_date`, `repeat_date`, `explanation`) VALUES
(1, 'Rabies', '2023-01-15', '2024-01-15', 'Annual rabies vaccination'),
(1, 'DHPP', '2023-02-10', '2024-02-10', 'Distemper, Hepatitis, Parainfluenza, Parvovirus'),
(2, 'FVRCP', '2023-03-20', '2024-03-20', 'Core vaccine for cats'),
(3, 'Bordetella', '2023-04-05', '2023-10-05', 'Kennel cough protection'),
(4, 'Rabies', '2023-05-12', '2024-05-12', 'Annual rabies vaccination'),
(5, 'Parvovirus', '2023-06-10', '2024-06-10', 'Protects against parvo disease'),
(6, 'Feline Leukemia', '2023-07-14', '2024-07-14', 'Recommended for outdoor cats'),
(7, 'Canine Influenza', '2023-08-22', '2024-08-22', 'Protection from canine flu'),
(8, 'Rabies', '2023-09-05', '2024-09-05', 'Legally required rabies shot'),
(9, 'Lyme Disease', '2023-10-01', '2024-10-01', 'Tick-borne illness prevention');