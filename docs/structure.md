# Healthcare SaaS — Laravel Project Structure

## 1. Architecture Overview

**Architecture:** Modular Monolith
**Framework:** Laravel
**Database:** MySQL
**Frontend:** Blade / Vue.js (where needed)
**Authorization:** Laravel Policies + Spatie Laravel Permission
**Background Processing:** Laravel Queues
**Notifications:** Laravel Notifications + Custom Channels
**Storage:** Private file storage for sensitive documents

The application is divided into four main layers:

| Layer        | Responsibility                                 |
| ------------ | ---------------------------------------------- |
| Core         | Infrastructure and platform-wide functionality |
| Modules      | Business features and domain logic             |
| Applications | Doctor, Patient, and Admin interfaces          |
| Shared       | Reusable utilities and common contracts        |

The three platform environments use the same backend and business modules. They are different interfaces with different permissions and workflows, not three separate applications.

---

# 2. Complete Project Structure

```text
healthcare-saas/
│
├── app/
│   │
│   ├── Applications/
│   │   ├── Doctor/
│   │   │   ├── Controllers/
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── PatientController.php
│   │   │   │   ├── AppointmentController.php
│   │   │   │   └── ProfileController.php
│   │   │   │
│   │   │   ├── Middleware/
│   │   │   ├── ViewModels/
│   │   │   └── Resources/
│   │   │
│   │   ├── Patient/
│   │   │   ├── Controllers/
│   │   │   ├── Middleware/
│   │   │   ├── ViewModels/
│   │   │   └── Resources/
│   │   │
│   │   └── Admin/
│   │       ├── Controllers/
│   │       ├── Middleware/
│   │       ├── ViewModels/
│   │       └── Resources/
│   │
│   ├── Core/
│   │   │
│   │   ├── Authentication/
│   │   │   ├── Actions/
│   │   │   ├── Services/
│   │   │   ├── Contracts/
│   │   │   └── Exceptions/
│   │   │
│   │   ├── Authorization/
│   │   │   ├── Actions/
│   │   │   ├── Services/
│   │   │   ├── Policies/
│   │   │   ├── Permissions/
│   │   │   └── Contracts/
│   │   │
│   │   ├── MultiTenancy/
│   │   │   ├── Actions/
│   │   │   ├── Middleware/
│   │   │   ├── Scopes/
│   │   │   ├── Resolvers/
│   │   │   ├── Contracts/
│   │   │   └── Exceptions/
│   │   │
│   │   ├── Notifications/
│   │   │   ├── Channels/
│   │   │   ├── Messages/
│   │   │   ├── Templates/
│   │   │   ├── Services/
│   │   │   ├── Contracts/
│   │   │   └── Enums/
│   │   │
│   │   ├── Storage/
│   │   │   ├── Services/
│   │   │   ├── Contracts/
│   │   │   └── Exceptions/
│   │   │
│   │   ├── Auditing/
│   │   │   ├── Actions/
│   │   │   ├── Services/
│   │   │   ├── Models/
│   │   │   └── Contracts/
│   │   │
│   │   ├── Queue/
│   │   ├── Localization/
│   │   ├── Settings/
│   │   └── Platform/
│   │
│   ├── Modules/
│   │   │
│   │   ├── Dashboard/
│   │   ├── Patients/
│   │   ├── Appointments/
│   │   ├── Consultations/
│   │   ├── Billing/
│   │   ├── Staff/
│   │   ├── DoctorProfiles/
│   │   ├── Analytics/
│   │   ├── Reviews/
│   │   ├── Subscriptions/
│   │   └── PlatformManagement/
│   │
│   ├── Shared/
│   │   ├── Contracts/
│   │   ├── Enums/
│   │   ├── Exceptions/
│   │   ├── Helpers/
│   │   ├── Traits/
│   │   ├── ValueObjects/
│   │   └── Rules/
│   │
│   └── Providers/
│       ├── AppServiceProvider.php
│       ├── ModuleServiceProvider.php
│       └── RouteServiceProvider.php
│
├── bootstrap/
│
├── config/
│   ├── healthcare.php
│   ├── tenancy.php
│   ├── notifications.php
│   └── permissions.php
│
├── database/
│   │
│   ├── migrations/
│   │   ├── core/
│   │   ├── patients/
│   │   ├── appointments/
│   │   ├── consultations/
│   │   ├── billing/
│   │   ├── staff/
│   │   ├── profiles/
│   │   └── platform/
│   │
│   ├── factories/
│   │   ├── Core/
│   │   └── Modules/
│   │
│   ├── seeders/
│   │   ├── Core/
│   │   ├── Modules/
│   │   └── DatabaseSeeder.php
│   │
│   └── data/
│       ├── specialties/
│       ├── permissions/
│       └── countries/
│
├── resources/
│   │
│   ├── views/
│   │   ├── layouts/
│   │   │   ├── doctor.blade.php
│   │   │   ├── patient.blade.php
│   │   │   ├── admin.blade.php
│   │   │   └── guest.blade.php
│   │   │
│   │   ├── components/
│   │   ├── emails/
│   │   └── errors/
│   │
│   ├── js/
│   │   ├── applications/
│   │   │   ├── doctor/
│   │   │   ├── patient/
│   │   │   └── admin/
│   │   │
│   │   ├── components/
│   │   ├── composables/
│   │   └── services/
│   │
│   ├── css/
│   │   ├── applications/
│   │   └── components/
│   │
│   └── lang/
│       ├── en/
│       ├── fr/
│       └── ar/
│
├── routes/
│   ├── web.php
│   ├── api.php
│   │
│   ├── applications/
│   │   ├── doctor.php
│   │   ├── patient.php
│   │   └── admin.php
│   │
│   └── modules/
│       ├── patients.php
│       ├── appointments.php
│       ├── consultations.php
│       ├── billing.php
│       ├── staff.php
│       ├── profiles.php
│       └── subscriptions.php
│
├── storage/
│   ├── app/
│   │   ├── private/
│   │   │   ├── patients/
│   │   │   ├── consultations/
│   │   │   ├── invoices/
│   │   │   └── profile-documents/
│   │   └── public/
│   │
│   ├── framework/
│   └── logs/
│
├── tests/
│   ├── Unit/
│   │   ├── Core/
│   │   └── Modules/
│   │
│   ├── Feature/
│   │   ├── Applications/
│   │   │   ├── Doctor/
│   │   │   ├── Patient/
│   │   │   └── Admin/
│   │   │
│   │   ├── Core/
│   │   └── Modules/
│   │
│   └── Integration/
│       ├── Notifications/
│       ├── Payments/
│       └── ExternalServices/
│
├── docs/
│   ├── README.md
│   │
│   ├── architecture/
│   │   ├── overview.md
│   │   ├── application-layers.md
│   │   ├── module-dependencies.md
│   │   └── database-architecture.md
│   │
│   ├── infrastructure/
│   │   ├── authentication.md
│   │   ├── authorization.md
│   │   ├── multi-tenancy.md
│   │   ├── notifications.md
│   │   ├── file-storage.md
│   │   └── auditing.md
│   │
│   ├── modules/
│   │   ├── dashboard.md
│   │   ├── patients.md
│   │   ├── appointments.md
│   │   ├── consultations.md
│   │   ├── billing.md
│   │   ├── staff.md
│   │   ├── doctor-profiles.md
│   │   ├── analytics.md
│   │   └── subscriptions.md
│   │
│   ├── workflows/
│   │   ├── appointment-lifecycle.md
│   │   ├── patient-registration.md
│   │   ├── consultation-lifecycle.md
│   │   └── notification-lifecycle.md
│   │
│   ├── api/
│   │   └── api-conventions.md
│   │
│   ├── security/
│   │   ├── data-access.md
│   │   ├── privacy.md
│   │   └── security-checklist.md
│   │
│   └── development/
│       ├── coding-conventions.md
│       ├── adding-a-module.md
│       ├── testing.md
│       └── deployment.md
│
├── artisan
├── composer.json
├── package.json
├── phpunit.xml
├── .env.example
└── README.md
```

