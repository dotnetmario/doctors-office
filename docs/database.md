For your healthcare SaaS, I would use one MySQL database, organized around the business modules, with a strong separation between platform-wide data, practice data, and patient data.

The most important database decision is how you handle multiple doctors and their patients.

You don't want to create a completely separate database for every doctor. Instead, each doctor's practice owns its data, and every practice-specific record is associated with an `organization_id`.

There is also an important distinction:

* A User is someone who can log in to the platform.

* A Patient Profile represents a person's identity as a patient.

* A Practice Patient represents that patient's relationship with a particular doctor's practice.

This allows one patient to visit multiple doctors without automatically sharing their medical records between practices.

I'll organize the proposed schema by module, explain the important columns, and show how the tables relate to each other.

# 1. Overall database structure

I would divide the database into these groups:

Core — Platform foundation

users, organizations, organization_members, roles, permissions

Patients — Patient CRM

patient_profiles, practice_patients, patient_notes, patient_documents

Appointments — Scheduling

appointments, appointment_preferences, working_hours, availability_exceptions

Consultations — Medical records

consultations, consultation_summaries, consultation_documents

Billing — Practice payments

service_prices, invoices, invoice_items, payments

Staff — Practice employees

staff_invitations, organization_members

Profiles — Public doctor pages

doctor_profiles, public_profiles, profile_sections

Platform — SaaS management

plans, subscriptions, subscription_usage, audit_logs, notification_logs

These are logical groups, not necessarily separate databases or Laravel connections.

# 2. Core tables — Users and practices

These tables form the foundation of the entire application.

## 2.1 `users`

This is Laravel's main authentication table.

Every person who logs into your platform has one user account.

| Column            | Type         | Description                                         |
| ----------------- | ------------ | --------------------------------------------------- |
| id                | BIGINT       | Primary key                                         |
| first_name        | VARCHAR(100) | First name                                          |
| last_name         | VARCHAR(100) | Last name                                           |
| email             | VARCHAR(255) | Email address, nullable if phone login is supported |
| phone             | VARCHAR(30)  | Phone number                                        |
| password          | VARCHAR(255) | Hashed password                                     |
| email_verified_at | TIMESTAMP    | Email verification                                  |
| phone_verified_at | TIMESTAMP    | Phone verification                                  |
| status            | VARCHAR(30)  | active, suspended, pending                          |
| preferred_locale  | VARCHAR(10)  | fr, ar, en                                          |
| created_at        | TIMESTAMP    |                                                     |
| updated_at        | TIMESTAMP    |                                                     |

A user can be:

* A doctor.

* A secretary.

* A receptionist.

* A nurse.

* A patient.

* A platform administrator.

You don't need separate authentication tables for each type of user.

Important: Avoid making `role` a column in `users`. One user could have different roles in different practices.

For example, someone could be a receptionist in one practice and a patient in another context.

## 2.2 `organizations`

An organization represents a doctor's practice or clinic.

Even if you initially target independent doctors, I recommend keeping this table. It gives you room to support practices with multiple doctors later.

| Column     | Type         | Description        |
| ---------- | ------------ | ------------------ |
| id         | BIGINT       | Primary key        |
| name       | VARCHAR(255) | Practice name      |
| slug       | VARCHAR(255) | Unique identifier  |
| type       | VARCHAR(30)  | individual, clinic |
| phone      | VARCHAR(30)  | Practice phone     |
| email      | VARCHAR(255) | Practice email     |
| address    | TEXT         | Practice address   |
| city       | VARCHAR(100) | City               |
| country    | CHAR(2)      | MA                 |
| timezone   | VARCHAR(50)  | Africa/Casablanca  |
| status     | VARCHAR(30)  | active, suspended  |
| created_at | TIMESTAMP    |                    |
| updated_at | TIMESTAMP    |                    |

For example:

```
Organization #1
    name: Cabinet Dr. Ahmed
    type: individual

Organization #2
    name: Centre Médical Rabat
    type: clinic
```

The organization is your primary tenant.

## 2.3 `organization_members`

This table connects users to practices.

A doctor or employee can belong to one or multiple organizations.

| Column          | Type         | Description                    |
| --------------- | ------------ | ------------------------------ |
| id              | BIGINT       | Primary key                    |
| organization_id | BIGINT       | Practice                       |
| user_id         | BIGINT       | User                           |
| title           | VARCHAR(100) | Doctor, secretary, nurse, etc. |
| status          | VARCHAR(30)  | invited, active, suspended     |
| joined_at       | TIMESTAMP    | Membership date                |
| created_at      | TIMESTAMP    |                                |
| updated_at      | TIMESTAMP    |                                |

Add a unique constraint on:

```
organization_id + user_id
```

Example:

| User    | Organization | Position  |
| ------- | ------------ | --------- |
| Ahmed   | Practice A   | Doctor    |
| Sara    | Practice A   | Secretary |
| Youssef | Practice B   | Doctor    |
| Ahmed   | Practice B   | Doctor    |

This allows Ahmed to work in two practices if your product eventually supports that.

A note about Spatie permissions: You can use `spatie/laravel-permission` with its teams feature, using the organization as the permission team. The membership table remains useful for managing practice membership and its status. You should establish one consistent way to determine the active organization when checking permissions.

## 2.4 `doctor_profiles`

Stores information specific to doctors.

| Column              | Type         | Description                      |
| ------------------- | ------------ | -------------------------------- |
| id                  | BIGINT       | Primary key                      |
| user_id             | BIGINT       | Doctor's user account            |
| professional_title  | VARCHAR(100) | Professional title               |
| license_number      | VARCHAR(100) | Professional registration number |
| biography           | TEXT         | Professional biography           |
| years_experience    | SMALLINT     | Experience                       |
| verification_status | VARCHAR(30)  | pending, verified, rejected      |
| verified_at         | TIMESTAMP    | Verification date                |
| created_at          | TIMESTAMP    |                                  |
| updated_at          | TIMESTAMP    |                                  |

A doctor may have a user account and a doctor profile.

If your application later supports multiple doctors in one organization, you can associate doctors with their practices through `organization_members`.

## 2.5 Specialties

Rather than storing a specialty as plain text in `doctor_profiles`, use separate tables.

### `specialties`

| Column     | Type         |
| ---------- | ------------ |
| id         | BIGINT       |
| name       | VARCHAR(150) |
| slug       | VARCHAR(150) |
| created_at | TIMESTAMP    |
| updated_at | TIMESTAMP    |

### `doctor_specialties`

| Column            | Type   |
| ----------------- | ------ |
| id                | BIGINT |
| doctor_profile_id | BIGINT |
| specialty_id      | BIGINT |

This is a many-to-many relationship: one doctor can have multiple specialties, and one specialty can belong to many doctors.

# 3. Patients module

This module is especially important because patient data must remain properly separated between practices.

## 3.1 `patient_profiles`

This table represents a patient's platform-wide identity.

It should contain only information needed for the patient account and identity.

| Column        | Type         | Description                                                 |
| ------------- | ------------ | ----------------------------------------------------------- |
| id            | BIGINT       | Primary key                                                 |
| user_id       | BIGINT       | Linked user account, nullable for patients without accounts |
| first_name    | VARCHAR(100) | First name                                                  |
| last_name     | VARCHAR(100) | Last name                                                   |
| date_of_birth | DATE         | Birth date                                                  |
| phone         | VARCHAR(30)  | Contact number                                              |
| email         | VARCHAR(255) | Email                                                       |
| gender        | VARCHAR(30)  | Optional, if justified                                      |
| created_at    | TIMESTAMP    |                                                             |
| updated_at    | TIMESTAMP    |                                                             |

The `user_id` is nullable because a doctor may register a patient manually before that patient creates an online account.

Avoid collecting sensitive information that isn't necessary for the service.

## 3.2 `practice_patients`

This is one of the most important tables in your entire project.

It represents the relationship between a patient and a particular practice.

| Column             | Type        | Description                      |
| ------------------ | ----------- | -------------------------------- |
| id                 | BIGINT      | Primary key                      |
| organization_id    | BIGINT      | Practice                         |
| patient_profile_id | BIGINT      | Patient identity                 |
| created_by         | BIGINT      | User who registered the patient  |
| reference_number   | VARCHAR(50) | Practice-specific patient number |
| status             | VARCHAR(30) | active, archived                 |
| first_visit_at     | TIMESTAMP   | First visit                      |
| last_visit_at      | TIMESTAMP   | Last visit                       |
| created_at         | TIMESTAMP   |                                  |
| updated_at         | TIMESTAMP   |                                  |

Add a unique constraint on:

```
organization_id + patient_profile_id
```

This prevents the same patient profile from being registered twice in the same practice.

Why not simply use `patient_profiles` everywhere?

Imagine the following:

```
Patient: John Doe

    Patient Profile #15
          |
          |
    +-----+----------------+
    |                      |
    v                      v
Practice Patient #30   Practice Patient #85
    |                      |
    v                      v
Practice A              Practice B
    |                      |
    v                      v
Medical records A       Medical records B
```

Both practices know John Doe, but they have separate patient records, notes, consultations, and documents.

This is exactly the separation you need.

## 3.3 `patient_notes`

Internal notes associated with a practice's patient record.

| Column              | Type      |
| ------------------- | --------- |
| id                  | BIGINT    |
| practice_patient_id | BIGINT    |
| created_by          | BIGINT    |
| content             | TEXT      |
| created_at          | TIMESTAMP |
| updated_at          | TIMESTAMP |

These notes are internal to the practice. They should not automatically be visible to the patient.

## 3.4 `patient_documents`

Stores metadata about documents belonging to a practice's patient record.

| Column              | Type         |
| ------------------- | ------------ |
| id                  | BIGINT       |
| practice_patient_id | BIGINT       |
| uploaded_by         | BIGINT       |
| original_name       | VARCHAR(255) |
| storage_path        | VARCHAR(500) |
| mime_type           | VARCHAR(100) |
| file_size           | BIGINT       |
| document_type       | VARCHAR(50)  |
| created_at          | TIMESTAMP    |

The actual file should be stored in private storage, not directly in MySQL.

Do not make medical documents publicly accessible just because a URL is difficult to guess.

# 4. Appointments module

This module manages availability, appointment requests, and confirmed bookings.

I recommend keeping appointment requests and confirmed appointments in the same `appointments` table. Their differences can be represented by their status and booking type.

## 4.1 `working_hours`

Defines the doctor's normal weekly schedule.

| Column          | Type      | Description             |
| --------------- | --------- | ----------------------- |
| id              | BIGINT    | Primary key             |
| organization_id | BIGINT    | Practice                |
| doctor_user_id  | BIGINT    | Doctor                  |
| day_of_week     | TINYINT   | 0–6                     |
| start_time      | TIME      | Start of working period |
| end_time        | TIME      | End of working period   |
| is_active       | BOOLEAN   | Enabled or disabled     |
| created_at      | TIMESTAMP |                         |
| updated_at      | TIMESTAMP |                         |

Example:

| Day       | Start | End   |
| --------- | ----- | ----- |
| Monday    | 09:00 | 12:00 |
| Monday    | 14:00 | 18:00 |
| Tuesday   | 09:00 | 12:00 |
| Wednesday | 09:00 | 17:00 |

Use multiple rows for multiple working periods on the same day.

## 4.2 `availability_exceptions`

Defines dates when normal working hours don't apply.

Examples:

* Doctor is on vacation.

* Practice is closed.

* Doctor works unusual hours.

* A particular date is unavailable.

| Column          | Type                  |
| --------------- | --------------------- |
| id              | BIGINT                |
| organization_id | BIGINT                |
| doctor_user_id  | BIGINT                |
| starts_at       | DATETIME              |
| ends_at         | DATETIME              |
| type            | VARCHAR(30)           |
| reason          | VARCHAR(255) nullable |
| created_at      | TIMESTAMP             |
| updated_at      | TIMESTAMP             |

Possible types:

* `unavailable`

* `additional_hours`

## 4.3 `appointments`

This is the central appointment table.

| Column              | Type        | Description                         |
| ------------------- | ----------- | ----------------------------------- |
| id                  | BIGINT      | Primary key                         |
| organization_id     | BIGINT      | Practice                            |
| doctor_user_id      | BIGINT      | Doctor                              |
| practice_patient_id | BIGINT      | Practice-specific patient           |
| created_by          | BIGINT      | User who created the appointment    |
| booking_type        | VARCHAR(30) | request, instant, manual            |
| status              | VARCHAR(30) | pending, confirmed, cancelled, etc. |
| starts_at           | DATETIME    | Appointment start                   |
| ends_at             | DATETIME    | Appointment end                     |
| cancellation_reason | TEXT        | Nullable                            |
| cancelled_by        | BIGINT      | Nullable user                       |
| confirmed_at        | TIMESTAMP   | Nullable                            |
| confirmed_by        | BIGINT      | Nullable user                       |
| notes               | TEXT        | Optional scheduling notes           |
| created_at          | TIMESTAMP   |                                     |
| updated_at          | TIMESTAMP   |                                     |

Possible booking types:

| Type    | Meaning                                |
| ------- | -------------------------------------- |
| request | Patient requests a preferred date/time |
| instant | Patient books an available slot        |
| manual  | Doctor or secretary creates it         |

Possible statuses:

| Status    | Meaning                  |
| --------- | ------------------------ |
| pending   | Waiting for confirmation |
| confirmed | Confirmed appointment    |
| rejected  | Request rejected         |
| cancelled | Cancelled                |
| completed | Consultation completed   |
| no_show   | Patient didn't attend    |

A cancelled appointment should generally remain in the database for history and reporting.

## 4.4 `appointment_preferences`

This table is specifically for the feature where patients can propose multiple preferred dates.

One appointment request can have multiple preferences.

| Column          | Type      | Description                 |
| --------------- | --------- | --------------------------- |
| id              | BIGINT    | Primary key                 |
| appointment_id  | BIGINT    | Related appointment request |
| preferred_start | DATETIME  | Preferred start             |
| preferred_end   | DATETIME  | Preferred end               |
| position        | SMALLINT  | Preference order            |
| created_at      | TIMESTAMP |                             |

