# NEXORA — ERD description

Status: physical design candidate; technology locked, business rules pending.

```mermaid
erDiagram
    USERS ||--o{ ENROLLMENTS : student
    CATEGORIES ||--o{ COURSES : classifies
    COURSES ||--o{ LEARNING_MATERIALS : contains
    COURSES ||--o{ ENROLLMENTS : receives
    ENROLLMENTS ||--o{ COMPLETIONS : records
    LEARNING_MATERIALS ||--o{ COMPLETIONS : targets
    USERS ||--o{ COURSES : creates_or_updates
    USERS ||--o{ LEARNING_MATERIALS : creates_or_updates
    USERS o|--o{ CONTACT_MESSAGES : reads
    USERS o|--o{ USERS : deactivates
    USERS {
      integer id PK
      text name
      text email UK
      text password
      text role
      text deactivated_at
      integer deactivated_by FK
    }
    CATEGORIES {
      integer id PK
      text name UK
    }
    COURSES {
      integer id PK
      integer category_id FK
      text title
      text description
      text instructor_name
      text duration
      text thumbnail_path
      integer created_by FK
      integer updated_by FK
    }
    LEARNING_MATERIALS {
      integer id PK
      integer course_id FK
      text title
      text type
      text file_path UK
      text text_content
      integer position
      integer created_by FK
      integer updated_by FK
    }
    ENROLLMENTS {
      integer id PK
      integer student_id FK
      text student_role FK
      integer course_id FK
      text enrolled_at
      text unenrolled_at
    }
    COMPLETIONS {
      integer id PK
      integer enrollment_id FK
      integer material_id FK
      integer course_id FK
      text completed_at
    }
    CONTACT_MESSAGES {
      integer id PK
      text sender_name
      text sender_email
      text subject
      text message
      text read_at
      integer read_by FK
    }
```

All tables additionally have created_at and updated_at. Audit relationships labeled creates_or_updates represent two separate foreign keys. Contact sender is not a user FK because anonymous submissions are permitted. Each enrollment refers to exactly one student and course; students and courses are many-to-many through enrollments. Each completion refers to exactly one enrollment and material, both belonging to the same course via composite foreign keys. A category can have zero or many courses. Each course has exactly one category in this candidate. An account can be deactivated by zero or one actor and can deactivate multiple students (administrator authorization is enforced by Laravel). Each contact message can be read by zero or one actor.

Deletion: enrollment references restrict course deletion; eligible course deletion cascades to materials; completion references restrict deletion of the associated enrollment and material. Audit actor references restrict user deletion. User, enrollment and contact hard-deletion triggers enforce the conservative candidate. No automatic deletion of filesystem objects is performed by SQL.

Candidate choices: flat units, predefined categories, one retained enrollment per student/course pair, conservative history retention. These remain pending and must not be enabled as product behavior before approval.
