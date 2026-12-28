@extends('layouts.layout')

@section('title', 'Employment Journey')

@section('content')
    <div>
        @if (session('success'))
            <div class="bg-green-100 text-green-700 rounded-2xl px-4 py-3 mb-5">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="text-red-700 text-sm bg-red-300 p-4 rounded-xl mb-5">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Add Modal -->
        <x-form-modal id="add-employment-modal" title="Add Employment Record">
            <form action="{{ route('employment.add') }}" method="post">
                @csrf
                <div class="input-group">
                    <label for="company_name" class="font-semibold text-slate-500">Company Name</label>
                    <input type="text" class="form-control" name="company_name" id="company_name" placeholder="Company Name" value="{{ old('company_name') }}" required>
                </div>
                <div class="input-group">
                    <label for="state" class="font-semibold text-slate-500">State</label>
                    <input type="text" class="form-control" name="state" id="state" placeholder="State" value="{{ old('state') }}" required>
                </div>
                <div class="input-group">
                    <label for="country" class="font-semibold text-slate-500">Country</label>
                    <input type="text" class="form-control" name="country" id="country" placeholder="Country" value="{{ old('country') }}" required>
                </div>
                <div class="input-group">
                    <label for="job_title" class="font-semibold text-slate-500">Job Title</label>
                    <input type="text" class="form-control" name="job_title" id="job_title" placeholder="Job Title" value="{{ old('job_title') }}" required>
                </div>
                <div class="input-group">
                    <label for="employment_status" class="font-semibold text-slate-500">Employment Status</label>
                    <select name="employment_status" id="employment_status" class="form-control" required>
                        <option value="" disabled {{ old('employment_status') ? '' : 'selected' }}>Select Employment Status</option>
                        @foreach($employmentStatus as $status)
                            <option value="{{ $status }}" @selected(old('employment_status') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-row">
                    <div class="input-group">
                        <label for="start_month" class="font-semibold text-slate-500">Start Month</label>
                        <input type="number" class="form-control" name="start_month" id="start_month" placeholder="Start Month" min="1" max="12" value="{{ old('start_month') }}" required>
                    </div>
                    <div class="input-group">
                        <label for="start_year" class="font-semibold text-slate-500">Start Year</label>
                        <input type="number" class="form-control" name="start_year" id="start_year" placeholder="Start Year" min="1900" max="{{ date('Y') }}" value="{{ old('start_year') }}" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="input-group">
                        <label for="end_month" class="font-semibold text-slate-500">End Month</label>
                        <input type="number" class="form-control" name="end_month" id="end_month" placeholder="End Month (optional)" min="1" max="12" value="{{ old('end_month') }}">
                    </div>
                    <div class="input-group">
                        <label for="end_year" class="font-semibold text-slate-500">End Year</label>
                        <input type="number" class="form-control" name="end_year" id="end_year" placeholder="End Year (optional)" min="1900" max="{{ date('Y') }}" value="{{ old('end_year') }}">
                    </div>
                </div>

                <hr class="text-slate-300 my-5">

                <div class="flex justify-end gap-2">
                    <button class="btn btn-secondary w-fit cancel-btn" type="button">Cancel</button>
                    <button class="btn btn-primary w-fit" type="submit">Save</button>
                </div>
            </form>
        </x-form-modal>

        <!-- Edit Modal -->
        <x-form-modal id="edit-employment-modal" title="Edit Employment Record">
            <form action="" method="post" id="edit-employment-form">
                @csrf
                @method('PUT')
                <div class="input-group">
                    <label for="edit-company_name" class="font-semibold text-slate-500">Company Name</label>
                    <input type="text" class="form-control" name="company_name" id="edit-company_name" placeholder="Company Name" required>
                </div>
                <div class="input-group">
                    <label for="edit-state" class="font-semibold text-slate-500">State</label>
                    <input type="text" class="form-control" name="state" id="edit-state" placeholder="State" required>
                </div>
                <div class="input-group">
                    <label for="edit-country" class="font-semibold text-slate-500">Country</label>
                    <input type="text" class="form-control" name="country" id="edit-country" placeholder="Country" required>
                </div>
                <div class="input-group">
                    <label for="edit-job_title" class="font-semibold text-slate-500">Job Title</label>
                    <input type="text" class="form-control" name="job_title" id="edit-job_title" placeholder="Job Title" required>
                </div>
                <div class="input-group">
                    <label for="edit-employment_status" class="font-semibold text-slate-500">Employment Status</label>
                    <select name="employment_status" id="edit-employment_status" class="form-control" required>
                        <option value="" disabled>Select Employment Status</option>
                        @foreach($employmentStatus as $status)
                            <option value="{{ $status }}">{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-row">
                    <div class="input-group">
                        <label for="edit-start_month" class="font-semibold text-slate-500">Start Month</label>
                        <input type="number" class="form-control" name="start_month" id="edit-start_month" placeholder="Start Month" min="1" max="12" required>
                    </div>
                    <div class="input-group">
                        <label for="edit-start_year" class="font-semibold text-slate-500">Start Year</label>
                        <input type="number" class="form-control" name="start_year" id="edit-start_year" placeholder="Start Year" min="1900" max="{{ date('Y') }}" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="input-group">
                        <label for="edit-end_month" class="font-semibold text-slate-500">End Month</label>
                        <input type="number" class="form-control" name="end_month" id="edit-end_month" placeholder="End Month (optional)" min="1" max="12">
                    </div>
                    <div class="input-group">
                        <label for="edit-end_year" class="font-semibold text-slate-500">End Year</label>
                        <input type="number" class="form-control" name="end_year" id="edit-end_year" placeholder="End Year (optional)" min="1900" max="{{ date('Y') }}">
                    </div>
                </div>

                <hr class="text-slate-300 my-5">

                <div class="flex justify-end gap-2">
                    <button class="btn btn-secondary w-fit cancel-btn" type="button">Cancel</button>
                    <button class="btn btn-primary w-fit" type="submit">Save</button>
                </div>
            </form>
        </x-form-modal>

        <!-- Delete Modal -->
        <x-form-modal id="delete-employment-modal" title="Delete Employment">
            <form action="" method="post">
                @csrf
                @method('DELETE')
                <p>Are you sure you want to delete this employment record?</p>
                <hr class="text-slate-300 my-5">
                <div class="flex justify-end gap-2">
                    <button class="btn btn-secondary w-fit cancel-btn" type="button">Cancel</button>
                    <button class="btn btn-primary w-fit" type="submit">Confirm</button>
                </div>
            </form>
        </x-form-modal>

        <div class="bg-white p-6 flex justify-between items-center rounded-2xl mb-5">
            <div>
                <h2 class="text-xl font-bold">Employment Journey</h2>
                <p class="text-slate-500">Track your employment history, career progression, and professional achievements.</p>
            </div>
            <button class="btn btn-primary w-fit" id="add-employment-button" type="button">Add Employment Record</button>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <table class="border-collapse w-full">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-500 tracking-wide text-left">
                        <th class="pb-3">Company</th>
                        <th class="pb-3">Job Title</th>
                        <th class="pb-3 text-center">Duration</th>
                        <th class="pb-3 text-center">Employment Status</th>
                        <th class="pb-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach ($employments as $employment)
                        <tr>
                            <td class="py-4 font-semibold">{{ $employment->company_name }}</td>
                            <td class="py-4">{{ $employment->job_title }}</td>
                            <td class="py-4 text-center">
                                {{ date('M', mktime(0, 0, 0, $employment->start_month)) }}
                                {{ $employment->start_year }} -
                                {{ $employment->end_month ? date('M', mktime(0, 0, 0, $employment->end_month)) : 'Current' }}
                                {{ $employment->end_year ?? '' }}
                            </td>
                            <td class="py-4 text-center">{{ $employment->employment_status }}</td>
                            <td class="py-4 text-center text-slate-600">
                                <div class="flex justify-evenly items-center">
                                    <button type="button" class="edit-employment-button cursor-pointer" data-employment-id="{{ $employment->id }}" data-company-name="{{ $employment->company_name }}"
                                        data-state="{{ $employment->state }}" data-country="{{ $employment->country }}" data-job-title="{{ $employment->job_title }}"
                                        data-employment-status="{{ $employment->employment_status }}" data-start-month="{{ $employment->start_month }}" data-start-year="{{ $employment->start_year }}"
                                        data-end-month="{{ $employment->end_month }}" data-end-year="{{ $employment->end_year }}"><i class="fa-solid fa-pen-to-square"></i></button>
                                    <button type="button" class="delete-employment-button cursor-pointer" data-employment-id="{{ $employment->id }}"
                                        aria-label="Delete {{ $employment->company_name }} employment record"><i class="fa-solid fa-trash"></i></button>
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

            $('#add-employment-button').click(function () {
                document.getElementById('add-employment-modal').showModal();
            });

            $('#add-employment-modal .cancel-btn').click(function () {
                document.getElementById('add-employment-modal').close();
            });

            $('.edit-employment-button').click(function () {
                const data = $(this).data();
                $('#edit-company_name').val(data.companyName);
                $('#edit-state').val(data.state);
                $('#edit-country').val(data.country);
                $('#edit-job_title').val(data.jobTitle);
                $('#edit-employment_status').val(data.employmentStatus);
                $('#edit-start_month').val(data.startMonth);
                $('#edit-start_year').val(data.startYear);
                $('#edit-end_month').val(data.endMonth);
                $('#edit-end_year').val(data.endYear);
                $('#edit-employment-form').attr('action', "{{ route('employment.update', ['id' => ':id']) }}".replace(':id', data.employmentId));
                document.getElementById('edit-employment-modal').showModal();
            });

            $('#edit-employment-modal .cancel-btn').click(function () {
                document.getElementById('edit-employment-modal').close();
            });

            $('.delete-employment-button').click(function () {
                const uri = "{{ route('employment.delete', ['id' => ':id']) }}".replace(':id', $(this).data('employmentId'));
                $('#delete-employment-modal form').attr('action', uri);
                document.getElementById('delete-employment-modal').showModal();
            });

            $('#delete-employment-modal .cancel-btn').click(function () {
                document.getElementById('delete-employment-modal').close();
            });
        });
    </script>
@endsection