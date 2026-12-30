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
                    <label for="company_email" class="font-semibold text-slate-500">Company Email</label>
                    <input type="email" class="form-control" name="company_email" id="company_email" placeholder="Company Email" value="{{ old('company_email') }}" required>
                </div>
                <div class="input-group">
                    <label for="company_phone" class="font-semibold text-slate-500">Company Phone</label>
                    <input type="tel" class="form-control" name="company_phone" id="company_phone" placeholder="Company Phone" value="{{ old('company_phone') }}" required>
                </div>
                <div class="input-group">
                    <label for="job_title" class="font-semibold text-slate-500">Job Title</label>
                    <input type="text" class="form-control" name="job_title" id="job_title" placeholder="Job Title" value="{{ old('job_title') }}" required>
                </div>
                <div class="input-group">
                    <label for="department" class="font-semibold text-slate-500">Department</label>
                    <input type="text" class="form-control" name="department" id="department" placeholder="Department" value="{{ old('department') }}" required>
                </div>
                <div class="input-group">
                    <label for="address" class="font-semibold text-slate-500">Work Address</label>
                    <textarea class="form-control" name="address" id="address" placeholder="Work Address" required>{{ old('address') }}</textarea>
                </div>
                <div class="input-group">
                    <label for="job_description" class="font-semibold text-slate-500">Job Description</label>
                    <textarea class="form-control" name="job_description" id="job_description" placeholder="Job Description" required>{{ old('job_description') }}</textarea>
                </div>
                <div class="input-group">
                    <label for="contact_person_name" class="font-semibold text-slate-500">Contact Person Name</label>
                    <input type="text" class="form-control" name="contact_person_name" id="contact_person_name" placeholder="Contact Person Name" value="{{ old('contact_person_name') }}" required>
                </div>
                <div class="input-group">
                    <label for="contact_person_email" class="font-semibold text-slate-500">Contact Person Email</label>
                    <input type="email" class="form-control" name="contact_person_email" id="contact_person_email" placeholder="Contact Person Email" value="{{ old('contact_person_email') }}" required>
                </div>
                <div class="input-group">
                    <label for="contact_person_phone" class="font-semibold text-slate-500">Contact Person Phone</label>
                    <input type="tel" class="form-control" name="contact_person_phone" id="contact_person_phone" placeholder="Contact Person Phone" value="{{ old('contact_person_phone') }}" required>
                </div>
                <div class="input-group">
                    <label for="sector" class="font-semibold text-slate-500">Sector</label>
                    <select name="sector" id="sector" class="form-control" required>
                        <option value="" disabled {{ old('sector') ? '' : 'selected' }}>Select Sector</option>
                        @foreach($sectors as $sector)
                            <option value="{{ $sector }}" @selected(old('sector') === $sector)>{{ $sector }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="input-group">
                    <label for="employment_type" class="font-semibold text-slate-500">Employment Type</label>
                    <select name="employment_type" id="employment_type" class="form-control" required>
                        <option value="" disabled {{ old('employment_type') ? '' : 'selected' }}>Select Employment Type</option>
                        @foreach($employmentTypes as $employmentType)
                            <option value="{{ $employmentType }}" @selected(old('employment_type') === $employmentType)>{{ $employmentType }}</option>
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
                    <label for="edit-company_email" class="font-semibold text-slate-500">Company Email</label>
                    <input type="email" class="form-control" name="company_email" id="edit-company_email" placeholder="Company Email" required>
                </div>
                <div class="input-group">
                    <label for="edit-company_phone" class="font-semibold text-slate-500">Company Phone</label>
                    <input type="tel" class="form-control" name="company_phone" id="edit-company_phone" placeholder="Company Phone" required>
                </div>
                <div class="input-group">
                    <label for="edit-job_title" class="font-semibold text-slate-500">Job Title</label>
                    <input type="text" class="form-control" name="job_title" id="edit-job_title" placeholder="Job Title" required>
                </div>
                <div class="input-group">
                    <label for="edit-department" class="font-semibold text-slate-500">Department</label>
                    <input type="text" class="form-control" name="department" id="edit-department" placeholder="Department" required>
                </div>
                <div class="input-group">
                    <label for="edit-address" class="font-semibold text-slate-500">Work Address</label>
                    <textarea class="form-control" name="address" id="edit-address" placeholder="Work Address" required></textarea>
                </div>
                <div class="input-group">
                    <label for="edit-job_description" class="font-semibold text-slate-500">Job Description</label>
                    <textarea class="form-control" name="job_description" id="edit-job_description" placeholder="Job Description" required></textarea>
                </div>
                <div class="input-group">
                    <label for="edit-contact_person_name" class="font-semibold text-slate-500">Contact Person Name</label>
                    <input type="text" class="form-control" name="contact_person_name" id="edit-contact_person_name" placeholder="Contact Person Name" required>
                </div>
                <div class="input-group">
                    <label for="edit-contact_person_email" class="font-semibold text-slate-500">Contact Person Email</label>
                    <input type="email" class="form-control" name="contact_person_email" id="edit-contact_person_email" placeholder="Contact Person Email" required>
                </div>
                <div class="input-group">
                    <label for="edit-contact_person_phone" class="font-semibold text-slate-500">Contact Person Phone</label>
                    <input type="tel" class="form-control" name="contact_person_phone" id="edit-contact_person_phone" placeholder="Contact Person Phone" required>
                </div>
                <div class="input-group">
                    <label for="edit-sector" class="font-semibold text-slate-500">Sector</label>
                    <select name="sector" id="edit-sector" class="form-control" required>
                        <option value="" disabled>Select Sector</option>
                        @foreach($sectors as $sector)
                            <option value="{{ $sector }}">{{ $sector }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="input-group">
                    <label for="edit-employment_type" class="font-semibold text-slate-500">Employment Type</label>
                    <select name="employment_type" id="edit-employment_type" class="form-control" required>
                        <option value="" disabled>Select Employment Type</option>
                        @foreach($employmentTypes as $employmentType)
                            <option value="{{ $employmentType }}">{{ $employmentType }}</option>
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
                        <th class="pb-3">Job Details</th>
                        <th class="pb-3">Contact Person</th>
                        <th class="pb-3">Address</th>
                        <th class="pb-3">Sector</th>
                        <th class="pb-3 text-center">Duration</th>
                        <th class="pb-3 text-center">Employment Type</th>
                        <th class="pb-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach ($employments as $employment)
                        <tr>
                            <td class="py-4">
                                <p class="font-semibold">{{ $employment->company_name }}</p>
                                <p>{{ $employment->company_email }}</p>
                                <p>{{ $employment->company_phone }}</p>
                            </td>
                            <td class="py-4">
                                <p class="font-semibold">{{ $employment->job_title }} ({{ $employment->department }})</p>
                                <p>{{ $employment->job_description }}</p>
                            </td>
                            <td class="py-4">
                                <p class="font-semibold">{{ $employment->contact_person_name }}</p>
                                <p>{{ $employment->contact_person_email }}</p>
                                <p>{{ $employment->contact_person_phone }}</p>
                            </td>
                            <td class="py-4">{{ $employment->address }}</td>
                            <td class="py-4">{{ $employment->sector }}</td>
                            <td class="py-4 text-center">
                                {{ date('M', mktime(0, 0, 0, $employment->start_month)) }}
                                {{ $employment->start_year }} -
                                {{ $employment->end_month ? date('M', mktime(0, 0, 0, $employment->end_month)) : 'Current' }}
                                {{ $employment->end_year ?? '' }}
                            </td>
                            <td class="py-4 text-center">{{ $employment->employment_type }}</td>
                            <td class="py-4 text-center text-slate-600">
                                <div class="flex justify-evenly items-center">
                                    <button type="button" class="edit-employment-button cursor-pointer" data-employment-id="{{ $employment->id }}" data-company-name="{{ $employment->company_name }}"
                                        data-company-email="{{ $employment->company_email }}" data-company-phone="{{ $employment->company_phone }}" data-job-title="{{ $employment->job_title }}"
                                        data-department="{{ $employment->department }}" data-address="{{ $employment->address }}" data-job-description="{{ $employment->job_description }}"
                                        data-contact-person-name="{{ $employment->contact_person_name }}" data-contact-person-email="{{ $employment->contact_person_email }}"
                                        data-contact-person-phone="{{ $employment->contact_person_phone }}" data-sector="{{ $employment->sector }}" data-employment-type="{{ $employment->employment_type }}"
                                        data-start-month="{{ $employment->start_month }}" data-start-year="{{ $employment->start_year }}" data-end-month="{{ $employment->end_month }}"
                                        data-end-year="{{ $employment->end_year }}"><i class="fa-solid fa-pen-to-square"></i></button>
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
            $('#company_phone, #edit-company_phone').mask('000-00000000');

            $('#add-employment-button').click(function () {
                document.getElementById('add-employment-modal').showModal();
            });

            $('#add-employment-modal .cancel-btn').click(function () {
                document.getElementById('add-employment-modal').close();
            });

            $('.edit-employment-button').click(function () {
                const data = $(this).data();
                $('#edit-company_name').val(data.companyName);
                $('#edit-company_email').val(data.companyEmail);
                $('#edit-company_phone').val(data.companyPhone);
                $('#edit-job_title').val(data.jobTitle);
                $('#edit-department').val(data.department);
                $('#edit-address').val(data.address);
                $('#edit-job_description').val(data.jobDescription);
                $('#edit-contact_person_name').val(data.contactPersonName);
                $('#edit-contact_person_email').val(data.contactPersonEmail);
                $('#edit-contact_person_phone').val(data.contactPersonPhone);
                $('#edit-sector').val(data.sector);
                $('#edit-employment_type').val(data.employmentType);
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