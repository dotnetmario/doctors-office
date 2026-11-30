Your concern is justified. The previous structure was a possible architecture for a mature SaaS, not a list of folders you should create immediately.

Some of those concepts are useful, but others can introduce unnecessary complexity if you use them everywhere.

Since you're already familiar with Laravel, PHP, controllers, models, middleware, and services, I'll explain these concepts by connecting them to the Laravel development workflow you already know.

My recommendation is to start with a much simpler architecture and introduce the other concepts only when you encounter a situation where they solve a real problem.

# 1. First, understand the big picture

Think of your application as having three responsibilities:

1. Applications — How users interact with the system

Controllers, middleware, validation, and preparing data for pages or API responses.

Doctor interface · Patient interface · Admin interface

2. Modules — What the system does

Patient management, appointments, consultations, billing, staff management, etc.

Business rules and operations

3. Core — Capabilities shared by the entire system

Authentication, organization context, notifications, file storage, auditing, etc.

Infrastructure and common platform functionality

For example, imagine a secretary creates a new patient:

1. The Doctor application receives the HTTP request.

2. The controller validates the request and checks permissions.

3. The Patients module creates the patient record.

4. The Core auditing functionality records the operation.

5. The application returns the result to the browser.

Each layer has a different responsibility.

# 2. Understanding Applications

Let's start with the directory you already understand.

```
app/
└── Applications/
    └── Doctor/
        ├── Controllers/
        ├── Middleware/
        ├── ViewModels/
        └── Resources/
```

The purpose of this directory is to organize the different interfaces of your SaaS.

You have three applications:

* Doctor: the doctor's dashboard and practice-management interface.

* Patient: the patient-facing interface.

* Admin: the platform administration interface.

These applications use the same business modules.

## 2.1 Controllers

You already know this one.

A controller receives an HTTP request, coordinates the operation, and returns a response.

For example:

`app/Applications/Doctor/Controllers/PatientController.php`

PHP

```
class PatientController extends Controller
{
    public function store(
        StorePatientRequest $request,
        CreatePatient $action
    ) {
        $patient = $action->execute(
            $request->validated()
        );

        return redirect()
            ->route('doctor.patients.show', $patient)
            ->with('success', 'Patient created successfully.');
    }
}
```

Notice something important: the controller doesn't contain the actual patient creation logic.

It delegates that responsibility to the Patients module.

We'll discuss `CreatePatient` later.

## 2.2 Middleware

Middleware executes before or after a request reaches your controller.

Examples:

* Ensure the user is authenticated.

* Ensure the user is a doctor or authorized employee.

* Resolve the current practice.

* Check whether the practice subscription is active.

* Check whether a user has completed verification.

For example:

PHP

```
class ResolvePractice
{
    public function handle($request, Closure $next)
    {
        $practice = auth()->user()
            ->currentPractice();

        if (!$practice) {
            abort(403);
        }

        app(CurrentPractice::class)->set($practice);

        return $next($request);
    }
}
```

The `CurrentPractice` class would belong to your Core multi-tenancy functionality.

## 2.3 ViewModels

Optional

Presentation layer

This is probably one of the least familiar concepts because ViewModels are not a built-in Laravel requirement.

A ViewModel prepares data specifically for a page.

Imagine your doctor dashboard displays:

* Today's appointments.

* Total patients.

* Pending requests.

* Monthly revenue.

* Recent activities.

You could retrieve all this information inside your controller.

But eventually, the controller becomes crowded with data preparation.

Instead, you can create:

`app/Applications/Doctor/ViewModels/DashboardViewModel.php`

PHP

```
class DashboardViewModel
{
    public function __construct(
        public int $totalPatients,
        public int $todayAppointments,
        public int $pendingRequests,
        public float $monthlyRevenue,
    ) {}

    public static function fromPractice(Practice $practice): self
    {
        return new self(
            totalPatients: $practice->patients()->count(),

            todayAppointments: $practice->appointments()
                ->whereDate('scheduled_at', today())
                ->count(),

            pendingRequests: $practice->appointments()
                ->where('status', 'pending')
                ->count(),

            monthlyRevenue: 0
        );
    }
}
```

