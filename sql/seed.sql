INSERT INTO users(name, email, role, password_hash) VALUES
('Admin', 'admin@example.com', 'admin', '$2y$10$3E0iXg8zqPq48sZrjFZ/2e2xFqRizfO8yYtQYq9kFJc4nCjvQnVji'), -- 'admin123'
('Student One', 'student@example.com', 'student', '$2y$10$9eB5owk8hDkeYgkEwQvT/OBqPq8qD3Y9xV6s8y6iS.1M0Qw8sU5iK'); -- 'student123'

INSERT INTO courses(title, description, created_by) VALUES
('Intro to Programming', 'Basic concepts of variables, conditions, loops.', 1);

INSERT INTO quizzes(course_id, title) VALUES
(1, 'Intro Quiz');

INSERT INTO quiz_questions(quiz_id, question_text) VALUES
(1, 'Which is a looping structure?'),
(1, 'What is the result of 2 + 2?');


INSERT INTO quiz_options(question_id, option_text, is_correct) VALUES
(LAST_INSERT_ID()-1, 'if-else', 0),
(LAST_INSERT_ID()-1, 'for', 1),
(LAST_INSERT_ID()-1, 'switch', 0),
(LAST_INSERT_ID()-1, 'break', 0);

SET @q2 = (SELECT id FROM quiz_questions WHERE quiz_id=1 ORDER BY id DESC LIMIT 1);
INSERT INTO quiz_options(question_id, option_text, is_correct) VALUES
(@q2, '3', 0),
(@q2, '4', 1),
(@q2, '5', 0),
(@q2, '22', 0);
