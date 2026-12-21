



document.addEventListener("DOMContentLoaded", function () {
    const appointmentCalendar = document.getElementById("appointmentCalendar");
    const appointmentCalendarRoute = document.getElementById("appointmentCalendarRoute").value;
    const appointmentDetailsModal = $(document).find('#appointmentDetailsModal');
    const manageAppointmentModal = $(document).find('#manageAppointmentModal');


    const calendar = new FullCalendar.Calendar(appointmentCalendar, {
        initialView: 'timeGridDay',
        slotMinTime: '08:00:00',
        slotMaxTime: '19:00:00',
        slotDuration: '00:15:00',
        snapDuration: '00:05:00',
        // slotLabelInterval: '01:00:00',

        headerToolbar: {
            left: 'prev,next today fullscreenButton',
            center: 'title',
            right: 'timeGridDay,timeGridWeek,timeGridMonth'
        },
        buttons: {
            fullscreenButton: {
                iconClass: 'bi bi-arrows-fullscreen fs-5- fw-bold',
                display: 'icon',
                // class: 'btn btn-primary-custom rounded-pill px-4',
                class: 'btn btn-primary-custom rounded-pill px-4',
                click: function () {
                    const wrapper = $(document).find('#appointmentCalendar');
                    wrapper.toggleClass('calendar-fullscreen');
                    // calendar.updateSize();
                }
            }
        },
        views: {
            timeGridMonth: {
                type: 'timeGrid',
                duration: { months: 1 }
            }
        },
        events: {
            url: appointmentCalendarRoute,
            failure: function () {
                appointmentCalendar.innerHTML =
                    '<div style="text-align:center;padding:2em;color:red;">Could not load appointments.</div>';
            }
        },
        // eventDidMount: function (info) {
        // info.el.style.fontSize = '0.1rem';
        // if (info.event.extendedProps.type === 'emergency') {
        // }
        // },
        // Open modal on click
        eventClick: function (info) {
            info.jsEvent.preventDefault();
            const props = info.event.extendedProps;

            console.log(props);

            // assign values to the appointment modal
            // $(appointmentDetailsModal).find('.appointment-title').text(props.first_name + ' ' + props.last_name + ' ' + props.id);
            $(appointmentDetailsModal).find('.appointment-title').text(props.name + ' | ' + props.id);
            $(appointmentDetailsModal).find('.appointment-type').html(props.appointment_typeHtml);
            $(appointmentDetailsModal).find('.appointment-status').html(props.statushtml);
            $(appointmentDetailsModal).find('.appointment-booking-type').html(props.booking_typeHtml);
            // remove the appointment icon background class before adding another one
            $(appointmentDetailsModal).find('.appointment-icon').removeClass(
                'appointment-type-consultation ' +
                'appointment-type-follow_up ' +
                'appointment-type-checkup ' +
                'appointment-type-emergency ' +
                'appointment-type-other'
            );
            $(appointmentDetailsModal).find('.appointment-icon').addClass(`appointment-type-${props.appointment_type}`);

            // assign appointment information
            $(appointmentDetailsModal).find('.appointment-assigned-doctor').text(props.doctor);
            $(appointmentDetailsModal).find('.appointment-assigned-doctor-email').text(props.doctor_email);

            $(appointmentDetailsModal).find('.appointment-created-by').text(props.created_by);
            $(appointmentDetailsModal).find('.appointment-created-by-email').text(props.created_by_email);
            $(appointmentDetailsModal).find('.appointment-created-at').text(props.created_atFormatted);

            $(appointmentDetailsModal).find('.appointment-confirmed-by').text(props.confirmed_by);
            $(appointmentDetailsModal).find('.appointment-confirmed-by-email').text(props.confirmed_by_email);
            $(appointmentDetailsModal).find('.appointment-confirmed-at').text(props.confirmed_atFormatted);

            $(appointmentDetailsModal).find('.appointment-starts-at').text(props.starts_atFormatted);
            $(appointmentDetailsModal).find('.appointment-ends-at').text(props.ends_atFormatted);

            $(appointmentDetailsModal).find('.appointment-cancelled-by').text(props.cancelled_by);
            $(appointmentDetailsModal).find('.appointment-cancelled-by-email').text(props.cancelled_by_email);
            $(appointmentDetailsModal).find('.appointment-cancelled-at').text(props.cancelled_atFormatted);
            $(appointmentDetailsModal).find('.appointment-cancellation-reason').text(props.cancellation_reason);

            $(appointmentDetailsModal).find('.appointment-notes').text(props.notes);


            // patient information
            $(appointmentDetailsModal).find('.patient-name').text(props.name);
            $(appointmentDetailsModal).find('.patient-reference').text(props.reference);
            $(appointmentDetailsModal).find('.patient-phone').text(props.phone);
            $(appointmentDetailsModal).find('.patient-email').text(props.email);
            $(appointmentDetailsModal).find('.patient-preferred-contact').text(props.preferred_contact);
            $(appointmentDetailsModal).find('.patient-gender').text(props.gender);
            $(appointmentDetailsModal).find('.patient-age').text(props.age);
            $(appointmentDetailsModal).find('.patient-insurance').text(props.insurance);
            $(appointmentDetailsModal).find('.patient-insurance-number').text(props.insurance_number);

            // assign the appointment history route
            $(appointmentDetailsModal).find('#appointments-history-route').val(props.appointments_history_route);


            // assign the appointment data to the edit button
            const startsAtDate = new Date(props.starts_at);
            const endsAtDate = new Date(props.ends_at);
            // "2026-12-18"
            const selectedDate = startsAtDate.toISOString().slice(0, 10);
            // "15:00"
            const startsAt = startsAtDate.toISOString().slice(11, 16);
            // "15:30"
            const endsAt = endsAtDate.toISOString().slice(11, 16);
            const editButton = $(document).find('#update-appointment');
            editButton.data('patient-id', props.patient_id);
            editButton.data('patient-name', props.name);
            editButton.data('patient-reference', props.reference);
            editButton.data('patient-phone', props.phone);
            editButton.data('appointment-doctor', props.doctor_user_id);
            editButton.data('appointment-type', props.appointment_type);
            editButton.data('appointment-status', props.status);
            editButton.data('appointment-booking-type', props.booking_type);
            editButton.data('appointment-date', selectedDate);
            editButton.data('appointment-starts-at', startsAt);
            editButton.data('appointment-ends-at', endsAt);
            editButton.data('appointment-notes', props.notes);
            editButton.data('appointment-update-route', props.appointments_update_route);


            bootstrap.Modal.getOrCreateInstance(appointmentDetailsModal).show();
        },



        dateClick: function (info) {
            // If the click landed on an event, don't open the new-appointment modal
            if (info.dayEl.querySelector('.fc-event')) {
                return;
            }

            // clear form fields
            clearAppointmentsFormFields();
            manageAppointmentModal.find('.appointment-patient-search-info').addClass('d-none');


            const date = new Date(info.date);
            // Snap to nearest 15-min slot
            const minutes = date.getMinutes();
            date.setMinutes(Math.floor(minutes / 15) * 15, 0, 0);
            // Format: "2026-12-18"
            const selectedDate = date.toISOString().slice(0, 10);
            // Format: "15:00"
            const startsAt = date.toISOString().slice(11, 16);
            // End time: start + 30 minutes
            const end = new Date(date);
            end.setMinutes(end.getMinutes() + 30);
            const endsAt = end.toISOString().slice(11, 16);

            $(manageAppointmentModal).find('#appointment_date').val(selectedDate);
            $(manageAppointmentModal).find('#appointment_start').val(startsAt);
            $(manageAppointmentModal).find('#appointment_end').val(endsAt);

            // change the titles visibility
            manageAppointmentModal.find('.update-appointment-title').addClass('d-none');
            manageAppointmentModal.find('.create-appointment-title').removeClass('d-none');

            bootstrap.Modal.getOrCreateInstance(manageAppointmentModal).show();
        },
        // //////////////////////////////////////////////////////////
        // //////////////////////////////////////////////////////////
        // //////////////////////////////////////////////////////////
        // //////////////////////////////////////////////////////////
        // //////////////////////////////////////////////////////////
        // //////////////////////////////////////////////////////////
        // Fires when the user drags an event to a new time
        eventDrop: function (info) {
            const id = info.event.id;
            const newStart = info.event.start.toISOString();
            const newEnd = info.event.end.toISOString();

            fetch(`/appointments/${id}/reschedule`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ starts_at: newStart, ends_at: newEnd }),
            }).then(res => {
                return res.json().then(data => {
                    if (data.error) {
                        showToast('error', data.message);
                    } else if (data.success) {
                        showToast('success', data.message);
                    }
                });
            }).catch(() => {
                calendar.refetchEvents();
            }).finally(() => {
                calendar.refetchEvents();
            });
        },
        // Fires when the user resizes an event (changes duration)
        eventResize: function (info) {
            const id = info.event.id;
            const newStart = info.event.start.toISOString();
            const newEnd = info.event.end.toISOString();

            fetch(`/appointments/${id}/reschedule`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ starts_at: newStart, ends_at: newEnd }),
            }).then(res => {
                return res.json().then(data => {
                    if (data.error) {
                        showToast('error', data.message);
                    } else if (data.success) {
                        showToast('success', data.message);
                    }
                });
            }).catch(() => {
                calendar.refetchEvents();
            }).finally(() => {
                calendar.refetchEvents();
            });
        },
        // /////////////////////////////////////////////////////////////////////
        // /////////////////////////////////////////////////////////////////////
        // /////////////////////////////////////////////////////////////////////
        // /////////////////////////////////////////////////////////////////////
        // /////////////////////////////////////////////////////////////////////
        // /////////////////////////////////////////////////////////////////////
    });

    // render calendar
    calendar.render();


    // appointments history logic
    let historyLoaded = false;
    $(document).on('click', '.detail-tab', function () {
        const historyTab = $(document).find('#detail-appointments-history');

        if (!historyTab.hasClass('active')) {
            return;
        }

        if (historyLoaded) {
            return;
        };

        historyLoaded = true;
        const appointmentsHistoryRoute = $(appointmentDetailsModal).find('#appointments-history-route').val();

        fetch(appointmentsHistoryRoute)
            .then(res => res.json())
            .then(data => {
                // hide the spinner
                $(appointmentDetailsModal).find('#detail-appointments-history-spinner').addClass('d-none');

                // no appointments found
                if (data.length === 0) {
                    $(appointmentDetailsModal).find('#detail-appointments-history-empty-state').removeClass('d-none');
                    return;
                }

                let html = ``;
                data.forEach(appt => {
                    html += `<div class="d-flex justify-content-between align-items-center p-3 rounded-3 mb-4 bg-light appointment-history-card appointment-history-card-${appt.appointment_type}">`;

                    html += `<span class="appointment-history-starts d-inline-block">${appt.starts_atFormatted}</span>`;
                    html += `<span class="appointment-history-ends d-inline-block">${appt.ends_atFormatted}</span>`;

                    html += appt.appointment_typeHtml;
                    html += appt.statusHtml;
                    html += appt.booking_typeHtml;

                    html += `</div>`;
                });

                // hide all tooltips 
                hideTooltips();
                $(appointmentDetailsModal).find('#appointments-history-list').html(html);
                // init the tooltips
                initTooltips();
            });
    });

    $(appointmentDetailsModal).on('hidden.bs.modal', function () {
        // on modal dismissal reset all the important variables
        historyLoaded = false;
        $(appointmentDetailsModal).find('#detail-overview-tab-action').addClass('active');
        $(appointmentDetailsModal).find('#detail-overview').addClass('active');
        $(appointmentDetailsModal).find('#detail-appointments-history-tab-action').removeClass('active');
        $(appointmentDetailsModal).find('#detail-appointments-history').removeClass('active');

        $(appointmentDetailsModal).find('#detail-appointments-history-spinner').removeClass('d-none');
        $(appointmentDetailsModal).find('#detail-appointments-history-empty-state').addClass('d-none');

        $(appointmentDetailsModal).find('#appointments-history-list').html('');
    });


    $(document).on('click', '#fullscreenCalendar', function () {
        const $calendar = $(document).find('#appointmentCalendar');
        $calendar.toggleClass('calendar-fullscreen');
        calendar.updateSize();  // ← critical: tells FullCalendar to recalculate
    });
});