Then your controller becomes:

PHP

```
class DashboardController extends Controller
{
    public function index()
    {
        $viewModel = DashboardViewModel::fromPractice(
            app(CurrentPractice::class)->get()
        );

        return view('doctor.dashboard', compact('viewModel'));
    }
}
```

And in Blade:

blade

```
<h3>{{ $viewModel->totalPatients }}</h3>

<p>Today's appointments: 
    {{ $viewModel->todayAppointments }}
</p>

<p>Pending requests:
    {{ $viewModel->pendingRequests }}
</p>
```

Why use this?

It separates preparing page data from handling HTTP requests.

However, for a simple page, you don't need a ViewModel. A normal controller with a few variables is perfectly fine.

I would introduce ViewModels when your dashboard, calendar, or other complex pages start requiring a lot of data preparation.

## 2.4 Resources

Useful for APIs

Laravel API Resources are a built-in Laravel feature.

They control how your models are converted into JSON responses.

Imagine your Patient model contains:

```
Patient
├── id
├── organization_id
├── first_name
├── last_name
├── email
├── phone
├── internal_notes
├── created_at
└── updated_at
```

You probably don't want to expose every database column when returning patient information through an API.

Create:

`app/Applications/Doctor/Resources/PatientResource.php`

PHP

```
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PatientResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'name' => $this->first_name . ' ' . $this->last_name,

            'email' => $this->email,

            'phone' => $this->phone,

            'created_at' => $this->created_at,
        ];
    }
}
```

Use it in your controller:

PHP

```
public function show(Patient $patient)
{
    return new PatientResource($patient);
}
```

Your API response becomes:

JSON

```
{
    "data": {
        "id": 15,
        "name": "John Doe",
        "email": "john@example.com",
        "phone": "+212600000000",
        "created_at": "2026-11-18T10:00:00"
    }
}
```

This is particularly useful when your Patient application or a mobile application consumes your backend API.

My recommendation: Don't create a Resources folder for every application unless you actually need API resources. Laravel's normal Blade responses don't require them.

# 3. Understanding Core

This is where the architecture needs a little more explanation.

The Core directory contains functionality that is shared across multiple business modules.

For example, imagine you have:

* Patients

* Appointments

* Consultations

* Billing

All four modules might need to send notifications, store files, or check the current practice.

You don't want to implement those capabilities separately in every module.

That's why Core exists.

Let's go through its folders.

## 3.1 Services

A Service is a class responsible for performing a related set of operations.

In Laravel, you've probably already created service classes.

For example:

`app/Core/Notifications/NotificationService.php`

Imagine you want a single way to send notifications regardless of the channel.

PHP

```
class NotificationService
{
    public function send(
        User $user,
        string $message,
        string $channel = 'email'
    ) {
        switch ($channel) {
            case 'email':
                // Send email
                break;

            case 'sms':
                // Send SMS
                break;

            case 'whatsapp':
                // Send WhatsApp message
                break;
        }
    }
}
```

Your Appointments module doesn't need to know how WhatsApp works.

It simply calls:

PHP

```
$notificationService->send(
    $patient,
    'Your appointment has been confirmed.',
    'sms'
);
```

The same service can be used by Patients, Consultations, Billing, and other modules.

That's the purpose of a Core Service.

Other examples:

| Service             | Responsibility                                  |
| ------------------- | ----------------------------------------------- |
| NotificationService | Send notifications                              |
| FileStorageService  | Upload, retrieve and delete files               |
| AuditService        | Record important platform activities            |
| CurrentPractice     | Resolve the active practice                     |
| EncryptionService   | Centralized encryption functionality, if needed |

