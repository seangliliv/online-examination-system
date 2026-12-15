CREATE TABLE IF NOT EXISTS tbl_register (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    pwd VARCHAR(255) NOT NULL,
    type VARCHAR(20),
    role VARCHAR(20)
);

ALTER TABLE tbl_register
    ADD COLUMN IF NOT EXISTS id_card VARCHAR(50),
    ADD COLUMN IF NOT EXISTS phone VARCHAR(30),
    ADD COLUMN IF NOT EXISTS gender VARCHAR(20),
    ADD COLUMN IF NOT EXISTS date_of_birth DATE,
    ADD COLUMN IF NOT EXISTS place_of_birth VARCHAR(100),
    ADD COLUMN IF NOT EXISTS role VARCHAR(20);

UPDATE tbl_register
SET role = type
WHERE role IS NULL;

ALTER TABLE tbl_register
    ALTER COLUMN role SET NOT NULL,
    ALTER COLUMN type DROP NOT NULL,
    ALTER COLUMN role SET DEFAULT 'Student';

DO $$
BEGIN
    IF NOT EXISTS (
        SELECT 1
        FROM pg_constraint
        WHERE conname = 'tbl_register_role_check'
          AND conrelid = 'tbl_register'::REGCLASS
    ) THEN
        ALTER TABLE tbl_register
            ADD CONSTRAINT tbl_register_role_check
            CHECK (role IN ('Admin', 'Teacher', 'Student'));
    END IF;
END $$;

CREATE TABLE IF NOT EXISTS tbl_addcourse (
    course_id BIGSERIAL PRIMARY KEY,
    course_name VARCHAR(50) NOT NULL,
    course_time_create TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    course_code INTEGER NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS tbl_addexam (
    exam_id BIGSERIAL PRIMARY KEY,
    course_id BIGINT NOT NULL,
    time_limit VARCHAR(30) NOT NULL,
    question_limit INTEGER NOT NULL,
    exam_title VARCHAR(100) NOT NULL,
    exam_description VARCHAR(200) NOT NULL,
    teacher_id BIGINT NOT NULL
);

CREATE TABLE IF NOT EXISTS tbl_examiner (
    id BIGSERIAL PRIMARY KEY,
    student_id BIGINT NOT NULL,
    join_date DATE NOT NULL DEFAULT CURRENT_DATE,
    exam_id BIGINT NOT NULL DEFAULT 0,
    course_id BIGINT NOT NULL
);

CREATE TABLE IF NOT EXISTS tbl_question (
    question_id BIGSERIAL PRIMARY KEY,
    exam_id BIGINT NOT NULL,
    teacher_id BIGINT NOT NULL,
    question_text TEXT NOT NULL,
    score INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS tbl_multiple (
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

CREATE TABLE IF NOT EXISTS tbl_true_fasle (
    true_false_id BIGSERIAL PRIMARY KEY,
    exam_id BIGINT NOT NULL,
    true_false_question TEXT NOT NULL,
    option_1 VARCHAR(255) NOT NULL,
    option_2 VARCHAR(255) NOT NULL,
    correct_answer VARCHAR(255) NOT NULL,
    teacher_id BIGINT NOT NULL,
    score INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS departments (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS majors (
    id BIGSERIAL PRIMARY KEY,
    department_id BIGINT NOT NULL REFERENCES departments(id) ON DELETE CASCADE,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (department_id, name)
);

CREATE TABLE IF NOT EXISTS subjects (
    id BIGSERIAL PRIMARY KEY,
    major_id BIGINT NOT NULL REFERENCES majors(id) ON DELETE CASCADE,
    name VARCHAR(100) NOT NULL,
    access_code VARCHAR(20) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (major_id, name)
);

CREATE TABLE IF NOT EXISTS exams (
    id BIGSERIAL PRIMARY KEY,
    department_id BIGINT NOT NULL REFERENCES departments(id) ON DELETE CASCADE,
    major_id BIGINT NOT NULL REFERENCES majors(id) ON DELETE CASCADE,
    subject_id BIGINT NOT NULL REFERENCES subjects(id) ON DELETE CASCADE,
    teacher_id BIGINT NOT NULL REFERENCES tbl_register(id) ON DELETE CASCADE,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    shift VARCHAR(20) NOT NULL CHECK (shift IN ('Morning', 'Afternoon', 'Evening', 'Weekend')),
    duration_minutes INTEGER NOT NULL CHECK (duration_minutes > 0),
    exam_date DATE NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Draft' CHECK (status IN ('Draft', 'Published', 'Closed')),
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS exam_questions (
    id BIGSERIAL PRIMARY KEY,
    exam_id BIGINT NOT NULL REFERENCES exams(id) ON DELETE CASCADE,
    question_type VARCHAR(20) NOT NULL CHECK (question_type IN ('True/False', 'Multiple Choice', 'Short Answer')),
    question_text TEXT NOT NULL,
    options JSONB NOT NULL DEFAULT '[]'::JSONB,
    correct_answer TEXT NOT NULL,
    score INTEGER NOT NULL CHECK (score > 0)
);

CREATE TABLE IF NOT EXISTS subject_enrollments (
    id BIGSERIAL PRIMARY KEY,
    subject_id BIGINT NOT NULL REFERENCES subjects(id) ON DELETE CASCADE,
    student_id BIGINT NOT NULL REFERENCES tbl_register(id) ON DELETE CASCADE,
    joined_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (subject_id, student_id)
);

CREATE TABLE IF NOT EXISTS exam_attempts (
    id BIGSERIAL PRIMARY KEY,
    exam_id BIGINT NOT NULL REFERENCES exams(id) ON DELETE CASCADE,
    student_id BIGINT NOT NULL REFERENCES tbl_register(id) ON DELETE CASCADE,
    started_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    submitted_at TIMESTAMP,
    score NUMERIC(8, 2),
    max_score NUMERIC(8, 2),
    status VARCHAR(20) NOT NULL DEFAULT 'In Progress' CHECK (status IN ('In Progress', 'Submitted')),
    UNIQUE (exam_id, student_id)
);

CREATE TABLE IF NOT EXISTS exam_answers (
    id BIGSERIAL PRIMARY KEY,
    attempt_id BIGINT NOT NULL REFERENCES exam_attempts(id) ON DELETE CASCADE,
    question_id BIGINT NOT NULL REFERENCES exam_questions(id) ON DELETE CASCADE,
    answer TEXT NOT NULL,
    is_correct BOOLEAN NOT NULL DEFAULT FALSE,
    points NUMERIC(8, 2) NOT NULL DEFAULT 0,
    UNIQUE (attempt_id, question_id)
);

CREATE INDEX IF NOT EXISTS idx_majors_department_id ON majors(department_id);
CREATE INDEX IF NOT EXISTS idx_subjects_major_id ON subjects(major_id);
CREATE INDEX IF NOT EXISTS idx_exams_teacher_id ON exams(teacher_id);
CREATE INDEX IF NOT EXISTS idx_exams_subject_id ON exams(subject_id);
CREATE INDEX IF NOT EXISTS idx_exam_questions_exam_id ON exam_questions(exam_id);
CREATE INDEX IF NOT EXISTS idx_exam_attempts_student_id ON exam_attempts(student_id);
