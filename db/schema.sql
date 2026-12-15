CREATE TABLE tbl_register (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    pwd VARCHAR(255) NOT NULL,
    type VARCHAR(20) NOT NULL
);

CREATE TABLE tbl_addcourse (
    course_id BIGSERIAL PRIMARY KEY,
    course_name VARCHAR(50) NOT NULL,
    course_time_create TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    course_code INTEGER NOT NULL UNIQUE
);

CREATE TABLE tbl_addexam (
    exam_id BIGSERIAL PRIMARY KEY,
    course_id BIGINT NOT NULL,
    time_limit VARCHAR(30) NOT NULL,
    question_limit INTEGER NOT NULL,
    exam_title VARCHAR(100) NOT NULL,
    exam_description VARCHAR(200) NOT NULL,
    teacher_id BIGINT NOT NULL
);

CREATE TABLE tbl_examiner (
    id BIGSERIAL PRIMARY KEY,
    student_id BIGINT NOT NULL,
    join_date DATE NOT NULL DEFAULT CURRENT_DATE,
    exam_id BIGINT NOT NULL DEFAULT 0,
    course_id BIGINT NOT NULL
);

CREATE TABLE tbl_question (
    question_id BIGSERIAL PRIMARY KEY,
    exam_id BIGINT NOT NULL,
    teacher_id BIGINT NOT NULL,
    question_text TEXT NOT NULL,
    score INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE tbl_multiple (
    multi_question_id BIGSERIAL PRIMARY KEY,
    exam_id BIGINT NOT NULL,
    multiple_question TEXT NOT NULL,
    option_1 VARCHAR(255) NOT NULL,
    option_2 VARCHAR(255) NOT NULL,
    option_3 VARCHAR(255) NOT NULL,
    option_4 VARCHAR(255) NOT NULL,
    correct_answer VARCHAR(255) NOT NULL,
    teacher_id BIGINT NOT NULL,
    score INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE tbl_true_fasle (
    true_false_id BIGSERIAL PRIMARY KEY,
    exam_id BIGINT NOT NULL,
    true_false_question TEXT NOT NULL,
    option_1 VARCHAR(255) NOT NULL,
    option_2 VARCHAR(255) NOT NULL,
    correct_answer VARCHAR(255) NOT NULL,
    teacher_id BIGINT NOT NULL,
    score INTEGER NOT NULL DEFAULT 0
);