Example:

```
Appointment Request #100
    |
    ├── Preference 1: Monday 10:00–12:00
    ├── Preference 2: Tuesday 14:00–16:00
    └── Preference 3: Wednesday 09:00–11:00
```

Once the doctor confirms an actual time, save it in `appointments.starts_at` and `appointments.ends_at`.

The preferences are suggestions, not reserved slots.

## 4.5 `appointment_types`

Optional, but useful if the practice offers different appointment types.

| Column           | Type          |
| ---------------- | ------------- |
| id               | BIGINT        |
| organization_id  | BIGINT        |
| name             | VARCHAR(150)  |
| duration_minutes | SMALLINT      |
| default_price    | DECIMAL(10,2) |
| is_active        | BOOLEAN       |
| created_at       | TIMESTAMP     |
| updated_at       | TIMESTAMP     |

Examples:

* First consultation — 30 minutes.

* Follow-up — 15 minutes.

* General consultation — 20 minutes.

You can link appointments to appointment types with an `appointment_type_id` column.

## Important: preventing double bookings

Do not rely on the frontend calendar to prevent overlapping appointments.

When confirming or creating an instant booking:

1. Start a database transaction.

2. Lock the relevant scheduling record for that doctor and date.

3. Check for overlapping confirmed appointments.

4. Reserve the time if available.

5. Commit the transaction.

An overlap exists when:

```
existing.starts_at < requested.ends_at
AND
existing.ends_at > requested.starts_at
```

For MySQL, simply adding a unique index on `starts_at` is not enough because appointments can have different durations and overlap without having identical start times.

You should also test concurrent booking attempts.

# 5. Consultations module

An appointment and a consultation are two different things.

An appointment represents a scheduled visit. A consultation represents the actual medical encounter.

A patient might have an appointment that is cancelled, or an appointment that is completed and has an associated consultation.

## 5.1 `consultations`

| Column              | Type      | Description                   |
| ------------------- | --------- | ----------------------------- |
| id                  | BIGINT    | Primary key                   |
| organization_id     | BIGINT    | Practice                      |
| appointment_id      | BIGINT    | Related appointment, nullable |
| practice_patient_id | BIGINT    | Practice patient              |
| doctor_user_id      | BIGINT    | Doctor                        |
| created_by          | BIGINT    | User who created the record   |
| consulted_at        | DATETIME  | Consultation date             |
| internal_notes      | LONGTEXT  | Private medical notes         |
| diagnosis           | TEXT      | Diagnosis information         |
| treatment           | TEXT      | Treatment information         |
| created_at          | TIMESTAMP |                               |
| updated_at          | TIMESTAMP |                               |

I would allow `appointment_id` to be nullable because a doctor might create a consultation without a previously scheduled appointment.

## 5.2 `consultation_summaries`

This table stores the information intended to be shared with the patient.

| Column          | Type      | Description            |
| --------------- | --------- | ---------------------- |
| id              | BIGINT    | Primary key            |
| consultation_id | BIGINT    | Related consultation   |
| summary         | LONGTEXT  | Patient-facing summary |
| shared_at       | TIMESTAMP | Nullable               |
| shared_by       | BIGINT    | Nullable user          |
| created_at      | TIMESTAMP |                        |
| updated_at      | TIMESTAMP |                        |

The important distinction:

* `consultations.internal_notes`: private practice information.

* `consultation_summaries.summary`: information explicitly prepared for the patient.

Never expose the entire consultation model to the patient just because the consultation has been completed.

## 5.3 `consultation_documents`

| Column                 | Type               |
| ---------------------- | ------------------ |
| id                     | BIGINT             |
| consultation_id        | BIGINT             |
| uploaded_by            | BIGINT             |
| original_name          | VARCHAR(255)       |
| storage_path           | VARCHAR(500)       |
| mime_type              | VARCHAR(100)       |
| file_size              | BIGINT             |
| is_shared_with_patient | BOOLEAN            |
| shared_at              | TIMESTAMP nullable |
| created_at             | TIMESTAMP          |

This allows a doctor to attach documents and explicitly decide which ones can be accessed by the patient.

You may eventually want a more detailed document-sharing model, but this is enough to start.


# 6. Billing module

Keep this separate from SaaS subscriptions.

Billing here means the doctor's relationship with their patients, not the money patients pay your platform.

## 6.1 `service_prices`

Stores the services offered by a practice.

| Column           | Type              |
| ---------------- | ----------------- |
| id               | BIGINT            |
| organization_id  | BIGINT            |
| name             | VARCHAR(150)      |
| description      | TEXT nullable     |
| price            | DECIMAL(10,2)     |
| currency         | CHAR(3)           |
| duration_minutes | SMALLINT nullable |
| is_active        | BOOLEAN           |
| created_at       | TIMESTAMP         |
| updated_at       | TIMESTAMP         |

Example:

```
General consultation: 250 MAD
Follow-up: 150 MAD
Special consultation: 350 MAD
```

## 6.2 `invoices`

| Column              | Type          | Description                             |
| ------------------- | ------------- | --------------------------------------- |
| id                  | BIGINT        | Primary key                             |
| organization_id     | BIGINT        | Practice                                |
| practice_patient_id | BIGINT        | Patient                                 |
| appointment_id      | BIGINT        | Optional appointment                    |
| invoice_number      | VARCHAR(50)   | Practice invoice number                 |
| subtotal            | DECIMAL(10,2) | Before adjustments                      |
| discount            | DECIMAL(10,2) | Discount                                |
| total               | DECIMAL(10,2) | Final amount                            |
| currency            | CHAR(3)       | MAD                                     |
| status              | VARCHAR(30)   | draft, issued, paid, partial, cancelled |
| issued_at           | TIMESTAMP     | Nullable                                |
| due_at              | TIMESTAMP     | Nullable                                |
| created_by          | BIGINT        | User                                    |
| created_at          | TIMESTAMP     |                                         |
| updated_at          | TIMESTAMP     |                                         |

## 6.3 `invoice_items`

An invoice can contain multiple items.

| Column           | Type            |
| ---------------- | --------------- |
| id               | BIGINT          |
| invoice_id       | BIGINT          |
| service_price_id | BIGINT nullable |
| description      | VARCHAR(255)    |
| quantity         | DECIMAL(10,2)   |
| unit_price       | DECIMAL(10,2)   |
| total            | DECIMAL(10,2)   |
| created_at       | TIMESTAMP       |

Store the description and unit price as a snapshot.

If the practice changes its consultation price later, old invoices must retain the original amount.

## 6.4 `payments`

A patient might pay an invoice in multiple installments.

| Column          | Type                  |
| --------------- | --------------------- |
| id              | BIGINT                |
| organization_id | BIGINT                |
| invoice_id      | BIGINT                |
| amount          | DECIMAL(10,2)         |
| currency        | CHAR(3)               |
| payment_method  | VARCHAR(30)           |
| reference       | VARCHAR(255) nullable |
| status          | VARCHAR(30)           |
| paid_at         | TIMESTAMP             |
| recorded_by     | BIGINT                |
| created_at      | TIMESTAMP             |
| updated_at      | TIMESTAMP             |

Possible payment methods:

* Cash.

* Bank transfer.

* Card.

* Other.

The outstanding balance is:

```
Invoice total - successful payments
```

You can calculate this dynamically rather than storing a separate balance column.

# 7. Staff module

You don't necessarily need a separate `staff` table.

Your `organization_members` table already represents the relationship between users and practices.

You only need additional tables for staff-related workflows.

## 7.1 `staff_invitations`

| Column          | Type               |
| --------------- | ------------------ |
| id              | BIGINT             |
| organization_id | BIGINT             |
| email           | VARCHAR(255)       |
| invited_by      | BIGINT             |
| token           | VARCHAR(255)       |
| status          | VARCHAR(30)        |
| expires_at      | TIMESTAMP          |
| accepted_at     | TIMESTAMP nullable |
| created_at      | TIMESTAMP          |
| updated_at      | TIMESTAMP          |

When someone accepts an invitation:

1. Find or create their user account.

2. Create their `organization_members` record.

3. Assign their role and permissions.

4. Mark the invitation as accepted.

## 7.2 Roles and permissions

If you're using Spatie Laravel Permission, let the package manage its own tables.

The main tables are:

| Table                 | Purpose                         |
| --------------------- | ------------------------------- |
| roles                 | Defined roles                   |
| permissions           | Available permissions           |
| model_has_roles       | Roles assigned to users         |
| model_has_permissions | Direct user permissions         |
| role_has_permissions  | Permissions belonging to roles  |
| role_has_permissions  | Role-to-permission relationship |

The last relationship is listed only once conceptually: `role_has_permissions` is the table that connects roles and permissions.

With Spatie's teams feature, configure the team key to use your organization ID. This allows roles to be assigned in the context of a particular practice.

For example:

```
Organization A
    Doctor Owner
    Secretary
    Receptionist

Organization B
    Doctor Owner
    Nurse
```

You can assign the same `Secretary` role in both practices without giving those users access to each other's resources.

# 8. Doctor Profiles module

This module manages the information patients can see when discovering doctors.

I would separate professional information from the actual public page configuration.

## 8.1 `public_profiles`

| Column            | Type         | Description           |
| ----------------- | ------------ | --------------------- |
| id                | BIGINT       | Primary key           |
| organization_id   | BIGINT       | Practice              |
| doctor_profile_id | BIGINT       | Doctor                |
| slug              | VARCHAR(255) | Public URL identifier |
| headline          | VARCHAR(255) | Short description     |
| description       | TEXT         | Public biography      |
| profile_image     | VARCHAR(500) | Image path            |
| cover_image       | VARCHAR(500) | Cover image           |
| theme_color       | VARCHAR(20)  | Selected theme color  |
| layout            | VARCHAR(50)  | Selected layout       |
| is_published      | BOOLEAN      | Public visibility     |
| published_at      | TIMESTAMP    | Nullable              |
| created_at        | TIMESTAMP    |                       |
| updated_at        | TIMESTAMP    |                       |

For example:

```
yourdomain.com/doctors/dr-ahmed
```

The public profile should only contain information intentionally published by the doctor.

## 8.2 `profile_sections`

Allows doctors to customize the order and visibility of their public profile sections.

| Column            | Type                  |
| ----------------- | --------------------- |
| id                | BIGINT                |
| public_profile_id | BIGINT                |
| section_type      | VARCHAR(50)           |
| title             | VARCHAR(150) nullable |
| content           | JSON                  |
| position          | SMALLINT              |
| is_visible        | BOOLEAN               |
| created_at        | TIMESTAMP             |
| updated_at        | TIMESTAMP             |

Example section types:

* Biography.

* Specialties.

* Practice location.

* Working hours.

* Contact information.

* Appointment booking.

The JSON column can store section-specific configuration. Keep it limited to presentation content, not private patient information.

## 8.3 `practice_locations`

I would also consider adding a separate table for practice locations.

| Column          | Type                   |
| --------------- | ---------------------- |
| id              | BIGINT                 |
| organization_id | BIGINT                 |
| name            | VARCHAR(150)           |
| address         | TEXT                   |
| city            | VARCHAR(100)           |
| postal_code     | VARCHAR(20) nullable   |
| latitude        | DECIMAL(10,7) nullable |
| longitude       | DECIMAL(10,7) nullable |
| phone           | VARCHAR(30) nullable   |
| created_at      | TIMESTAMP              |
| updated_at      | TIMESTAMP              |

This is useful if you eventually support doctors working at multiple locations.

Appointments and working hours can then optionally reference a location.

# 9. Dashboard module

Your dashboard allows doctors to choose which widgets they want to display.

You don't need to store the actual widget information in the database. You only need to store the user's preferences.

## 9.1 `dashboard_preferences`

| Column          | Type          |
| --------------- | ------------- |
| id              | BIGINT        |
| user_id         | BIGINT        |
| organization_id | BIGINT        |
| widget_key      | VARCHAR(100)  |
| configuration   | JSON nullable |
| position        | SMALLINT      |
| is_visible      | BOOLEAN       |
| created_at      | TIMESTAMP     |
| updated_at      | TIMESTAMP     |

Example records:

| user_id | widget_key          | position | is_visible |
| ------- | ------------------- | -------- | ---------- |
| 1       | todays_appointments | 1        | 1          |
| 1       | total_patients      | 2        | 1          |
| 1       | monthly_revenue     | 3        | 1          |
| 1       | recent_activity     | 4        | 0          |

The actual widgets are PHP classes in your application.

The database only stores which widgets the user selected and how they configured them.

Add a unique constraint on:

```
user_id + organization_id + widget_key
```

# 10. Notifications module

Laravel already provides a database notification system.

You can use its built-in `notifications` table for in-app notifications, but you may also want your own delivery logs for SMS, email, and WhatsApp.

## 10.1 `notifications`

Use Laravel's standard notification migration.

| Column          | Type         | Description          |
| --------------- | ------------ | -------------------- |
| id              | UUID         | Primary key          |
| type            | VARCHAR(255) | Notification class   |
| notifiable_type | VARCHAR(255) | Related model type   |
| notifiable_id   | BIGINT       | Related model ID     |
| data            | TEXT         | Notification payload |
| read_at         | TIMESTAMP    | Nullable             |
| created_at      | TIMESTAMP    |                      |
| updated_at      | TIMESTAMP    |                      |

This handles notifications displayed inside your applications.

For example:

```
Appointment confirmed.
Your appointment is scheduled for Monday at 10:00.
```

## 10.2 `notification_logs`

Tracks external notification delivery.

| Column              | Type                  |
| ------------------- | --------------------- |
| id                  | BIGINT                |
| user_id             | BIGINT nullable       |
| organization_id     | BIGINT nullable       |
| notification_type   | VARCHAR(100)          |
| channel             | VARCHAR(30)           |
| recipient           | VARCHAR(255)          |
| provider            | VARCHAR(100) nullable |
| provider_message_id | VARCHAR(255) nullable |
| status              | VARCHAR(30)           |
| sent_at             | TIMESTAMP nullable    |
| delivered_at        | TIMESTAMP nullable    |
| failed_at           | TIMESTAMP nullable    |
| error_message       | TEXT nullable         |
| created_at          | TIMESTAMP             |