---

# 3. Core Architecture

The `Core` directory contains the services that support the entire platform. These are not business modules; they are foundational capabilities used by multiple modules.

## 3.1 Authentication

**Location:** `app/Core/Authentication/`

Responsible for user identity and authentication.

Responsibilities:

* Login and logout.
* Registration.
* Password reset.
* Email and phone verification.
* Session management.
* Authentication-related events.
* Authentication guards and API token support, if required.

A user should have one platform identity, regardless of whether they interact with the platform as a doctor, employee, patient, or administrator.

Avoid placing doctor-specific or patient-specific business rules here.

## 3.2 Authorization

**Location:** `app/Core/Authorization/`

Responsible for determining what authenticated users can do.

Use:

* Spatie Laravel Permission for roles and permissions.
* Laravel Policies for resource-level authorization.
* Middleware for broad access restrictions.

Example roles:

* Platform Administrator
* Doctor Owner
* Secretary
* Receptionist
* Nurse
* Patient

Example permissions:

* `patients.view`
* `patients.create`
* `patients.update`
* `appointments.manage`
* `consultations.view`
* `billing.manage`
* `staff.permissions.manage`

The doctor owner should control the permissions of employees within their own practice.

**Important:** Roles and permissions do not replace tenant isolation. Every practice-owned resource must also be restricted to the correct practice.

