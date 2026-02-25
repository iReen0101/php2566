CREATE TABLE employees(
  id int(11) NOT NULL PRIMARY KEY,
  first_name varchar(50) NOT NULL,
  last_name varchar(50) NOT NULL,
  position varchar(50),
  salary double ,
  age int(11),
  Dept_no varchar(2) 
); 

INSERT INTO employees (id, first_name, last_name, position, salary, age, Dept_no) VALUES
(1, 'Anny', 'Mardjo', 'Project manager', 55000, 45, '20'),
(2, 'John', 'Doe', 'Accountant', 50000, 45, '10'),
(3, 'Magaret', 'Whisper', 'Training Staff', 35000, 35, '30'),
(4, 'Sophia', 'Akira', 'Accountant', 25000, 27, '10'),
(5, 'Jacob', 'Conner', 'Programmer', 30000, 30, '20'),
(6, 'David', 'Becham', 'System Analyst', 60000, 50, '20'),
(7, 'Jackson', 'John', 'Manager', 70000, 58, '30'),
(8, 'test', 'test1', 'po', 99000, 50, '30');


ALTER TABLE employees
  ADD CONSTRAINT fk_dept FOREIGN KEY (Dept_no) REFERENCES dept (dept_no);
COMMIT;