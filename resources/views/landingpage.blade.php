<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="shortcut icon" href="assets/images/favicon.svg" type="image/x-icon">

    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="{{ asset('js/bootstrap.js') }}"></script>
    <script src="{{ asset('js/jquery.js') }}"></script>
</head>

<body>

    <nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
        <div class="container">

            <a class="navbar-brand" href="#home">
                <span class="brand-icon"><i class="bi bi-heart-pulse-fill"></i></span>
                MediFlow
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
                aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">

                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#how-it-works">How it works</a></li>
                    <li class="nav-item"><a class="nav-link" href="#testimonials">Testimonials</a></li>
                    <li class="nav-item"><a class="nav-link" href="#pricing">Pricing</a></li>
                    <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
                </ul>

                <div class="d-flex gap-2 align-items-center">
                    @auth

                        <a href="{{ route('dashboard') }}" class="btn btn-outline-custom">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-custom">Log in</a>
                        <a href="{{ route('register') }}" class="btn btn-primary-custom">
                            Get started <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    @endauth
                </div>

            </div>
        </div>
    </nav>



    <section class="hero" id="home">
        <div class="container">
            <div class="row align-items-center g-5">

                <div class="col-lg-6">
                    <div class="hero-content">

                        <div class="section-label">
                            <i class="bi bi-stars"></i>
                            A smarter way to manage your practice
                        </div>

                        <h1>
                            Spend less time managing.
                            <span>More time caring.</span>
                        </h1>

                        <p class="hero-description">
                            Everything your medical practice needs in one place.
                            Manage patients, consultations, medical records and
                            prescriptions with a simpler, more organized workflow.
                        </p>

                        <div class="hero-actions">
                            <a href="/register" class="btn btn-primary-custom btn-lg">
                                Start your journey <i class="bi bi-arrow-right ms-2"></i>
                            </a>

                            <a href="#features" class="btn btn-outline-custom btn-lg">
                                Explore features
                            </a>
                        </div>

                        <div class="hero-trust">
                            <span><i class="bi bi-check-circle-fill"></i> Easy to use</span>
                            <span><i class="bi bi-check-circle-fill"></i> All-in-one workspace</span>
                            <span><i class="bi bi-check-circle-fill"></i> Built for doctors</span>
                        </div>

                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-visual">

                        <!-- Dashboard mockup -->
                        <div class="dashboard-window">

                            <div class="dashboard-topbar">
                                <div class="dashboard-dots">
                                    <span></span><span></span><span></span>
                                </div>
                                <small class="text-muted-custom" style="font-size:9px;">
                                    MEDIFLOW / DASHBOARD
                                </small>
                                <i class="bi bi-three-dots text-muted-custom"></i>
                            </div>

                            <div class="dashboard-content">

                                <div class="dashboard-welcome">
                                    <div>
                                        <h6>Good morning, Dr. Smith 👋</h6>
                                        <small>Here's what's happening with your practice today.</small>
                                    </div>
                                    <div class="dashboard-avatar">DS</div>
                                </div>

                                <div class="row g-2">

                                    <div class="col-4">
                                        <div class="mini-stat">
                                            <div class="mini-stat-icon icon-teal">
                                                <i class="bi bi-people"></i>
                                            </div>
                                            <strong>248</strong>
                                            <small>Total patients</small>
                                            <div class="trend mt-2">+12 this month</div>
                                        </div>
                                    </div>

                                    <div class="col-4">
                                        <div class="mini-stat">
                                            <div class="mini-stat-icon icon-blue">
                                                <i class="bi bi-calendar-check"></i>
                                            </div>
                                            <strong>18</strong>
                                            <small>Appointments</small>
                                            <div class="trend mt-2">Today's schedule</div>
                                        </div>
                                    </div>

                                    <div class="col-4">
                                        <div class="mini-stat">
                                            <div class="mini-stat-icon icon-green">
                                                <i class="bi bi-clipboard2-pulse"></i>
                                            </div>
                                            <strong>12</strong>
                                            <small>Consultations</small>
                                            <div class="trend mt-2">Today</div>
                                        </div>
                                    </div>

                                </div>

                                <div class="mini-panel">

                                    <div class="mini-panel-title">
                                        <strong>Upcoming appointments</strong>
                                        <small>View schedule <i class="bi bi-arrow-right"></i></small>
                                    </div>

                                    <div class="appointment-row">
                                        <div class="appointment-time">09:00</div>
                                        <div class="appointment-avatar">JD</div>
                                        <div class="appointment-info">
                                            <strong>John Doe</strong>
                                            <small>General consultation</small>
                                        </div>
                                        <span class="appointment-status">Confirmed</span>
                                    </div>

                                    <div class="appointment-row">
                                        <div class="appointment-time">09:30</div>
                                        <div class="appointment-avatar" style="background:#FCE7F3;color:#BE185D;">AM
                                        </div>
                                        <div class="appointment-info">
                                            <strong>Anna Miller</strong>
                                            <small>Follow-up visit</small>
                                        </div>
                                        <span class="appointment-status">Confirmed</span>
                                    </div>

                                    <div class="appointment-row">
                                        <div class="appointment-time">10:15</div>
                                        <div class="appointment-avatar" style="background:#FEF3C7;color:#B45309;">RK
                                        </div>
                                        <div class="appointment-info">
                                            <strong>Robert King</strong>
                                            <small>Medical examination</small>
                                        </div>
                                        <span class="appointment-status"
                                            style="background:var(--warning-light);color:var(--warning);">Pending</span>
                                    </div>

                                </div>

                            </div>
                        </div>

                        <!-- Floating notifications -->
                        <div class="floating-note one">
                            <div class="note-icon"><i class="bi bi-file-earmark-medical"></i></div>
                            <div>
                                <strong>Record updated</strong>
                                <small>Patient record saved</small>
                            </div>
                        </div>

                        <div class="floating-note two">
                            <div class="note-icon" style="background:var(--success-light);color:var(--success);">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div>
                                <strong>Appointment confirmed</strong>
                                <small>Your schedule is up to date</small>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>



    <section class="trust-strip">
        <div class="container">

            <p>One workspace for your entire practice</p>

            <div class="row g-4 align-items-center">

                <div class="col-6 col-md-3">
                    <div class="trust-item">
                        <i class="bi bi-person-vcard"></i> Patient management
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="trust-item">
                        <i class="bi bi-clipboard2-pulse"></i> Medical records
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="trust-item">
                        <i class="bi bi-prescription2"></i> Prescriptions
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="trust-item">
                        <i class="bi bi-graph-up-arrow"></i> Practice insights
                    </div>
                </div>

            </div>
        </div>
    </section>



    <section class="section section-soft" id="features">
        <div class="container">

            <div class="section-heading">
                <div class="section-label">
                    <i class="bi bi-grid"></i>
                    Everything in one place
                </div>

                <h2>All the tools you need to run your practice</h2>

                <p>
                    Stop switching between disconnected tools.
                    Bring your everyday medical and administrative tasks
                    together in one organized workspace.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon icon-teal">
                            <i class="bi bi-people"></i>
                        </div>
                        <h5>Patient management</h5>
                        <p>
                            Keep patient information organized. Access contact details,
                            history and important information from one place.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon icon-blue">
                            <i class="bi bi-calendar2-week"></i>
                        </div>
                        <h5>Appointment management</h5>
                        <p>
                            Organize your daily schedule, manage appointments and
                            keep track of upcoming visits.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon icon-green">
                            <i class="bi bi-clipboard2-pulse"></i>
                        </div>
                        <h5>Medical records</h5>
                        <p>
                            Maintain structured medical records and consultation
                            notes, with relevant patient information accessible when needed.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon icon-orange">
                            <i class="bi bi-prescription2"></i>
                        </div>
                        <h5>Prescription management</h5>
                        <p>
                            Create, organize and review prescriptions as part
                            of your consultation workflow.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon icon-cyan">
                            <i class="bi bi-bar-chart-line"></i>
                        </div>
                        <h5>Reports and insights</h5>
                        <p>
                            Understand your practice activity with useful summaries
                            covering patients, consultations and financial activity.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon icon-red">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <h5>Access and data controls</h5>
                        <p>
                            Organize access to sensitive practice information with
                            appropriate permissions and account controls.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>




    <section class="section spotlight">
        <div class="container">
            <div class="row align-items-center g-5">

                <div class="col-lg-6">

                    <div class="spotlight-content">

                        <div class="section-label">
                            <i class="bi bi-person-vcard"></i>
                            Your patients, organized
                        </div>

                        <h2>A complete picture of every patient, right when you need it.</h2>

                        <p>
                            Spend less time searching through files and scattered notes.
                            Keep essential patient information, medical history,
                            consultations and prescriptions connected.
                        </p>

                        <ul class="spotlight-list">
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Centralized patient profiles and contact information.</span>
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Organized consultation history and medical records.</span>
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Quick access to previous prescriptions and visits.</span>
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>A more consistent workflow from one consultation to the next.</span>
                            </li>
                        </ul>

                        <a href="/register" class="btn btn-primary-custom">
                            Explore the platform <i class="bi bi-arrow-right ms-1"></i>
                        </a>

                    </div>
                </div>

                <div class="col-lg-6">

                    <div class="spotlight-visual">

                        <div class="patient-card">

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <small class="text-muted-custom fw-bold">PATIENT PROFILE</small>
                                <span class="badge rounded-pill"
                                    style="background:var(--success-light);color:var(--success);">
                                    Active
                                </span>
                            </div>

                            <div class="patient-header">
                                <div class="patient-photo">JD</div>
                                <div>
                                    <h6>John Doe</h6>
                                    <small>Patient ID: #PT-00248</small>
                                </div>
                                <button class="btn btn-sm btn-outline-custom ms-auto">
                                    <i class="bi bi-three-dots"></i>
                                </button>
                            </div>

                            <div class="patient-details">
                                <div class="patient-detail">
                                    <small>Date of birth</small>
                                    <strong>12 March 1985</strong>
                                </div>
                                <div class="patient-detail">
                                    <small>Gender</small>
                                    <strong>Male</strong>
                                </div>
                                <div class="patient-detail">
                                    <small>Phone number</small>
                                    <strong>+212 600 000 000</strong>
                                </div>
                                <div class="patient-detail">
                                    <small>Last visit</small>
                                    <strong>18 Nov 2026</strong>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <strong style="font-size:11px;">Recent activity</strong>
                                <small class="text-primary-custom" style="font-size:10px;">View history</small>
                            </div>

                            <div class="record-entry">
                                <div class="d-flex justify-content-between">
                                    <strong><i class="bi bi-clipboard2-pulse text-primary-custom me-1"></i>
                                        Consultation</strong>
                                    <small>18 Nov 2026</small>
                                </div>
                                <small>General consultation · Dr. Smith</small>
                            </div>

                            <div class="record-entry">
                                <div class="d-flex justify-content-between">
                                    <strong><i class="bi bi-prescription2 text-primary-custom me-1"></i>
                                        Prescription</strong>
                                    <small>18 Nov 2026</small>
                                </div>
                                <small>Prescription #RX-00128</small>
                            </div>

                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>


    <section class="section section-soft" id="how-it-works">
        <div class="container">

            <div class="section-heading">
                <div class="section-label">
                    <i class="bi bi-lightning-charge"></i>
                    Simple by design
                </div>

                <h2>Get your practice organized in three steps</h2>

                <p>
                    A straightforward experience that helps you spend less time
                    managing administrative tasks and more time focusing on patients.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-number">01</div>
                        <h5>Create your workspace</h5>
                        <p>
                            Set up your account and add your practice information
                            to get your workspace ready.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-number">02</div>
                        <h5>Organize your patients</h5>
                        <p>
                            Add patient profiles, keep records organized and
                            manage your daily appointments.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-number">03</div>
                        <h5>Manage your practice</h5>
                        <p>
                            Handle consultations, prescriptions and reports
                            from your central dashboard.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </section>




    <section class="section" id="testimonials">
        <div class="container">

            <div class="section-heading">
                <div class="section-label">
                    <i class="bi bi-chat-quote"></i>
                    What doctors value
                </div>

                <h2>Designed around the needs of medical practices</h2>

                <p>
                    A good practice-management tool should make everyday work
                    clearer, simpler and more organized.
                </p>
            </div>

            <!--
            Replace these illustrative testimonials with real,
            approved customer feedback before publishing.
        -->

            <div class="row g-4">

                <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">

                        <div class="testimonial-stars">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>

                        <blockquote>
                            "Having patient information and consultation history
                            organized in one place makes the daily workflow much
                            easier to follow."
                        </blockquote>

                        <div class="testimonial-author">
                            <div class="testimonial-avatar icon-teal">SA</div>
                            <div>
                                <strong>Dr. Sarah Adams</strong>
                                <small>General Practitioner · Illustrative profile</small>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">

                        <div class="testimonial-stars">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>

                        <blockquote>
                            "I like the idea of having appointments, patient
                            records and prescriptions connected instead of
                            managing everything separately."
                        </blockquote>

                        <div class="testimonial-author">
                            <div class="testimonial-avatar icon-blue">MK</div>
                            <div>
                                <strong>Dr. Michael King</strong>
                                <small>Family Physician · Illustrative profile</small>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">

                        <div class="testimonial-stars">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>

                        <blockquote>
                            "A clear dashboard and structured reports can make
                            it easier to understand what's happening across
                            the practice."
                        </blockquote>

                        <div class="testimonial-author">
                            <div class="testimonial-avatar icon-orange">EL</div>
                            <div>
                                <strong>Dr. Emma Lewis</strong>
                                <small>Medical Specialist · Illustrative profile</small>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>



    <section class="section section-soft" id="pricing">
        <div class="container">

            <div class="section-heading">
                <div class="section-label">
                    <i class="bi bi-tags"></i>
                    Simple pricing
                </div>

                <h2>A plan that works for your practice</h2>

                <p>
                    Choose the level of functionality that fits your needs.
                    You can adjust your plan as your practice evolves.
                </p>
            </div>

            <!-- Illustrative prices: replace with actual commercial plans. -->
            <div class="row g-4 justify-content-center">

                <div class="col-md-6 col-lg-4">
                    <div class="pricing-card">

                        <h5>Starter</h5>
                        <p class="plan-description">For independent doctors getting organized.</p>

                        <div class="price">
                            99 <small>MAD / month</small>
                        </div>

                        <div class="pricing-divider"></div>

                        <ul class="pricing-features">
                            <li><i class="bi bi-check-circle-fill"></i> Patient management</li>
                            <li><i class="bi bi-check-circle-fill"></i> Appointment management</li>
                            <li><i class="bi bi-check-circle-fill"></i> Medical records</li>
                            <li><i class="bi bi-check-circle-fill"></i> Basic prescriptions</li>
                            <li><i class="bi bi-check-circle-fill"></i> Essential dashboard</li>
                        </ul>

                        <a href="/register" class="btn btn-outline-custom w-100">
                            Get started
                        </a>

                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="pricing-card featured">

                        <span class="popular-label">MOST POPULAR</span>

                        <h5>Professional</h5>
                        <p class="plan-description">For practices that need more control and insights.</p>

                        <div class="price">
                            199 <small>MAD / month</small>
                        </div>

                        <div class="pricing-divider"></div>

                        <ul class="pricing-features">
                            <li><i class="bi bi-check-circle-fill"></i> Everything in Starter</li>
                            <li><i class="bi bi-check-circle-fill"></i> Advanced practice reports</li>
                            <li><i class="bi bi-check-circle-fill"></i> Prescription management</li>
                            <li><i class="bi bi-check-circle-fill"></i> Expanded record management</li>
                            <li><i class="bi bi-check-circle-fill"></i> Additional workflow tools</li>
                        </ul>

                        <a href="/register" class="btn btn-primary-custom w-100">
                            Choose Professional
                        </a>

                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="pricing-card">

                        <h5>Custom</h5>
                        <p class="plan-description">For practices with specific operational requirements.</p>

                        <div class="price" style="font-size:30px;">
                            Let's talk
                        </div>

                        <div class="pricing-divider"></div>

                        <ul class="pricing-features">
                            <li><i class="bi bi-check-circle-fill"></i> Tailored requirements</li>
                            <li><i class="bi bi-check-circle-fill"></i> Custom onboarding discussion</li>
                            <li><i class="bi bi-check-circle-fill"></i> Practice-specific workflows</li>
                            <li><i class="bi bi-check-circle-fill"></i> Discussed support options</li>
                            <li><i class="bi bi-check-circle-fill"></i> Flexible arrangements</li>
                        </ul>

                        <a href="#contact" class="btn btn-outline-custom w-100">
                            Contact us
                        </a>

                    </div>
                </div>

            </div>

            <p class="text-center text-muted-custom mt-4" style="font-size:11px;">
                Illustrative plans and prices. Confirm your actual features, limits and billing terms before publishing.
            </p>

        </div>
    </section>



    <section class="section" id="faq">
        <div class="container">

            <div class="section-heading">
                <div class="section-label">
                    <i class="bi bi-question-circle"></i>
                    Frequently asked questions
                </div>

                <h2>Questions? We've got answers.</h2>

                <p>
                    Here are a few things you may want to know before
                    getting started with MediFlow.
                </p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <div class="accordion" id="faqAccordion">

                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faqOne" aria-expanded="true">
                                    What is MediFlow?
                                </button>
                            </h3>

                            <div id="faqOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    MediFlow is a practice-management platform designed
                                    to help doctors organize patient information,
                                    appointments, consultations, prescriptions and
                                    practice activity in one workspace.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faqTwo">
                                    Do I need technical knowledge to use it?
                                </button>
                            </h3>

                            <div id="faqTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    The platform is intended to provide a straightforward
                                    interface for everyday practice tasks. You should be
                                    able to work with its main features without needing
                                    programming or technical experience.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faqThree">
                                    Can I manage patient records and prescriptions?
                                </button>
                            </h3>

                            <div id="faqThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes. MediFlow is designed to bring patient profiles,
                                    medical records, consultation information and
                                    prescription workflows together. Available features
                                    depend on your subscription plan.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faqFour">
                                    Is my practice information protected?
                                </button>
                            </h3>

                            <div id="faqFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Protecting sensitive practice information should be
                                    a core part of the platform. Before using real patient
                                    data, review the product's implemented security
                                    controls, hosting arrangements, access permissions,
                                    backup procedures and applicable privacy requirements.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faqFive">
                                    Can I change my subscription later?
                                </button>
                            </h3>

                            <div id="faqFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Your subscription policy can define how upgrades,
                                    downgrades and cancellations work. Contact the team
                                    if you need help choosing a suitable plan.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faqSix">
                                    How can I get help or ask a question?
                                </button>
                            </h3>

                            <div id="faqSix" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Use the contact form below to send a question or
                                    request more information about the platform.
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </section>





    <section class="section contact-section" id="contact">
        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-5">

                    <div class="contact-info">

                        <div class="section-label">
                            <i class="bi bi-chat-dots"></i>
                            Let's talk
                        </div>

                        <h2>Have a question? We'd love to hear from you.</h2>

                        <p>
                            Whether you're exploring the platform, need help choosing
                            a plan or want to discuss your practice requirements,
                            send us a message.
                        </p>

                        <div class="contact-method">
                            <div class="contact-method-icon">
                                <i class="bi bi-envelope"></i>
                            </div>
                            <div>
                                <strong>Email us</strong>
                                <small>contact@mediflow.example</small>
                            </div>
                        </div>

                        <div class="contact-method">
                            <div class="contact-method-icon">
                                <i class="bi bi-clock"></i>
                            </div>
                            <div>
                                <strong>Response time</strong>
                                <small>We'll get back to you as soon as possible.</small>
                            </div>
                        </div>

                        <div class="contact-method">
                            <div class="contact-method-icon">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            <div>
                                <strong>Location</strong>
                                <small>Morocco</small>
                            </div>
                        </div>

                    </div>

                </div>

                <div class="col-lg-7">

                    <div class="contact-form-card">

                        <h4>Send us a message</h4>
                        <p>Fill in the details below and we'll be in touch.</p>

                        <form id="contactForm" action="/contact" method="POST">

                            <!-- Add Laravel @csrf when converting to Blade -->

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label for="contactName" class="form-label">Full name *</label>
                                    <input type="text" class="form-control" id="contactName" name="name"
                                        placeholder="Your full name" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="contactEmail" class="form-label">Email address *</label>
                                    <input type="email" class="form-control" id="contactEmail" name="email"
                                        placeholder="you@example.com" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="contactPhone" class="form-label">Phone number</label>
                                    <input type="tel" class="form-control" id="contactPhone" name="phone"
                                        placeholder="+212 600 000 000">
                                </div>

                                <div class="col-md-6">
                                    <label for="contactSubject" class="form-label">Subject *</label>
                                    <select class="form-select" id="contactSubject" name="subject" required>
                                        <option value="" selected disabled>Select a subject</option>
                                        <option value="general">General inquiry</option>
                                        <option value="pricing">Pricing and plans</option>
                                        <option value="demo">Request a demonstration</option>
                                        <option value="support">Technical support</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label for="contactMessage" class="form-label">Your message *</label>
                                    <textarea class="form-control" id="contactMessage" name="message"
                                        placeholder="Tell us how we can help..." required></textarea>
                                </div>

                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="contactConsent" required>
                                        <label class="form-check-label" for="contactConsent">
                                            I agree to be contacted regarding my inquiry.
                                        </label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary-custom w-100 py-3">
                                        Send message <i class="bi bi-send ms-2"></i>
                                    </button>
                                </div>

                                <div class="col-12">
                                    <div id="contactFeedback" class="alert d-none mb-0" role="status"
                                        aria-live="polite"></div>
                                </div>

                            </div>

                        </form>

                    </div>

                </div>

            </div>
        </div>
    </section>




    <section class="final-cta">
        <div class="container">
            <div class="row align-items-center g-4">

                <div class="col-lg-8">
                    <div class="final-cta-content">
                        <h2>Make your practice easier to manage.</h2>
                        <p>
                            Bring your everyday practice workflows together
                            with a workspace designed for doctors.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 text-lg-end">
                    <a href="/register" class="btn btn-white btn-lg">
                        Get started today <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>

            </div>
        </div>
    </section>



    <footer class="footer">
        <div class="container">

            <div class="row g-4">

                <div class="col-lg-4 col-md-6">

                    <a class="navbar-brand" href="#home">
                        <span class="brand-icon"><i class="bi bi-heart-pulse-fill"></i></span>
                        MediFlow
                    </a>

                    <p class="footer-description">
                        A modern workspace designed to help medical professionals
                        organize their practice and manage everyday workflows.
                    </p>

                    <div class="mt-4">
                        <a href="#" class="social-link" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-link" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-link" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                    </div>

                </div>

                <div class="col-6 col-lg-2 col-md-3">
                    <h6>Platform</h6>
                    <ul class="footer-links">
                        <li><a href="#features">Features</a></li>
                        <li><a href="#how-it-works">How it works</a></li>
                        <li><a href="#pricing">Pricing</a></li>
                        <li><a href="/register">Get started</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-2 col-md-3">
                    <h6>Resources</h6>
                    <ul class="footer-links">
                        <li><a href="#faq">FAQ</a></li>
                        <li><a href="#contact">Contact</a></li>
                        <li><a href="#">Help center</a></li>
                        <li><a href="#">Documentation</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-2 col-md-3">
                    <h6>Company</h6>
                    <ul class="footer-links">
                        <li><a href="#">About us</a></li>
                        <li><a href="#">Our mission</a></li>
                        <li><a href="#contact">Get in touch</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-2 col-md-3">
                    <h6>Legal</h6>
                    <ul class="footer-links">
                        <li><a href="/privacy">Privacy policy</a></li>
                        <li><a href="/terms">Terms of service</a></li>
                        <li><a href="#">Cookie policy</a></li>
                    </ul>
                </div>

            </div>

            <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between gap-2">
                <span>© <span id="currentYear"></span> MediFlow. All rights reserved.</span>
                <span>Designed with care for healthcare professionals.</span>
            </div>

        </div>
    </footer>


    <script src="{{ asset('js/custom.js') }}"></script>
</body>

</html>