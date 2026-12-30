let appointmentHistoryLoaded = false;
let appointmentRecordsLoaded = false;
let patientRecordsLoaded = false;

const calculatePasswordStrength = (password) => {
    let score = 0;

    if (password.length >= 8) score++;
    if (/[A-Z]/.test(password)) score++;
    if (/[0-9]/.test(password)) score++;
    if (/[^A-Za-z0-9]/.test(password)) score++;

    return score;
}

const initTooltips = () => {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
        new bootstrap.Tooltip(el);
    });
}
// when the trigger element shifts position due to a DOM update, 
// the mouseleave event never fires (the cursor didn't "leave" the element; the element left the cursor). ⁠ 
// The tooltip gets stuck. 
const hideTooltips = () => {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
        const tooltip = bootstrap.Tooltip.getInstance(el);
        // console.log({'tooltip instance: ': tooltip});
        tooltip.hide();
        if (tooltip) {
            // console.log('tool tip is loaded');
            tooltip.hide();
        }
    });
}

const updatePasswordStrength = (input, containerId) => {

    const container = $('#' + containerId);

    if (!container.length) return;

    const password = input.value;

    if (password.length === 0 && containerId === 'registerStrength') {
        container.removeClass('visible');
        return;
    }

    container.addClass('visible');

    const score = calculatePasswordStrength(password);
    const bars = container.find('.strength-bars span');
    const label = container.find('.strength-label strong');
    const labelBlock = container.find('.strength-label');

    // const levels = ['Weak', 'Fair', 'Good', 'Strong'];
    const levels = [
        '<i class="bi bi-emoji-frown"></i>',
        '<i class="bi bi-emoji-astonished"></i>',
        '<i class="bi bi-emoji-smile"></i>',
        '<i class="bi bi-emoji-laughing"></i>'
    ];

    const activeColor = score <= 1
        ? '#DC2626'
        : score === 2
            ? '#D97706'
            : score === 3
                ? '#0284C7'
                : '#16A34A';

    $(bars).each(function (index) {
        $(this).css(
            'background',
            index < score ? activeColor : 'var(--border)'
        );
    });

    label.html(password.length === 0
        ? '<i class="bi bi-emoji-frown"></i>'
        : levels[Math.max(0, score - 1)]);

    labelBlock.css('color', activeColor);
}


const openSidebar = () => {
    const $sidebar = $(document).find('#sidebar');
    const $sidebarToggle = $(document).find('#sidebarToggle');
    const $sidebarBackdrop = $(document).find('#sidebarBackdrop');


    $sidebar.addClass('active');
    $sidebarBackdrop.addClass('active');
    $('body').addClass('sidebar-open');

    $sidebarToggle.attr('aria-expanded', 'true');
    $sidebarToggle.attr('aria-label', 'Close navigation menu');
}

const closeSidebar = () => {
    const $sidebar = $(document).find('#sidebar');
    const $sidebarToggle = $(document).find('#sidebarToggle');
    const $sidebarBackdrop = $(document).find('#sidebarBackdrop');


    $sidebar.removeClass('active');
    $sidebarBackdrop.removeClass('active');
    $('body').removeClass('sidebar-open');

    $sidebarToggle.attr('aria-expanded', 'false');
    $sidebarToggle.attr('aria-label', 'Open navigation menu');
}


/* =========================================
   TOAST NOTIFICATIONS
========================================= */
const toastSettings = {
    success: { icon: 'bi-check-circle-fill', duration: 7000 },
    error: { icon: 'bi-x-circle-fill', duration: 7000 },
    warning: { icon: 'bi-exclamation-triangle-fill', duration: 7000 },
    info: { icon: 'bi-info-circle-fill', duration: 7000 }
};

const showToast = (type, message, duration = null) => {
    const settings = toastSettings[type] || toastSettings.info;
    const timeout = duration ?? settings.duration;

    const container = document.getElementById('toastContainer');
    const toast = document.createElement('div');

    toast.className = `custom-toast ${type}`;
    toast.setAttribute('role', type === 'error' ? 'alert' : 'status');

    const icon = document.createElement('div');
    icon.className = 'toast-icon';
    icon.innerHTML = `<i class="bi ${settings.icon}"></i>`;

    const content = document.createElement('div');
    content.className = 'toast-content';

    const body = document.createElement('div');
    body.className = 'toast-message';
    body.textContent = message;

    content.appendChild(body);

    const close = document.createElement('button');
    close.className = 'toast-close';
    close.type = 'button';
    close.setAttribute('aria-label', 'Dismiss notification');
    close.innerHTML = '&times;';

    const progress = document.createElement('div');
    progress.className = 'toast-progress';

    toast.append(icon, content, close, progress);
    container.appendChild(toast);

    let timer;

    function dismiss() {
        clearTimeout(timer);
        toast.classList.add('removing');

        setTimeout(() => toast.remove(), 300);
    }

    close.addEventListener('click', dismiss);

    toast.addEventListener('mouseenter', () => {
        clearTimeout(timer);
        progress.style.animationPlayState = 'paused';
    });

    toast.addEventListener('mouseleave', () => {
        progress.style.animationPlayState = 'running';
        timer = setTimeout(dismiss, timeout);
    });

    timer = setTimeout(dismiss, timeout);

    return { dismiss };
}

