-- Fresh disposable demo database only; run after schema.sql.
-- Reference only: do not execute before schema and business rules are approved.
-- Users must be provisioned separately using locally supplied credentials.
PRAGMA foreign_keys = ON;
BEGIN IMMEDIATE;
INSERT INTO categories(id,name) VALUES (1,'Technology'),(2,'Design'),(3,'Business');
-- The following examples depend on separately provisioned users. Their IDs
-- must be reconciled with approved demo data before these examples are used.
/*
INSERT INTO courses(id,category_id,title,description,instructor_name,duration,created_by,updated_by) VALUES
(1,1,'Web Development Foundations','Learn semantic HTML and basic web layouts.','Morgan Ellis','4 weeks',1,1),
(2,1,'Database Essentials','Explore relational models and constraints.','Casey Reed','3 weeks',1,1),
(3,2,'Visual Design Principles','Study hierarchy, contrast and composition.','Riley Stone','3 weeks',1,1),
(4,2,'Introduction to UX','Explore user journeys and accessible interfaces.','Taylor Brooks','4 weeks',1,1),
(5,3,'Project Management Basics','Learn milestones and scope management.','Jamie Lane','2 weeks',1,1),
(6,3,'Professional Communication','Practice clear written communication.','Alex Quinn','2 weeks',1,1);
INSERT INTO learning_materials(id,course_id,title,type,text_content,position,created_by,updated_by) VALUES
(1,1,'Semantic HTML','text','Use meaningful HTML elements to describe document structure.',1,1,1),
(2,1,'Accessible forms','text','Associate every input with a descriptive label.',2,1,1),
(3,2,'Primary keys','text','A primary key uniquely identifies a record.',1,1,1),
(4,3,'Visual hierarchy','text','Use scale and spacing to establish reading order.',1,1,1),
(5,4,'User journeys','text','Map the steps a user takes to achieve a goal.',1,1,1),
(6,5,'Project scope','text','Define deliverables and explicit exclusions.',1,1,1),
(7,6,'Clear writing','text','Use direct language and organize ideas logically.',1,1,1);
-- Illustrative fixtures for pending flat-unit and lifecycle rules; not approval.
INSERT INTO enrollments(id,student_id,course_id) VALUES (1,2,1),(2,3,2);
INSERT INTO completions(enrollment_id,material_id,course_id) VALUES (1,1,1);
*/
INSERT INTO contact_messages(sender_name,sender_email,subject,message) VALUES ('Demo Visitor','visitor@example.invalid','Course information','Where can I find course materials?');
COMMIT;
