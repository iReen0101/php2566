CREATE TABLE dept (
  dept_no varchar(2) NOT NULL,
  dept_name varchar(50) NOT NULL
);

INSERT INTO dept (`dept_no`, `dept_name`) VALUES
('10', 'ACC'),
('20', 'IT'),
('30', 'HR'),
('40', 'MKT');

ALTER TABLE dept
  ADD PRIMARY KEY (dept_no);
COMMIT;