Possible channels:

* email

* sms

* whatsapp

Possible statuses:

* pending

* sent

* delivered

* failed

Avoid logging sensitive medical information in notification payloads or error messages. Notifications should generally contain minimal information and direct the user to the authenticated application.

## 10.3 `notification_preferences`

Allows users to configure which channels they want to receive notifications through.

| Column            | Type         |
| ----------------- | ------------ |
| id                | BIGINT       |
| user_id           | BIGINT       |
| notification_type | VARCHAR(100) |
| channel           | VARCHAR(30)  |
| is_enabled        | BOOLEAN      |
| created_at        | TIMESTAMP    |
| updated_at        | TIMESTAMP    |

For example:

```
User: John

Appointment reminder:
    Email: Enabled
    SMS: Enabled
    WhatsApp: Disabled
```

You should also distinguish operational messages from optional marketing messages and apply the appropriate consent and legal requirements to each.

# 11. Subscriptions module

This module manages what doctors pay to use your SaaS.

It is completely separate from the Billing module used by doctors to charge their patients.

## 11.1 `plans`

| Column           | Type          |
| ---------------- | ------------- |
| id               | BIGINT        |
| name             | VARCHAR(100)  |
| slug             | VARCHAR(100)  |
| description      | TEXT          |
| price            | DECIMAL(10,2) |
| currency         | CHAR(3)       |
| billing_interval | VARCHAR(30)   |
| is_active        | BOOLEAN       |
| created_at       | TIMESTAMP     |
| updated_at       | TIMESTAMP     |

Example:

```
Free
Basic
Professional
Enterprise
```

## 11.2 `plan_features`

Defines which features each subscription plan provides.

| Column        | Type         |
| ------------- | ------------ |
| id            | BIGINT       |
| plan_id       | BIGINT       |
| feature_key   | VARCHAR(100) |
| feature_value | VARCHAR(255) |
| created_at    | TIMESTAMP    |
| updated_at    | TIMESTAMP    |

Example:

| Plan         | Feature        | Value     |
| ------------ | -------------- | --------- |
| Free         | patients_limit | 50        |
| Basic        | patients_limit | 500       |
| Professional | patients_limit | unlimited |
| Basic        | public_profile | true      |
| Professional | analytics      | true      |

## 11.3 `subscriptions`

| Column                   | Type                  |
| ------------------------ | --------------------- |
| id                       | BIGINT                |
| organization_id          | BIGINT                |
| plan_id                  | BIGINT                |
| status                   | VARCHAR(30)           |
| starts_at                | TIMESTAMP             |
| ends_at                  | TIMESTAMP nullable    |
| trial_ends_at            | TIMESTAMP nullable    |
| cancelled_at             | TIMESTAMP nullable    |
| external_subscription_id | VARCHAR(255) nullable |
| created_at               | TIMESTAMP             |
| updated_at               | TIMESTAMP             |

One organization can have subscription history, so don't overwrite old subscription records when plans change.

## 11.4 `subscription_usage`

Tracks usage against plan limits.

| Column          | Type         |
| --------------- | ------------ |
| id              | BIGINT       |
| organization_id | BIGINT       |
| feature_key     | VARCHAR(100) |
| usage_value     | BIGINT       |
| period_start    | DATE         |
| period_end      | DATE         |
| created_at      | TIMESTAMP    |
| updated_at      | TIMESTAMP    |

Example:

```
Organization A

Plan: Basic
Patients limit: 500
Current patients: 175
```

You can calculate some usage directly from the relevant module tables instead of storing it. Only maintain counters when there is a real performance or historical reporting need.

# 12. Auditing module

This is particularly important because your platform will handle sensitive patient information.

## 12.1 `audit_logs`

Records important operations performed by users.

| Column          | Type                 | Description                         |
| --------------- | -------------------- | ----------------------------------- |
| id              | BIGINT               | Primary key                         |
| organization_id | BIGINT nullable      | Practice                            |
| user_id         | BIGINT nullable      | Actor                               |
| action          | VARCHAR(100)         | Action performed                    |
| auditable_type  | VARCHAR(255)         | Related model type                  |
| auditable_id    | BIGINT               | Related record ID                   |
| old_values      | JSON nullable        | Previous values, carefully selected |
| new_values      | JSON nullable        | Updated values, carefully selected  |
| ip_address      | VARCHAR(45) nullable | Request IP                          |
| user_agent      | TEXT nullable        | Browser information                 |
| created_at      | TIMESTAMP            |                                     |

Examples:

```
Patient created
Appointment cancelled
Consultation summary shared
Staff permissions modified
Patient document accessed
```

For healthcare data, I would also consider recording read/access events, not only modifications.

Be careful with `old_values` and `new_values`: don't automatically dump entire medical records into audit logs. Record only what is necessary, and protect audit logs against modification or unauthorized deletion.

# 13. Laravel's default tables

You will also have some tables generated by Laravel itself.

Depending on your Laravel version and configuration, these can include:

| Table                  | Purpose                          |
| ---------------------- | -------------------------------- |
| migrations             | Tracks executed migrations       |
| password_reset_tokens  | Password reset                   |
| sessions               | Database sessions, if configured |
| jobs                   | Queued jobs                      |
| job_batches            | Job batch tracking               |
| failed_jobs            | Failed queued jobs               |
| cache                  | Database cache, if configured    |
| cache_locks            | Cache locks                      |
| personal_access_tokens | Sanctum API tokens, if used      |
| notifications          | Laravel database notifications   |

You don't need to recreate these manually if you use Laravel's migrations.

Spatie Laravel Permission also provides its own tables, as discussed earlier.

# 14. How the main tables relate to each other

Here's a simplified relationship diagram of the most important parts of the system.

Diagram options