Important: Don't put every service in Core. Only put services there when they provide functionality shared across the platform.

## 3.2 Actions

An Action represents one specific operation.

For example:

* Create a patient.

* Confirm an appointment.

* Generate an invoice.

* Share a consultation summary.

You might wonder: isn't that what Services do?

They are related concepts, but their responsibilities can differ.

An Action usually performs one well-defined operation. A Service usually groups related capabilities.

Example:

```
Appointments/
├── Actions/
│   ├── CreateAppointment.php
│   ├── ConfirmAppointment.php
│   ├── CancelAppointment.php
│   └── RescheduleAppointment.php
│
└── Services/
    └── AvailabilityService.php
```

An Action:

`ConfirmAppointment.php`

PHP

```
class ConfirmAppointment
{
    public function execute(Appointment $appointment): Appointment
    {
        $appointment->update([
            'status' => 'confirmed'
        ]);

        event(new AppointmentConfirmed($appointment));

        return $appointment;
    }
}
```

A Service:

`AvailabilityService.php`

PHP

```
class AvailabilityService
{
    public function getAvailableSlots(
        Practice $practice,
        Carbon $date
    ) {
        // Retrieve working hours.
        // Retrieve existing appointments.
        // Calculate available slots.
        // Return available slots.
    }
}
```

The difference is that the Action performs a particular operation, whereas the Service provides a reusable capability.

You don't have to use both.

For a small module, you could put everything in a service:

PHP

```
class AppointmentService
{
    public function create(array $data) { }

    public function confirm(Appointment $appointment) { }

    public function cancel(Appointment $appointment) { }

    public function reschedule(Appointment $appointment, array $data) { }
}
```

That's perfectly acceptable.

My preference for your project would be:

* Use Actions for distinct business operations.

* Use Services for reusable functionality that doesn't represent just one operation.

* Don't create both when one class is sufficient.

## 3.3 Contracts

Use when needed

A Contract is an interface that defines what a class must implement.

It doesn't contain the actual implementation.

Imagine you want to support multiple SMS providers in the future.

You might start with Provider A and eventually switch to Provider B.

Instead of writing your notification system specifically for Provider A, define a contract.

`app/Core/Notifications/Contracts/SmsProvider.php`

PHP

```
interface SmsProvider
{
    public function send(
        string $phone,
        string $message
    ): bool;
}
```

Then implement it:

`app/Core/Notifications/Providers/ProviderA.php`

PHP

```
class ProviderA implements SmsProvider
{
    public function send(
        string $phone,
        string $message
    ): bool {
        // Call Provider A API.

        return true;
    }
}
```

Another implementation:

PHP

```
class ProviderB implements SmsProvider
{
    public function send(
        string $phone,
        string $message
    ): bool {
        // Call Provider B API.

        return true;
    }
}
```

Your notification service depends on the interface:

PHP

```
class SmsNotificationService
{
    public function __construct(
        private SmsProvider $provider
    ) {}

    public function send(string $phone, string $message): bool
    {
        return $this->provider->send($phone, $message);
    }
}
```

Laravel's service container can decide which implementation to use:

PHP

```
$this->app->bind(
    SmsProvider::class,
    ProviderA::class
);
```

Now you can switch providers without changing your notification service.

When should you use Contracts?

Use them when:

* You have multiple possible implementations.

* You integrate with an external provider.

* You need to isolate a dependency.

* You want a clearly defined interface between components.

Don't create an interface for every single service or class. It adds files without necessarily adding value.

## 3.4 Middleware

Core middleware provides functionality that can apply to several applications.

For example:

* Resolve current organization.

* Ensure a user belongs to an active organization.

* Check platform-wide account restrictions.

Application-specific middleware can remain in the Applications directory.

## 3.5 Scopes

A Scope is a way to restrict which database records a query returns.

For example, your practice should only see its own patients.

A Laravel global scope could look like this:

PHP

