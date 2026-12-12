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
            $('#start_year, #end_year').mask('0000');

            $('#add-education-button').click(function (e) {
                e.preventDefault();
                $('dialog input').val('');
                document.getElementById('add-education-modal').showModal();
            });

            $('.cancel-btn').click(function (e) {
                e.preventDefault();
                closeModal();
            });

            $('.edit-btn').click(function (e) {
                e.preventDefault();
                let data = $(this).data();
                $('#edit-education-modal #name').val(data.name);
                $('#edit-education-modal #degree').val(data.degree);
                $('#edit-education-modal #start_year').val(data.startYear);
                $('#edit-education-modal #end_year').val(data.endYear);
                document.getElementById('edit-education-modal').showModal();
            });

            $('.delete-btn').click(function (e) {
                e.preventDefault();
                document.getElementById('delete-education-modal').showModal();
            });

            function loadAlumni(page) {
                $.ajax({
                    method: "GET",
                    url: "{{ route('alumni.search') }}",
                    data: {
                        q: $('#search').val(),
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
        });
    </script>
@endsection