@extends('layouts.layout')

@section('title', 'Education History')

@section('content')
    <div>
        @if (session('success'))
            <div class="bg-green-100 text-green-700 rounded-2xl px-4 py-3 mb-5">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="text-red-700 text-sm bg-red-300 p-4 rounded-xl">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Add Modal -->
        <x-form-modal id="add-education-modal" title="Add Education Record">
            <form action="{{ route('education.add') }}" method="post">
                @csrf
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Institution Name</label>
                    <select name="institution" id="institution" class="form-control" required>
                        <option value="" disabled selected>Select Institution</option>
                        @foreach($institutions as $institution)
                            <option value="{{ $institution->id }}">{{ $institution->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Programme</label>
                    <select name="programme" id="programme" class="form-control" required>
                        <option value="" disabled selected>Select Programme</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Degree</label>
                    <select name="degree" id="degree" class="form-control" required>
                        <option value="" disabled selected>Select Degree</option>
                        @foreach($degree as $d)
                            <option value="{{ $d }}">{{ $d }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-row">
                    <div class="input-group">
                        <label class="font-semibold text-slate-500">Start Month</label>
                        <input type="number" class="form-control" name="start_month" id="start_month" placeholder="Start Month" min="1" max="12" value="{{ old('start_month') }}">
                    </div>
                    <div class="input-group">
                        <label class="font-semibold text-slate-500">Start Year</label>
                        <input type="number" class="form-control" name="start_year" id="start_year" placeholder="Start Year" required value="{{ old('start_year') }}">
                    </div>
                </div>
                <div class="form-row">
                    <div class="input-group">
                        <label class="font-semibold text-slate-500">End Month</label>
                        <input type="number" class="form-control" name="end_month" id="end_month" placeholder="End Month" min="1" max="12" value="{{ old('end_month') }}">
                    </div>
                    <div class="input-group">
                        <label class="font-semibold text-slate-500">End Year</label>
                        <input type="number" class="form-control" name="end_year" id="end_year" placeholder="End Year" required value="{{ old('end_year') }}">
                    </div>
                </div>

                <div class="input-group">
                    <label class="font-semibold text-slate-500">CGPA</label>
                    <input type="number" class="form-control" name="cgpa" id="cgpa" placeholder="CGPA" min="0" max="4" step="0.01" value="{{ old('cgpa') }}">
                </div>

                <hr class="text-slate-300 my-5">

                <div class="flex justify-end gap-2">
                    <button class="btn btn-secondary w-fit cancel-btn" type="button">Cancel</button>
                    <button class="btn btn-primary w-fit" type="submit">Save</button>
                </div>
            </form>
        </x-form-modal>

        <!-- Edit Modal -->
        <x-form-modal id="edit-education-modal" title="Edit Education">
            <form action="" method="post">
                @csrf
                @method('PUT')
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Institution Name</label>
                    <select name="institution" id="edit-institution" class="form-control" required>
                        <option value="" disabled>Select Institution</option>
                        @foreach($institutions as $institution)
                            <option value="{{ $institution->id }}">{{ $institution->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Programme</label>
                    <select name="programme" id="edit-programme" class="form-control" required>
                        <option value="" disabled>Select Programme</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Degree</label>
                    <select name="degree" id="edit-degree" class="form-control" required>
                        <option value="" disabled>Select Degree</option>
                        @foreach($degree as $d)
                            <option value="{{ $d }}">{{ $d }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-row">
                    <div class="input-group">
                        <label class="font-semibold text-slate-500">Start Month</label>
                        <input type="number" class="form-control" name="start_month" id="edit-start-month" placeholder="Start Month" min="1" max="12">
                    </div>
                    <div class="input-group">
                        <label class="font-semibold text-slate-500">Start Year</label>
                        <input type="number" class="form-control" name="start_year" id="edit-start-year" placeholder="Start Year" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="input-group">
                        <label class="font-semibold text-slate-500">End Month</label>
                        <input type="number" class="form-control" name="end_month" id="edit-end-month" placeholder="End Month" min="1" max="12">
                    </div>
                    <div class="input-group">
                        <label class="font-semibold text-slate-500">End Year</label>
                        <input type="number" class="form-control" name="end_year" id="edit-end-year" placeholder="End Year" required>
                    </div>
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">CGPA</label>
                    <input type="number" class="form-control" name="cgpa" id="edit-cgpa" placeholder="CGPA" min="0" max="4" step="0.01">
                </div>
                <hr class="text-slate-300 my-5">
                <div class="flex justify-end gap-2">
                    <button class="btn btn-secondary w-fit cancel-btn" type="button">Cancel</button>
                    <button class="btn btn-primary w-fit save-btn" type="submit">Save</button>
                </div>
            </form>
        </x-form-modal>

        <!-- Delete Modal -->
        <x-form-modal id="delete-education-modal" title="Delete Education">
            <form action="" method="post">
                @csrf
                @method('DELETE')
                <p>Are you sure you want to delete this education record?</p>
                <hr class="text-slate-300 my-5">
                <div class="flex justify-end gap-2">
                    <button class="btn btn-secondary w-fit cancel-btn" type="button">Cancel</button>
                    <button class="btn btn-primary w-fit confirm-btn" type="submit">Confirm</button>
                </div>
            </form>
        </x-form-modal>

        <div class="bg-white p-6 flex justify-between items-center rounded-2xl mb-5">
            <div>
                <h2 class="text-xl font-bold">Education History</h2>
                <p class="text-slate-500">Manage academic credentials, degrees, and institutional records.</p>
            </div>
            <button class="btn btn-primary w-fit" id="add-education-button">Add Education History</button>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <table class="border-collapse w-full">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-500 tracking-wide text-left">
                        <th class="pb-3">Major</th>
                        <th class="pb-3">Degree</th>
                        <th class="pb-3">Institution</th>
                        <th class="pb-3">Faculty</th>
                        <th class="pb-3 text-center">Duration</th>
                        <th class="pb-3 text-center">CGPA</th>
                        <th class="pb-3 text-center">Verification Status</th>
                        <th class="pb-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach ($educationHistory as $education)
                                    <tr>
                                        <td class="py-4 font-semibold" id="programme-name">{{ $education->programme->name }}</td>
                                        <td class="py-4 font-semibold" id="degree">{{ $education->degree }}</td>
                                        <td class="py-4" id="name">{{ $education->programme->faculty->institution->name }}</td>
                                        <td class="py-4" id="name">{{ $education->programme->faculty->name }}</td>
                                        <td class="py-4 text-center" id="duration">
                                            {{ date('M', mktime(0, 0, 0, $education->start_month, 1)) }}
                                            {{ $education->start_year }} -
                                            {{ date('M', mktime(0, 0, 0, $education->end_month, 1)) }}
                                            {{ $education->end_year }}
                                        </td>
                                        <td class="py-4 text-center" id="cgpa">{{ $education->cgpa }}</td>
                                        <td class="py-4 text-center" id="verification-status">
                                            <span class="badge badge-{{ match ($education->verification_status) {
                            'Verified' => 'success',
                            'Pending' => 'primary',
                            default => 'danger'
                        } }}">{{ $education->verification_status }}</span>
                                        </td>
                                        <td class="py-4 text-center text-slate-600">
                                            <div class="flex justify-evenly items-center">
                                                @if ($education->verification_status != 'Verified')
                                                    <button class="cursor-pointer edit-btn" data-education-id="{{ $education->id }}" data-institution-id="{{ $education->institution()->id }}"
                                                        data-programme-id="{{ $education->programme_id }}" data-degree="{{ $education->degree }}" data-start-month="{{ $education->start_month }}"
                                                        data-start-year="{{ $education->start_year }}" data-end-month="{{ $education->end_month }}" data-end-year="{{ $education->end_year }}"
                                                        data-cgpa="{{ $education->cgpa }}"><i class="fa-solid fa-pen-to-square"></i></button>
                                                @endif
                                                <button class="cursor-pointer delete-btn"><i class="fa-solid fa-trash"></i></button>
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
            $('#start_year, #end_year').mask('0000');
            $('#start_month, #end_month').mask('00');
            $('#cgpa').mask('0.00');
            $('#edit-start-year, #edit-end-year').mask('0000');
            $('#edit-start-month, #edit-end-month').mask('00');
            $('#edit-cgpa').mask('0.00');

            $('#add-education-button').click(function (e) {
                e.preventDefault();
                $('dialog input:not([type="hidden"])').val('');
                document.getElementById('add-education-modal').showModal();
            });

            $('.cancel-btn').click(function (e) {
                e.preventDefault();
                closeModal();
            });

            $('.edit-btn').click(function (e) {
                e.preventDefault();
                let data = $(this).data();
                let uri = "{{ route('education.update', ['id' => ':id']) }}".replace(':id', data.educationId);
                $('#edit-education-modal form').attr('action', uri);
                $('#edit-institution').val(data.institutionId);
                $('#edit-degree').val(data.degree);
                $('#edit-programme').val(data.programmeId);
                $('#edit-start-month').val(data.startMonth || '');
                $('#edit-start-year').val(data.startYear);
                $('#edit-end-month').val(data.endMonth || '');
                $('#edit-end-year').val(data.endYear);
                $('#edit-cgpa').val(data.cgpa);

                loadProgrammes('#edit-programme', data.institutionId, data.programmeId);
                document.getElementById('edit-education-modal').showModal();
            });

            $('.delete-btn').click(function (e) {
                e.preventDefault();
                let uri = "{{ route('education.delete', ['id' => ':id']) }}".replace(':id', $(this).closest('tr').find('.edit-btn').data('educationId'));
                $('#delete-education-modal form').attr('action', uri);
                document.getElementById('delete-education-modal').showModal();
            });

            $('#institution').change(function (e) {
                e.preventDefault();

                loadProgrammes('#programme', $(this).val());
            });

            $('#edit-institution').change(function (e) {
                e.preventDefault();

                loadProgrammes('#edit-programme', $(this).val());
            });

            function loadProgrammes(programmeSelectId, institutionId, selectedProgrammeId = null) {
                let programmeSelect = $(programmeSelectId);
                programmeSelect.empty();
                programmeSelect.append('<option value="" disabled selected>Select Programme</option>');

                $.ajax({
                    url: "{{ route('programmes.getProgrammesByInstitutionId') }}",
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        institution_id: institutionId
                    },
                    success: function (data) {
                        data.programmes.forEach(function (programme) {
                            let selected = selectedProgrammeId == programme.id ? ' selected' : '';
                            programmeSelect.append('<option value="' + programme.id + '"' + selected + '>' + programme.name + '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error('Error fetching programmes:', error);
                    }
                });
            }

            function closeModal() {
                $('dialog[open]')[0].close();
            }
        });
    </script>
@endsection