```
class PracticeScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $practice = app(CurrentPractice::class)->get();

        if ($practice) {
            $builder->where(
                $model->getTable() . '.organization_id',
                $practice->id
            );
        }
    }
}
```

You can attach it to the Patient model:

PHP

```
protected static function booted(): void
{
    static::addGlobalScope(new PracticeScope);
}
```

Be careful with global scopes: background jobs, platform administration, and cross-practice workflows may need different access paths. Never treat a scope as your only security control; also authorize access and test tenant isolation.

## 3.6 Other Core folders

You don't need all of these from day one.

| Folder        | What belongs there                                    |
| ------------- | ----------------------------------------------------- |
| `Exceptions/` | Custom exceptions used across Core                    |
| `Enums/`      | Shared enumerations, such as notification channels    |
| `Contracts/`  | Interfaces shared by infrastructure components        |
| `Jobs/`       | Background jobs used by shared infrastructure         |
| `Events/`     | Platform-wide events, if genuinely shared             |
| `Support/`    | Small infrastructure helpers that don't fit elsewhere |

For example, a `SendNotificationJob` could belong to Core because the central notification system uses it.

But `GenerateInvoiceJob` belongs to Billing, not Core.

# 4. Understanding Modules

Now we get to the most important part of your project.

The Modules directory contains the actual business functionality.

I would organize it around the features of your SaaS.

```
app/Modules/
│
├── Patients/
├── Appointments/
├── Consultations/
├── Billing/
├── Staff/
├── DoctorProfiles/
└── Analytics/
```

Each module owns its own business logic.

Let's use Patients as an example.

## 4.1 Models

This is the familiar Laravel concept.

Models represent database entities.

```
Patients/
└── Models/
    ├── Patient.php
    ├── PatientProfile.php
    └── PatientNote.php
```

Example:

PHP

```
class Patient extends Model
{
    protected $fillable = [
        'organization_id',
        'first_name',
        'last_name',
        'email',
        'phone',
    ];

    public function notes()
    {
        return $this->hasMany(PatientNote::class);
    }
}
```

Models belong to the module that owns the corresponding business entity.

## 4.2 Requests

Laravel validation

Requests contain HTTP validation rules and sometimes request-specific authorization.

For example:

`Patients/Requests/StorePatientRequest.php`

PHP

```
class StorePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email'],
            'phone' => ['required', 'string'],
        ];
    }
}
```

Why put this inside the module?

Because patient creation rules belong to Patients, regardless of whether the request originates from the Doctor application or another authorized interface.

One important distinction: Form Requests validate incoming HTTP data. Business rules that must also apply to queued jobs, internal calls, or other entry points should live in the module's business logic too.

## 4.3 Actions

We discussed Actions in Core, but here they have a slightly different role.

Module Actions implement business operations belonging to that module.

Example:

`Patients/Actions/CreatePatient.php`

PHP

```
class CreatePatient
{
    public function execute(array $data): Patient
    {
        $practice = app(CurrentPractice::class)->get();

        $patient = Patient::create([
            'organization_id' => $practice->id,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'],
        ]);

        return $patient;
    }
}
```

The Action handles the actual creation.

It doesn't care whether the request came from a doctor, secretary, or another authorized interface.

That separation is useful because the same operation can be reused.

## 4.4 Services

Services provide reusable functionality related to the module.

For example:

`Patients/Services/PatientSearchService.php`

PHP

```
class PatientSearchService
{
    public function search(string $term)
    {
        return Patient::query()
            ->where(function ($query) use ($term) {
                $query->where('first_name', 'like', "%{$term}%")
                    ->orWhere('last_name', 'like', "%{$term}%")
                    ->orWhere('phone', 'like', "%{$term}%");
            })
            ->get();
    }
}
```

You could also have:

* PatientHistoryService.

* PatientStatisticsService.

* PatientDocumentService.

Again, only create these when they provide meaningful functionality.

## 4.5 Policies

Very important for your SaaS

