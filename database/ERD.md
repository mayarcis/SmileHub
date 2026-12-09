# SmileHub ERD (logical relationships)

```mermaid
erDiagram
    USERS ||--o{ APPOINTMENTS : books
    DOCTORS ||--o{ APPOINTMENTS : receives
    SERVICES ||--o{ APPOINTMENTS : selected_for
    DOCTORS ||--o{ DOCTOR_SCHEDULES : works
    USERS o|--o| DOCTORS : doctor_account

    USERS {
      bigint user_id PK
      varchar full_name
      varchar email UK
      varchar phone
      varchar password_hash
      varchar google_id UK
      enum role
    }
    DOCTORS {
      bigint doctor_id PK
      bigint user_id FK
      varchar full_name
      varchar specialty
      boolean is_active
    }
    SERVICES {
      bigint service_id PK
      varchar service_name
      decimal price
      smallint duration_minutes
      boolean is_active
    }
    DOCTOR_SCHEDULES {
      bigint schedule_id PK
      bigint doctor_id FK
      tinyint day_of_week
      time start_time
      time end_time
    }
    APPOINTMENTS {
      bigint appointment_id PK
      bigint patient_id FK
      bigint doctor_id FK
      bigint service_id FK
      datetime start_at
      datetime end_at
      enum status
    }
```

- `contact_messages` stores contact-form messages; `login_attempts` supports login throttling (no relations).
- Doctors and services also have Arabic columns (`*_ar`).
- One patient can have many appointments.
- One doctor can have many appointments and many weekly schedule rows.
- One service can be selected in many appointments.
- Every appointment belongs to exactly one patient, one doctor, and one service.
- `pending` and `confirmed` appointments reserve the doctor's time; `cancelled` appointments do not.