// const calendar = new FullCalendar.Calendar(el, {
//     // ...
//     events: { url: '{{ route("appointments.events") }}' },

//     // Open modal on click
//     eventClick: function (info) {
//         info.jsEvent.preventDefault();
//         const props = info.event.extendedProps;

//         // Populate your modal
//         $('#modalPatientName').text(info.event.title);
//         $('#modalPatientId').val(props.patient_id);
//         $('#modalType').val(props.type);
//         $('#modalStatus').val(props.status);

//         // Set form action for edit
//         $('#appointmentForm').attr('action', `/appointments/${info.event.id}/edit`);

//         bootstrap.Modal.getOrCreateInstance(document.getElementById('appointmentModal')).show();
//     },

//     // Persist the new time after drag
//     eventDrop: function (info) {
//         const id = info.event.id;
//         const newStart = info.event.start.toISOString();
//         const newEnd = info.event.end.toISOString();

//         fetch(`/appointments/${id}/reschedule`, {
//             method: 'PATCH',
//             headers: {
//                 'Content-Type': 'application/json',
//                 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
//             },
//             body: JSON.stringify({ starts_at: newStart, ends_at: newEnd }),
//         }).then(res => {
//             if (!res.ok) calendar.refetchEvents(); // revert on failure
//         });
//     },

//     // Persist duration change after resize
//     eventResize: function (info) {
//         const id = info.event.id;
//         const newStart = info.event.start.toISOString();
//         const newEnd = info.event.end.toISOString();

//         fetch(`/appointments/${id}/reschedule`, {
//             method: 'PATCH',
//             headers: {
//                 'Content-Type': 'application/json',
//                 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
//             },
//             body: JSON.stringify({ starts_at: newStart, ends_at: newEnd }),
//         }).then(res => {
//             if (!res.ok) calendar.refetchEvents();
//         });
//     },
// });   