Policies determine whether a user is allowed to perform an operation on a specific resource.

Imagine Doctor A and Doctor B both use your SaaS.

Doctor A must not access Doctor B's patients.

You can create:

`Patients/Policies/PatientPolicy.php`

PHP

```
class PatientPolicy
{
    public function view(User $user, Patient $patient): bool
    {
        return $user->belongsToPractice(
            $patient->organization_id
        ) && $user->can('patients.view');
    }

    public function update(User $user, Patient $patient): bool
    {
        return $user->belongsToPractice(
            $patient->organization_id
        ) && $user->can('patients.update');
    }
}
```

Then in your controller or Action:

PHP

```
$this->authorize('update', $patient);
```

The distinction is:

* Middleware: Can this user enter this area?

* Policy: Can this user perform this operation on this particular resource?

* Permission: Does this user have the required capability?

For example, a secretary may enter the Doctor application but might not have permission to edit consultation records.

Policies are particularly important in your multi-practice architecture.

## 4.6 DTOs

Optional

DTO stands for Data Transfer Object.

It is simply an object used to carry structured data between parts of your application.

You might wonder why you would need one when PHP arrays already exist.

Consider creating an appointment. You might need:

* Patient ID.

* Practice ID.

* Appointment date.

* Start time.

* End time.

* Appointment type.

* Booking source.

You could pass all of these as an array:

PHP

```
$appointmentService->create([
    'patient_id' => 15,
    'organization_id' => 2,
    'date' => '2026-11-20',
    'start_time' => '10:00',
    'end_time' => '10:30',
]);
```

Or create a DTO:

`Appointments/DTOs/CreateAppointmentData.php`

PHP

```
class CreateAppointmentData
{
    public function __construct(
        public int $patientId,
        public int $organizationId,
        public Carbon $date,
        public string $startTime,
        public string $endTime,
    ) {}
}
```

Then:

PHP

```
$data = new CreateAppointmentData(
    patientId: 15,
    organizationId: 2,
    date: Carbon::parse('2026-11-20'),
    startTime: '10:00',
    endTime: '10:30',
);
```

And:

PHP

```
$appointmentService->create($data);
```

The benefit is that your method receives a predictable structure with defined types instead of an arbitrary array.

DTOs are useful when:

* An operation has many input fields.

* Several classes pass the same structured data around.

* You want explicit types.

* You want to separate input data from Eloquent models.

For simple CRUD operations, don't bother creating DTOs. `$request->validated()` is often enough.

## 4.7 Events

Events announce that something happened.

For example, after an appointment is confirmed:

PHP

```
event(new AppointmentConfirmed($appointment));
```

The event itself is just a class carrying the relevant information:

PHP

```
class AppointmentConfirmed
{
    public function __construct(
        public Appointment $appointment
    ) {}
}
```

Other parts of the system can listen for it.

For example:

```
AppointmentConfirmed
        |
        ├── SendAppointmentNotification
        |
        ├── RecordAppointmentActivity
        |
        └── UpdateAnalytics
```

This allows the Appointments module to remain independent from the implementation of notifications and analytics.

## 4.8 Listeners

Listeners react to events.

Example:

`Appointments/Listeners/SendAppointmentNotification.php`

PHP

```
class SendAppointmentNotification
{
    public function handle(AppointmentConfirmed $event): void
    {
        $appointment = $event->appointment;

        app(NotificationService::class)->send(
            $appointment->patient,
            'Your appointment has been confirmed.'
        );
    }
}
```

A listener should respond to an event, not become a place where unrelated business logic accumulates.

## 4.9 Jobs

Jobs represent work that can be executed in the background.

Examples:

* Send appointment reminders.

* Generate invoice PDFs.

* Process large reports.

* Send bulk notifications.

* Process uploaded documents.

For example:

`Appointments/Jobs/SendAppointmentReminder.php`

PHP