![](data\:image/svg+xml;utf8,%3Csvg%20id%3D%22mermaid-_r_1vi_%22%20width%3D%221632.0579833984375%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20class%3D%22erDiagram%22%20height%3D%221165%22%20viewBox%3D%224%204%201632.0579833984375%201165%22%20role%3D%22graphics-document%20document%22%20aria-roledescription%3D%22er%22%3E%3Cg%20class%3D%22edges%20edgePaths%22%3E%3Cpath%20d%3D%22M655.1809895833333%2C91L655.1809895833333%2C124.21704397470535Q655.1809895833333%2C126%20656.2667760209602%2C127.41421356237309L656.2667760209602%2C127.41421356237309Q657.352562458587%2C128.82842712474618%20658.7667760209602%2C129.91421356237308L658.7667760209602%2C129.9142135623731Q660.1809895833333%2C131%20661.9639456086279%2C131L1181.357343453872%2C131Q1183.1402994791667%2C131%201184.5545130415398%2C132.0857864376269L1184.5545130415398%2C132.08578643762692Q1185.968726603913%2C133.17157287525382%201187.0545130415398%2C134.5857864376269L1187.0545130415398%2C134.5857864376269Q1188.1402994791667%2C136%201188.1402994791667%2C137.78295602529465L1188.1402994791667%2C162.5L1188.1402994791667%2C424.5L1188.1402994791667%2C449.21704397470535Q1188.1402994791667%2C451%201189.2260859167936%2C452.4142135623731L1189.2260859167936%2C452.4142135623731Q1190.3118723544205%2C453.8284271247462%201191.7260859167936%2C454.9142135623731L1191.7260859167936%2C454.9142135623731Q1193.1402994791667%2C456%201194.9232555044614%2C456L1218.8531116830386%2C456Q1220.6360677083333%2C456%201222.0502812707064%2C457.0857864376269L1222.0502812707064%2C457.0857864376269Q1223.4644948330795%2C458.1715728752538%201224.5502812707064%2C459.5857864376269L1224.5502812707064%2C459.5857864376269Q1225.6360677083333%2C461%201225.6360677083333%2C462.78295602529465L1225.6360677083333%2C476%22%20id%3D%22id_entity-USERS-0_entity-ORGANIZATION_MEMBERS-1_0%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-USERS-0_entity-ORGANIZATION_MEMBERS-1_0%22%20data-points%3D%22W3sieCI6NjU1LjE4MDk4OTU4MzMzMzMsInkiOjkxfSx7IngiOjY1NS4xODA5ODk1ODMzMzMzLCJ5IjoxMzF9LHsieCI6MTE4OC4xNDAyOTk0NzkxNjY3LCJ5IjoxMzF9LHsieCI6MTE4OC4xNDAyOTk0NzkxNjY3LCJ5IjoxNjIuNX0seyJ4IjoxMTg4LjE0MDI5OTQ3OTE2NjcsInkiOjQyNC41fSx7IngiOjExODguMTQwMjk5NDc5MTY2NywieSI6NDU2fSx7IngiOjEyMjUuNjM2MDY3NzA4MzMzMywieSI6NDU2fSx7IngiOjEyMjUuNjM2MDY3NzA4MzMzMywieSI6NDc2fV0%3D%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrMoreEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M278.09375%2C293L278.09375%2C306.21704397470535Q278.09375%2C308%20279.1795364376269%2C309.4142135623731L279.1795364376269%2C309.4142135623731Q280.2653228752538%2C310.8284271247462%20281.6795364376269%2C311.9142135623731L281.6795364376269%2C311.9142135623731Q283.09375%2C313%20284.87670602529465%2C313L1149.311445016372%2C313Q1151.0944010416667%2C313%201152.5086146040398%2C314.0857864376269L1152.5086146040398%2C314.0857864376269Q1153.922828166413%2C315.1715728752538%201155.0086146040398%2C316.5857864376269L1155.0086146040398%2C316.5857864376269Q1156.0944010416667%2C318%201156.0944010416667%2C319.78295602529465L1156.0944010416667%2C476%22%20id%3D%22id_entity-ORGANIZATIONS-2_entity-ORGANIZATION_MEMBERS-1_1%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-ORGANIZATIONS-2_entity-ORGANIZATION_MEMBERS-1_1%22%20data-points%3D%22W3sieCI6Mjc4LjA5Mzc1LCJ5IjoyOTN9LHsieCI6Mjc4LjA5Mzc1LCJ5IjozMTN9LHsieCI6MTE1Ni4wOTQ0MDEwNDE2NjY3LCJ5IjozMTN9LHsieCI6MTE1Ni4wOTQ0MDEwNDE2NjY3LCJ5Ijo0NzZ9XQ%3D%3D%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrMoreEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M680.1809895833333%2C91L680.1809895833333%2C104.21704397470535Q680.1809895833333%2C106%20681.2667760209602%2C107.41421356237309L681.2667760209602%2C107.41421356237309Q682.352562458587%2C108.82842712474618%20683.7667760209602%2C109.91421356237308L683.7667760209602%2C109.91421356237309Q685.1809895833333%2C111%20686.9639456086279%2C111L1386.8843616830386%2C111Q1388.6673177083333%2C111%201390.0815312707064%2C112.08578643762691L1390.0815312707064%2C112.08578643762692Q1391.4957448330795%2C113.17157287525382%201392.5815312707064%2C114.58578643762691L1392.5815312707064%2C114.58578643762691Q1393.6673177083333%2C116%201393.6673177083333%2C117.78295602529465L1393.6673177083333%2C214%22%20id%3D%22id_entity-USERS-0_entity-DOCTOR_PROFILES-3_2%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-USERS-0_entity-DOCTOR_PROFILES-3_2%22%20data-points%3D%22W3sieCI6NjgwLjE4MDk4OTU4MzMzMzMsInkiOjkxfSx7IngiOjY4MC4xODA5ODk1ODMzMzMzLCJ5IjoxMTF9LHsieCI6MTM5My42NjczMTc3MDgzMzMzLCJ5IjoxMTF9LHsieCI6MTM5My42NjczMTc3MDgzMzMzLCJ5IjoyMTR9XQ%3D%3D%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrOneEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M1393.6673177083333%2C293L1393.6673177083333%2C476%22%20id%3D%22id_entity-DOCTOR_PROFILES-3_entity-DOCTOR_SPECIALTIES-4_3%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-DOCTOR_PROFILES-3_entity-DOCTOR_SPECIALTIES-4_3%22%20data-points%3D%22W3sieCI6MTM5My42NjczMTc3MDgzMzMzLCJ5IjoyOTN9LHsieCI6MTM5My42NjczMTc3MDgzMzMzLCJ5Ijo0NzZ9XQ%3D%3D%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrMoreEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M1570.5579427083333%2C293L1570.5579427083333%2C449.21704397470535Q1570.5579427083333%2C451%201569.4721562707064%2C452.4142135623731L1569.4721562707064%2C452.4142135623731Q1568.3863698330795%2C453.8284271247462%201566.9721562707064%2C454.9142135623731L1566.9721562707064%2C454.9142135623731Q1565.5579427083333%2C456%201563.7749866830386%2C456L1458.9398570669614%2C456Q1457.1569010416667%2C456%201455.7426874792936%2C457.0857864376269L1455.7426874792936%2C457.0857864376269Q1454.3284739169205%2C458.1715728752538%201453.2426874792936%2C459.5857864376269L1453.2426874792936%2C459.5857864376269Q1452.1569010416667%2C461%201452.1569010416667%2C462.78295602529465L1452.1569010416667%2C476%22%20id%3D%22id_entity-SPECIALTIES-5_entity-DOCTOR_SPECIALTIES-4_4%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-SPECIALTIES-5_entity-DOCTOR_SPECIALTIES-4_4%22%20data-points%3D%22W3sieCI6MTU3MC41NTc5NDI3MDgzMzMzLCJ5IjoyOTN9LHsieCI6MTU3MC41NTc5NDI3MDgzMzMzLCJ5Ijo0NTZ9LHsieCI6MTQ1Mi4xNTY5MDEwNDE2NjY3LCJ5Ijo0NTZ9LHsieCI6MTQ1Mi4xNTY5MDEwNDE2NjY3LCJ5Ijo0NzZ9XQ%3D%3D%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrMoreEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M630.1809895833333%2C91L630.1809895833333%2C214%22%20id%3D%22id_entity-USERS-0_entity-PATIENT_PROFILES-6_5%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-USERS-0_entity-PATIENT_PROFILES-6_5%22%20data-points%3D%22W3sieCI6NjMwLjE4MDk4OTU4MzMzMzMsInkiOjkxfSx7IngiOjYzMC4xODA5ODk1ODMzMzMzLCJ5IjoyMTR9XQ%3D%3D%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrOneEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M630.1809895833333%2C293L630.1809895833333%2C449.21704397470535Q630.1809895833333%2C451%20629.0952031457064%2C452.4142135623731L629.0952031457064%2C452.4142135623731Q628.0094167080795%2C453.8284271247462%20626.5952031457064%2C454.9142135623731L626.5952031457064%2C454.9142135623731Q625.1809895833333%2C456%20623.3980335580386%2C456L599.4366018586279%2C456Q597.6536458333333%2C456%20596.2394322709602%2C457.0857864376269L596.2394322709602%2C457.0857864376269Q594.825218708587%2C458.1715728752538%20593.7394322709602%2C459.5857864376269L593.7394322709602%2C459.5857864376269Q592.6536458333333%2C461%20592.6536458333333%2C462.78295602529465L592.6536458333333%2C476%22%20id%3D%22id_entity-PATIENT_PROFILES-6_entity-PRACTICE_PATIENTS-7_6%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-PATIENT_PROFILES-6_entity-PRACTICE_PATIENTS-7_6%22%20data-points%3D%22W3sieCI6NjMwLjE4MDk4OTU4MzMzMzMsInkiOjI5M30seyJ4Ijo2MzAuMTgwOTg5NTgzMzMzMywieSI6NDU2fSx7IngiOjU5Mi42NTM2NDU4MzMzMzMzLCJ5Ijo0NTZ9LHsieCI6NTkyLjY1MzY0NTgzMzMzMzMsInkiOjQ3Nn1d%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrMoreEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M236.0625%2C293L236.0625%2C346.21704397470535Q236.0625%2C348%20237.1482864376269%2C349.4142135623731L237.14828643762692%2C349.4142135623731Q238.23407287525382%2C350.8284271247462%20239.6482864376269%2C351.9142135623731L239.6482864376269%2C351.9142135623731Q241.0625%2C353%20242.84545602529465%2C353L531.1050648080386%2C353Q532.8880208333333%2C353%20534.3022343957064%2C354.0857864376269L534.3022343957064%2C354.0857864376269Q535.7164479580795%2C355.1715728752538%20536.8022343957064%2C356.5857864376269L536.8022343957064%2C356.5857864376269Q537.8880208333333%2C358%20537.8880208333333%2C359.78295602529465L537.8880208333333%2C476%22%20id%3D%22id_entity-ORGANIZATIONS-2_entity-PRACTICE_PATIENTS-7_7%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-ORGANIZATIONS-2_entity-PRACTICE_PATIENTS-7_7%22%20data-points%3D%22W3sieCI6MjM2LjA2MjUsInkiOjI5M30seyJ4IjoyMzYuMDYyNSwieSI6MzUzfSx7IngiOjUzNy44ODgwMjA4MzMzMzMzLCJ5IjozNTN9LHsieCI6NTM3Ljg4ODAyMDgzMzMzMzMsInkiOjQ3Nn1d%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrMoreEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M537.8880208333333%2C555L537.8880208333333%2C628.2170439747053Q537.8880208333333%2C630%20538.9738072709602%2C631.4142135623731L538.9738072709602%2C631.4142135623731Q540.059593708587%2C632.8284271247462%20541.4738072709602%2C633.9142135623731L541.4738072709602%2C633.9142135623731Q542.8880208333333%2C635%20544.6709768586279%2C635L592.4800648080386%2C635Q594.2630208333333%2C635%20595.6772343957064%2C636.0857864376269L595.6772343957064%2C636.0857864376269Q597.0914479580795%2C637.1715728752538%20598.1772343957064%2C638.5857864376269L598.1772343957064%2C638.5857864376269Q599.2630208333333%2C640%20599.2630208333333%2C641.7829560252947L599.2630208333333%2C718%22%20id%3D%22id_entity-PRACTICE_PATIENTS-7_entity-PATIENT_NOTES-8_8%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-PRACTICE_PATIENTS-7_entity-PATIENT_NOTES-8_8%22%20data-points%3D%22W3sieCI6NTM3Ljg4ODAyMDgzMzMzMzMsInkiOjU1NX0seyJ4Ijo1MzcuODg4MDIwODMzMzMzMywieSI6NjM1fSx7IngiOjU5OS4yNjMwMjA4MzMzMzMzLCJ5Ijo2MzV9LHsieCI6NTk5LjI2MzAyMDgzMzMzMzMsInkiOjcxOH1d%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrMoreEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M565.2708333333333%2C555L565.2708333333333%2C608.2170439747053Q565.2708333333333%2C610%20566.3566197709602%2C611.4142135623731L566.3566197709602%2C611.4142135623731Q567.442406208587%2C612.8284271247462%20568.8566197709602%2C613.9142135623731L568.8566197709602%2C613.9142135623731Q570.2708333333333%2C615%20572.0537893586279%2C615L791.9253773080386%2C615Q793.7083333333333%2C615%20795.1225468957064%2C616.0857864376269L795.1225468957064%2C616.0857864376269Q796.5367604580795%2C617.1715728752538%20797.6225468957064%2C618.5857864376269L797.6225468957064%2C618.5857864376269Q798.7083333333333%2C620%20798.7083333333333%2C621.7829560252947L798.7083333333333%2C718%22%20id%3D%22id_entity-PRACTICE_PATIENTS-7_entity-PATIENT_DOCUMENTS-9_9%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-PRACTICE_PATIENTS-7_entity-PATIENT_DOCUMENTS-9_9%22%20data-points%3D%22W3sieCI6NTY1LjI3MDgzMzMzMzMzMzMsInkiOjU1NX0seyJ4Ijo1NjUuMjcwODMzMzMzMzMzMywieSI6NjE1fSx7IngiOjc5OC43MDgzMzMzMzMzMzMzLCJ5Ijo2MTV9LHsieCI6Nzk4LjcwODMzMzMzMzMzMzMsInkiOjcxOH1d%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrMoreEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M257.078125%2C293L257.078125%2C326.21704397470535Q257.078125%2C328%20258.1639114376269%2C329.4142135623731L258.1639114376269%2C329.4142135623731Q259.2496978752538%2C330.8284271247462%20260.6639114376269%2C331.9142135623731L260.6639114376269%2C331.9142135623731Q262.078125%2C333%20263.86108102529465%2C333L1009.9768095997052%2C333Q1011.7597656249999%2C333%201013.173979187373%2C334.0857864376269L1013.173979187373%2C334.0857864376269Q1014.5881927497461%2C335.1715728752538%201015.673979187373%2C336.5857864376269L1015.673979187373%2C336.5857864376269Q1016.7597656249999%2C338%201016.7597656249999%2C339.78295602529465L1016.7597656249999%2C424.5L1016.7597656249999%2C666.5L1016.7597656249999%2C693L1016.7597656249999%2C695.5Q1016.7597656249999%2C698%201019.2597656249999%2C698L1021.7597656249999%2C698L1018.6432291666666%2C698L1021.1432291666666%2C698Q1023.6432291666666%2C698%201023.6432291666666%2C700.5L1023.6432291666666%2C703L1023.6432291666666%2C718%22%20id%3D%22id_entity-ORGANIZATIONS-2_entity-APPOINTMENTS-10_10%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-ORGANIZATIONS-2_entity-APPOINTMENTS-10_10%22%20data-points%3D%22W3sieCI6MjU3LjA3ODEyNSwieSI6MjkzfSx7IngiOjI1Ny4wNzgxMjUsInkiOjMzM30seyJ4IjoxMDE2Ljc1OTc2NTYyNDk5OTksInkiOjMzM30seyJ4IjoxMDE2Ljc1OTc2NTYyNDk5OTksInkiOjQyNC41fSx7IngiOjEwMTYuNzU5NzY1NjI0OTk5OSwieSI6NjY2LjV9LHsieCI6MTAxNi43NTk3NjU2MjQ5OTk5LCJ5Ijo2OTh9LHsieCI6MTAyMy42NDMyMjkxNjY2NjY2LCJ5Ijo2OTh9LHsieCI6MTAyMy42NDMyMjkxNjY2NjY2LCJ5Ijo3MTh9XQ%3D%3D%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrMoreEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M592.6536458333333%2C555L592.6536458333333%2C588.2170439747053Q592.6536458333333%2C590%20593.7394322709602%2C591.4142135623731L593.7394322709602%2C591.4142135623731Q594.825218708587%2C592.8284271247462%20596.2394322709602%2C593.9142135623731L596.2394322709602%2C593.9142135623731Q597.6536458333333%2C595%20599.4366018586279%2C595L969.3811064747052%2C595Q971.1640624999999%2C595%20972.578276062373%2C596.0857864376269L972.578276062373%2C596.0857864376269Q973.9924896247461%2C597.1715728752538%20975.078276062373%2C598.5857864376269L975.078276062373%2C598.5857864376269Q976.1640624999999%2C600%20976.1640624999999%2C601.7829560252947L976.1640624999999%2C718%22%20id%3D%22id_entity-PRACTICE_PATIENTS-7_entity-APPOINTMENTS-10_11%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-PRACTICE_PATIENTS-7_entity-APPOINTMENTS-10_11%22%20data-points%3D%22W3sieCI6NTkyLjY1MzY0NTgzMzMzMzMsInkiOjU1NX0seyJ4Ijo1OTIuNjUzNjQ1ODMzMzMzMywieSI6NTk1fSx7IngiOjk3Ni4xNjQwNjI0OTk5OTk5LCJ5Ijo1OTV9LHsieCI6OTc2LjE2NDA2MjQ5OTk5OTksInkiOjcxOH1d%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrMoreEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M976.1640624999999%2C797L976.1640624999999%2C900%22%20id%3D%22id_entity-APPOINTMENTS-10_entity-APPOINTMENT_PREFERENCES-11_12%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-APPOINTMENTS-10_entity-APPOINTMENT_PREFERENCES-11_12%22%20data-points%3D%22W3sieCI6OTc2LjE2NDA2MjQ5OTk5OTksInkiOjc5N30seyJ4Ijo5NzYuMTY0MDYyNDk5OTk5OSwieSI6OTAwfV0%3D%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrMoreEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M1023.6432291666666%2C797L1023.6432291666666%2C810.2170439747053Q1023.6432291666666%2C812%201024.7290156042934%2C813.4142135623731L1024.7290156042934%2C813.4142135623731Q1025.8148020419203%2C814.8284271247462%201027.2290156042934%2C815.9142135623731L1027.2290156042934%2C815.9142135623731Q1028.6432291666665%2C817%201030.4261851919612%2C817L1171.7300648080386%2C817Q1173.5130208333333%2C817%201174.9272343957064%2C818.0857864376269L1174.9272343957064%2C818.0857864376269Q1176.3414479580795%2C819.1715728752538%201177.4272343957064%2C820.5857864376269L1177.4272343957064%2C820.5857864376269Q1178.5130208333333%2C822%201178.5130208333333%2C823.7829560252947L1178.5130208333333%2C900%22%20id%3D%22id_entity-APPOINTMENTS-10_entity-CONSULTATIONS-12_13%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-APPOINTMENTS-10_entity-CONSULTATIONS-12_13%22%20data-points%3D%22W3sieCI6MTAyMy42NDMyMjkxNjY2NjY2LCJ5Ijo3OTd9LHsieCI6MTAyMy42NDMyMjkxNjY2NjY2LCJ5Ijo4MTd9LHsieCI6MTE3OC41MTMwMjA4MzMzMzMzLCJ5Ijo4MTd9LHsieCI6MTE3OC41MTMwMjA4MzMzMzMzLCJ5Ijo5MDB9XQ%3D%3D%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrOneEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M620.0364583333333%2C555L620.0364583333333%2C568.2170439747053Q620.0364583333333%2C570%20621.1222447709602%2C571.4142135623731L621.1222447709602%2C571.4142135623731Q622.208031208587%2C572.8284271247462%20623.6222447709602%2C573.9142135623731L623.6222447709602%2C573.9142135623731Q625.0364583333333%2C575%20626.8194143586279%2C575L1222.0581898080386%2C575Q1223.8411458333333%2C575%201225.2553593957064%2C576.0857864376269L1225.2553593957064%2C576.0857864376269Q1226.6695729580795%2C577.1715728752538%201227.7553593957064%2C578.5857864376269L1227.7553593957064%2C578.5857864376269Q1228.8411458333333%2C580%201228.8411458333333%2C581.7829560252947L1228.8411458333333%2C666.5L1228.8411458333333%2C848.5L1228.8411458333333%2C879.1588541666667Q1228.8411458333333%2C880%201228%2C880L1228%2C880Q1227.1588541666667%2C880%201227.1588541666667%2C880.8411458333333L1227.1588541666667%2C900%22%20id%3D%22id_entity-PRACTICE_PATIENTS-7_entity-CONSULTATIONS-12_14%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-PRACTICE_PATIENTS-7_entity-CONSULTATIONS-12_14%22%20data-points%3D%22W3sieCI6NjIwLjAzNjQ1ODMzMzMzMzMsInkiOjU1NX0seyJ4Ijo2MjAuMDM2NDU4MzMzMzMzMywieSI6NTc1fSx7IngiOjEyMjguODQxMTQ1ODMzMzMzMywieSI6NTc1fSx7IngiOjEyMjguODQxMTQ1ODMzMzMzMywieSI6NjY2LjV9LHsieCI6MTIyOC44NDExNDU4MzMzMzMzLCJ5Ijo4NDguNX0seyJ4IjoxMjI4Ljg0MTE0NTgzMzMzMzMsInkiOjg4MH0seyJ4IjoxMjI3LjE1ODg1NDE2NjY2NjcsInkiOjg4MH0seyJ4IjoxMjI3LjE1ODg1NDE2NjY2NjcsInkiOjkwMH1d%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrMoreEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M1178.5130208333333%2C979L1178.5130208333333%2C1082%22%20id%3D%22id_entity-CONSULTATIONS-12_entity-CONSULTATION_SUMMARIES-13_15%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-CONSULTATIONS-12_entity-CONSULTATION_SUMMARIES-13_15%22%20data-points%3D%22W3sieCI6MTE3OC41MTMwMjA4MzMzMzMzLCJ5Ijo5Nzl9LHsieCI6MTE3OC41MTMwMjA4MzMzMzMzLCJ5IjoxMDgyfV0%3D%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrOneEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M1227.1588541666667%2C979L1227.1588541666667%2C992.2170439747053Q1227.1588541666667%2C994%201228.2446406042936%2C995.4142135623731L1228.2446406042936%2C995.4142135623731Q1229.3304270419205%2C996.8284271247462%201230.7446406042936%2C997.9142135623731L1230.7446406042936%2C997.9142135623731Q1232.1588541666667%2C999%201233.9418101919614%2C999L1436.6128773080386%2C999Q1438.3958333333333%2C999%201439.8100468957064%2C1000.0857864376269L1439.8100468957064%2C1000.0857864376269Q1441.2242604580795%2C1001.1715728752538%201442.3100468957064%2C1002.5857864376269L1442.3100468957064%2C1002.5857864376269Q1443.3958333333333%2C1004%201443.3958333333333%2C1005.7829560252947L1443.3958333333333%2C1082%22%20id%3D%22id_entity-CONSULTATIONS-12_entity-CONSULTATION_DOCUMENTS-14_16%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-CONSULTATIONS-12_entity-CONSULTATION_DOCUMENTS-14_16%22%20data-points%3D%22W3sieCI6MTIyNy4xNTg4NTQxNjY2NjY3LCJ5Ijo5Nzl9LHsieCI6MTIyNy4xNTg4NTQxNjY2NjY3LCJ5Ijo5OTl9LHsieCI6MTQ0My4zOTU4MzMzMzMzMzMzLCJ5Ijo5OTl9LHsieCI6MTQ0My4zOTU4MzMzMzMzMzMzLCJ5IjoxMDgyfV0%3D%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrMoreEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M215.046875%2C293L215.046875%2C366.21704397470535Q215.046875%2C368%20216.1326614376269%2C369.4142135623731L216.13266143762692%2C369.4142135623731Q217.21844787525382%2C370.8284271247462%20218.6326614376269%2C371.9142135623731L218.6326614376269%2C371.9142135623731Q220.046875%2C373%20221.82983102529465%2C373L416.32381480803866%2C373Q418.1067708333333%2C373%20419.5209843957064%2C374.0857864376269L419.5209843957064%2C374.0857864376269Q420.9351979580795%2C375.1715728752538%20422.0209843957064%2C376.5857864376269L422.0209843957064%2C376.5857864376269Q423.1067708333333%2C378%20423.1067708333333%2C379.78295602529465L423.1067708333333%2C424.5L423.1067708333333%2C666.5L423.1067708333333%2C718%22%20id%3D%22id_entity-ORGANIZATIONS-2_entity-INVOICES-15_17%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-ORGANIZATIONS-2_entity-INVOICES-15_17%22%20data-points%3D%22W3sieCI6MjE1LjA0Njg3NSwieSI6MjkzfSx7IngiOjIxNS4wNDY4NzUsInkiOjM3M30seyJ4Ijo0MjMuMTA2NzcwODMzMzMzMywieSI6MzczfSx7IngiOjQyMy4xMDY3NzA4MzMzMzMzLCJ5Ijo0MjQuNX0seyJ4Ijo0MjMuMTA2NzcwODMzMzMzMywieSI6NjY2LjV9LHsieCI6NDIzLjEwNjc3MDgzMzMzMzMsInkiOjcxOH1d%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrMoreEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M510.50520833333326%2C555L510.5052083333333%2C690.9289321881346Q510.5052083333333%2C698%20503.43414052146784%2C698L463.23347685862797%2C698Q461.4505208333333%2C698%20460.0363072709602%2C699.0857864376269L460.0363072709602%2C699.0857864376269Q458.6220937085871%2C700.1715728752538%20457.5363072709602%2C701.5857864376269L457.5363072709602%2C701.5857864376269Q456.4505208333333%2C703%20456.4505208333333%2C704.7829560252947L456.4505208333333%2C718%22%20id%3D%22id_entity-PRACTICE_PATIENTS-7_entity-INVOICES-15_18%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-PRACTICE_PATIENTS-7_entity-INVOICES-15_18%22%20data-points%3D%22W3sieCI6NTEwLjUwNTIwODMzMzMzMzI2LCJ5Ijo1NTV9LHsieCI6NTEwLjUwNTIwODMzMzMzMzMsInkiOjY5OH0seyJ4Ijo0NTYuNDUwNTIwODMzMzMzMywieSI6Njk4fSx7IngiOjQ1Ni40NTA1MjA4MzMzMzMzLCJ5Ijo3MTh9XQ%3D%3D%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrMoreEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M456.4505208333333%2C797L456.4505208333333%2C810.2170439747053Q456.4505208333333%2C812%20457.5363072709602%2C813.4142135623731L457.5363072709602%2C813.4142135623731Q458.6220937085871%2C814.8284271247462%20460.0363072709602%2C815.9142135623731L460.0363072709602%2C815.9142135623731Q461.4505208333333%2C817%20463.23347685862797%2C817L578.2613148080386%2C817Q580.0442708333333%2C817%20581.4584843957064%2C818.0857864376269L581.4584843957064%2C818.0857864376269Q582.8726979580795%2C819.1715728752538%20583.9584843957064%2C820.5857864376269L583.9584843957064%2C820.5857864376269Q585.0442708333333%2C822%20585.0442708333333%2C823.7829560252947L585.0442708333333%2C900%22%20id%3D%22id_entity-INVOICES-15_entity-INVOICE_ITEMS-16_19%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-INVOICES-15_entity-INVOICE_ITEMS-16_19%22%20data-points%3D%22W3sieCI6NDU2LjQ1MDUyMDgzMzMzMzMsInkiOjc5N30seyJ4Ijo0NTYuNDUwNTIwODMzMzMzMywieSI6ODE3fSx7IngiOjU4NS4wNDQyNzA4MzMzMzMzLCJ5Ijo4MTd9LHsieCI6NTg1LjA0NDI3MDgzMzMzMzMsInkiOjkwMH1d%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrMoreEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M423.1067708333333%2C797L423.1067708333333%2C900%22%20id%3D%22id_entity-INVOICES-15_entity-PAYMENTS-17_20%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-INVOICES-15_entity-PAYMENTS-17_20%22%20data-points%3D%22W3sieCI6NDIzLjEwNjc3MDgzMzMzMzMsInkiOjc5N30seyJ4Ijo0MjMuMTA2NzcwODMzMzMzMywieSI6OTAwfV0%3D%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrMoreEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M194.03124999999997%2C293L194.03125%2C385.9289321881345Q194.03125%2C393%20201.10231781186548%2C393L263.28475230803866%2C393Q265.0677083333333%2C393%20266.4819218957064%2C394.0857864376269L266.4819218957064%2C394.0857864376269Q267.8961354580795%2C395.1715728752538%20268.9819218957064%2C396.5857864376269L268.9819218957064%2C396.5857864376269Q270.0677083333333%2C398%20270.0677083333333%2C399.78295602529465L270.0677083333333%2C476%22%20id%3D%22id_entity-ORGANIZATIONS-2_entity-PUBLIC_PROFILES-18_21%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-ORGANIZATIONS-2_entity-PUBLIC_PROFILES-18_21%22%20data-points%3D%22W3sieCI6MTk0LjAzMTI0OTk5OTk5OTk3LCJ5IjoyOTN9LHsieCI6MTk0LjAzMTI1LCJ5IjozOTN9LHsieCI6MjcwLjA2NzcwODMzMzMzMzMsInkiOjM5M30seyJ4IjoyNzAuMDY3NzA4MzMzMzMzMywieSI6NDc2fV0%3D%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrMoreEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M270.0677083333333%2C555L270.0677083333333%2C718%22%20id%3D%22id_entity-PUBLIC_PROFILES-18_entity-PROFILE_SECTIONS-19_22%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-PUBLIC_PROFILES-18_entity-PROFILE_SECTIONS-19_22%22%20data-points%3D%22W3sieCI6MjcwLjA2NzcwODMzMzMzMzMsInkiOjU1NX0seyJ4IjoyNzAuMDY3NzA4MzMzMzMzMywieSI6NzE4fV0%3D%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrMoreEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M173.015625%2C293L173.015625%2C449.21704397470535Q173.015625%2C451%20171.9298385623731%2C452.4142135623731L171.92983856237308%2C452.4142135623731Q170.84405212474618%2C453.8284271247462%20169.4298385623731%2C454.9142135623731L169.4298385623731%2C454.9142135623731Q168.015625%2C456%20166.23266897470535%2C456L115.66837269196132%2C456Q113.88541666666667%2C456%20112.47120310429358%2C457.0857864376269L112.47120310429358%2C457.0857864376269Q111.05698954192049%2C458.1715728752538%20109.9712031042936%2C459.5857864376269L109.97120310429358%2C459.5857864376269Q108.88541666666667%2C461%20108.88541666666667%2C462.78295602529465L108.88541666666667%2C476%22%20id%3D%22id_entity-ORGANIZATIONS-2_entity-SUBSCRIPTIONS-20_23%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-ORGANIZATIONS-2_entity-SUBSCRIPTIONS-20_23%22%20data-points%3D%22W3sieCI6MTczLjAxNTYyNSwieSI6MjkzfSx7IngiOjE3My4wMTU2MjUsInkiOjQ1Nn0seyJ4IjoxMDguODg1NDE2NjY2NjY2NjcsInkiOjQ1Nn0seyJ4IjoxMDguODg1NDE2NjY2NjY2NjcsInkiOjQ3Nn1d%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrMoreEnd\)%22%3E%3C%2Fpath%3E%3Cpath%20d%3D%22M62%2C293L62%2C476%22%20id%3D%22id_entity-PLANS-21_entity-SUBSCRIPTIONS-20_24%22%20class%3D%22edge-thickness-normal%20edge-pattern-solid%20relationshipLine%22%20style%3D%22undefined%3B%3B%3Bundefined%22%20data-edge%3D%22true%22%20data-et%3D%22edge%22%20data-id%3D%22id_entity-PLANS-21_entity-SUBSCRIPTIONS-20_24%22%20data-points%3D%22W3sieCI6NjIsInkiOjI5M30seyJ4Ijo2MiwieSI6NDc2fV0%3D%22%20marker-start%3D%22url\(%23mermaid-_r_1vi__er-onlyOneStart\)%22%20marker-end%3D%22url\(%23mermaid-_r_1vi__er-zeroOrMoreEnd\)%22%3E%3C%2Fpath%3E%3C%2Fg%3E%3Cstyle%3E%23mermaid-_r_1vi_%7Bfont-family%3A%22-apple-system%22%2C%22BlinkMacSystemFont%22%2C%22Segoe%20UI%22%2C%22Roboto%22%2C%22Oxygen%22%2C%22Ubuntu%22%2C%22Cantarell%22%2C%22Helvetica%20Neue%22%2C%22Arial%22%2C%22sans-serif%22%3Bfont-size%3A14px%3Bfill%3Argb\(255%2C%20255%2C%20255\)%3B%7D%40keyframes%20edge-animation-frame%7Bfrom%7Bstroke-dashoffset%3A0%3B%7D%7D%40keyframes%20dash%7Bto%7Bstroke-dashoffset%3A0%3B%7D%7D%23mermaid-_r_1vi_%20.edge-animation-slow%7Bstroke-dasharray%3A9%2C5!important%3Bstroke-dashoffset%3A900%3Banimation%3Adash%2050s%20linear%20infinite%3Bstroke-linecap%3Around%3B%7D%23mermaid-_r_1vi_%20.edge-animation-fast%7Bstroke-dasharray%3A9%2C5!important%3Bstroke-dashoffset%3A900%3Banimation%3Adash%2020s%20linear%20infinite%3Bstroke-linecap%3Around%3B%7D%23mermaid-_r_1vi_%20.error-icon%7Bfill%3Argb\(33%2C%2033%2C%2033\)%3B%7D%23mermaid-_r_1vi_%20.error-text%7Bfill%3Argb\(255%2C%20255%2C%20255\)%3Bstroke%3Argb\(255%2C%20255%2C%20255\)%3B%7D%23mermaid-_r_1vi_%20.edge-thickness-normal%7Bstroke-width%3A1px%3B%7D%23mermaid-_r_1vi_%20.edge-thickness-thick%7Bstroke-width%3A3.5px%3B%7D%23mermaid-_r_1vi_%20.edge-pattern-solid%7Bstroke-dasharray%3A0%3B%7D%23mermaid-_r_1vi_%20.edge-thickness-invisible%7Bstroke-width%3A0%3Bfill%3Anone%3B%7D%23mermaid-_r_1vi_%20.edge-pattern-dashed%7Bstroke-dasharray%3A3%3B%7D%23mermaid-_r_1vi_%20.edge-pattern-dotted%7Bstroke-dasharray%3A2%3B%7D%23mermaid-_r_1vi_%20.marker%7Bfill%3Argb\(205%2C%20205%2C%20205\)%3Bstroke%3Argb\(205%2C%20205%2C%20205\)%3B%7D%23mermaid-_r_1vi_%20.marker.cross%7Bstroke%3Argb\(205%2C%20205%2C%20205\)%3B%7D%23mermaid-_r_1vi_%20svg%7Bfont-family%3A%22-apple-system%22%2C%22BlinkMacSystemFont%22%2C%22Segoe%20UI%22%2C%22Roboto%22%2C%22Oxygen%22%2C%22Ubuntu%22%2C%22Cantarell%22%2C%22Helvetica%20Neue%22%2C%22Arial%22%2C%22sans-serif%22%3Bfont-size%3A14px%3B%7D%23mermaid-_r_1vi_%20p%7Bmargin%3A0%3B%7D%23mermaid-_r_1vi_%20.entityBox%7Bfill%3Argb\(9%2C%2023%2C%2044\)%3Bstroke%3Argb\(31%2C%2078%2C%20148\)%3B%7D%23mermaid-_r_1vi_%20.relationshipLabelBox%7Bfill%3Argb\(33%2C%2033%2C%2033\)%3Bopacity%3A0.7%3Bbackground-color%3Argb\(33%2C%2033%2C%2033\)%3B%7D%23mermaid-_r_1vi_%20.relationshipLabelBox%20rect%7Bopacity%3A0.5%3B%7D%23mermaid-_r_1vi_%20.labelBkg%7Bbackground-color%3Argba\(33%2C%2033%2C%2033%2C%200.5\)%3B%7D%23mermaid-_r_1vi_%20.edgeLabel%20.label%7Bfill%3Argb\(31%2C%2078%2C%20148\)%3Bfont-size%3A14px%3B%7D%23mermaid-_r_1vi_%20.label%7Bfont-family%3A%22-apple-system%22%2C%22BlinkMacSystemFont%22%2C%22Segoe%20UI%22%2C%22Roboto%22%2C%22Oxygen%22%2C%22Ubuntu%22%2C%22Cantarell%22%2C%22Helvetica%20Neue%22%2C%22Arial%22%2C%22sans-serif%22%3Bcolor%3Argb\(255%2C%20255%2C%20255\)%3B%7D%23mermaid-_r_1vi_%20.edge-pattern-dashed%7Bstroke-dasharray%3A8%2C8%3B%7D%23mermaid-_r_1vi_%20.node%20rect%2C%23mermaid-_r_1vi_%20.node%20circle%2C%23mermaid-_r_1vi_%20.node%20ellipse%2C%23mermaid-_r_1vi_%20.node%20polygon%7Bfill%3Argb\(9%2C%2023%2C%2044\)%3Bstroke%3Argb\(31%2C%2078%2C%20148\)%3Bstroke-width%3A1px%3B%7D%23mermaid-_r_1vi_%20.relationshipLine%7Bstroke%3Argb\(205%2C%20205%2C%20205\)%3Bstroke-width%3A1%3Bfill%3Anone%3B%7D%23mermaid-_r_1vi_%20.marker%7Bfill%3Anone!important%3Bstroke%3Argb\(205%2C%20205%2C%20205\)!important%3Bstroke-width%3A1%3B%7D%23mermaid-_r_1vi_%20.node%7Bcolor-scheme%3Adark%3B%7D%23mermaid-_r_1vi_%20%3Aroot%7B--mermaid-font-family%3A%22-apple-system%22%2C%22BlinkMacSystemFont%22%2C%22Segoe%20UI%22%2C%22Roboto%22%2C%22Oxygen%22%2C%22Ubuntu%22%2C%22Cantarell%22%2C%22Helvetica%20Neue%22%2C%22Arial%22%2C%22sans-serif%22%3B%7D%3C%2Fstyle%3E%3Cg%3E%3Cdefs%3E%3Cmarker%20id%3D%22mermaid-_r_1vi__er-onlyOneStart%22%20class%3D%22marker%20onlyOne%20er%22%20refX%3D%220%22%20refY%3D%229%22%20markerWidth%3D%2218%22%20markerHeight%3D%2218%22%20orient%3D%22auto%22%3E%3Cpath%20d%3D%22M9%2C0%20L9%2C18%20M15%2C0%20L15%2C18%22%3E%3C%2Fpath%3E%3C%2Fmarker%3E%3C%2Fdefs%3E%3Cdefs%3E%3Cmarker%20id%3D%22mermaid-_r_1vi__er-onlyOneEnd%22%20class%3D%22marker%20onlyOne%20er%22%20refX%3D%2218%22%20refY%3D%229%22%20markerWidth%3D%2218%22%20markerHeight%3D%2218%22%20orient%3D%22auto%22%3E%3Cpath%20d%3D%22M3%2C0%20L3%2C18%20M9%2C0%20L9%2C18%22%3E%3C%2Fpath%3E%3C%2Fmarker%3E%3C%2Fdefs%3E%3Cdefs%3E%3Cmarker%20id%3D%22mermaid-_r_1vi__er-zeroOrOneStart%22%20class%3D%22marker%20zeroOrOne%20er%22%20refX%3D%220%22%20refY%3D%229%22%20markerWidth%3D%2230%22%20markerHeight%3D%2218%22%20orient%3D%22auto%22%3E%3Ccircle%20fill%3D%22white%22%20cx%3D%2221%22%20cy%3D%229%22%20r%3D%226%22%3E%3C%2Fcircle%3E%3Cpath%20d%3D%22M9%2C0%20L9%2C18%22%3E%3C%2Fpath%3E%3C%2Fmarker%3E%3C%2Fdefs%3E%3Cdefs%3E%3Cmarker%20id%3D%22mermaid-_r_1vi__er-zeroOrOneEnd%22%20class%3D%22marker%20zeroOrOne%20er%22%20refX%3D%2230%22%20refY%3D%229%22%20markerWidth%3D%2230%22%20markerHeight%3D%2218%22%20orient%3D%22auto%22%3E%3Ccircle%20fill%3D%22white%22%20cx%3D%229%22%20cy%3D%229%22%20r%3D%226%22%3E%3C%2Fcircle%3E%3Cpath%20d%3D%22M21%2C0%20L21%2C18%22%3E%3C%2Fpath%3E%3C%2Fmarker%3E%3C%2Fdefs%3E%3Cdefs%3E%3Cmarker%20id%3D%22mermaid-_r_1vi__er-oneOrMoreStart%22%20class%3D%22marker%20oneOrMore%20er%22%20refX%3D%2218%22%20refY%3D%2218%22%20markerWidth%3D%2245%22%20markerHeight%3D%2236%22%20orient%3D%22auto%22%3E%3Cpath%20d%3D%22M0%2C18%20Q%2018%2C0%2036%2C18%20Q%2018%2C36%200%2C18%20M42%2C9%20L42%2C27%22%3E%3C%2Fpath%3E%3C%2Fmarker%3E%3C%2Fdefs%3E%3Cdefs%3E%3Cmarker%20id%3D%22mermaid-_r_1vi__er-oneOrMoreEnd%22%20class%3D%22marker%20oneOrMore%20er%22%20refX%3D%2227%22%20refY%3D%2218%22%20markerWidth%3D%2245%22%20markerHeight%3D%2236%22%20orient%3D%22auto%22%3E%3Cpath%20d%3D%22M3%2C9%20L3%2C27%20M9%2C18%20Q27%2C0%2045%2C18%20Q27%2C36%209%2C18%22%3E%3C%2Fpath%3E%3C%2Fmarker%3E%3C%2Fdefs%3E%3Cdefs%3E%3Cmarker%20id%3D%22mermaid-_r_1vi__er-zeroOrMoreStart%22%20class%3D%22marker%20zeroOrMore%20er%22%20refX%3D%2218%22%20refY%3D%2218%22%20markerWidth%3D%2257%22%20markerHeight%3D%2236%22%20orient%3D%22auto%22%3E%3Ccircle%20fill%3D%22white%22%20cx%3D%2248%22%20cy%3D%2218%22%20r%3D%226%22%3E%3C%2Fcircle%3E%3Cpath%20d%3D%22M0%2C18%20Q18%2C0%2036%2C18%20Q18%2C36%200%2C18%22%3E%3C%2Fpath%3E%3C%2Fmarker%3E%3C%2Fdefs%3E%3Cdefs%3E%3Cmarker%20id%3D%22mermaid-_r_1vi__er-zeroOrMoreEnd%22%20class%3D%22marker%20zeroOrMore%20er%22%20refX%3D%2239%22%20refY%3D%2218%22%20markerWidth%3D%2257%22%20markerHeight%3D%2236%22%20orient%3D%22auto%22%3E%3Ccircle%20fill%3D%22white%22%20cx%3D%229%22%20cy%3D%2218%22%20r%3D%226%22%3E%3C%2Fcircle%3E%3Cpath%20d%3D%22M21%2C18%20Q39%2C0%2057%2C18%20Q39%2C36%2021%2C18%22%3E%3C%2Fpath%3E%3C%2Fmarker%3E%3C%2Fdefs%3E%3C%2Fg%3E%3Cg%20class%3D%22subgraphs%22%3E%3C%2Fg%3E%3Cg%20class%3D%22nodes%22%3E%3Cg%20class%3D%22node%20default%22%20id%3D%22entity-USERS-0%22%20transform%3D%22translate\(655.1809895833333%2C%2051.5\)%22%3E%3Crect%20class%3D%22basic%20label-container%22%20style%3D%22%22%20x%3D%22-50%22%20y%3D%22-39.5%22%20width%3D%22100%22%20height%3D%2279%22%3E%3C%2Frect%3E%3Cg%20class%3D%22label%22%20style%3D%22%22%20transform%3D%22translate\(0%2C%20-9.5\)%22%3E%3Crect%3E%3C%2Frect%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22stroke%3A%20none%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%20transform%3D%22translate\(-19.9765625%2C%200\)%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3EUSERS%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22node%20default%22%20id%3D%22entity-ORGANIZATION_MEMBERS-1%22%20transform%3D%22translate\(1190.865234375%2C%20515.5\)%22%3E%3Crect%20class%3D%22basic%20label-container%22%20style%3D%22%22%20x%3D%22-104.3125%22%20y%3D%22-39.5%22%20width%3D%22208.625%22%20height%3D%2279%22%3E%3C%2Frect%3E%3Cg%20class%3D%22label%22%20style%3D%22%22%20transform%3D%22translate\(0%2C%20-9.5\)%22%3E%3Crect%3E%3C%2Frect%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22stroke%3A%20none%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%20transform%3D%22translate\(-84.3125%2C%200\)%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3EORGANIZATION_MEMBERS%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22node%20default%22%20id%3D%22entity-ORGANIZATIONS-2%22%20transform%3D%22translate\(225.5546875%2C%20253.5\)%22%3E%3Crect%20class%3D%22basic%20label-container%22%20style%3D%22%22%20x%3D%22-73.5546875%22%20y%3D%22-39.5%22%20width%3D%22147.109375%22%20height%3D%2279%22%3E%3C%2Frect%3E%3Cg%20class%3D%22label%22%20style%3D%22%22%20transform%3D%22translate\(0%2C%20-9.5\)%22%3E%3Crect%3E%3C%2Frect%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22stroke%3A%20none%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%20transform%3D%22translate\(-53.5546875%2C%200\)%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3EORGANIZATIONS%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22node%20default%22%20id%3D%22entity-DOCTOR_PROFILES-3%22%20transform%3D%22translate\(1393.6673177083333%2C%20253.5\)%22%3E%3Crect%20class%3D%22basic%20label-container%22%20style%3D%22%22%20x%3D%22-79.390625%22%20y%3D%22-39.5%22%20width%3D%22158.78125%22%20height%3D%2279%22%3E%3C%2Frect%3E%3Cg%20class%3D%22label%22%20style%3D%22%22%20transform%3D%22translate\(0%2C%20-9.5\)%22%3E%3Crect%3E%3C%2Frect%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22stroke%3A%20none%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%20transform%3D%22translate\(-59.390625%2C%200\)%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3EDOCTOR_PROFILES%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22node%20default%22%20id%3D%22entity-DOCTOR_SPECIALTIES-4%22%20transform%3D%22translate\(1422.912109375%2C%20515.5\)%22%3E%3Crect%20class%3D%22basic%20label-container%22%20style%3D%22%22%20x%3D%22-87.734375%22%20y%3D%22-39.5%22%20width%3D%22175.46875%22%20height%3D%2279%22%3E%3C%2Frect%3E%3Cg%20class%3D%22label%22%20style%3D%22%22%20transform%3D%22translate\(0%2C%20-9.5\)%22%3E%3Crect%3E%3C%2Frect%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22stroke%3A%20none%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%20transform%3D%22translate\(-67.734375%2C%200\)%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3EDOCTOR_SPECIALTIES%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22node%20default%22%20id%3D%22entity-SPECIALTIES-5%22%20transform%3D%22translate\(1570.5579427083333%2C%20253.5\)%22%3E%3Crect%20class%3D%22basic%20label-container%22%20style%3D%22%22%20x%3D%22-57.5%22%20y%3D%22-39.5%22%20width%3D%22115%22%20height%3D%2279%22%3E%3C%2Frect%3E%3Cg%20class%3D%22label%22%20style%3D%22%22%20transform%3D%22translate\(0%2C%20-9.5\)%22%3E%3Crect%3E%3C%2Frect%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22stroke%3A%20none%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%20transform%3D%22translate\(-37.5%2C%200\)%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3ESPECIALTIES%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22node%20default%22%20id%3D%22entity-PATIENT_PROFILES-6%22%20transform%3D%22translate\(630.1809895833333%2C%20253.5\)%22%3E%3Crect%20class%3D%22basic%20label-container%22%20style%3D%22%22%20x%3D%22-77.4921875%22%20y%3D%22-39.5%22%20width%3D%22154.984375%22%20height%3D%2279%22%3E%3C%2Frect%3E%3Cg%20class%3D%22label%22%20style%3D%22%22%20transform%3D%22translate\(0%2C%20-9.5\)%22%3E%3Crect%3E%3C%2Frect%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22stroke%3A%20none%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%20transform%3D%22translate\(-57.4921875%2C%200\)%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3EPATIENT_PROFILES%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22node%20default%22%20id%3D%22entity-PRACTICE_PATIENTS-7%22%20transform%3D%22translate\(565.2708333333333%2C%20515.5\)%22%3E%3Crect%20class%3D%22basic%20label-container%22%20style%3D%22%22%20x%3D%22-82.1484375%22%20y%3D%22-39.5%22%20width%3D%22164.296875%22%20height%3D%2279%22%3E%3C%2Frect%3E%3Cg%20class%3D%22label%22%20style%3D%22%22%20transform%3D%22translate\(0%2C%20-9.5\)%22%3E%3Crect%3E%3C%2Frect%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22stroke%3A%20none%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%20transform%3D%22translate\(-62.1484375%2C%200\)%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3EPRACTICE_PATIENTS%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22node%20default%22%20id%3D%22entity-PATIENT_NOTES-8%22%20transform%3D%22translate\(599.2630208333333%2C%20757.5\)%22%3E%3Crect%20class%3D%22basic%20label-container%22%20style%3D%22%22%20x%3D%22-69.46875%22%20y%3D%22-39.5%22%20width%3D%22138.9375%22%20height%3D%2279%22%3E%3C%2Frect%3E%3Cg%20class%3D%22label%22%20style%3D%22%22%20transform%3D%22translate\(0%2C%20-9.5\)%22%3E%3Crect%3E%3C%2Frect%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22stroke%3A%20none%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%20transform%3D%22translate\(-49.46875%2C%200\)%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3EPATIENT_NOTES%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22node%20default%22%20id%3D%22entity-PATIENT_DOCUMENTS-9%22%20transform%3D%22translate\(798.7083333333333%2C%20757.5\)%22%3E%3Crect%20class%3D%22basic%20label-container%22%20style%3D%22%22%20x%3D%22-89.9765625%22%20y%3D%22-39.5%22%20width%3D%22179.953125%22%20height%3D%2279%22%3E%3C%2Frect%3E%3Cg%20class%3D%22label%22%20style%3D%22%22%20transform%3D%22translate\(0%2C%20-9.5\)%22%3E%3Crect%3E%3C%2Frect%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22stroke%3A%20none%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%20transform%3D%22translate\(-69.9765625%2C%200\)%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3EPATIENT_DOCUMENTS%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22node%20default%22%20id%3D%22entity-APPOINTMENTS-10%22%20transform%3D%22translate\(999.9036458333333%2C%20757.5\)%22%3E%3Crect%20class%3D%22basic%20label-container%22%20style%3D%22%22%20x%3D%22-71.21875%22%20y%3D%22-39.5%22%20width%3D%22142.4375%22%20height%3D%2279%22%3E%3C%2Frect%3E%3Cg%20class%3D%22label%22%20style%3D%22%22%20transform%3D%22translate\(0%2C%20-9.5\)%22%3E%3Crect%3E%3C%2Frect%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22stroke%3A%20none%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%20transform%3D%22translate\(-51.21875%2C%200\)%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3EAPPOINTMENTS%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22node%20default%22%20id%3D%22entity-APPOINTMENT_PREFERENCES-11%22%20transform%3D%22translate\(976.1640624999999%2C%20939.5\)%22%3E%3Crect%20class%3D%22basic%20label-container%22%20style%3D%22%22%20x%3D%22-113.703125%22%20y%3D%22-39.5%22%20width%3D%22227.40625%22%20height%3D%2279%22%3E%3C%2Frect%3E%3Cg%20class%3D%22label%22%20style%3D%22%22%20transform%3D%22translate\(0%2C%20-9.5\)%22%3E%3Crect%3E%3C%2Frect%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22stroke%3A%20none%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%20transform%3D%22translate\(-93.703125%2C%200\)%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3EAPPOINTMENT_PREFERENCES%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22node%20default%22%20id%3D%22entity-CONSULTATIONS-12%22%20transform%3D%22translate\(1202.8359375%2C%20939.5\)%22%3E%3Crect%20class%3D%22basic%20label-container%22%20style%3D%22%22%20x%3D%22-72.96875%22%20y%3D%22-39.5%22%20width%3D%22145.9375%22%20height%3D%2279%22%3E%3C%2Frect%3E%3Cg%20class%3D%22label%22%20style%3D%22%22%20transform%3D%22translate\(0%2C%20-9.5\)%22%3E%3Crect%3E%3C%2Frect%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22stroke%3A%20none%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%20transform%3D%22translate\(-52.96875%2C%200\)%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3ECONSULTATIONS%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22node%20default%22%20id%3D%22entity-CONSULTATION_SUMMARIES-13%22%20transform%3D%22translate\(1178.5130208333333%2C%201121.5\)%22%3E%3Crect%20class%3D%22basic%20label-container%22%20style%3D%22%22%20x%3D%22-111.0859375%22%20y%3D%22-39.5%22%20width%3D%22222.171875%22%20height%3D%2279%22%3E%3C%2Frect%3E%3Cg%20class%3D%22label%22%20style%3D%22%22%20transform%3D%22translate\(0%2C%20-9.5\)%22%3E%3Crect%3E%3C%2Frect%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22stroke%3A%20none%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%20transform%3D%22translate\(-91.0859375%2C%200\)%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3ECONSULTATION_SUMMARIES%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22node%20default%22%20id%3D%22entity-CONSULTATION_DOCUMENTS-14%22%20transform%3D%22translate\(1443.3958333333333%2C%201121.5\)%22%3E%3Crect%20class%3D%22basic%20label-container%22%20style%3D%22%22%20x%3D%22-113.796875%22%20y%3D%22-39.5%22%20width%3D%22227.59375%22%20height%3D%2279%22%3E%3C%2Frect%3E%3Cg%20class%3D%22label%22%20style%3D%22%22%20transform%3D%22translate\(0%2C%20-9.5\)%22%3E%3Crect%3E%3C%2Frect%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22stroke%3A%20none%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%20transform%3D%22translate\(-93.796875%2C%200\)%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3ECONSULTATION_DOCUMENTS%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22node%20default%22%20id%3D%22entity-INVOICES-15%22%20transform%3D%22translate\(439.7786458333333%2C%20757.5\)%22%3E%3Crect%20class%3D%22basic%20label-container%22%20style%3D%22%22%20x%3D%22-50.015625%22%20y%3D%22-39.5%22%20width%3D%22100.03125%22%20height%3D%2279%22%3E%3C%2Frect%3E%3Cg%20class%3D%22label%22%20style%3D%22%22%20transform%3D%22translate\(0%2C%20-9.5\)%22%3E%3Crect%3E%3C%2Frect%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22stroke%3A%20none%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%20transform%3D%22translate\(-30.015625%2C%200\)%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3EINVOICES%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22node%20default%22%20id%3D%22entity-INVOICE_ITEMS-16%22%20transform%3D%22translate\(585.0442708333333%2C%20939.5\)%22%3E%3Crect%20class%3D%22basic%20label-container%22%20style%3D%22%22%20x%3D%22-68.2734375%22%20y%3D%22-39.5%22%20width%3D%22136.546875%22%20height%3D%2279%22%3E%3C%2Frect%3E%3Cg%20class%3D%22label%22%20style%3D%22%22%20transform%3D%22translate\(0%2C%20-9.5\)%22%3E%3Crect%3E%3C%2Frect%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22stroke%3A%20none%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%20transform%3D%22translate\(-48.2734375%2C%200\)%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3EINVOICE_ITEMS%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22node%20default%22%20id%3D%22entity-PAYMENTS-17%22%20transform%3D%22translate\(423.1067708333333%2C%20939.5\)%22%3E%3Crect%20class%3D%22basic%20label-container%22%20style%3D%22%22%20x%3D%22-53.6640625%22%20y%3D%22-39.5%22%20width%3D%22107.328125%22%20height%3D%2279%22%3E%3C%2Frect%3E%3Cg%20class%3D%22label%22%20style%3D%22%22%20transform%3D%22translate\(0%2C%20-9.5\)%22%3E%3Crect%3E%3C%2Frect%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22stroke%3A%20none%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%20transform%3D%22translate\(-33.6640625%2C%200\)%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3EPAYMENTS%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22node%20default%22%20id%3D%22entity-PUBLIC_PROFILES-18%22%20transform%3D%22translate\(270.0677083333333%2C%20515.5\)%22%3E%3Crect%20class%3D%22basic%20label-container%22%20style%3D%22%22%20x%3D%22-74.296875%22%20y%3D%22-39.5%22%20width%3D%22148.59375%22%20height%3D%2279%22%3E%3C%2Frect%3E%3Cg%20class%3D%22label%22%20style%3D%22%22%20transform%3D%22translate\(0%2C%20-9.5\)%22%3E%3Crect%3E%3C%2Frect%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22stroke%3A%20none%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%20transform%3D%22translate\(-54.296875%2C%200\)%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3EPUBLIC_PROFILES%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22node%20default%22%20id%3D%22entity-PROFILE_SECTIONS-19%22%20transform%3D%22translate\(270.0677083333333%2C%20757.5\)%22%3E%3Crect%20class%3D%22basic%20label-container%22%20style%3D%22%22%20x%3D%22-79.6953125%22%20y%3D%22-39.5%22%20width%3D%22159.390625%22%20height%3D%2279%22%3E%3C%2Frect%3E%3Cg%20class%3D%22label%22%20style%3D%22%22%20transform%3D%22translate\(0%2C%20-9.5\)%22%3E%3Crect%3E%3C%2Frect%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22stroke%3A%20none%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%20transform%3D%22translate\(-59.6953125%2C%200\)%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3EPROFILE_SECTIONS%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22node%20default%22%20id%3D%22entity-SUBSCRIPTIONS-20%22%20transform%3D%22translate\(85.44270833333333%2C%20515.5\)%22%3E%3Crect%20class%3D%22basic%20label-container%22%20style%3D%22%22%20x%3D%22-70.328125%22%20y%3D%22-39.5%22%20width%3D%22140.65625%22%20height%3D%2279%22%3E%3C%2Frect%3E%3Cg%20class%3D%22label%22%20style%3D%22%22%20transform%3D%22translate\(0%2C%20-9.5\)%22%3E%3Crect%3E%3C%2Frect%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22stroke%3A%20none%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%20transform%3D%22translate\(-50.328125%2C%200\)%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3ESUBSCRIPTIONS%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22node%20default%22%20id%3D%22entity-PLANS-21%22%20transform%3D%22translate\(62%2C%20253.5\)%22%3E%3Crect%20class%3D%22basic%20label-container%22%20style%3D%22%22%20x%3D%22-50%22%20y%3D%22-39.5%22%20width%3D%22100%22%20height%3D%2279%22%3E%3C%2Frect%3E%3Cg%20class%3D%22label%22%20style%3D%22%22%20transform%3D%22translate\(0%2C%20-9.5\)%22%3E%3Crect%3E%3C%2Frect%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22stroke%3A%20none%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%20transform%3D%22translate\(-20.890625%2C%200\)%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3EPLANS%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabels%22%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(1187.6481119791667%2C%20253.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-USERS-0_entity-ORGANIZATION_MEMBERS-1_0%22%20transform%3D%22translate\(-36.0078125%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2272.015625%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Ebelongs_to%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(1155.6173502604167%2C%20424.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-ORGANIZATIONS-2_entity-ORGANIZATION_MEMBERS-1_1%22%20transform%3D%22translate\(-12.52294921875%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2225.0458984375%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Ehas%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(1393.1902669270833%2C%20162.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-USERS-0_entity-DOCTOR_PROFILES-3_2%22%20transform%3D%22translate\(-12.52294921875%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2225.0458984375%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Ehas%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(1393.1902669270833%2C%20424.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-DOCTOR_PROFILES-3_entity-DOCTOR_SPECIALTIES-4_3%22%20transform%3D%22translate\(-12.52294921875%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2225.0458984375%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Ehas%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(1570.0808919270833%2C%20424.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-SPECIALTIES-5_entity-DOCTOR_SPECIALTIES-4_4%22%20transform%3D%22translate\(-12.52294921875%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2225.0458984375%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Ehas%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(629.7039388020833%2C%20162.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-USERS-0_entity-PATIENT_PROFILES-6_5%22%20transform%3D%22translate\(-12.52294921875%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2225.0458984375%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Ehas%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(629.7786458333333%2C%20424.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-PATIENT_PROFILES-6_entity-PRACTICE_PATIENTS-7_6%22%20transform%3D%22translate\(-42.09765625%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2284.1953125%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Eregistered_at%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(537.7845052083333%2C%20424.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-ORGANIZATIONS-2_entity-PRACTICE_PATIENTS-7_7%22%20transform%3D%22translate\(-29.896484375%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2259.79296875%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Emanages%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(598.7859700520833%2C%20666.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-PRACTICE_PATIENTS-7_entity-PATIENT_NOTES-8_8%22%20transform%3D%22translate\(-12.52294921875%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2225.0458984375%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Ehas%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(798.2312825520833%2C%20666.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-PRACTICE_PATIENTS-7_entity-PATIENT_DOCUMENTS-9_9%22%20transform%3D%22translate\(-12.52294921875%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2225.0458984375%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Ehas%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(1016.6562499999999%2C%20515.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-ORGANIZATIONS-2_entity-APPOINTMENTS-10_10%22%20transform%3D%22translate\(-29.896484375%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2259.79296875%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Emanages%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(975.9619140624999%2C%20666.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-PRACTICE_PATIENTS-7_entity-APPOINTMENTS-10_11%22%20transform%3D%22translate\(-20.7978515625%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2241.595703125%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Ebooks%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(975.6870117187499%2C%20848.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-APPOINTMENTS-10_entity-APPOINTMENT_PREFERENCES-11_12%22%20transform%3D%22translate\(-12.52294921875%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2225.0458984375%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Ehas%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(1178.1770833333333%2C%20848.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-APPOINTMENTS-10_entity-CONSULTATIONS-12_13%22%20transform%3D%22translate\(-30.6640625%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2261.328125%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Eresults_in%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(1228.3640950520833%2C%20757.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-PRACTICE_PATIENTS-7_entity-CONSULTATIONS-12_14%22%20transform%3D%22translate\(-12.52294921875%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2225.0458984375%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Ehas%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(1178.0359700520833%2C%201030.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-CONSULTATIONS-12_entity-CONSULTATION_SUMMARIES-13_15%22%20transform%3D%22translate\(-12.52294921875%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2225.0458984375%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Ehas%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(1442.9187825520833%2C%201030.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-CONSULTATIONS-12_entity-CONSULTATION_DOCUMENTS-14_16%22%20transform%3D%22translate\(-12.52294921875%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2225.0458984375%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Ehas%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(422.8645833333333%2C%20515.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-ORGANIZATIONS-2_entity-INVOICES-15_17%22%20transform%3D%22translate\(-20.2578125%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2240.515625%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Eissues%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(510.2024739583333%2C%20666.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-PRACTICE_PATIENTS-7_entity-INVOICES-15_18%22%20transform%3D%22translate\(-26.697265625%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2253.39453125%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Ereceives%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(584.9309895833333%2C%20848.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-INVOICES-15_entity-INVOICE_ITEMS-16_19%22%20transform%3D%22translate\(-27.88671875%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2255.7734375%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Econtains%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(422.8040364583333%2C%20848.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-INVOICES-15_entity-PAYMENTS-17_20%22%20transform%3D%22translate\(-26.697265625%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2253.39453125%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Ereceives%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(269.7425130208333%2C%20424.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-ORGANIZATIONS-2_entity-PUBLIC_PROFILES-18_21%22%20transform%3D%22translate\(-31.1748046875%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2262.349609375%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Epublishes%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(269.9544270833333%2C%20666.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-PUBLIC_PROFILES-18_entity-PROFILE_SECTIONS-19_22%22%20transform%3D%22translate\(-27.88671875%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2255.7734375%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Econtains%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(172.53857421875%2C%20424.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-ORGANIZATIONS-2_entity-SUBSCRIPTIONS-20_23%22%20transform%3D%22translate\(-12.52294921875%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2225.0458984375%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Ehas%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3Cg%20class%3D%22edgeLabel%22%20transform%3D%22translate\(61.875%2C%20424.5\)%22%3E%3Cg%20class%3D%22label%22%20data-id%3D%22id_entity-PLANS-21_entity-SUBSCRIPTIONS-20_24%22%20transform%3D%22translate\(-27.375%2C%20-11.5\)%22%3E%3Cg%3E%3Crect%20class%3D%22background%22%20style%3D%22%22%20x%3D%22-2%22%20y%3D%22-2.9999990463256836%22%20width%3D%2254.75%22%20height%3D%2223%22%3E%3C%2Frect%3E%3Ctext%20y%3D%22-10.1%22%20style%3D%22%22%3E%3Ctspan%20class%3D%22text-outer-tspan%22%20x%3D%220%22%20y%3D%22-0.1em%22%20dy%3D%221.1em%22%3E%3Ctspan%20font-style%3D%22normal%22%20class%3D%22text-inner-tspan%22%20font-weight%3D%22normal%22%3Eselected%3C%2Ftspan%3E%3C%2Ftspan%3E%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E)

This isn't every relationship, but it represents the main structure.

One improvement I would make to the earlier schema: for appointments and working hours, consider storing `doctor_membership_id` rather than just `doctor_user_id`. This links the doctor directly to their membership in the relevant practice and makes it easier to enforce that the doctor actually belongs to that organization.

# 15. Important database design rules

These are some rules I would establish from the beginning.

## 15.1 Add `organization_id` to practice-owned tables

For example:

| Table                  | organization_id? |
| ---------------------- | ---------------- |
| users                  | No               |
| organizations          | No               |
| organization_members   | Yes              |
| doctor_profiles        | Usually no       |
| practice_patients      | Yes              |
| patient_notes          | Yes              |
| patient_documents      | Yes              |
| appointments           | Yes              |
| working_hours          | Yes              |
| consultations          | Yes              |
| consultation_summaries | Yes              |
| invoices               | Yes              |
| payments               | Yes              |
| public_profiles        | Yes              |
| dashboard_preferences  | Yes              |

Even if you can technically retrieve the organization through another relationship, storing `organization_id` on important practice-owned records can simplify queries and enforce isolation.

However, make sure it is consistent with the related record's organization. For example, an appointment's `practice_patient_id` must belong to the same `organization_id` as the appointment.

You can enforce this with appropriate composite foreign keys where practical, or carefully validated transactional operations and tests.

## 15.2 Use foreign keys

For example:

PHP

```
$table->foreignId('organization_id')
    ->constrained()
    ->restrictOnDelete();

$table->foreignId('practice_patient_id')
    ->constrained()
    ->restrictOnDelete();
```

Use `restrictOnDelete()` for important records where accidental deletion could destroy medical or financial history.

For ordinary dependent records, cascading deletion may be appropriate, but be very careful with patient records, consultations, invoices, payments, and audit history.

You should also consider soft deletes for records that need an archival or recovery workflow.

## 15.3 Add indexes to frequently queried columns

For example, appointments:

PHP

```
$table->index([
    'organization_id',
    'doctor_membership_id',
    'starts_at'
]);

$table->index([
    'organization_id',
    'status',
    'starts_at'
]);
```

Patient records:

PHP

```
$table->unique([
    'organization_id',
    'patient_profile_id'
]);

$table->index([
    'organization_id',
    'reference_number'
]);
```

Invoices:

PHP

```
$table->unique([
    'organization_id',
    'invoice_number'
]);
```

These indexes help your common queries retrieve information efficiently.

## 15.4 Use appropriate data types

Some recommendations:

| Information             | Suggested type                        |
| ----------------------- | ------------------------------------- |
| IDs                     | BIGINT                                |
| Money                   | DECIMAL(10,2), or integer minor units |
| Phone numbers           | VARCHAR(30)                           |
| Email addresses         | VARCHAR(255)                          |
| Short descriptions      | VARCHAR                               |
| Long text               | TEXT / LONGTEXT                       |
| Flexible configurations | JSON                                  |
| Appointment start/end   | DATETIME                              |
| Working hours           | TIME                                  |
| Birth dates             | DATE                                  |
| Statuses                | VARCHAR or PHP backed enums           |

For Morocco, use `Africa/Casablanca` as the practice timezone. Store appointment instants consistently (preferably UTC) and convert them to the practice timezone for display and scheduling.

Also remember that phone numbers should be stored as strings, not integers. You need to preserve the `+212` prefix.

# 16. Which tables should you actually create first?

I wouldn't create all these tables immediately.

Build the database progressively, following the same development order as the application.

Phase 1 — Foundation

Start here

* `users`

* `organizations`

* `organization_members`

* `doctor_profiles`

* `specialties`

* `doctor_specialties`

* Spatie permission tables

Phase 2 — Patient CRM

* `patient_profiles`

* `practice_patients`

* `patient_notes`

* `patient_documents`

Phase 3 — Appointments

* `working_hours`

* `availability_exceptions`

* `appointments`

* `appointment_preferences`

* `appointment_types`

Phase 4 — Consultations and billing

* `consultations`

* `consultation_summaries`

* `consultation_documents`

* `service_prices`

* `invoices`

* `invoice_items`

* `payments`

Phase 5 — Practice management

* `staff_invitations`

* `working_hours` extensions, if needed

* `dashboard_preferences`

* `audit_logs`

* `notification_logs`

* `notification_preferences`

Phase 6 — Public platform

* `practice_locations`

* `public_profiles`

* `profile_sections`

* `plans`

* `plan_features`

* `subscriptions`

Some tables, like `notifications`, `jobs`, and `failed_jobs`, can be generated through Laravel's existing commands and migrations whenever you need them.

# 17. How I would organize the Laravel migrations

I would keep migrations in Laravel's normal `database/migrations` directory rather than immediately creating a complicated custom migration-loading system.

However, I would prefix migration filenames to keep them organized:

```
database/migrations/
│
├── 2026_11_18_000001_create_users_table.php
├── 2026_11_18_000002_create_organizations_table.php
├── 2026_11_18_000003_create_organization_members_table.php
│
├── 2026_11_19_000001_create_doctor_profiles_table.php
├── 2026_11_19_000002_create_specialties_table.php
│
├── 2026_11_20_000001_create_patient_profiles_table.php
├── 2026_11_20_000002_create_practice_patients_table.php
├── 2026_11_20_000003_create_patient_notes_table.php
│
├── 2026_11_21_000001_create_appointments_table.php
├── 2026_11_21_000002_create_working_hours_table.php
│
└── ...
```

The timestamps above are illustrative. Laravel orders migrations by their timestamps, not by the module name.

You can also use a naming prefix such as `create_patients_...` or `create_appointments_...` to make searching easier.

I would not build a custom migration system just to have separate physical migration folders. Laravel's default approach is perfectly manageable for this project.

# 18. A few decisions worth making before implementing the database

There are some areas where the schema will depend on how you want the product to behave:

1. Multiple doctors per practice: Should a clinic eventually have multiple doctors sharing the same reception staff, calendar, and patient database? My recommendation is to support this structurally from the beginning.

2. Patient accounts: Should patients be able to request appointments without registering, then connect their account to their existing patient records later?

3. Medical history: Should medical history be a structured set of records (conditions, allergies, medications), or should the first version simply use consultation notes and documents?

4. Multiple practice locations: Should doctors be able to work from multiple cabinets with different working hours?

5. Consultation sharing: Should patients only see summaries, or also selected documents and prescriptions?

One particularly important point: Because this platform handles health information in Morocco, the database architecture needs to be accompanied by an appropriate privacy and security design. Consider CNDP requirements and Moroccan Law 09-08 before processing real patient records, including the applicable formalities, access controls, retention, and any cross-border hosting or data-transfer requirements.

My recommendation is to implement the first four core groups — Core, Patients, Appointments, and Consultations — before investing in the public marketplace. Those tables establish the foundation on which the rest of the platform will depend.


# Additional Tables


# Prescriptions Module

The prescriptions module manages medical prescriptions issued by doctors to patients. It supports multiple medications per prescription, prescription validity, status tracking, and an audit history of prescription-related actions.

## 1. `prescriptions`

Stores the main information about a medical prescription issued to a patient.

| Column | Description |
|---|---|
| `id` | Unique identifier of the prescription. |
| `patient_id` | Reference to the patient receiving the prescription. |
| `medical_record_id` | Optional reference to the medical record or consultation associated with the prescription. |
| `doctor_id` | Reference to the doctor who issued the prescription. |
| `prescription_number` | Unique or sequential prescription reference number. |
| `prescription_type` | Type or category of prescription. |
| `issued_at` | Date and time when the prescription was issued. |
| `valid_until` | Optional expiration date of the prescription. |
| `status` | Current status of the prescription (e.g., active, cancelled, expired). |
| `general_instructions` | Optional general instructions applying to the entire prescription. |
| `internal_notes` | Optional private notes for the doctor or authorized medical staff. |
| `created_at` | Date and time when the record was created. |
| `updated_at` | Date and time when the record was last updated. |

## 2. `prescription_items`

Stores the individual medications included in a prescription. A prescription can contain multiple items.

| Column | Description |
|---|---|
| `id` | Unique identifier of the prescription item. |
| `prescription_id` | Reference to the parent prescription. |
| `medication_id` | Optional reference to a medication in the application's medication catalog. |
| `medication_name` | Name of the prescribed medication. Stored independently to preserve the original prescription information. |
| `strength` | Optional medication strength or concentration (e.g., 500 mg). |
| `dosage_form` | Optional pharmaceutical form (e.g., tablet, capsule, syrup, cream). |
| `dosage_instructions` | Instructions describing how much medication should be taken per administration. |
| `frequency` | How often the medication should be taken (e.g., once daily, twice daily). |
| `duration` | How long the medication should be taken (e.g., 7 days, 2 weeks). |
| `quantity` | Total quantity of medication prescribed. |
| `additional_instructions` | Optional medication-specific instructions (e.g., take after meals). |
| `created_at` | Date and time when the record was created. |
| `updated_at` | Date and time when the record was last updated. |

## 3. `prescription_events`

Stores the history of actions performed on a prescription. This provides an audit trail for tracking changes and important events throughout the prescription lifecycle.

| Column | Description |
|---|---|
| `id` | Unique identifier of the event. |
| `prescription_id` | Reference to the prescription associated with the event. |
| `user_id` | Reference to the user who performed the action. |
| `event_type` | Type of event (e.g., created, updated, cancelled, printed, assigned). |
| `description` | Additional details describing what happened. |
| `created_at` | Date and time when the event occurred. |
| `updated_at` | Date and time when the event record was last updated. |

## Relationships

- **Patients → Prescriptions:** A patient can have multiple prescriptions. Each prescription belongs to one patient.
- **Doctors → Prescriptions:** A doctor can issue multiple prescriptions. Each prescription belongs to one doctor.
- **Medical Records → Prescriptions:** A medical record can be associated with multiple prescriptions. The relationship is optional.
- **Prescriptions → Prescription Items:** A prescription can contain multiple medication items. Each item belongs to one prescription.
- **Medications → Prescription Items:** A medication can be referenced by multiple prescription items. The medication reference is optional.
- **Prescriptions → Prescription Events:** A prescription can have multiple events. Each event belongs to one prescription.
- **Users → Prescription Events:** A user can generate multiple prescription events. Each event records the user responsible for the action.

## Important Implementation Notes

1. **Preserve prescription history:** Medication names, strengths, dosage forms, and instructions should be stored directly in `prescription_items`, even when a medication catalog is available. This ensures historical prescriptions remain accurate if catalog entries change.
2. **Prescription numbering:** Generate prescription numbers consistently, ideally with a unique constraint within the appropriate doctor or clinic scope.
3. **Audit trail:** Prescription events should provide a reliable history of important actions. Avoid modifying or deleting historical events during normal application operations.
4. **Internal notes:** Keep `internal_notes` separate from patient-facing prescription instructions.
5. **Prescription status:** Define allowed statuses and enforce valid transitions (e.g., active → cancelled).
6. **Data integrity:** Use foreign keys and appropriate deletion rules to prevent accidental loss of prescription history.