## 3.3 Multi-Tenancy

**Location:** `app/Core/MultiTenancy/`

This is one of the most important parts of the project.

Each independent doctor's practice should be represented by an `Organization` or `Practice` entity.

Responsibilities:

* Resolve the current practice.
* Identify the active organization.
* Apply organization-level data scopes.
* Validate organization ownership.
* Prevent cross-practice access.
* Handle users who belong to multiple practices, if supported.

Example:

```text
Organization A
    ├── Doctor A
    ├── Secretary A
    ├── Patients
    ├── Appointments
    └── Consultations

Organization B
    ├── Doctor B
    ├── Receptionist B
    ├── Patients
    ├── Appointments
    └── Consultations
```

A patient may have a platform-wide account, but their medical records and relationship with each practice must remain appropriately separated.

Never rely only on frontend filtering to isolate practice data.

## 3.4 Central Notification System

**Location:** `app/Core/Notifications/`

The notification infrastructure should be reusable by all modules.

Supported channels:

* Email
* SMS
* WhatsApp
* Database notifications
* In-app notifications

Suggested internal structure:

```text
Notifications/
├── Channels/
│   ├── SmsChannel.php
│   └── WhatsAppChannel.php
│
├── Messages/
├── Templates/
├── Services/
│   └── NotificationDispatcher.php
├── Contracts/
│   └── NotificationChannel.php
└── Enums/
    └── NotificationChannelType.php
```

Business modules should not need to know how an SMS provider or WhatsApp API works.

For example, the Appointments module emits an `AppointmentConfirmed` event. A listener determines which notifications are required, and the notification infrastructure handles delivery.

Keep delivery preferences, provider responses, retries, and delivery logs in the notification infrastructure.

## 3.5 Storage

**Location:** `app/Core/Storage/`

Responsible for file management.

Examples:

* Patient documents.
* Consultation attachments.
* Medical reports.
* Doctor profile images.
* Other uploaded documents.

Sensitive documents must use private storage and authorization-controlled downloads.

Avoid exposing medical documents through public URLs.

## 3.6 Auditing

**Location:** `app/Core/Auditing/`

Records important actions performed throughout the platform.

Examples:

* Patient record viewed or updated.
* Consultation created.
* Consultation summary shared.
* Appointment modified.
* Staff permissions changed.
* Employee access revoked.

Keep security and medical-record access logs distinct from ordinary application activity logs.

---

# 4. Business Modules

Each module owns a specific business responsibility.

A module should contain its own models, services, actions, controllers, requests, policies, events, and tests.

Use the following structure as the standard template for business modules:

```text
ModuleName/
│
├── Actions/
├── Contracts/
├── Controllers/
├── DTOs/
├── Enums/
├── Events/
├── Exceptions/
├── Jobs/
├── Listeners/
├── Models/
├── Policies/
├── Requests/
├── Resources/
├── Services/
├── Rules/
└── Support/
```