```
class SendAppointmentReminder implements ShouldQueue
{
    public function __construct(
        public Appointment $appointment
    ) {}

    public function handle(): void
    {
        // Send reminder through notification service.
    }
}
```

Dispatch it:

PHP

```
SendAppointmentReminder::dispatch($appointment)
    ->delay(now()->addDay());
```

Jobs are particularly useful when an operation takes time or should not delay the user's HTTP request.

## 4.10 Enums

Enums define a fixed set of possible values.

For example:

`Appointments/Enums/AppointmentStatus.php`

PHP

```
enum AppointmentStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Cancelled = 'cancelled';
    case Completed = 'completed';
    case NoShow = 'no_show';
}
```

Use them when you have a controlled list of values that appears throughout the application.

They help avoid mistakes such as writing `'confirm'`, `'confirmed'`, and `'Confirm'` in different places.

## 4.11 Exceptions

Exceptions represent errors or exceptional business situations.

For example:

* AppointmentSlotUnavailable.

* PatientAlreadyExists.

* PracticeAccessDenied.

You might throw:

PHP

```
throw new AppointmentSlotUnavailable(
    'The selected appointment slot is no longer available.'
);
```

This is useful when the exception has a specific meaning and needs special handling.

Don't create a custom exception for every possible validation error.

## 4.12 Support

Use sparingly

Support is usually a place for small internal classes that don't fit naturally into the other folders.

For example:

```
Appointments/
└── Support/
    ├── AppointmentDateFormatter.php
    └── AppointmentStatusLabel.php
```

However, I would avoid using Support as a general-purpose dumping ground.

If you don't know where a class belongs, first ask what responsibility it has. It may actually belong in Services, Actions, or another more specific folder.

# 5. Understanding Shared

This folder is different from Core.

Core contains shared platform capabilities. Shared contains reusable code and concepts that are not specific to one business module.

For example:

```
app/Shared/
├── Enums/
├── Exceptions/
├── Traits/
├── Contracts/
├── ValueObjects/
└── Rules/
```

You don't need all of these.

Let's understand the less familiar ones.

## 5.1 Contracts

We discussed interfaces in Core.

The same concept applies here, but the interface should be genuinely shared by different parts of the application.

For example:

PHP

```
interface HasPublicProfile
{
    public function getPublicProfileUrl(): string;
}
```

Different models could implement this interface.

However, don't create Shared Contracts simply because you want to put all interfaces in one place.

If an interface only makes sense within the Notifications module, keep it there.

## 5.2 ValueObjects

Advanced / optional

A Value Object represents a value with its own meaning and rules.

Let's take money as an example.

In your SaaS, you will work with:

* Invoice amounts.

* Payments.

* Outstanding balances.

* Service prices.

You could represent money as a simple decimal:

PHP

```
$price = 250.00;
```

But this doesn't tell you which currency it uses or how calculations should behave.

A Money Value Object could look like this:

PHP

```
class Money
{
    public function __construct(
        public readonly int $amountInMinorUnits,
        public readonly string $currency = 'MAD'
    ) {}

    public function add(Money $other): Money
    {
        if ($this->currency !== $other->currency) {
            throw new InvalidArgumentException(
                'Cannot add different currencies.'
            );
        }

        return new Money(
            $this->amountInMinorUnits + $other->amountInMinorUnits,
            $this->currency
        );
    }
}
```

Usage:

PHP

```
$invoice = new Money(25000); // 250.00 MAD
$payment = new Money(10000); // 100.00 MAD

$balance = $invoice->add(
    new Money(-$payment->amountInMinorUnits)
);
```

This example uses minor currency units to avoid floating-point arithmetic problems.

You could instead introduce methods such as `subtract()` and `format()`.

The important idea is that the object represents a meaningful value, rather than just storing a primitive number.

Other possible Value Objects:

* PhoneNumber.

* EmailAddress.

* Address.

* DateRange.

* Money.