const clearAppointmentsFormFields = () => {
    const manageAppointmentModal = $(document).find('#manageAppointmentModal');

    manageAppointmentModal.find('#selectedPatientId').val('');
    manageAppointmentModal.find('#doctor_user_id').val('');
    manageAppointmentModal.find('#appointment_type').val('');
    manageAppointmentModal.find('#appointment_status').val('');
    manageAppointmentModal.find('#appointment_date').val('');
    manageAppointmentModal.find('#appointment_start').val('');
    manageAppointmentModal.find('#appointment_end').val('');
    manageAppointmentModal.find('#appointment_notes').text('');
}

const fetchPatientRecords = async (route) => {
    const htmlRecords = await fetch(route)
        .then(res => res.json())
        .then(data => {
            let html = ``;

            console.log('records', data);

            if (data['records'] == undefined) {
                console.log('no records for the appointment');
                return [];
            }

            html += `<div class="row w-100 g-3">`;
            data['records'].forEach(rec => {
                html += `<div class="d-flex mx-auto col-md-5 card-custom hoverable justify-content-between align-items-center p-3 rounded-3 mb-4 bg-light">`;
                html += `       <div class="col-12 text-center fs-1">`;
                html += `           <div class="w-100 mb-3 text-success">`;
                if ((rec.document_type ?? '').toLowerCase() == 'docx') {
                    html += `               <i class="bi bi-file-earmark-word"></i>`;
                } else if ((rec.document_type ?? '').toLowerCase() == 'pdf') {
                    html += `               <i class="bi bi-filetype-pdf"></i>`;
                } else if ((rec.document_type ?? '').toLowerCase() == 'image') {
                    html += `               <i class="bi bi-image"></i>`;
                }
                html += `           </div>`;
                html += `           <div class="w-100 mb-3 fs-3 text-center fs-4">`;
                html += `               <span class="d-block mb-4">${rec.title}</span>`;
                html += `               <button class="btn btn-primary-custom preview-record" data-record-file-path="${rec.storage_path}">Preview</button>`;
                html += `           </div>`;
                html += `       </div>`;
                html += `</div>`;
            });
            html += `</div>`;

            return html;
        });

    return htmlRecords;
}
const fetchAppointmentRecords = async (route) => {
    const htmlRecords = await fetch(route)
        .then(res => res.json())
        .then(data => {
            let html = ``;

            console.log('records', data);

            if (data['records'] == undefined) {
                console.log('no records for the appointment');
                return [];
            }

            html += `<div class="row w-100 g-3">`;
            data['records'].forEach(rec => {
                html += `<div class="d-flex mx-auto col-md-5 card-custom hoverable justify-content-between align-items-center p-3 rounded-3 mb-4 bg-light">`;
                html += `       <div class="col-12 text-center fs-1">`;
                html += `           <div class="w-100 mb-3 text-success">`;
                if ((rec.document_type ?? '').toLowerCase() == 'docx') {
                    html += `               <i class="bi bi-file-earmark-word"></i>`;
                } else if ((rec.document_type ?? '').toLowerCase() == 'pdf') {
                    html += `               <i class="bi bi-filetype-pdf"></i>`;
                } else if ((rec.document_type ?? '').toLowerCase() == 'image') {
                    html += `               <i class="bi bi-image"></i>`;
                }
                html += `           </div>`;
                html += `           <div class="w-100 mb-3 fs-3 text-center fs-4">`;
                html += `               <span class="d-block mb-4">${rec.title}</span>`;
                html += `               <button class="btn btn-primary-custom preview-record" data-record-file-path="${rec.storage_path}">Preview</button>`;
                html += `           </div>`;
                html += `       </div>`;
                html += `</div>`;
            });
            html += `</div>`;

            return html;
        });

    return htmlRecords;
}


const fetchAppointments = async (route) => {
    const htmlAppointments = await fetch(route)
        .then(res => res.json())
        .then(data => {
            let html = ``;

            data.forEach(appt => {
                html += `<div class="d-flex justify-content-between align-items-center p-3 rounded-3 mb-4 bg-light appointment-history-card appointment-history-card-${appt.appointment_type}">`;
                html += `   <div class="row">`;
                html += `       <div class="col-12">`;
                html += `           <span class="d-block">`;
                html += `               <i class="bi bi-calendar mx-2"></i>`;
                html += `               ${appt.appointmentDay}`;
                html += `           </span>`;
                html += `           <span class="d-inline-block">`;
                html += `               <i class="bi bi-alarm-fill mx-2"></i>`;
                html += `               ${appt.starts_atFormatted}`;
                html += `           </span>`;
                html += `           <span class="d-inline-block">`;
                html += `               | ${appt.ends_atFormatted}`;
                html += `           </span>`;
                html += `       </div>`;
                html += `       <div class="col-12">`;
                html += `           <span class="d-block">`;
                html += `               <i class="bi bi-person-badge-fill mx-2"></i>`;
                html += `               ${appt.doctor}`;
                html += `           </span>`;
                html += `           <span class="d-block">`;
                html += `               <i class="bi bi-envelope-at mx-2"></i>`;
                html += `               ${appt.doctorEmail}`;
                html += `           </span>`;
                html += `       </div>`;
                html += `   </div>`;
                html += `   <div class="row">`;
                html += `       <div class="mb-2">`;
                html += `           ${appt.appointment_typeHtml}`;
                html += `       </div>`;
                html += `       <div class="mb-2">`;
                html += `           ${appt.statusHtml}`;
                html += `       </div>`;
                html += `       <div class="mb-2">`;
                html += `           ${appt.booking_typeHtml}`;
                html += `       </div>`;
                html += `   </div>`;
                html += `</div>`;
            });

            return html;
        });

    return htmlAppointments;
}
/**
 * ============================================================
 * ============================================================
 * ================== JQUERY EVENTS ===========================
 * ============================================================
 * ============================================================
 */
