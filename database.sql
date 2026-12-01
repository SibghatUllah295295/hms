USE my_db;
CREATE TABLE IF NOT EXISTS departments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  icon VARCHAR(20) NOT NULL DEFAULT '✚',
  description TEXT NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS doctors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  department_id INT,
  bio TEXT NOT NULL,
  avatar_emoji VARCHAR(20) NOT NULL DEFAULT '👨‍⚕️',
  FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS appointments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  patient_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(50) NOT NULL,
  doctor_id INT DEFAULT NULL,
  appointment_date DATE NOT NULL,
  message TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  status VARCHAR(30) NOT NULL DEFAULT 'Pending',
  FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE SET NULL
) ENGINE=InnoDB;
INSERT INTO departments (name,icon,description) VALUES
('Cardiology','♡','Heart health, preventive screenings, and cardiovascular treatment.'),
('Family Medicine','✚','Primary care, wellness visits, and ongoing health support.'),
('Pediatrics','☼','Compassionate healthcare for infants, children, and teens.'),
('Neurology','✦','Evaluation and care for neurological conditions.'),
('Orthopedics','⌁','Bone, joint, and mobility care to help you move comfortably.'),
('Diagnostics','⌕','Laboratory and diagnostic services to support informed care.')
ON DUPLICATE KEY UPDATE name=VALUES(name);
INSERT INTO doctors (name,department_id,bio,avatar_emoji) VALUES
('Dr. Olivia Bennett',1,'Cardiology specialist focused on prevention and personalized heart care.','👩‍⚕️'),
('Dr. Ethan Carter',2,'Family physician helping patients build healthier everyday habits.','👨‍⚕️'),
('Dr. Sophia Martinez',3,'Pediatrician committed to a welcoming experience for children and families.','👩‍⚕️'),
('Dr. Noah Williams',4,'Neurology specialist providing thoughtful assessment and care.','👨‍⚕️'),
('Dr. Ava Thompson',5,'Orthopedic doctor supporting recovery, mobility, and active living.','👩‍⚕️'),
('Dr. Lucas Anderson',6,'Diagnostic medicine specialist working with your care team.','👨‍⚕️');