You do not need to introduce Value Objects everywhere. For your initial version, ordinary Laravel models, enums, and validated data will cover most requirements.

## 5.3 Rules

Rules represent reusable validation or business constraints.

Laravel already provides validation rules, including custom Rule classes.

For example, you might want to ensure an appointment date is not in the past.

PHP

```
class AppointmentNotInPast implements ValidationRule
{
    public function validate(
        string $attribute,
        mixed $value,
        Closure $fail
    ): void {
        if (Carbon::parse($value)->isPast()) {
            $fail('The appointment date must be in the future.');
        }
    }
}
```

You can use it in a Form Request:

PHP

```
public function rules(): array
{
    return [
        'scheduled_at' => [
            'required',
            new AppointmentNotInPast(),
        ],
    ];
}
```

However, there's an important distinction:

* Validation rules check whether submitted input is acceptable.

* Business rules enforce whether an operation is allowed by the domain.

For example, checking whether an appointment slot is still available is not just input validation. It must be checked when the appointment is actually created, including inside the appropriate database transaction.

Keep module-specific rules inside their modules. Put something in Shared only when it is genuinely reused across different domains.

## 5.4 Traits

Traits allow you to reuse methods across multiple classes.

For example:

PHP

```
trait HasUuid
{
    protected static function bootHasUuid(): void
    {
        static::creating(function ($model) {
            $model->uuid ??= (string) Str::uuid();
        });
    }
}
```

Then:

PHP

```
class Patient extends Model
{
    use HasUuid;
}
```

Use traits for small, cohesive reusable behavior. Don't use them as a replacement for services or to hide complex business logic.

## 5.5 Enums and Exceptions

These are the same concepts we discussed earlier.

Keep an enum in Shared only if multiple modules genuinely use it.

For example, a shared `Currency` enum might be useful for Billing and Subscriptions.

# 6. Putting Everything Together: A Real Workflow

Let's walk through a complete example: a secretary creates a patient in the Doctor application.

This is where all the concepts become easier to understand.

Imagine the user submits this form:

```
First name: John
Last name: Doe
Phone: +212600000000
Email: john@example.com
```

The request follows this path:

Browser

POST /doctor/patients

Middleware

Authentication, practice context, application access

Doctor PatientController

Receives the request and coordinates the operation

StorePatientRequest

Validates the submitted information

Patients module — CreatePatient Action

Performs the patient creation operation

Patient Model

Persists the patient in the database

Core — Auditing

Records the important operation

Doctor application response

Redirects to the patient's page

Here is how the relevant files would look:

```
app/
│
├── Applications/
│   └── Doctor/
│       └── Controllers/
│           └── PatientController.php
│
├── Core/
│   ├── MultiTenancy/
│   │   └── CurrentPractice.php
│   │
│   └── Auditing/
│       └── AuditService.php
│
└── Modules/
    └── Patients/
        ├── Actions/
        │   └── CreatePatient.php
        │
        ├── Models/
        │   └── Patient.php
        │
        ├── Requests/
        │   └── StorePatientRequest.php
        │
        └── Policies/
            └── PatientPolicy.php
```

This is the important part: each file has one clear responsibility.

The same `CreatePatient` Action could later be used by another authorized interface without copying the patient creation logic.

# 7. My Recommended Structure for Your Actual Project

After explaining all these concepts, I would simplify the original structure.

You don't need to start with every folder.

Here is the structure I would actually create for the first development phase:

