-- NEXORA SQLite physical design candidate; business rules pending approval.
-- Reference DDL for Laravel migrations, not a second migration mechanism.
-- Fresh database only. Run outside an existing transaction.
PRAGMA foreign_keys = ON;
PRAGMA busy_timeout = 5000;
BEGIN IMMEDIATE;
CREATE TABLE users (
 id INTEGER PRIMARY KEY AUTOINCREMENT,
 name TEXT NOT NULL CHECK(length(trim(name)) > 0),
 email TEXT NOT NULL COLLATE NOCASE UNIQUE CHECK(length(trim(email)) > 0 AND email = trim(email)),
 password TEXT NOT NULL CHECK(length(password)=60 AND substr(password,1,4) IN ('$2y$','$2b$','$2a$')),
 role TEXT NOT NULL DEFAULT 'student' CHECK(role IN ('student','admin')),
 deactivated_at TEXT,
 deactivated_by INTEGER REFERENCES users(id) ON DELETE RESTRICT,
 created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CHECK((deactivated_at IS NULL) = (deactivated_by IS NULL)),
 CHECK(role='student' OR deactivated_at IS NULL),
 UNIQUE(id, role)
);
CREATE TABLE categories (
 id INTEGER PRIMARY KEY AUTOINCREMENT,
 name TEXT NOT NULL COLLATE NOCASE UNIQUE CHECK(length(trim(name))>0),
 created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE courses (
 id INTEGER PRIMARY KEY AUTOINCREMENT,
 category_id INTEGER NOT NULL REFERENCES categories(id) ON DELETE RESTRICT,
 title TEXT NOT NULL CHECK(length(trim(title))>0),
 description TEXT NOT NULL CHECK(length(trim(description))>0),
 thumbnail_path TEXT,
 instructor_name TEXT NOT NULL CHECK(length(trim(instructor_name))>0),
 duration TEXT NOT NULL CHECK(length(trim(duration))>0),
 created_by INTEGER NOT NULL REFERENCES users(id) ON DELETE RESTRICT,
 updated_by INTEGER NOT NULL REFERENCES users(id) ON DELETE RESTRICT,
 created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE learning_materials (
 id INTEGER PRIMARY KEY AUTOINCREMENT,
 course_id INTEGER NOT NULL REFERENCES courses(id) ON DELETE CASCADE,
 title TEXT NOT NULL CHECK(length(trim(title))>0),
 type TEXT NOT NULL CHECK(type IN ('pdf','text')),
 file_path TEXT UNIQUE,
 text_content TEXT,
 position INTEGER NOT NULL CHECK(typeof(position)='integer' AND position>=1),
 created_by INTEGER NOT NULL REFERENCES users(id) ON DELETE RESTRICT,
 updated_by INTEGER NOT NULL REFERENCES users(id) ON DELETE RESTRICT,
 created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CHECK((type='pdf' AND file_path IS NOT NULL AND length(trim(file_path))>0 AND text_content IS NULL) OR (type='text' AND file_path IS NULL AND text_content IS NOT NULL AND length(trim(text_content))>0)),
 UNIQUE(id, course_id)
);
CREATE TABLE enrollments (
 id INTEGER PRIMARY KEY AUTOINCREMENT,
 student_id INTEGER NOT NULL,
 student_role TEXT NOT NULL DEFAULT 'student' CHECK(student_role='student'),
 course_id INTEGER NOT NULL REFERENCES courses(id) ON DELETE RESTRICT,
 enrolled_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
 unenrolled_at TEXT,
 created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(student_id,student_role) REFERENCES users(id,role) ON DELETE RESTRICT,
 UNIQUE(student_id,course_id),
 UNIQUE(id,course_id)
);
CREATE TABLE completions (
 id INTEGER PRIMARY KEY AUTOINCREMENT,
 enrollment_id INTEGER NOT NULL,
 material_id INTEGER NOT NULL,
 course_id INTEGER NOT NULL,
 completed_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
 created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(enrollment_id,course_id) REFERENCES enrollments(id,course_id) ON DELETE RESTRICT,
 FOREIGN KEY(material_id,course_id) REFERENCES learning_materials(id,course_id) ON DELETE RESTRICT,
 UNIQUE(enrollment_id,material_id)
);
CREATE TABLE contact_messages (
 id INTEGER PRIMARY KEY AUTOINCREMENT,
 sender_name TEXT CHECK(sender_name IS NULL OR length(trim(sender_name))>0),
 sender_email TEXT,
 subject TEXT,
 message TEXT NOT NULL CHECK(length(trim(message))>0),
 read_at TEXT,
 read_by INTEGER REFERENCES users(id) ON DELETE RESTRICT,
 created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CHECK((read_at IS NULL) = (read_by IS NULL))
);
CREATE INDEX idx_users_role_status ON users(role,deactivated_at,id);
CREATE INDEX idx_users_deactivated_by ON users(deactivated_by);
CREATE INDEX idx_courses_category ON courses(category_id,id);
CREATE INDEX idx_courses_created_by ON courses(created_by);
CREATE INDEX idx_courses_updated_by ON courses(updated_by);
CREATE INDEX idx_materials_order ON learning_materials(course_id,position,id);
CREATE INDEX idx_materials_created_by ON learning_materials(created_by);
CREATE INDEX idx_materials_updated_by ON learning_materials(updated_by);
CREATE INDEX idx_enrollments_course ON enrollments(course_id,unenrolled_at,id);
CREATE INDEX idx_enrollments_student ON enrollments(student_id,unenrolled_at,id);
CREATE INDEX idx_completions_material ON completions(material_id,course_id);
CREATE INDEX idx_messages_read ON contact_messages(read_at,created_at,id);
CREATE INDEX idx_messages_read_by ON contact_messages(read_by);
-- Preserve historical associations pending lifecycle approval.
CREATE TRIGGER enrollments_no_delete BEFORE DELETE ON enrollments
BEGIN SELECT RAISE(ABORT,'Enrollment deletion requires approved lifecycle migration'); END;
CREATE TRIGGER users_no_role_change BEFORE UPDATE OF role ON users WHEN OLD.role<>NEW.role
BEGIN SELECT RAISE(ABORT,'Account role is fixed'); END;
CREATE TRIGGER users_no_delete BEFORE DELETE ON users
BEGIN SELECT RAISE(ABORT,'Account deletion is not supported'); END;
CREATE TRIGGER messages_no_delete BEFORE DELETE ON contact_messages
BEGIN SELECT RAISE(ABORT,'Message deletion is not supported'); END;
-- Runtime authorization remains in Laravel. Pending operations must fail closed.
COMMIT;