You do not need to create every directory immediately. Add directories when the module actually needs them.

## 4.1 Dashboard

**Location:** `app/Modules/Dashboard/`

Responsible for dashboard composition and user-specific widgets.

Responsibilities:

* Available widget definitions.
* Widget registry.
* Widget data providers.
* Widget configuration.
* Widget ordering.
* User dashboard preferences.

Example widgets:

* Today's appointments.
* Upcoming appointments.
* Total patients.
* Monthly revenue.
* Pending appointment requests.
* Recent activity.

Suggested structure:

```text
Dashboard/
├── Controllers/
├── Models/
│   └── DashboardPreference.php
├── Services/
│   └── DashboardService.php
├── Contracts/
│   └── Widget.php
├── Widgets/
│   ├── TodaysAppointmentsWidget.php
│   ├── UpcomingAppointmentsWidget.php
│   ├── PatientStatisticsWidget.php
│   └── RevenueOverviewWidget.php
└── DTOs/
```

Widgets should retrieve information from their respective business modules rather than duplicate their calculations.

## 4.2 Patients

**Location:** `app/Modules/Patients/`

Responsible for the patient CRM.

Responsibilities:

* Patient registration within a practice.
* Patient contact information.
* Patient search.
* Patient records.
* Medical history.
* Documents and attachments.
* Internal patient notes.
* Patient relationship management.

Important distinction:

```text
User
    └── PatientProfile
            └── PracticePatient
                    ├── Organization
                    ├── Patient Notes
                    └── Patient Documents
```

A platform-wide patient identity and a practice-specific patient record are different concepts.

This allows the same patient to interact with different doctors without automatically exposing one practice's medical records to another.

## 4.3 Appointments

**Location:** `app/Modules/Appointments/`

Responsible for scheduling and appointment management.

Responsibilities:

* Appointment calendar.
* Doctor availability.
* Working hours.
* Time slots.
* Appointment requests.
* Instant booking.
* Rescheduling.
* Cancellation.
* Appointment status management.
* No-show tracking.

Suggested structure:

```text
Appointments/
├── Actions/
│   ├── CreateAppointment.php
│   ├── ConfirmAppointment.php
│   ├── CancelAppointment.php
│   └── RescheduleAppointment.php
│
├── Models/
│   ├── Appointment.php
│   ├── Availability.php
│   ├── WorkingHour.php
│   └── AppointmentPreference.php
│
├── Services/
│   ├── AppointmentService.php
│   └── AvailabilityService.php
│
├── Events/
│   ├── AppointmentRequested.php
│   ├── AppointmentConfirmed.php
│   ├── AppointmentCancelled.php
│   └── AppointmentRescheduled.php
│
├── Enums/
│   └── AppointmentStatus.php
│
└── ...
```

The appointment lifecycle should be clearly defined.

Possible statuses:

* Pending
* Confirmed
* Cancelled
* Rescheduled
* Completed
* No Show

For instant booking, check and reserve a slot transactionally to prevent two patients from booking the same slot.

For appointment requests, multiple proposed dates are preferences, not confirmed reservations.

## 4.4 Consultations

**Location:** `app/Modules/Consultations/`

Responsible for consultation records and summaries.

Responsibilities:

* Consultation records.
* Internal medical notes.
* Consultation summaries.
* Diagnosis information.
* Prescriptions, if included in scope.
* Consultation attachments.
* Patient-facing shared summaries.

Keep internal notes separate from information shared with patients.

A consultation summary should only become accessible to the patient after an explicit sharing action and authorization check.

## 4.5 Billing

**Location:** `app/Modules/Billing/`

Responsible for basic practice billing, not full accounting.

Responsibilities:

* Service pricing.
* Invoice creation.
* Payment recording.
* Partial payments.
* Outstanding balances.
* Payment history.
* Invoice PDF generation.

Suggested models:

```text
Billing/
├── Models/
│   ├── Invoice.php
│   ├── InvoiceItem.php
│   ├── Payment.php
│   └── ServicePrice.php
├── Services/
│   ├── InvoiceService.php
│   └── PaymentService.php
└── ...
```