```
app/
│
├── Applications/
│   ├── Doctor/
│   │   ├── Controllers/
│   │   └── Middleware/
│   │
│   ├── Patient/
│   │   ├── Controllers/
│   │   └── Middleware/
│   │
│   └── Admin/
│       ├── Controllers/
│       └── Middleware/
│
├── Core/
│   ├── MultiTenancy/
│   │   ├── CurrentPractice.php
│   │   └── Middleware/
│   │
│   ├── Notifications/
│   │   └── NotificationService.php
│   │
│   ├── Storage/
│   │   └── FileStorageService.php
│   │
│   └── Auditing/
│       └── AuditService.php
│
├── Modules/
│   ├── Patients/
│   │   ├── Models/
│   │   ├── Requests/
│   │   ├── Controllers/
│   │   ├── Actions/
│   │   └── Policies/
│   │
│   ├── Appointments/
│   │   ├── Models/
│   │   ├── Requests/
│   │   ├── Controllers/
│   │   ├── Actions/
│   │   ├── Services/
│   │   ├── Enums/
│   │   └── Policies/
│   │
│   ├── Consultations/
│   ├── Billing/
│   └── Staff/
│
├── Shared/
│   └── Enums/
│
└── Providers/
```

You can add `Events`, `Listeners`, `Jobs`, `DTOs`, `Contracts`, and other folders when you have a concrete reason to use them.

A few additional points:

* You don't have to duplicate Controllers in Applications and Modules. If a controller belongs exclusively to the Doctor interface, keep it in `Applications/Doctor/Controllers`. If it is a genuinely reusable API endpoint or belongs to the module itself, put it in the module.

* You can keep ordinary Laravel `Models`, `Requests`, `Policies`, and `Resources` in their standard locations if that feels more natural. The modular structure is an organizational choice, not a Laravel requirement.

* Don't create empty folders just because they appear in an architecture diagram.

# 8. Quick reference: What goes where?

Keep this table as a reference while developing.

| Concept      | What it contains                       | Example                       |
| ------------ | -------------------------------------- | ----------------------------- |
| Controllers  | HTTP request handling                  | `PatientController`           |
| Middleware   | Request restrictions and context       | `ResolvePractice`             |
| ViewModels   | Data prepared for a particular view    | `DashboardViewModel`          |
| Resources    | Model-to-JSON transformation           | `PatientResource`             |
| Models       | Database entities and relationships    | `Patient`                     |
| Requests     | HTTP input validation                  | `StorePatientRequest`         |
| Actions      | One specific business operation        | `CreatePatient`               |
| Services     | Reusable related operations            | `AvailabilityService`         |
| Contracts    | Interfaces                             | `SmsProvider`                 |
| DTOs         | Structured data passed between classes | `CreateAppointmentData`       |
| Policies     | Authorization of specific resources    | `PatientPolicy`               |
| Events       | Announce something happened            | `AppointmentConfirmed`        |
| Listeners    | React to events                        | `SendAppointmentNotification` |
| Jobs         | Background work                        | `SendAppointmentReminder`     |
| Enums        | Fixed sets of values                   | `AppointmentStatus`           |
| Exceptions   | Specific exceptional situations        | `AppointmentSlotUnavailable`  |
| ValueObjects | Values with domain meaning and rules   | `Money`                       |
| Rules        | Reusable validation constraints        | `AppointmentNotInPast`        |
| Traits       | Reusable class behavior                | `HasUuid`                     |
| Support      | Small internal utilities               | `DateFormatter`               |

# 9. Five rules I would follow

1. Don't create a class unless it has a clear responsibility. A folder structure should help you organize code, not force you to create unnecessary abstractions.

2. Don't confuse business logic with HTTP logic. Controllers handle requests; modules handle business operations.

3. Keep ownership clear. Patient logic belongs to Patients, appointment logic belongs to Appointments, and shared infrastructure belongs to Core.

4. Prefer simple Laravel conventions when possible. You don't need DTOs, interfaces, or Value Objects for every operation.

5. Protect practice data at every layer. Your multi-tenancy and authorization rules are more important than having a sophisticated folder structure.

My strongest recommendation: Start with Models, Controllers, Requests, Actions, Services, and Policies. Those six concepts will cover a large portion of your initial development. Add the others as the project grows.

You should be able to open any file in the project and immediately understand why it exists and which responsibility it owns. That's the real goal of a clean architecture.
