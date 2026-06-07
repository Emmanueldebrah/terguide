-- Insert Universities
INSERT INTO universities (name, short_name, type, region, location, description, website, phone, email) VALUES 
('University of Ghana', 'UG', 'Public', 'Greater Accra', 'Legon, Accra', 'The University of Ghana is the oldest and largest of the thirteen Ghanaian national public universities.', 'https://www.ug.edu.gh', '+233 (0) 302 500381', 'pad@ug.edu.gh'),
('Kwame Nkrumah University of Science and Technology', 'KNUST', 'Public', 'Ashanti', 'Kumasi', 'KNUST is the public university of Ghana that focuses on science and technology.', 'https://www.knust.edu.gh', '+233 3220 60444', 'registrar@knust.edu.gh'),
('University of Cape Coast', 'UCC', 'Public', 'Central', 'Cape Coast', 'The University of Cape Coast is a prestigious public collegiate research university located in Cape Coast.', 'https://www.ucc.edu.gh', '+233 (03321) 32440', 'registrar@ucc.edu.gh'),
('University of Professional Studies, Accra', 'UPSA', 'Public', 'Greater Accra', 'Legon, Accra', 'UPSA is a public university in Ghana that provides both academic and professional business education.', 'https://www.upsa.edu.gh', '+233 302 500 171', 'admissions@upsa.edu.gh'),
('University of Education, Winneba', 'UEW', 'Public', 'Central', 'Winneba', 'UEW is a university in Winneba, Ghana, charged with the responsibility of producing professional educators.', 'https://www.uew.edu.gh', '+233 3323 22139', 'registrar@uew.edu.gh');

-- Insert Courses for UG (Example)
INSERT INTO courses (university_id, name, faculty, duration) VALUES 
(1, 'BSc. Computer Engineering', 'College of Basic & Applied Sciences', '4 Years'),
(1, 'BSc. Computer Science', 'College of Basic & Applied Sciences', '4 Years'),
(1, 'Bachelor of Medicine and Bachelor of Surgery', 'College of Health Sciences', '6 Years'),
(1, 'BSc. Administration', 'University of Ghana Business School', '4 Years');

-- Insert Cut-off Points for UG
INSERT INTO cutoff_points (university_id, course_id, year, cutoff_value, subject_requirements) VALUES 
(1, 1, 2024, 7, 'B3 in Elective Maths'),
(1, 2, 2024, 9, 'B3 in Elective Maths'),
(1, 3, 2024, 8, 'Credit passes in Core and Electives'),
(1, 4, 2024, 10, 'Credit passes in Core and Electives');

-- Insert Courses for UPSA
INSERT INTO courses (university_id, name, faculty, duration) VALUES 
(4, 'BSc Marketing', 'Faculty of Management Studies', '4 Years'),
(4, 'BSc Accounting', 'Faculty of Accounting and Finance', '4 Years'),
(4, 'BSc Banking and Finance', 'Faculty of Accounting and Finance', '4 Years'),
(4, 'Bachelor of Laws (LLB)', 'Faculty of Law', '4 Years');

-- Insert Cut-off Points for UPSA
INSERT INTO cutoff_points (university_id, course_id, year, cutoff_value, subject_requirements) VALUES 
(4, 5, 2024, 18, 'Credit passes in Core and Electives'),
(4, 6, 2024, 15, 'Credit passes in Core and Electives'),
(4, 7, 2024, 16, 'Credit passes in Core and Electives'),
(4, 8, 2024, 12, 'Credit passes in Core and Electives');
