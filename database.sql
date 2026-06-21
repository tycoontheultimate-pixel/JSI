-- ============================================================
-- JS1 LEARNING SUPPORT SYSTEM DATABASE
-- Database: js1_lss_db
-- ============================================================

CREATE DATABASE IF NOT EXISTS js1_lss_db;
USE js1_lss_db;

-- ADMIN TABLE
CREATE TABLE IF NOT EXISTS admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin
INSERT INTO admin (username, password, fullname, email)
VALUES ('admin', MD5('admin123'), 'System Administrator', 'admin@js1lss.com');

-- SUBJECTS TABLE
CREATE TABLE IF NOT EXISTS subjects (
    subject_id INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(100) NOT NULL,
    subject_code VARCHAR(20) NOT NULL UNIQUE,
    description TEXT,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default JS1 subjects
INSERT INTO subjects (subject_name, subject_code, description) VALUES
('English Language', 'ENG101', 'Junior Secondary School English Language'),
('Mathematics', 'MTH101', 'Junior Secondary School Mathematics'),
('Basic Science', 'BSC101', 'Junior Secondary School Basic Science'),
('Social Studies', 'SST101', 'Junior Secondary School Social Studies'),
('Computer Studies', 'CST101', 'Junior Secondary School Computer Studies'),
('Civic Education', 'CIV101', 'Junior Secondary School Civic Education'),
('Christian Religious Studies', 'CRS101', 'Junior Secondary School CRS'),
('Islamic Religious Studies', 'IRS101', 'Junior Secondary School IRS'),
('Basic Technology', 'BTC101', 'Junior Secondary School Basic Technology'),
('Physical Health Education', 'PHE101', 'Junior Secondary School PHE');

-- LESSONS TABLE
CREATE TABLE IF NOT EXISTS lessons (
    lesson_id INT AUTO_INCREMENT PRIMARY KEY,
    subject_id INT NOT NULL,
    lesson_title VARCHAR(200) NOT NULL,
    lesson_content LONGTEXT NOT NULL,
    term ENUM('First Term','Second Term','Third Term') DEFAULT 'First Term',
    week_number INT DEFAULT 1,
    lesson_objectives TEXT,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (subject_id) REFERENCES subjects(subject_id) ON DELETE CASCADE
);

-- Insert sample lessons
INSERT INTO lessons (subject_id, lesson_title, lesson_content, term, week_number, lesson_objectives) VALUES
(1, 'Introduction to English Grammar', 'English grammar is the set of structural rules that govern the composition of clauses, phrases and words in the English language. Understanding grammar helps us communicate clearly and effectively. In this lesson, we will explore the basic parts of speech including nouns, verbs, adjectives, and adverbs. A noun is a word that names a person, place, thing, or idea. Examples include: teacher, school, book, happiness. A verb is a word that expresses action or state of being. Examples include: run, eat, is, are. An adjective describes or modifies a noun. Examples include: beautiful, tall, smart. An adverb modifies a verb, adjective, or another adverb. Examples include: quickly, very, well.', 'First Term', 1, 'By the end of this lesson, students should be able to: 1. Identify the parts of speech 2. Use nouns and verbs correctly in sentences 3. Construct simple sentences'),
(2, 'Introduction to Numbers', 'Numbers are mathematical objects used to count, measure, and label. The number system forms the foundation of all mathematical operations. In this lesson, we shall study whole numbers, their properties and how to perform basic operations. Natural numbers are counting numbers starting from 1: 1, 2, 3, 4, 5... Whole numbers include zero and all natural numbers: 0, 1, 2, 3... Integers include all whole numbers and their negatives: ...-3, -2, -1, 0, 1, 2, 3... Basic operations include: Addition (+), Subtraction (-), Multiplication (×), and Division (÷).', 'First Term', 1, 'By the end of this lesson, students should be able to: 1. Identify different types of numbers 2. Perform basic arithmetic operations 3. Solve simple word problems'),
(3, 'Introduction to Basic Science', 'Science is a systematic study of the natural world through observation and experimentation. Basic Science introduces students to the fundamental concepts of biology, chemistry, and physics. The scientific method is a process used by scientists to study the natural world. Steps include: Observation, Question, Hypothesis, Experiment, Results, Conclusion. Matter is anything that has mass and occupies space. Matter exists in three states: Solid (definite shape and volume), Liquid (definite volume, no definite shape), Gas (no definite shape or volume).', 'First Term', 1, 'By the end of this lesson, students should be able to: 1. Define science and explain its importance 2. List steps of the scientific method 3. Identify states of matter and give examples'),
(5, 'Introduction to Computer Studies', 'A computer is an electronic device that accepts data as input, processes it, and produces information as output. Computers have become essential tools in education, business, and everyday life. Computer hardware refers to the physical components of a computer system. Examples include: Monitor, Keyboard, Mouse, System Unit, Printer. Computer software refers to programs and operating systems. Examples include: Microsoft Windows, Microsoft Word, Google Chrome. Input devices are used to enter data into the computer: Keyboard, Mouse, Scanner, Microphone. Output devices display or present processed information: Monitor, Printer, Speaker.', 'First Term', 1, 'By the end of this lesson, students should be able to: 1. Define a computer and its components 2. Distinguish between hardware and software 3. Identify input and output devices');

-- QUIZZES TABLE
CREATE TABLE IF NOT EXISTS quizzes (
    quiz_id INT AUTO_INCREMENT PRIMARY KEY,
    lesson_id INT NOT NULL,
    question TEXT NOT NULL,
    option_a VARCHAR(255) NOT NULL,
    option_b VARCHAR(255) NOT NULL,
    option_c VARCHAR(255) NOT NULL,
    option_d VARCHAR(255) NOT NULL,
    correct_answer ENUM('A','B','C','D') NOT NULL,
    explanation TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (lesson_id) REFERENCES lessons(lesson_id) ON DELETE CASCADE
);

-- Insert sample quiz questions
INSERT INTO quizzes (lesson_id, question, option_a, option_b, option_c, option_d, correct_answer, explanation) VALUES
(1, 'Which of the following is a noun?', 'Run', 'Beautiful', 'School', 'Quickly', 'C', 'A noun is a word that names a person, place, thing, or idea. "School" is a place, therefore it is a noun.'),
(1, 'Which word is a verb in the sentence: "The student reads a book"?', 'student', 'reads', 'book', 'the', 'B', '"Reads" is the verb because it expresses the action being performed in the sentence.'),
(1, 'An adjective is a word that ___', 'names a person or thing', 'expresses action', 'describes a noun', 'modifies a verb', 'C', 'An adjective is a word that describes or modifies a noun. Example: "tall student" - tall is the adjective.'),
(2, 'Which set contains only natural numbers?', '0, 1, 2, 3', '1, 2, 3, 4', '-1, 0, 1, 2', '-2, -1, 0, 1', 'B', 'Natural numbers are counting numbers that start from 1. They do not include 0 or negative numbers.'),
(2, 'What is 15 + 27?', '32', '41', '42', '43', 'C', '15 + 27 = 42. Add the ones: 5+7=12, write 2 carry 1. Add the tens: 1+2+1=4. Answer is 42.'),
(3, 'Which of the following is NOT a state of matter?', 'Solid', 'Liquid', 'Energy', 'Gas', 'C', 'The three states of matter are solid, liquid, and gas. Energy is not a state of matter.'),
(3, 'What is the first step in the scientific method?', 'Hypothesis', 'Experiment', 'Observation', 'Conclusion', 'C', 'The scientific method begins with Observation - carefully watching and noting what happens in the natural world.'),
(4, 'Which of the following is an input device?', 'Monitor', 'Printer', 'Speaker', 'Keyboard', 'D', 'A keyboard is an input device used to enter data into the computer. Monitor, Printer, and Speaker are output devices.');

-- STUDENTS TABLE
CREATE TABLE IF NOT EXISTS students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    reg_number VARCHAR(50) UNIQUE,
    email VARCHAR(100),
    phone VARCHAR(20),
    gender ENUM('Male','Female') NOT NULL,
    date_of_birth DATE,
    status ENUM('active','pending','inactive') DEFAULT 'pending',
    password VARCHAR(255) DEFAULT MD5('student123'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample students
INSERT INTO students (student_name, reg_number, email, gender, date_of_birth) VALUES
('Adebayo Tunde Samuel', 'JS1/2024/001', 'tunde@school.com', 'Male', '2012-03-15'),
('Fatima Abubakar Hassan', 'JS1/2024/002', 'fatima@school.com', 'Female', '2012-07-22'),
('Chukwuemeka Obi', 'JS1/2024/003', 'emeka@school.com', 'Male', '2011-11-08'),
('Amina Yusuf Ibrahim', 'JS1/2024/004', 'amina@school.com', 'Female', '2012-01-30'),
('Babatunde Adeleke', 'JS1/2024/005', 'babatunde@school.com', 'Male', '2012-05-12'),
('Ngozi Okonkwo', 'JS1/2024/006', 'ngozi@school.com', 'Female', '2011-09-25');

-- QUIZ RESULTS TABLE
CREATE TABLE IF NOT EXISTS quiz_results (
    result_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    quiz_id INT NOT NULL,
    lesson_id INT NOT NULL,
    subject_id INT NOT NULL,
    selected_answer ENUM('A','B','C','D') NOT NULL,
    is_correct TINYINT(1) DEFAULT 0,
    attempt_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(quiz_id) ON DELETE CASCADE
);

-- LESSON PROGRESS TABLE
CREATE TABLE IF NOT EXISTS lesson_progress (
    progress_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    lesson_id INT NOT NULL,
    subject_id INT NOT NULL,
    is_completed TINYINT(1) DEFAULT 0,
    completion_date TIMESTAMP NULL,
    time_spent INT DEFAULT 0,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(lesson_id) ON DELETE CASCADE
);

-- CONTACT/FEEDBACK TABLE
CREATE TABLE IF NOT EXISTS feedback (
    feedback_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    subject TEXT NOT NULL,
    message TEXT NOT NULL,
    status ENUM('unread','read') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
