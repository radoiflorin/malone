$(document).ready(function () {
    var $form = $('#booking_form');
    var $send = $('#send_message');
    var $name = $('#name');
    var $email = $('#email');
    var $phone = $('#phone');
    var $service = $('#service_id');
    var $manualService = $('input[name="service"]');
    var $date = $form.find('input[name="date"]');
    var $time = $('#time');

    var defaultTimes = ['10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00'];

    function hasSelectableServices() {
        return $service.length > 0 && $service.find('option').length > 1;
    }

    function renderDefaultTimes() {
        var html = '<option disabled selected value>Select Time</option>';
        $.each(defaultTimes, function (_, time) {
            html += '<option value="' + time + '">' + time + '</option>';
        });
        $time.html(html);
    }

    function renderSlots(slots) {
        var html = '<option disabled selected value>Select Time</option>';
        var availableCount = 0;

        $.each(slots, function (_, slot) {
            var time = String(slot.time || '');
            var available = Boolean(slot.available);
            if (time === '') {
                return;
            }

            if (available) {
                availableCount++;
                html += '<option value="' + time + '">' + time + '</option>';
            } else {
                html += '<option value="" disabled>' + time + ' - occupied</option>';
            }
        });

        if (availableCount === 0) {
            html = '<option disabled selected value>No available slots</option>';
        }

        $time.html(html);
    }

    function normalizeDate(value) {
        var raw = String(value || '').trim();
        if (raw === '') {
            return null;
        }

        if (/^\d{4}-\d{2}-\d{2}$/.test(raw)) {
            return raw;
        }

        var m = raw.match(/^(\d{2})[-\/.](\d{2})[-\/.](\d{4})$/);
        if (m) {
            var a = parseInt(m[1], 10);
            var b = parseInt(m[2], 10);
            var y = parseInt(m[3], 10);

            var month = a;
            var day = b;
            if (a > 12 && b <= 12) {
                day = a;
                month = b;
            }

            var candidate = new Date(y, month - 1, day);
            if (candidate.getFullYear() === y && (candidate.getMonth() + 1) === month && candidate.getDate() === day) {
                return y + '-' + String(month).padStart(2, '0') + '-' + String(day).padStart(2, '0');
            }
        }

        var parsed = new Date(raw);
        if (!Number.isNaN(parsed.getTime())) {
            return parsed.getFullYear() + '-' + String(parsed.getMonth() + 1).padStart(2, '0') + '-' + String(parsed.getDate()).padStart(2, '0');
        }

        return null;
    }

    function refreshAvailability() {
        if ($time.length === 0) {
            return;
        }

        var serviceId = String($service.val() || '').trim();
        var dateRaw = String($date.val() || '').trim();
        var normalizedDate = normalizeDate(dateRaw);

        if (!hasSelectableServices() || serviceId === '' || normalizedDate === null) {
            renderDefaultTimes();
            return;
        }

        $.getJSON('api/programari/sloturi', {
            date: normalizedDate,
            service_id: serviceId
        }).done(function (result) {
            if (!result || result.ok !== true || !Array.isArray(result.slots)) {
                renderDefaultTimes();
                return;
            }

            renderSlots(result.slots);
        }).fail(function () {
            renderDefaultTimes();
        });
    }

    if ($time.length > 0) {
        renderDefaultTimes();
    }

    if ($service.length > 0) {
        $service.on('change', function () {
            $(this).removeClass('error_input');
            refreshAvailability();
        });
    }

    if ($date.length > 0) {
        $date.on('change blur', refreshAvailability);
    }

    $('#date').on('changeDate', refreshAvailability);

    $('#name,#email,#phone,#message,#time').on('click change', function () {
        $(this).removeClass('error_input');
    });

    $send.click(function (e) {
        e.preventDefault();

        var error = false;
        var name = String($name.val() || '').trim();
        var email = String($email.val() || '').trim();
        var phone = String($phone.val() || '').trim();
        var selectedTime = String($time.val() || '').trim();

        if (name.length === 0) {
            error = true;
            $name.addClass('error_input');
        }

        if (email.length === 0 || email.indexOf('@') === -1) {
            error = true;
            $email.addClass('error_input');
        }

        if (phone.length === 0) {
            error = true;
            $phone.addClass('error_input');
        }

        if (hasSelectableServices()) {
            var selectedService = String($service.val() || '').trim();
            if (selectedService === '') {
                error = true;
                $service.addClass('error_input');
            }
        }

        if ($manualService.length > 0) {
            var fallbackService = String($manualService.val() || '').trim();
            if (fallbackService.length === 0 && !hasSelectableServices()) {
                error = true;
                $manualService.addClass('error_input');
            }
        }

        if (selectedTime === '' || selectedTime.toLowerCase().indexOf('select') === 0) {
            error = true;
            $time.addClass('error_input');
        }

        if (error === false) {
            $send.attr({ 'disabled': 'true', 'value': 'Sending...' });

            $.post('booking.php', $form.serialize(), function (result) {
                if (result === 'sent') {
                    $form.remove();
                    $('#success_message_col').fadeIn(500);
                } else {
                    $('#error_message').fadeIn(500);
                    $send.removeAttr('disabled').attr('value', 'Send Appointment');
                    refreshAvailability();
                }
            });
        }
    });
});
