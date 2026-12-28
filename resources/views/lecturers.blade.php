@extends('layouts.layout')

@section('title', 'Lecturers')

@section('content')
    <div>
        @if (session('success'))
            <div class="bg-green-100 text-green-700 rounded-2xl px-4 py-3 mb-5">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="text-red-700 text-sm bg-red-300 mb-3 p-4 rounded-xl">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <x-form-modal id="add-lecturer-modal" title="Add Lecturer Record">
            <form action="{{ route('lecturers.add') }}" method="post" class="lecturer-form">
                @csrf
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Institution</label>
                    <select name="institution_id" id="add-institution" class="form-control" required>
                        <option value="" disabled selected>Select an institution</option>
                        @foreach ($institutions as $institution)
                            <option value="{{ $institution->id }}" {{ old('institution') == $institution->id ? 'selected' : '' }}>{{ $institution->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Faculty</label>
                    <select name="faculty_id" id="add-faculty" class="form-control" required>
                        <option value="" disabled selected>Select a faculty</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Name</label>
                    <input type="text" class="form-control" name="name" id="name" placeholder="Name" value="{{ old('name') }}">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Email</label>
                    <input type="email" class="form-control" name="email" id="email" placeholder="Email" value="{{ old('email') }}">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Phone Number</label>
                    <input type="tel" class="form-control phone-mask" name="phone_no" id="phone_no" placeholder="Phone Number" value="{{ old('phone_no') }}">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">IC Number</label>
                    <input type="text" class="form-control ic-mask" name="ic_no" id="ic_no" placeholder="IC Number" value="{{ old('ic_no') }}">
                </div>

                <hr class="text-slate-300 my-5">

                <div class="flex justify-end gap-2">
                    <button class="btn btn-secondary w-fit cancel-btn" type="button">Cancel</button>
                    <button class="btn btn-primary w-fit" type="submit">Save</button>
                </div>
            </form>
        </x-form-modal>

        <x-form-modal id="delete-lecturer-modal" title="Delete Lecturer">
            <form action="" method="post" id="delete-lecturer-form">
                @csrf
                @method('DELETE')
                <p>Are you sure you want to remove this lecturer from his/her current institution?</p>
                <hr class="text-slate-300 my-5">
                <div class="flex justify-end gap-2">
                    <button class="btn btn-secondary w-fit cancel-btn" type="button">Cancel</button>
                    <button class="btn btn-primary w-fit confirm-btn" type="submit">Confirm</button>
                </div>
            </form>
        </x-form-modal>

        <div class="bg-white p-6 flex justify-between items-center rounded-2xl mb-5">
            <div>
                <h2 class="text-xl font-bold">Lecturers</h2>
                <p class="text-slate-500">Manage lecturer contact details.</p>
            </div>
            <button class="btn btn-primary w-fit" id="add-lecturer-button">Add Lecturer</button>
        </div>

        <div class="grid md:grid-cols-4 gap-2">
            <div class="input-group">
                <label for="institution-filter">Institution</label>
                <select name="institution-filter" id="institution-filter" class="form-control">
                    <option value="">All Institutions</option>
                    @foreach ($institutions as $institution)
                        <option value="{{ $institution->id }}">{{ $institution->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="input-group">
                <label for="faculty-filter">Faculty</label>
                <select name="faculty-filter" id="faculty-filter" class="form-control">
                    <option value="">All Faculties</option>
                </select>
            </div>
            <div class="input-group md:col-span-2">
                <label for="search-filter">Search</label>
                <input type="text" class="form-control" placeholder="Search by lecturers' name, email, phone or IC number..." id="search-filter">
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <table class="border-collapse w-full">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-500 tracking-wide text-left">
                        <th class="pb-3">Name</th>
                        <th class="pb-3">Email</th>
                        <th class="pb-3 text-center">Phone No.</th>
                        <th class="pb-3 text-center">IC No.</th>
                        <th class="pb-3">Institution</th>
                        <th class="pb-3">Faculty</th>
                        <th class="pb-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm" id="lecturers-table-list">
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function () {
            const faculties = @json($faculties);
            const lecturers = @json($lecturers);

            $('.phone-mask').mask('000-00000000');
            $('.ic-mask').mask('000000-00-0000');

            $('#add-lecturer-button').click(function (e) {
                e.preventDefault();
                document.getElementById('add-lecturer-modal').showModal();
            });

            $('#add-institution').on('change', function () {
                const institutionId = $(this).val();
                const facultyOptions = $('#add-faculty');
                facultyOptions.empty();
                facultyOptions.append('<option value="" selected disabled>Select a Faculty</option>');

                faculties
                    .filter(faculty => faculty.institution_id == institutionId)
                    .forEach(faculty => {
                        facultyOptions.append('<option value="' + faculty.id + '">' + faculty.name + '</option>');
                    });
            });

            $('.cancel-btn').click(function (e) {
                e.preventDefault();
                closeModal();
            });

            $('#institution-filter').on('change', function () {
                const institutionId = $(this).val();
                const facultySelect = $('#faculty-filter');
                facultySelect.empty();
                facultySelect.append('<option value="">All Faculties</option>');

                updateLecturersTable(institutionId, '', $('#search-filter').val());

                faculties
                    .filter(faculty => faculty.institution_id == institutionId)
                    .forEach(faculty => {
                        facultySelect.append('<option value="' + faculty.id + '">' + faculty.name + '</option>');
                    });
            });

            $('#faculty-filter').on('change', function () {
                updateLecturersTable($('#institution-filter').val(), $(this).val(), $('#search-filter').val());
            });

            $('#search-filter').on('input', function () {
                updateLecturersTable($('#institution-filter').val(), $('#faculty-filter').val(), $(this).val());
            });

            function updateLecturersTable(institutionId = '', facultyId = '', searchFilter = '') {
                const list = $('#lecturers-table-list');
                searchFilter = searchFilter.toLowerCase().trim();
                list.empty();

                lecturers
                    .filter(lecturer => {
                        let lecturerData = `${lecturer.name} ${lecturer.email} ${lecturer.phone_no} ${lecturer.ic_no}`.toLowerCase().trim();

                        return (!institutionId || lecturer.faculty.institution_id == institutionId) && (!facultyId || lecturer.faculty.id == facultyId) && lecturerData.includes(searchFilter);
                    })
                    .forEach(lecturer => {
                        list.append(
                            '<tr><td class="py-4 font-semibold">' + lecturer.name + '</td>' +
                            '<td class="py-4">' + lecturer.email + '</td>' +
                            '<td class="py-4 text-center">' + lecturer.phone_no + '</td>' +
                            '<td class="py-4 text-center">' + lecturer.ic_no + '</td>' +
                            '<td class="py-4">' + lecturer.faculty.institution.name + '</td>' +
                            '<td class="py-4">' + lecturer.faculty.name + '</td>' +
                            '<td class="py-4 text-center text-slate-600"><div class="flex justify-evenly items-center">' +
                            '<button class="cursor-pointer delete-btn" data-id="' + lecturer.id + '" data-institution-id="' + lecturer.faculty.institution_id + '"><i class="fa-solid fa-trash"></i></button>' +
                            '</div></td></tr>'
                        );
                    });
            }

            $(document).on('click', '.delete-btn', function (e) {
                e.preventDefault();
                let url = "{{ route('lecturers.remove', ['id' => ':id', 'institutionId' => ':institution_id']) }}"
                    .replace(':id', $(this).data().id)
                    .replace(':institution_id', $(this).data().institutionId);
                $('#delete-lecturer-form').attr('action', url);
                document.getElementById('delete-lecturer-modal').showModal();
            });

            function closeModal() {
                $('dialog[open]')[0].close();
            }
        });
    </script>
@endsection