/* =========================================
   PASSWORD STRENGTH
========================================= */
$(document).on('input', '.password-strength-input', function () {
    const containerId = this.closest('#resetPage')
        ? 'resetStrength'
        : 'registerStrength';

    updatePasswordStrength(this, containerId);
});
/* =========================================
PASSWORD VISIBILITY
========================================= */
$(document).on('click', '.password-toggle', function () {
    const $input = $(this).parent().find('input');
    const isPassword = $input.attr('type') === 'password';

    $input.attr('type', isPassword ? 'text' : 'password');
    $(this).html(isPassword ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>');
});

/* =========================================
NAVIGATION
========================================= */
// Navbar scroll effect
$(window).on('scroll', function () {
    $(document).find('#mainNavbar').toggleClass('scrolled', $(this).scrollTop() > 30);
});

// Close mobile navbar after clicking a navigation link
$(document).on('click', '.navbar-nav .nav-link', function () {
    const menu = document.getElementById('navbarContent');
    const collapse = bootstrap.Collapse.getInstance(menu);

    if (collapse) {
        collapse.hide();
    }
});

$(document).on('click', '#sidebarToggle', function () {
    if ($(window).width() >= 992) {
        $('body').toggleClass('sidebar-collapsed');
        $(this).attr('aria-expanded', !$('body').hasClass('sidebar-collapsed'));
    } else {
        const $sidebar = $(document).find('#sidebar');
        if ($sidebar.hasClass('active')) {
            closeSidebar();
            $(this).removeClass('active');
        } else {
            openSidebar();
            $(this).addClass('active');
        }
    }
});

$(document).on('click', '#sidebarBackdrop', closeSidebar);

// Close after selecting a navigation link
$(document).on('click', '#sidebar a', function () {
    if ($(window).width() < 992) {
        closeSidebar();
    }
});

// Close with Escape key
$(document).on('keydown', function (event) {
    if (event.key === 'Escape') {
        closeSidebar();
    }
});

/* =========================================
REGISTRATION ADDITIONAL INFO, DOCTOR SPECIFIC
========================================= */
$(document).on('change', '#registerRole', function () {
    const role = $(this).val();
    const doctorInfo = $(document).find('#doctorInfo');

    if (role === 'doctor') {
        doctorInfo.removeClass('d-none');
    } else {
        doctorInfo.addClass('d-none');
    }
});

/* ====================================================
SHOWS ADDITIONAL INFORMATION WHEN A ROW IS CLICKED
======================================================= */
document.querySelectorAll('.expandable-row').forEach(row => {
    const targetSelector = row.dataset.bsTarget;
    const details = document.querySelector(targetSelector);

    if (!details) return;

    const updateRow = (expanded) => {
        row.classList.toggle('expanded', expanded);
        row.setAttribute('aria-expanded', expanded);
    };

    details.addEventListener('show.bs.collapse', () => {
        updateRow(true);
    });

    details.addEventListener('hide.bs.collapse', () => {
        updateRow(false);
    });
});

$(document).on('click', '.expandable-row', function (e) {
    const isTargeted = $(e.target).closest('button, a, .btn').length && !$(e.target).closest('.expand-btn').length;

    if (isTargeted) {
        return;
    }

    const targetId = $(this).attr('data-bs-target');
    const target = $(document).find(targetId);
    target.slideToggle(400, 'swing');
});

/* ====================================================
SHOWS A MODEL WITH PATIENT INFORMATION
======================================================= */
$(document).on('click', '.view-patient', function (e) {
    const modal = $(document).find('#patientDetailsModal');
    const row = $(this).parents('tr');
    const patientId = $(row).data('id');
    const firstName = $(row).data('first-name');
    const lastName = $(row).data('last-name');
    const reference = $(row).data('patient-reference');
    const phone = $(row).data('phone');
    const email = $(row).data('email');
    const age = $(row).data('age');
    const ageFormatted = $(row).data('age-formatted');
    const genderlang = $(row).data('genderlang');
    const statushtml = $(row).data('statushtml');
    const avatarhtml = $(row).data('avatarhtml');
    const organizationName = $(row).data('organization-name');
    const firstVisit = $(row).data('first-visit');
    const lastVisit = $(row).data('last-visit');
    const created = $(row).data('created');
    const address = $(row).data('address');
    const insurance = $(row).data('insurance');
    const insuranceNumber = $(row).data('insurance-number');
    // const preferredContact = $(row).data('preferred-contact');
    const preferredContactLang = $(row).data('preferred-contact-lang');
    const appointmentsHistoryRoute = $(row).data('appointment-history-route');
    const createAppointmentRoute = $(row).data('appointment-create-route');
    const patientRecordsRoute = $(row).data('patient-records-route');

    // assign the patient id ot the data attribute
    $(modal).find('.edit-patient-action').attr('data-patient-id', patientId);

    $(modal).find('.patient-avatar').html($(avatarhtml).addClass('patient-detail-avatar'));
    $(modal).find('.patient-fullname').text(firstName + ' ' + lastName);
    $(modal).find('.patient-reference').text(reference);
    $(modal).find('.patient-status').html(statushtml);
    $(modal).find('.patient-age').text(ageFormatted);
    $(modal).find('.patient-gender').text(genderlang);
    $(modal).find('.patient-address').text(address);
    $(modal).find('.patient-created').text(created);
    $(modal).find('.patient-phone').text(phone);
    $(modal).find('.patient-email').text(email);
    $(modal).find('.patient-preferred-contact').text(preferredContactLang);
    $(modal).find('.patient-last-visit').text(lastVisit);
    $(modal).find('.patient-first-visit').text(firstVisit);
    $(modal).find('.patient-organization').text(organizationName);
    $(modal).find('.patient-insurance').text(insurance);
    $(modal).find('.patient-insurance-number').text(insuranceNumber);

    $(modal).find('.patient-appointments-history').val(appointmentsHistoryRoute);
    $(modal).find('#patientDetailsModalCreateAppointment').data('create-appointment-route', createAppointmentRoute);
    $(modal).find('#patient-records-route').val(patientRecordsRoute);

    bootstrap.Modal.getOrCreateInstance(modal).show();
});
/* ====================================================
OPEN THE EDITION MODAL FROM PATIENT DETAILS MODAL
======================================================= */
$(document).on('click', '.edit-patient-action', function () {
    const detailModal = $(document).find('#patientDetailsModal');
    const patientId = $(this).attr('data-patient-id');

    // dissmiss the ptient details modal
    bootstrap.Modal.getOrCreateInstance(detailModal).hide();

    // trigger edit patient click event
    $(document).find(`#edit-patient-${patientId}`).click();
});
/* ====================================================
SHOWS AN EDITION MODEL WITH PATIENT INFORMATION
======================================================= */
$(document).on('click', '.edit-patient', function () {
    const row = $(this).parents('tr');
    const modal = $(document).find('#managePatientModal');
    const form = $(modal).find('#managePatientForm');
    const updateRoute = $(row).data('update-patient-route');
    const avatarhtml = $(row).data('avatarhtml');
    const statushtml = $(row).data('statushtml');
    const reference = $(row).data('patient-reference');
    const firstName = $(row).data('first-name');
    const lastName = $(row).data('last-name');
    const phone = $(row).data('phone');
    const email = $(row).data('email');
    const dateofbirth = $(row).data('dateofbirth');
    const gender = $(row).data('gender');
    const status = $(row).data('status');
    const address = $(row).data('address');
    const insurance = $(row).data('insurance');
    const insuranceNumber = $(row).data('insurance-number');
    const preferredContact = $(row).data('preferred-contact');

    $(modal).find('.patient-avatar').html($(avatarhtml).addClass('patient-detail-avatar fs-3'));
    $(modal).find('.patient-status-html').html(statushtml);
    $(modal).find('.patient-fullname').text(firstName + ' ' + lastName);
    $(modal).find('.patient-reference').text(reference);
    $(modal).find('.patient-firstname').val(firstName);
    $(modal).find('.patient-lastname').val(lastName);
    $(modal).find('.patient-gender').val(gender);
    $(modal).find('.patient-dateofbirth').val(dateofbirth);
    $(modal).find('.patient-status').val(status);
    $(modal).find('.patient-phone').val(phone);
    $(modal).find('.patient-email').val(email);
    $(modal).find('.patient-preferred-contact').val(preferredContact);
    $(modal).find('.patient-address').val(address);
    $(modal).find('.patient-insurance').val(insurance);
    $(modal).find('.patient-insurance-number').val(insuranceNumber);

    // update the route for the form
    $(form).attr('action', updateRoute);
    // update the modal title
    $(modal).find('.create-patient-title-block').addClass('d-none');
    $(modal).find('.edit-patient-title-block').removeClass('d-none');
    // hide the error messages and styles
    $(modal).find('.border, .border-danger').removeClass('border border-danger');
    $(modal).find('.error-message').remove();

    bootstrap.Modal.getOrCreateInstance(modal).show();
});
/* ====================================================
SHOWS A CREATION MODEL PRACTICE PATIENTS
======================================================= */
$(document).on('click', '.create-patient', function () {
    const modal = $(document).find('#managePatientModal');
    const form = $(modal).find('#managePatientForm');
    const createRoute = $(document).find('#createPatientRoute').val();

    $(modal).find('.patient-firstname').val('');
    $(modal).find('.patient-lastname').val('');
    $(modal).find('.patient-gender').val('male');
    $(modal).find('.patient-dateofbirth').val('');
    $(modal).find('.patient-status').val('active');
    $(modal).find('.patient-phone').val('');
    $(modal).find('.patient-email').val('');
    $(modal).find('.patient-preferred-contact').val('phone');
    $(modal).find('.patient-address').val('');
    $(modal).find('.patient-insurance').val('');
    $(modal).find('.patient-insurance-number').val('');


    // update the route for the form
    $(form).attr('action', createRoute);
    // create patient avatar
    $(modal).find('.patient-avatar').html('<i class="bi bi-person-plus-fill patient-detail-avatar fs-2"></i>');


    $(modal).find('.create-patient-title-block').removeClass('d-none');
    $(modal).find('.edit-patient-title-block').addClass('d-none');
    // hide the error messages and styles
    $(modal).find('.border, .border-danger').removeClass('border border-danger');
    $(modal).find('.error-message').remove();

    bootstrap.Modal.getOrCreateInstance(modal).show();
});

$(document).on('change', '#searchDateFilter', function () {
    const filter = $(this).val();
    const from = $(document).find('#searchDateFilterFrom');
    const to = $(document).find('#searchDateFilterTo');
    const hint = $(document).find('#searchDateFilterHint');

    if (filter === '') {
        // disable the fields
        $(from).attr('disabled', 'disabled');
        $(to).attr('disabled', 'disabled');
        // reset the values
        $(from).val('');
        $(to).val('');
        // hide the hint
        $(hint).addClass('d-none');
    } else if (filter === 'between') {
        // enable the fields
        $(from).removeAttr('disabled');
        $(to).removeAttr('disabled');
        // display the hint
        $(hint).removeClass('d-none');
    } else if (filter === 'before' || filter === 'after') {
        $(from).removeAttr('disabled');
        $(to).attr('disabled', 'disabled');
        // hide the hint
        $(hint).addClass('d-none');
        $(to).val('');
    }
});
// trigger change on page reload
$(document).find('#searchDateFilter').trigger('change');

/* ===============================================================
A QUICK WAY TO CHANGE PATIENTS STATUSES (FROM: ACTIVE TO ARCHIVED)
=================================================================== */
// $(document).on('click', '.archive-patient', function () {
//     const row = $(this).parents('tr');
//     const reference = $(this).data('patient-reference');
//     const modal = $(document).find('#archivePatientModal');
//     const form = $(modal).find('#archivePatientForm');
//     const archiveRoute = $(row).data('archive-patient-route');

//     // update the route for the form
//     $(form).attr('action', archiveRoute);

//     $(modal).find('.archive-patient-title').removeClass('d-none');
//     $(modal).find('.restore-patient-title').addClass('d-none');
//     $(modal).find('.delete-patient-title').addClass('d-none');
//     // change the form method
//     $(modal).find('#archivePatientMethod').val('PATCH');
//     $(modal).find('.archive-patient-reference').text(reference);

//     bootstrap.Modal.getOrCreateInstance(modal).show();
// });
// $(document).on('click', '.restore-patient', function () {
//     const row = $(this).parents('tr');
//     const reference = $(this).data('patient-reference');
//     const modal = $(document).find('#archivePatientModal');
//     const form = $(modal).find('#archivePatientForm');
//     const restoreRoute = $(row).data('restore-patient-route');

//     // update the route for the form
//     $(form).attr('action', restoreRoute);

//     $(modal).find('.archive-patient-title').addClass('d-none');
//     $(modal).find('.restore-patient-title').removeClass('d-none');
//     $(modal).find('.delete-patient-title').addClass('d-none');

//     $(modal).find('.archive-patient-reference').text(reference);
//     // change the form method
//     $(modal).find('#archivePatientMethod').val('PATCH');

//     bootstrap.Modal.getOrCreateInstance(modal).show();
// });
/* ====================================================
DELETE EVENT FOR PATIENTS
======================================================= */
$(document).on('click', '.destroy-patient', function () {
    const modal = $(document).find('#archivePatientModal');
    const form = $(modal).find('#archivePatientForm');
    const row = $(this).parents('tr');
    const destroyRoute = $(row).data('destroy-patient-route');
    const statushtml = $(row).data('statushtml');
    const firstName = $(row).data('first-name');
    const lastName = $(row).data('last-name');
    const reference = $(row).data('patient-reference');
    const avatarhtml = $(row).data('avatarhtml');

    $(modal).find('.patient-avatar').html($(avatarhtml).addClass('patient-detail-avatar fs-3'));
    $(modal).find('.patient-status-html').html(statushtml);
    $(modal).find('.patient-fullname').text(firstName + ' ' + lastName);
    $(modal).find('.patient-reference').text(reference);

    // update the route for the form
    $(form).attr('action', destroyRoute);

    // change the title
    $(modal).find('.archive-patient-title').addClass('d-none');
    $(modal).find('.restore-patient-title').addClass('d-none');
    $(modal).find('.delete-patient-title').removeClass('d-none');
    // display the patient info
    $(modal).find('.archive-patient-reference').text(reference);
    // change the form method
    $(modal).find('#archivePatientMethod').val('DELETE');

    bootstrap.Modal.getOrCreateInstance(modal).show();
});

/* ====================================================
SWITCH TO DEFFERENTE TABS ON THE PATIENT DETAILS VIEW
======================================================= */
$(document).on('click', '.detail-tab', function () {
    $(document).find('.detail-tab').removeClass('active');
    $(document).find('.detail-tab-content').removeClass('active');
    $(this).addClass('active');
    $(document).find('#detail-' + $(this).data('detail-tab')).addClass('active');
});
/* ================================================================
LOAD PATIENT APPOINTMENTS HISTORY WHEN CLICKING ON  HITORY TAB
=================================================================== */
$(document).on('click', '.detail-tab[data-detail-tab="appointments-history"]', function () {
    const appointmentsHistory = $(document).find('#patientDetailsModal #detail-appointments-history');
    const appointmentsHistoryRoute = appointmentsHistory.find('.patient-appointments-history').val();
    const appointmentsHistoryList = appointmentsHistory.find('#appointments-history-list');

    if (!appointmentsHistory.hasClass('active')) {
        return;
    }

    if (appointmentHistoryLoaded) {
        return;
    };

    appointmentHistoryLoaded = true;

    fetchAppointments(appointmentsHistoryRoute)
        .then(res => {
            // hide the spinner
            $(appointmentsHistory).find('#detail-appointments-history-spinner').addClass('d-none');

            // no appointments found
            if (res.length === 0) {
                $(appointmentsHistory).find('#detail-appointments-history-empty-state').removeClass('d-none');
                return;
            }
            // hide all tooltips 
            hideTooltips();
            $(appointmentsHistoryList).html(res);
            // init the tooltips
            initTooltips();
        });
});
/* ================================================================
LOAD PATIENT RECORDS WHEN CLICKING ON  HITORY TAB
=================================================================== */
$(document).on('click', '.detail-tab[data-detail-tab="patient-records"]', function () {
    const patientRecords = $(document).find('#patientDetailsModal #detail-patient-records');
    const patientRecordsRoute = patientRecords.find('#patient-records-route').val();
    const patientRecordsList = patientRecords.find('#patient-records-list');

    if (!patientRecords.hasClass('active')) {
        return;
    }

    if (patientRecordsLoaded) {
        return;
    };

    patientRecordsLoaded = true;

    fetchPatientRecords(patientRecordsRoute)
        .then(res => {
            // hide the spinner
            $(patientRecords).find('#patient-records-spinner').addClass('d-none');

            // no appointments found
            if (res.length === 0) {
                $(patientRecords).find('#patient-records-empty-state').removeClass('d-none');
                return;
            }
            // hide all tooltips 
            hideTooltips();
            $(patientRecordsList).html(res);
            // init the tooltips
            initTooltips();
        });
});

/* ====================================================
REVERT MODAL TO NORMAL STATUS AFTER DISSMISSAL
======================================================= */
$(document).find('#patientDetailsModal').on('hidden.bs.modal', function () {
    const patientDetailsModal = $(document).find('#patientDetailsModal');

    $(patientDetailsModal).find('#detail-overview-tab-action').addClass('active');
    $(patientDetailsModal).find('#detail-overview').addClass('active');

    // appointments history
    appointmentHistoryLoaded = false;
    $(patientDetailsModal).find('#detail-appointments-history-tab-action').removeClass('active');
    $(patientDetailsModal).find('#detail-appointments-history').removeClass('active');
    $(patientDetailsModal).find('#detail-appointments-history-spinner').removeClass('d-none');
    $(patientDetailsModal).find('#detail-appointments-history-empty-state').addClass('d-none');
    $(patientDetailsModal).find('#appointments-history-list').html('');

    // patient records
    patientRecordsLoaded = false;
    $(patientDetailsModal).find('#detail-patient-records-tab-action').removeClass('active');
    $(patientDetailsModal).find('#detail-patient-records').removeClass('active');
    $(patientDetailsModal).find('#patient-records-spinner').removeClass('d-none');
    $(patientDetailsModal).find('#patient-records-empty-state').addClass('d-none');
    $(patientDetailsModal).find('#patient-records-list').html('');
});
/* ====================================================
AJAX CALL EVENT FOR PATIENT SEARCH BOX
======================================================= */
$(document).on('click', '#patientDetailsModalCreateAppointment', function () {
    const route = $(this).data('create-appointment-route');
    window.location = route;
});

/* ====================================================
AJAX CALL EVENT FOR PATIENT SEARCH BOX
======================================================= */
let debounceTimer;
$(document).on('input', '#patientSearch', function () {
    const query = $(this).val().trim();
    const patientSearchRoute = $(document).find('#patientSearchRoute').val();
    const patientResults = $(document).find('#patientResults');
    const patientResultsEmptyState = $(document).find('#patientResultsEmptyState');

    // no patients search route
    if (patientSearchRoute == '') {
        return;
    }

    $(document).find('.appointment-patient-search-info').addClass('d-none');

    clearTimeout(debounceTimer);

    if (query.length < 2) {
        patientResults.addClass('d-none');
        patientResultsEmptyState.addClass('d-none');
        return;
    }

    debounceTimer = setTimeout(() => {
        fetch(`${patientSearchRoute}?query=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {
                patientResults.removeClass('d-none');
                patientResultsEmptyState.addClass('d-none');

                if (data.length === 0) {
                    patientResultsEmptyState.removeClass('d-none');
                    patientResults.addClass('d-none');
                    return;
                }

                let html = '';
                data.forEach(p => {
                    html += `<div 
                                    class="list-group-item list-group-item-action patientSearchResultItem"
                                    data-id="${p.id}" 
                                    data-first-name="${p.first_name}" 
                                    data-last-name="${p.last_name}"
                                    data-reference="${p.reference}"
                                    data-phone="${p.phone}"
                                    role="button"
                                >
                                    <span class="fw-bold w-100 mb-2 d-block">
                                        <i class="bi bi-person-fill text-success"></i> 
                                        ${p.first_name} ${p.last_name}
                                    </span>
                                    <span class="d-flex justify-content-between text-secondary">
                                        <span class="px-1">
                                            <i class="bi bi-person-vcard-fill text-success"></i>
                                            ${p.reference}
                                        </span>
                                        ${p.phone ? `<span class="px-1"><i class="bi bi-telephone-fill text-success"></i> ${p.phone}</span>` : ''}
                                    </span>
                                </div>`;
                });

                patientResults.html(html);
            });
    }, 200);
});

$(document).on('click', '.patientSearchResultItem', function () {
    const id = $(this).data('id');
    const patient = $(this).data('first-name') + ' ' + $(this).data('last-name');
    const reference = $(this).data('reference');
    const phone = $(this).data('phone');

    $(document).find('#selectedPatientId').val(id);
    $(document).find('.appointment-patient-search-info .patient-name').text(patient);
    $(document).find('.appointment-patient-search-info .patient-reference').text(reference);
    $(document).find('.appointment-patient-search-info .patient-phone').text(phone);

    $(document).find('.patient-name').val(patient);
    $(document).find('.patient-reference').val(reference);
    $(document).find('.patient-phone').val(phone);

    $(document).find('.appointment-patient-search-info').removeClass('d-none');
    $(document).find('#patientResults').addClass('d-none');
    $(document).find('#patientSearch').val('');

});

$(document).on('click', '#resetPatientFilter', function () {
    $(document).find('#selectedPatientId').val('');
    $(document).find('.appointment-patient-search-info .patient-name').text('');
    $(document).find('.appointment-patient-search-info .patient-reference').text('');
    $(document).find('.appointment-patient-search-info .patient-phone').text('');

    $(document).find('.patient-name').val('');
    $(document).find('.patient-reference').val('');
    $(document).find('.patient-phone').val('');

    $(document).find('.appointment-patient-search-info').addClass('d-none');
    $(document).find('#patientResults').addClass('d-none');
    $(document).find('#patientSearch').val('');
});


/* ====================================================
APPOINTMENTS MANAGEMENT
======================================================= */
$(document).on('click', '#create-appointment', function () {
    clearAppointmentsFormFields();
    const manageAppointmentModal = $(document).find('#manageAppointmentModal');
    // change the titles visibility
    manageAppointmentModal.find('.update-appointment-title').addClass('d-none');
    manageAppointmentModal.find('.create-appointment-title').removeClass('d-none');
    manageAppointmentModal.find('.appointment-patient-search-info').addClass('d-none');

    bootstrap.Modal.getOrCreateInstance(manageAppointmentModal).show();
});

$(document).on('click', '#update-appointment', function () {
    const manageAppointmentModal = $(document).find('#manageAppointmentModal');
    const appointmentDetailsModal = $(document).find('#appointmentDetailsModal');

    const patientId = $(this).data('patient-id');
    const name = $(this).data('patient-name');
    const reference = $(this).data('patient-reference');
    const phone = $(this).data('patient-phone');
    const doctor = $(this).data('appointment-doctor');
    const type = $(this).data('appointment-type');
    const status = $(this).data('appointment-status');
    const bookingType = $(this).data('appointment-booking-type');
    const date = $(this).data('appointment-date');
    const startsAt = $(this).data('appointment-starts-at');
    const endsAt = $(this).data('appointment-ends-at');
    const notes = $(this).data('appointment-notes');
    const updateRoute = $(this).data('appointment-update-route');

    manageAppointmentModal.find('#selectedPatientId').val(patientId);
    manageAppointmentModal.find('.patient-name').val(name);
    manageAppointmentModal.find('.patient-name').text(name);
    manageAppointmentModal.find('.patient-reference').val(reference);
    manageAppointmentModal.find('.patient-reference').text(reference);
    manageAppointmentModal.find('.patient-phone').val(phone);
    manageAppointmentModal.find('.patient-phone').text(phone);

    manageAppointmentModal.find('#doctor_user_id').val(doctor);
    manageAppointmentModal.find('#appointment_type').val(type);
    manageAppointmentModal.find('#appointment_status').val(status);
    manageAppointmentModal.find('#appointment_date').val(date);
    manageAppointmentModal.find('#appointment_start').val(startsAt);
    manageAppointmentModal.find('#appointment_end').val(endsAt);
    manageAppointmentModal.find('#appointment_notes').text(notes);

    // show the patient info
    manageAppointmentModal.find('.appointment-patient-search-info').removeClass('d-none');

    // change the titles visibility
    manageAppointmentModal.find('.update-appointment-title').removeClass('d-none');
    manageAppointmentModal.find('.create-appointment-title').addClass('d-none');

    // update the form route
    manageAppointmentModal.find('#manageAppointmentForm').attr('action', updateRoute);

    // dismiss info modal
    bootstrap.Modal.getOrCreateInstance(appointmentDetailsModal).hide();
    // show update modal
    bootstrap.Modal.getOrCreateInstance(manageAppointmentModal).show();
});

/* ====================================================
PATIENT RECORDS
======================================================= */
$(document).on('click', '.destroy-record', function () {
    const archivePatientRecordModal = $(document).find('#archivePatientRecordModal');
    const archivePatientRecordForm = $(archivePatientRecordModal).find('#archivePatientRecordForm');
    const row = $(this).parents('tr');
    const destroyRoute = $(row).data('destroy-patient-record-route');
    const patientRecordTitle = $(row).data('patient-record-title');

    $(archivePatientRecordForm).attr('action', destroyRoute);
    $(archivePatientRecordModal).find('.patient-record-title').text(patientRecordTitle);

    bootstrap.Modal.getOrCreateInstance(archivePatientRecordModal).show();
});


/* ====================================================
MULTIPLE FILE UPLOAD ZONE
======================================================= */
$(document).on('click', '.upload-zone', function () {
    console.log('upload zone clicked');
    const fileInput = this.querySelector('.upload-zone-input');
    // pass the click event
    fileInput.click();
});

$(document).on('dragover', '.upload-zone', function (e) {
    console.log('upload zone dragover');
    e.preventDefault();

    $(this).addClass('upload-zone--dragover');
});

$(document).on('dragleave', '.upload-zone', function (e) {
    console.log('upload zone dragleave');
    e.preventDefault();

    $(this).removeClass('upload-zone--dragover');
});

$(document).on('drop', '.upload-zone', function (e) {
    console.log('upload zone drop');
    e.preventDefault();

    const fileInput = $(this).find('.upload-zone-input');
    $(this).removeClass('upload-zone--dragover');

    // assign the file to the input
    if (e.originalEvent.dataTransfer.files.length) {
        fileInput[0].files = e.originalEvent.dataTransfer.files;
        $(this).find('.upload-zone__text-file-name').html(`<strong>${fileInput[0].files[0].name}</strong>`);
    }
});

$(document).on('change', '.upload-zone-input', function (e) {
    const fileInput = $(this);
    const uploadZone = $(this).parents('.upload-zone');
    const zoneText = uploadZone.find('.upload-zone__text-file-name');

    zoneText.html(`<strong>${fileInput[0].files[0].name}</strong>`);
    uploadZone.removeClass('upload-zone--error');
});

document.addEventListener('invalid', function (e) {
    if (e.target.matches('.upload-zone-input')) {
        e.preventDefault();

        $(e.target).parents('.upload-zone').addClass('upload-zone--error');
        e.target.scrollIntoView({ behavior: "smooth", block: "start" });
    }
}, true);

/* ====================================================
APPOINTMENT RECORD UPLOAD ZONE
======================================================= */
$(document).on('click', '#add-appointment-patient-record', function (e) {
    e.preventDefault();

    const manageAppointmentModal = $(document).find('#manageAppointmentModal');
    const recordsBlock = manageAppointmentModal.find('#appointment-patient-records-block');
    const recordTemplate = recordsBlock.find('.appointment-patient-record-item').first().clone();

    // remove data 
    recordTemplate.find('input, textarea').val('');
    recordTemplate.find('.upload-zone__text-file-name').html('');
    recordTemplate.find('.upload-zone').removeClass('upload-zone--error');

    // append the upload zone
    recordsBlock.append(recordTemplate);
});

$(document).on('click', '.remove-appointment-patient-records-item', function (e) {
    e.preventDefault();
    console.log('remove the upload block');

    const recordWrapper = $(document).find('#appointment-patient-records-block-wrapper');
    const recordBlock = $(document).find('#appointment-patient-records-block');
    const recordItem = $(this).parents('.appointment-patient-record-item');

    recordItem.remove();

    // if no record items are left we delete the whole block
    if (recordBlock.find('.appointment-patient-record-item').length == 0) {
        recordWrapper.remove();
    }

});

/* ====================================================
PATIENT RECORD UPLOAD ZONE
======================================================= */
$(document).on('click', '#add-patient-record', function (e) {
    e.preventDefault();

    const managePatientModal = $(document).find('#managePatientModal');
    const recordsBlock = managePatientModal.find('#patient-records-block');
    const recordTemplate = recordsBlock.find('.patient-record-item').first().clone();

    // remove data 
    recordTemplate.find('input, textarea').val('');
    recordTemplate.find('.upload-zone__text-file-name').html('');
    recordTemplate.find('.upload-zone').removeClass('upload-zone--error');

    // append the upload zone
    recordsBlock.append(recordTemplate);
});

$(document).on('click', '.remove-patient-records-item', function (e) {
    e.preventDefault();
    console.log('remove the upload block');

    const recordWrapper = $(document).find('#patient-records-block-wrapper');
    const recordBlock = $(document).find('#patient-records-block');
    const recordItem = $(this).parents('.patient-record-item');

    recordItem.remove();

    // if no record items are left we delete the whole block
    if (recordBlock.find('.patient-record-item').length == 0) {
        recordWrapper.remove();
    }
});

/**
 * ============================================================
 * ============================================================
 * ================= /JQUERY EVENTS ===========================
 * ============================================================
 * ============================================================
*/

// Footer year
$(document).find('#currentYear').text(new Date().getFullYear());

$(document).on('click', '.commingsoon', function (e) {
    e.preventDefault();
    showToast('info', 'Feature Comming Soon');
});

// initialize tooltips on DOM load and bootstrap modal show
document.addEventListener('DOMContentLoaded', function () {
    initTooltips();
});
document.addEventListener('shown.bs.modal', function () {
    initTooltips();
});