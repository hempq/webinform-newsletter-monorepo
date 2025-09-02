(function () {
    const $form = $('#subscribe-form');
    const $feedback = $('#feedback');
    const API = (window.APP_BASE || '') + '/api';

    function renderStats(stats) {
        $('#count').text(stats.count);
        if (stats.last) {
            $('#lastName').text(stats.last.name);
            $('#lastEmail').text(stats.last.email);
        }
    }

    function clearErrors() {
        $('[data-err]').text('');
        $feedback.text('').removeClass('ok err');
    }

    function fetchStats() {
        $.getJSON(API + '/stats')
            .done(function (json) {
                renderStats(json);
            })
            .fail(function () {
            });
    }

    $form.on('submit', function (ev) {
        ev.preventDefault();
        clearErrors();

        const data = Object.fromEntries(new FormData(this).entries());

        $.ajax({
            url: API + '/subscribe',
            method: 'POST',
            contentType: 'application/json; charset=utf-8',
            dataType: 'json',
            data: JSON.stringify(data)
        })
            .done(function (json, textStatus, jqXHR) {
                if (!jqXHR.ok && !json.ok) {
                }
                if (!json.ok) {
                    const errors = json.errors || {};
                    for (const k in errors) {
                        $(`[data-err="${k}"]`).text(errors[k]);
                    }
                    $feedback.addClass('err').text('Hiba történt.');
                    return;
                }
                $feedback.addClass('ok').text('Sikeres feliratkozás!');
                $form[0].reset();
                fetchStats();
            })
            .fail(function (jqXHR) {
                let errors = {};
                try {
                    const json = jqXHR.responseJSON || JSON.parse(jqXHR.responseText || '{}');
                    if (json && json.errors) errors = json.errors;
                } catch (_) {
                }
                if (Object.keys(errors).length) {
                    for (const k in errors) {
                        $(`[data-err="${k}"]`).text(errors[k]);
                    }
                    $feedback.addClass('err').text('Hiba történt.');
                } else {
                    $feedback.addClass('err').text('Hálózati hiba.');
                }
            });
    });

    fetchStats();
    setInterval(fetchStats, 5000);
})();
