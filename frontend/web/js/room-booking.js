$(document).ready(function () {

    $(document).on('click', '.get-room-times', function () {
        // $('.get-room-times').click(function () {
        const id = $(this).attr('data-room-id');

        $.ajax({
            type: 'GET',
            url: '/' + _lang + '/room-book-times/' + id,
            dataType: 'json',
            success: function (data) {
                $('.times-' + id).find('.room-times').html('')
                $('.times-' + id).removeClass('d-none')
                $.each(data, function (key, value) {
                    $('.times-' + id).find('.room-times').append(
                        '<div class="room-time-item ' + (value.busy ? 'busy' : '') + '"><div>' + value.start_time + '–' + value.end_time + '</div><div>' + (value.busy ? 'Busy' : 'Free') + '</div></div>'
                    );
                })
            }
        })
    })

    $('#book-date-filter').change(function () {
        filterRoomsDateTImeDuration()
    })

    $('#book-time-filter').change(function () {
        filterRoomsDateTImeDuration()
    })

    $('#book-duration-filter').change(function () {
        filterRoomsDateTImeDuration()
    })

})

function filterRoomsDateTImeDuration() {
    const dateFilter = $('#book-date-filter');
    const timeFilter = $('#book-time-filter');
    const durationFilter = $('#book-duration-filter');

    $.ajax({
        type: 'post',
        url: '/' + _lang + '/get-available-rooms',
        dataType: 'html',
        data: {
            dateFilter: dateFilter.val(),
            timeFilter: timeFilter.val(),
            durationFilter: durationFilter.val(),
        },
        beforeSend: function (data) {
            $('#rooms-container').append(
                '<div class="rooms-loader"></div>'
            )
        },
        success: function (data) {

            $('#rooms-container').html(data)
        },
        error: function (error) {

        }
    })

}