Use MAD as the initial currency.

Keep the module simple and avoid introducing accounting functionality that is outside the product's initial scope.

## 4.6 Staff

**Location:** `app/Modules/Staff/`

Responsible for managing employees within a practice.

Responsibilities:

* Employee invitations.
* Staff membership.
* Role assignment.
* Permission management.
* Employee activation and deactivation.
* Access revocation.
* Staff activity history.

The doctor owner manages employee permissions.

Every staff member must belong to a practice, and their access must be restricted to that practice's resources.

## 4.7 Doctor Profiles

**Location:** `app/Modules/DoctorProfiles/`

Responsible for the doctor's public presence.

Responsibilities:

* Public doctor information.
* Biography.
* Specialties.
* Practice information.
* Contact information.
* Profile images.
* Public profile configuration.
* Booking links.
* Profile visibility.

Allow doctors to customize predefined elements such as:

* Theme colors.
* Section visibility.
* Section order.
* Profile layout.
* Images and text.

Avoid allowing arbitrary HTML or CSS in the initial version.

Keep public profile information separate from private patient and consultation information.

## 4.8 Analytics

**Location:** `app/Modules/Analytics/`

Responsible for business statistics and reporting.

Examples:

* Patient growth.
* Appointment statistics.
* Cancellation rate.
* Consultation volume.
* Revenue summaries.
* Practice performance.

Analytics should use authorized, aggregated information from the relevant modules.

Do not expose identifiable patient medical information in general analytics.

## 4.9 Subscriptions

**Location:** `app/Modules/Subscriptions/`

Responsible for the SaaS business model.

Responsibilities:

* Subscription plans.
* Practice subscriptions.
* Subscription status.
* Trial periods.
* Feature restrictions.
* Usage limits.
* Renewal information.
* Payment provider integration, when introduced.

Keep SaaS subscription billing separate from the doctor's patient billing module.

## 4.10 Platform Management

**Location:** `app/Modules/PlatformManagement/`

Responsible for platform-wide administration.

Responsibilities:

* Doctor verification.
* Specialty management.
* Platform user management.
* Practice management.
* Subscription administration.
* Public profile moderation.
* Platform configuration.
* Support workflows.

Platform administrators should not automatically receive unrestricted access to patient medical records.

---

# 5. Applications Layer

The `Applications` directory contains the controllers and presentation-related logic for each platform environment.

It is important to distinguish an application controller from a module controller.

For example:

```text
Applications/Doctor/Controllers/PatientController.php
```

Handles the doctor's patient-management interface.

```text
Modules/Patients/Services/PatientService.php
```

Contains reusable patient business operations.

The Patient application can use the same patient module through its own authorized interface.

This avoids duplicating business logic.

## Doctor Application

Primary interface for the initial product.

Includes:

* Dashboard.
* Patient CRM.
* Appointment management.
* Consultations.
* Billing.
* Staff.
* Doctor profile settings.
* Analytics.
* Practice settings.

## Patient Application

Introduced in a later phase.

Includes:

* Patient account.
* Doctor discovery.
* Public doctor profiles.
* Appointment requests.
* Instant booking.
* Appointment history.
* Shared consultation summaries.
* Notifications.

## Admin Application

Includes:

* Platform dashboard.
* Doctor verification.
* User management.
* Practice management.
* Subscription management.
* Platform configuration.
* Moderation and support.

---

# 6. Database Organization

Use one database initially, with clear ownership of tables by domain.

Suggested table ownership:

| Domain        | Tables                                                                |
| ------------- | --------------------------------------------------------------------- |
| Core          | users, organizations, organization_members                            |
| Patients      | patient_profiles, practice_patients, patient_notes, patient_documents |
| Appointments  | appointments, working_hours, availabilities, appointment_preferences  |
| Consultations | consultations, consultation_summaries, consultation_documents         |
| Billing       | invoices, invoice_items, payments, service_prices                     |
| Staff         | staff_invitations, organization_members                               |
| Profiles      | doctor_profiles, public_profiles, profile_sections                    |
| Dashboard     | dashboard_preferences                                                 |
| Notifications | notifications, notification_logs, notification_preferences            |
| Subscriptions | plans, subscriptions, subscription_usage                              |
| Auditing      | audit_logs                                                            |

