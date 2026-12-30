@extends('layouts.layout')

@section('title', 'Alumni Directory')

@section('content')
    <div>
        <div class="bg-white p-6 grid grid-cols-2 gap-4 items-center rounded-2xl mb-5">
            <div>
                <h2 class="text-xl font-bold">Alumni Directory</h2>
                <p class="text-slate-500">Explore graduates, filter by industry, graduation year, or location.</p>
            </div>
            <input type="text" class="form-control" id="search" placeholder="Search alumni...">
        </div>
        <div class="grid sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="alumni-card-list">
            @foreach ($alumni as $alumnus)
                <x-alumni-profile-card :alumnus="$alumnus" />
            @endforeach

        </div>

        <div id="pagination-links" class="mt-5">
            {{ $alumni->links() }}
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function () {
            function loadAlumni(page) {
                $.ajax({
                    method: "GET",
                    url: "{{ route('alumni.search') }}",
                    data: {
                        q: $('#search').val(),
                        connect_requests: true,
                        page: page
                    },
                    success: function (data) {
                        $('#alumni-card-list').empty();
                        $('#alumni-card-list').append(data.html);
                        $('#pagination-links').html(data.pagination_links);
                    },
                    error: function (error) {
                        console.error(error.error);
                    }
                });
            }

            let timer;

            $('#search').on('input', function (e) {
                e.preventDefault();

                clearTimeout(timer);

                timer = setTimeout(function () {
                    loadAlumni(1);
                }, 300);
            });

            $('#pagination-links').on('click', 'a', function (e) {
                e.preventDefault();
                const page = new URL($(this).prop("href")).searchParams.get('page');
                loadAlumni(page);
            });

            function closeModal() {
                $('dialog[open]')[0].close();
            }

            $(document).on('click', '.connect-btn', function (e) {
                const button = $(this);
                const recipientId = $(this).data().alumniId;

                $.ajax({
                    method: "POST",
                    url: "{{ route('alumni.connect') }}",
                    data: {
                        _token: "{{ csrf_token() }}",
                        recipient_id: recipientId
                    },
                    success: function (data) {
                        if (data.result) {
                            button.text('Requested').removeClass('btn-primary').addClass('btn-secondary');
                        } else {
                            button.text('Connect').removeClass('btn-secondary').addClass('btn-primary');
                        }
                    },
                    error: function (xhr, textStatus, errorThrown) {
                        console.error(xhr.responseJSON?.message);
                        alert(xhr.responseJSON?.message);
                    }
                });
            });

            $(document).on('click', '.accept-btn', function (e) {
                const button = $(this);
                const requesterId = $(this).data().alumniId;

                $.ajax({
                    method: "POST",
                    url: "{{ route('alumni.connect.accept') }}",
                    data: {
                        _token: "{{ csrf_token() }}",
                        requester_id: requesterId
                    },
                    success: function (data) {
                        button.text('Connected')
                            .removeClass('btn-success')
                            .removeClass('accept-btn')
                            .addClass('reject-btn')
                            .addClass('btn-secondary');
                    },
                    error: function (xhr, textStatus, errorThrown) {
                        console.error(xhr.responseJSON?.message);
                        alert(xhr.responseJSON?.message);
                    }
                });
            });

            $(document).on('click', '.reject-btn', function (e) {
                const button = $(this);
                const requesterId = $(this).data().alumniId;

                $.ajax({
                    method: "POST",
                    url: "{{ route('alumni.connect.reject') }}",
                    data: {
                        _token: "{{ csrf_token() }}",
                        requester_id: requesterId
                    },
                    success: function (data) {
                        button.text('Connect')
                            .removeClass('btn-secondary')
                            .removeClass('reject-btn')
                            .addClass('connect-btn')
                            .addClass('btn-primary');
                    },
                    error: function (xhr, textStatus, errorThrown) {
                        console.error(xhr.responseJSON?.message);
                        alert(xhr.responseJSON?.message);
                    }
                });
            });
        });
    </script>
@endsection