



document.addEventListener("DOMContentLoaded", function () {
    const appointmentCalendar = document.getElementById("appointmentCalendar");
    const appointmentCalendarRoute = document.getElementById("appointmentCalendarRoute").value;

    // console.log({
    //     appointmentCalendarRoute,
    //     appointmentCalendar
    // });


    const calendar = new FullCalendar.Calendar(appointmentCalendar, {
        initialView: 'timeGridDay',
        slotMinTime: '08:00:00',
        slotMaxTime: '19:00:00',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'timeGridDay,timeGridWeek,timeGridMonth'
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
        // Open modal on click
        eventClick: function (info) {
            info.jsEvent.preventDefault();
            const props = info.event.extendedProps;
            const patientDetailsModal = $(document).find('#patientDetailsModal');
            const appointmentDetailsModal = $(document).find('#appointmentDetailsModal');

            console.log(props);

            // assign values to the appointment modal
            $(appointmentDetailsModal).find('.appointment-title').text(props.first_name + ' ' + props.last_name);
            $(appointmentDetailsModal).find('.appointment-type').html(props.appointment_typeHtml);
            $(appointmentDetailsModal).find('.appointment-status').html(props.statushtml);

            $(appointmentDetailsModal).find('.appointment-icon').removeClass(
                'appointment-type-consultation ' +
                'appointment-type-follow_up ' +
                'appointment-type-checkup ' +
                'appointment-type-emergency ' +
                'appointment-type-other'
            );
            $(appointmentDetailsModal).find('.appointment-icon').addClass(`appointment-type-${props.appointment_type}`);

            // appointment-type-consultation




            // assign values to the patient details modal
            $(patientDetailsModal).find('#patientDetailsModalEdit').remove();

            $(patientDetailsModal).find('.patient-avatar').html($(props.avatarhtml).addClass('patient-detail-avatar'));
            $(patientDetailsModal).find('.patient-fullname').text(props.first_name + ' ' + props.last_name);
            $(patientDetailsModal).find('.patient-reference').text(props.reference);
            $(patientDetailsModal).find('.patient-status').html(props.patient_statushtml);
            $(patientDetailsModal).find('.patient-age').text(props.age);
            $(patientDetailsModal).find('.patient-gender').text(props.gender);
            $(patientDetailsModal).find('.patient-address').text(props.address);
            $(patientDetailsModal).find('.patient-created').text(props.created);
            $(patientDetailsModal).find('.patient-phone').text(props.phone);
            $(patientDetailsModal).find('.patient-email').text(props.email);
            $(patientDetailsModal).find('.patient-preferred-contact').text(props.preferred_contact);
            $(patientDetailsModal).find('.patient-first-visit').text(props.first_visit_at);
            $(patientDetailsModal).find('.patient-last-visit').text(props.last_visit_at);
            $(patientDetailsModal).find('.patient-organization').text(props.organization_name);
            $(patientDetailsModal).find('.patient-insurance').text(props.insurance);
            $(patientDetailsModal).find('.patient-insurance-number').text(props.insurance_number);

            bootstrap.Modal.getOrCreateInstance(appointmentDetailsModal).show();
            // console.log({
            //     info, props
            // });

            // // Populate your modal
            // $('#modalPatientName').text(info.event.title);
            // $('#modalPatientId').val(props.patient_id);
            // $('#modalType').val(props.type);
            // $('#modalStatus').val(props.status);

            // // Set form action for edit
            // $('#appointmentForm').attr('action', `/appointments/${info.event.id}/edit`);

            // bootstrap.Modal.getOrCreateInstance(document.getElementById('appointmentModal')).show();
        },
    });
    calendar.render();



    calendar.render();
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