The table names are illustrative. Avoid creating duplicate tables for the same concept just because two applications use it.

### Data ownership rules

1. Each practice-owned record should have an organization relationship.
2. Every read and write must enforce the appropriate organization boundary.
3. Patient identity and practice-specific medical records should be separate.
4. Public profile data must be explicitly selected from information intended for public display.
5. Admin access must be governed by specific platform permissions and audited.
6. Avoid placing sensitive medical information in URLs, ordinary application logs, or notification previews.

---

# 7. Routes Organization

Keep application routes separate from business-module routes.

Example:

```php
// routes/web.php

require __DIR__ . '/applications/doctor.php';
require __DIR__ . '/applications/patient.php';
require __DIR__ . '/applications/admin.php';
```

Each application route file defines its own middleware and route groups.

For example:

```php
// routes/applications/doctor.php

Route::prefix('doctor')
    ->name('doctor.')
    ->middleware(['auth', 'verified', 'practice.context'])
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Other doctor interface routes.
    });
```

Module routes can be loaded from the application route files or registered through a module route provider.

For a small initial project, explicitly requiring route files is perfectly reasonable. Introduce automatic module route discovery only when it provides a real benefit.

---

# 8. Module Communication

Modules should communicate through clearly defined services, contracts, and events.

Example appointment workflow:

```text
Patient requests appointment
        |
        v
Appointments Module
        |
        v
AppointmentRequested Event
        |
        +------------------------+
        |                        |
        v                        v
Notification Listener      Audit Listener
        |                        |
        v                        v
Notification Core           Audit Core
        |
        v
Email / SMS / WhatsApp
```

The Appointments module should not directly implement SMS or WhatsApp delivery.

Another example:

```text
Consultation completed
        |
        v
Consultations Module
        |
        v
ConsultationCompleted Event
        |
        +-------------------------+
        |                         |
        v                         v
Dashboard Listener         Notification Listener
```

Use synchronous calls when a result is immediately required. Use events and queued listeners for secondary work such as notifications, analytics updates, and external integrations.

Avoid creating events for every small operation. Use them where other parts of the application genuinely need to react.

---

# 9. Naming and Coding Conventions

## Controllers

Controllers should handle HTTP requests and responses.

Avoid placing complex business operations inside controllers.

## Actions

Actions represent a specific operation.

Examples:

* `CreatePatient`
* `ConfirmAppointment`
* `ShareConsultationSummary`
* `InviteStaffMember`

Use Actions when an operation has meaningful business logic or needs to be reused.

## Services

Services coordinate related operations or provide a cohesive domain capability.

Examples:

* `AppointmentService`
* `AvailabilityService`
* `NotificationDispatcher`

Avoid creating services that merely forward calls to a model.

## Models

Models represent persisted domain entities and their relationships.

Keep complex workflows out of model methods when they become difficult to maintain.

## Policies

Policies enforce access to specific resources.

For example, a doctor should only be able to access patient records belonging to their practice, subject to their permissions.

## DTOs

DTOs (Data Transfer Objects) represent structured data passed between application layers.

Use them when operations involve multiple values or when a stable input/output structure makes the code easier to understand.

## Events and Listeners

Events communicate that something happened.

Listeners react to those events without tightly coupling the originating module to every secondary operation.

---

# 10. Testing Organization

Keep tests organized around the same boundaries as the application.

### Unit tests

Test isolated business rules.

Examples:

* Appointment availability calculations.
* Appointment status transitions.
* Invoice calculations.
* Permission evaluation.
* Dashboard widget data preparation.

### Feature tests

Test complete user-facing workflows.

Examples:

* Doctor creates a patient.
* Secretary books an appointment.
* Doctor shares a consultation summary.
* Patient requests an appointment.
* Doctor confirms an appointment.

### Integration tests

Test interactions with external services and infrastructure.

Examples:

* SMS provider integration.
* WhatsApp provider integration.
* Email delivery.
* Payment provider integration.
* File storage.

