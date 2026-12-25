@extends('layouts.layout')

@section('title', 'Programme')

@section('content')
    <div>
        @if ($errors->any())
            <div class="text-red-700 text-sm bg-red-300 mb-3 p-4 rounded-xl">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Add Modal -->
        <x-form-modal id="add-programme-modal" title="Add Programme">
            <form action="{{ route('programmes.add') }}" method="post">
                @csrf
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Institution</label>
                    <select class="form-control" name="institution_id" id="institution" required>
                        <option value="" disabled selected>Select an Institution</option>
                        @foreach ($institutions as $institution)
                            <option value="{{ $institution->id }}">{{ $institution->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Faculty</label>
                    <select class="form-control" name="faculty_id" id="faculty" required>
                        <option value="" disabled selected>Select a Faculty</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Programme Name</label>
                    <input type="text" class="form-control" name="name" id="name" placeholder="Programme Name" required>
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Programme Code</label>
                    <input type="text" class="form-control" name="code" id="code" placeholder="Programme Code" required>
                </div>

                <hr class="text-slate-300 my-5">

                <div class="flex justify-end gap-2">
                    <button class="btn btn-secondary w-fit cancel-btn" type="button">Cancel</button>
                    <button class="btn btn-primary w-fit" type="submit">Save</button>
                </div>
            </form>
        </x-form-modal>

        <!-- Edit Modal -->
        <x-form-modal id="edit-programme-modal" title="Edit Programme">
            <form action="" method="post" id="edit-programme-form">
                @csrf
                @method('PUT')
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Institution</label>
                    <select class="form-control" name="institution_id" id="edit-institution" required>
                        <option value="" disabled selected>Select an Institution</option>
                        @foreach ($institutions as $institution)
                            <option value="{{ $institution->id }}">{{ $institution->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Faculty</label>
                    <select class="form-control" name="faculty_id" id="edit-faculty" required>
                        <option value="" disabled>Select a Faculty</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Programme Name</label>
                    <input type="text" class="form-control" name="name" id="edit-name" placeholder="Programme Name" required>
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Programme Code</label>
                    <input type="text" class="form-control" name="code" id="edit-code" placeholder="Programme Code" required>
                </div>

                <hr class="text-slate-300 my-5">

                <div class="flex justify-end gap-2">
                    <button class="btn btn-secondary w-fit cancel-btn" type="button">Cancel</button>
                    <button class="btn btn-primary w-fit" type="submit">Save</button>
                </div>
            </form>
        </x-form-modal>

        <!-- Delete Modal -->
        <x-form-modal id="delete-programme-modal" title="Delete Programme">
            <form action="" method="post" id="delete-programme-form">
                @csrf
                @method('DELETE')
                <p>Are you sure you want to delete this programme record?</p>
                <hr class="text-slate-300 my-5">
                <div class="flex justify-end gap-2">
                    <button class="btn btn-secondary w-fit cancel-btn" type="button">Cancel</button>
                    <button class="btn btn-primary w-fit confirm-btn" type="submit">Confirm</button>
                </div>
            </form>
        </x-form-modal>

        <div class="bg-white p-6 flex justify-between items-center rounded-2xl mb-5">
            <div>
                <h2 class="text-xl font-bold">Programme Details</h2>
                <p class="text-slate-500">Manage institution programmes, details, and associated information.</p>
            </div>
            <button class="btn btn-primary w-fit" id="add-programme-button">Add Programme</button>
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
                <input type="text" class="form-control" placeholder="Search by programme name or code..." id="search-filter">
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <table class="border-collapse w-full">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-500 tracking-wide text-left">
                        <th class="pb-3">Programme Name</th>
                        <th class="pb-3">Programme Code</th>
                        <th class="pb-3">Institution</th>
                        <th class="pb-3">Faculty</th>
                        <th class="pb-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm" id="programmes-table-list">
                    @foreach ($programmes as $programme)
                        <tr>
                            <td class="py-4" id="programme-name">{{ $programme->name }}</td>
                            <td class="py-4" id="programme-code">{{ $programme->code }}</td>
                            <td class="py-4">{{ $programme->faculty->institution->name }}</td>
                            <td class="py-4">{{ $programme->faculty->name }}</td>
                            <td class="py-4 text-center text-slate-600">
                                <div class="flex justify-evenly items-center">
                                    <button class="cursor-pointer edit-btn" data-id="{{ $programme->id }}" data-name="{{ $programme->name }}" data-code="{{ $programme->code }}"
                                        data-faculty-id="{{ $programme->faculty_id }}" data-institution-id="{{ $programme->faculty->institution_id }}">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <button class="cursor-pointer delete-btn" data-id="{{ $programme->id }}"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function () {
            const faculties = @json($faculties);
            const programmes = @json($programmes);

            function updateFacultiesData(selectId, institutionId, selectedFacultyId = '') {
                const facultySelect = $(selectId);
                facultySelect.empty().append('<option value="" disabled selected>Select a Faculty</option>');

                faculties
                    .filter(faculty => faculty.institution_id == institutionId)
                    .forEach(faculty => {
                        facultySelect.append($('<option value="' + faculty.id + '">' + faculty.name + '</option>'));
                    });

                if (selectedFacultyId) {
                    facultySelect.val(selectedFacultyId);
                }
            }

            $('#institution-filter').on('change', function () {
                const institutionId = $(this).val();
                updateProgrammesList(institutionId);
                updateFacultiesData('#faculty-filter', institutionId);
            });

            $('#faculty-filter').on('change', function () {
                const institutionId = $('#institution-filter').val();
                const facultyId = $(this).val();
                updateProgrammesList(institutionId, facultyId);
            })

            function updateProgrammesList(institutionId = '', facultyId = '', search = '') {
                const list = $('#programmes-table-list');
                list.empty();
                search = search.toLowerCase().trim();

                programmes
                    .filter(programme =>
                        (!facultyId || programme.faculty.id == facultyId) &&
                        (!institutionId || programme.faculty.institution_id == institutionId) &&
                        `${programme.name} ${programme.code}`.toLowerCase().includes(search)
                    )
                    .forEach(programme => {
                        list.append('<tr><td class="py-4">' + programme.name + '</td>' +
                            '<td class="py-4 font-semibold">' + programme.code + '</td>' +
                            '<td class="py-4">' + programme.faculty.institution.name + '</td>' +
                            '<td class="py-4">' + programme.faculty.name + '</td>' +
                            '<td class="py-4 text-center text-slate-600"><div class="flex justify-evenly items-center">' +
                            '<button class="cursor-pointer edit-btn" data-id="' + programme.id +
                            '" data-name="' + programme.name +
                            '" data-code="' + programme.code +
                            '" data-faculty-id="' + programme.faculty_id +
                            '" data-institution-id="' + programme.faculty.institution_id +
                            '"><i class="fa-solid fa-pen-to-square"></i></button>' +
                            '<button class="cursor-pointer delete-btn" data-id="' + programme.id + '"><i class="fa-solid fa-trash"></i></button>' +
                            '</div></td></tr>'
                        );
                    });
            }

            $('#add-programme-button').click(function (e) {
                e.preventDefault();
                $('dialog input[type!="hidden"]').val('');
                $('#institution').prop('selectedIndex', 0);
                $('#faculty').empty().append('<option value="" disabled selected>Select a Faculty</option>');
                document.getElementById('add-programme-modal').showModal();
            });

            $('#institution').change(function () {
                updateFacultiesData('#faculty', $(this).val());
            });

            $('#edit-institution').change(function () {
                updateFacultiesData('#edit-faculty', $(this).val());
            });

            $('#edit-programme').change(function () {
                updateFacultiesData('#edit-faculty', $(this).val());
            });

            $('.cancel-btn').click(function (e) {
                e.preventDefault();
                closeModal();
            });

            $('.edit-btn').click(function (e) {
                e.preventDefault();
                let data = $(this).data();
                $('#edit-programme-form').attr('action', "{{ route('programmes.update', ['id' => ':id']) }}".replace(':id', data.id));
                $('#edit-institution').val(data.institutionId);
                updateFacultiesData('#edit-faculty', data.institutionId, data.facultyId);
                $('#edit-programme-modal #edit-name').val(data.name);
                $('#edit-programme-modal #edit-code').val(data.code);
                document.getElementById('edit-programme-modal').showModal();
            });

            $('.delete-btn').click(function (e) {
                e.preventDefault();
                $('#delete-programme-form').attr('action', "{{ route('programmes.delete', ['id' => ':id']) }}".replace(':id', $(this).data().id));
                document.getElementById('delete-programme-modal').showModal();
            });

            $('#search-filter').on('input', function () {
                const institutionId = $('#institution-filter').val();
                const facultyId = $('#faculty-filter').val();
                const search = $(this).val();
                updateProgrammesList(institutionId, facultyId, search);
            });

            function closeModal() {
                $('dialog[open]')[0].close();
            }
        });
    </script>
@endsection