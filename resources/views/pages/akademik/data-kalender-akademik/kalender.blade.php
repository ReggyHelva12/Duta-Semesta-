@extends('components.main')

@section('title-content')
Kalender Akademik
@endsection

@section('breadcrumbs')
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-dark" href="{{ route('dashboard.admin') }}">Dashboard</a>
    </li>
    <li class="breadcrumb-item text-sm text-dark active">
        Kalender Akademik
    </li>
</ol>
<h6 class="font-weight-bolder mb-0">Kalender Akademik</h6>
@endsection

@section('additional-js-top')
<meta name="csrf-token" content="{{ csrf_token() }}" />

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.4.0/fullcalendar.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.4.0/fullcalendar.min.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
@endsection

@section('content')
<div class="container-fluid py-4">

    <div class="card">
        <div class="card-header bg-gradient-primary text-white">
            <h6 class="mb-0 text-white">Kalender Akademik</h6>
        </div>

        <div class="card-body">
            <div id="calendar"></div>
        </div>
    </div>

</div>

{{-- MODAL --}}
<div class="modal fade" id="bookingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Tambah Kegiatan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <label>Judul Kegiatan</label>
                <input type="text" class="form-control" id="kalender-akademik-title">
                <small id="titleError" class="text-danger"></small>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button id="saveKalenderBtn" class="btn btn-primary">Simpan</button>
            </div>

        </div>
    </div>
</div>

{{-- SCRIPT --}}
<script>
$(document).ready(function(){

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    var booking = {!! json_encode($events) !!};

    $('#calendar').fullCalendar({

        header: {
            left: 'prev,next today',
            center: 'title',
            right: 'month,agendaWeek,agendaDay'
        },

        events: booking,
        selectable: true,
        selectHelper: true,

        select: function(start, end) {
            $('#bookingModal').modal('show');

            localStorage.setItem('start_date', moment(start).format('YYYY-MM-DD'));
            localStorage.setItem('end_date', moment(end).format('YYYY-MM-DD'));
        },

        editable: true,

        // UPDATE EVENT (DRAG)
        eventDrop: function(event) {

            $.ajax({
                url: "{{ route('calendar.update', '') }}/" + event.id,
                type: "PATCH",
                data: {
                    start_date: moment(event.start).format('YYYY-MM-DD'),
                    end_date: moment(event.end).format('YYYY-MM-DD')
                },
                success: function() {
                    swal("Berhasil!", "Event berhasil diupdate", "success");
                }
            });

        },

        // DELETE EVENT
        eventClick: function(event) {

            swal({
                title: "Hapus Event?",
                text: event.title,
                icon: "warning",
                buttons: true,
                dangerMode: true,
            }).then((willDelete) => {

                if (willDelete) {

                    $.ajax({
                        url: "{{ route('calendar.destroy', '') }}/" + event.id,
                        type: "DELETE",
                        success: function() {

                            $('#calendar').fullCalendar('removeEvents', event.id);

                            swal("Berhasil!", "Event dihapus", "success");
                        }
                    });

                }
            });

        }

    });

    // SIMPAN EVENT
    $('#saveKalenderBtn').click(function(){

        var title = $('#kalender-akademik-title').val();
        var start = localStorage.getItem('start_date');
        var end = localStorage.getItem('end_date');

        if(title == ''){
            $('#titleError').html('Judul wajib diisi!');
            return;
        }

        $.ajax({
            url: "{{ route('calendar.store') }}",
            type: "POST",
            data: {
                title: title,
                start_date: start,
                end_date: end
            },
            success: function(response){

                $('#calendar').fullCalendar('renderEvent', {
                    id: response.id,
                    title: response.title,
                    start: response.start,
                    end: response.end,
                    color: response.color
                });

                $('#bookingModal').modal('hide');
                $('#kalender-akademik-title').val('');
                $('#titleError').html('');

                swal("Berhasil!", "Event ditambahkan", "success");
            }
        });

    });

});
</script>

@endsection