### Critical security tests

Prioritize cross-practice access tests.

For example:

* Doctor A cannot access Doctor B's patients.
* Secretary A cannot modify Doctor B's appointments.
* Patient A cannot view another patient's private documents.
* A revoked employee cannot continue accessing practice resources.
* A patient can only access consultation summaries explicitly shared with them.

---

# 11. Documentation Strategy

The `docs/` directory should describe how the project works, not simply repeat the code.

Keep the following documentation updated:

| Document                            | What it should explain                           |
| ----------------------------------- | ------------------------------------------------ |
| architecture/overview.md            | Overall architecture and design decisions        |
| architecture/module-dependencies.md | Which modules can depend on which others         |
| infrastructure/multi-tenancy.md     | Practice isolation and organization context      |
| infrastructure/authorization.md     | Roles, permissions, and policies                 |
| infrastructure/notifications.md     | Notification channels and delivery flow          |
| modules/appointments.md             | Appointment rules, statuses, and workflows       |
| modules/patients.md                 | Patient identity and practice records            |
| workflows/appointment-lifecycle.md  | Appointment lifecycle from request to completion |
| security/privacy.md                 | Sensitive data handling and access rules         |
| development/adding-a-module.md      | How to create and register a new module          |

Every major module should document:

1. Its purpose.
2. What data it owns.
3. Its main models and relationships.
4. Its public services and actions.
5. Its events and listeners.
6. Its permissions.
7. Its dependencies on other modules.
8. Its important business rules.
9. Its tests.

---

# 12. Recommended Development Order

Do not implement every directory and abstraction immediately. Build the architecture progressively.

| Phase                       | Implementation                                                                 |
| --------------------------- | ------------------------------------------------------------------------------ |
| 1. Foundation               | Authentication, organizations, multi-tenancy, authorization, storage, auditing |
| 2. Doctor workspace         | Doctor application, layouts, navigation, dashboard foundation                  |
| 3. Patient CRM              | Patient profiles, practice records, patient search                             |
| 4. Appointments             | Working hours, availability, appointment requests, instant booking             |
| 5. Consultations            | Consultation records, internal notes, shared summaries                         |
| 6. Billing                  | Invoices, payments, balances                                                   |
| 7. Staff                    | Invitations, membership, role and permission management                        |
| 8. Public profiles          | Doctor public pages and profile customization                                  |
| 9. Analytics                | Reports and dashboard widgets                                                  |
| 10. Patient application     | Discovery, booking, patient history                                            |
| 11. Platform administration | Verification, subscriptions, moderation, administration                        |

Build the central notification infrastructure early, then integrate it into each module as its workflows become available.

---

# 13. Architectural Rules to Maintain

These rules will help prevent the project from becoming difficult to maintain as it grows.

1. **No business logic in application controllers.** Controllers should delegate operations to module actions or services.
2. **No cross-module database shortcuts.** Prefer a module's public service, contract, or event instead of manipulating another module's internal implementation.
3. **No unrestricted cross-practice queries.** Every practice-owned resource must be accessed within an authorized organization context.
4. **No duplicated business logic between applications.** Doctor, Patient, and Admin interfaces should reuse the same domain modules.
5. **No direct notification-provider calls from business modules.** Use the central notification infrastructure.
6. **No public storage for sensitive medical documents.**
7. **No unnecessary abstractions.** Introduce interfaces, factories, repositories, and base classes when there is a concrete need.
8. **No premature microservices.** Keep the initial architecture as a modular monolith.
9. **Every important workflow needs tests.** Especially booking, permissions, data isolation, and consultation sharing.
10. **Document important architectural decisions.** Record why a decision was made, not just what was implemented.

## Final Recommendation

Start with the following top-level structure:

```text
app/
├── Applications/
├── Core/
├── Modules/
├── Shared/
└── Providers/
```

Treat each business module as an independently understandable part of the platform, but keep deployment and infrastructure centralized.

This gives you a clean foundation for the initial doctor CRM while allowing the public profiles, patient marketplace, and administrative environment to grow without requiring a major restructuring later.



