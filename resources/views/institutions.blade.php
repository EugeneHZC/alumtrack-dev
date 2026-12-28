@extends('layouts.layout')

@section('title', 'Institutions')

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

        <!-- Add Modal -->
        <x-form-modal id="add-institution-modal" title="Add Institution Record">
            <form action="{{ route('institutions.add') }}" method="post">
                @csrf
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Institution Name</label>
                    <input type="text" class="form-control" name="name" id="name" placeholder="Institution Name" value="{{ old('name') }}">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Email</label>
                    <input type="email" class="form-control" name="email" id="email" placeholder="Email" value="{{ old('email') }}">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Phone Number</label>
                    <input type="text" class="form-control" name="phone_no" id="phone_no" placeholder="Phone Number" value="{{ old('phone_no') }}">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Fax Number</label>
                    <input type="text" class="form-control" name="fax_no" id="fax_no" placeholder="Fax Number" value="{{ old('fax_no') }}">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">SSM Number</label>
                    <input type="text" class="form-control" name="ssm_no" id="ssm_no" placeholder="SSM Number" value="{{ old('ssm_no') }}">
                </div>

                <hr class="text-slate-300 my-5">

                <div class="flex justify-end gap-2">
                    <button class="btn btn-secondary w-fit cancel-btn" type="button">Cancel</button>
                    <button class="btn btn-primary w-fit" type="submit">Save</button>
                </div>
            </form>
        </x-form-modal>

        <!-- Edit Modal -->
        <x-form-modal id="edit-institution-modal" title="Edit Institution">
            <form action="" method="post" id="edit-institution-form">
                @csrf
                @method('PUT')
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Institution Name</label>
                    <input type="text" class="form-control" name="name" id="edit-name" placeholder="Institution Name">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Email</label>
                    <input type="email" class="form-control" name="email" id="edit-email" placeholder="Email">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Phone Number</label>
                    <input type="text" class="form-control" name="phone_no" id="edit-phone_no" placeholder="Phone Number">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Fax Number</label>
                    <input type="text" class="form-control" name="fax_no" id="edit-fax_no" placeholder="Fax Number">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">SSM Number</label>
                    <input type="text" class="form-control" name="ssm_no" id="edit-ssm_no" placeholder="SSM Number">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Status</label>
                    <select class="form-control" name="status" id="edit-status" required>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <hr class="text-slate-300 my-5">

                <div class="flex justify-end gap-2">
                    <button class="btn btn-secondary w-fit cancel-btn" type="button">Cancel</button>
                    <button class="btn btn-primary w-fit" type="submit">Save</button>
                </div>
            </form>
        </x-form-modal>

        <!-- Delete Modal -->
        <x-form-modal id="delete-institution-modal" title="Delete Institution">
            <form action="" method="post" id="delete-institution-form">
                @csrf
                @method('DELETE')
                <p>Are you sure you want to delete this institution record?</p>
                <hr class="text-slate-300 my-5">
                <div class="flex justify-end gap-2">
                    <button class="btn btn-secondary w-fit cancel-btn" type="button">Cancel</button>
                    <button class="btn btn-primary w-fit confirm-btn" type="submit">Confirm</button>
                </div>
            </form>
        </x-form-modal>

        <div class="bg-white p-6 flex justify-between items-center rounded-2xl mb-5">
            <div>
                <h2 class="text-xl font-bold">Institution Record</h2>
                <p class="text-slate-500">Manage registered institutions, details, and associated information.</p>
            </div>
            <button class="btn btn-primary w-fit" id="add-institution-button">Add Institution</button>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <table class="border-collapse w-full">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-500 tracking-wide text-left">
                        <th class="pb-3">Name</th>
                        <th class="pb-3">Email</th>
                        <th class="pb-3">Phone No.</th>
                        <th class="pb-3 text-center">Fax No.</th>
                        <th class="pb-3 text-center">SSM No.</th>
                        <th class="pb-3 text-center">Status</th>
                        <th class="pb-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach ($institutions as $institution)
                        <tr>
                            <td class="py-4 font-semibold" id="institution-name">{{ $institution->name }}</td>
                            <td class="py-4" id="email">{{ $institution->email }}</td>
                            <td class="py-4" id="phone_no">{{ $institution->phone_no }}</td>
                            <td class="py-4 text-center" id="fax_no">{{ $institution->fax_no }}</td>
                            <td class="py-4 text-center" id="ssm_number">{{ $institution->ssm_no }}</td>
                            <td class="py-4 text-center">
                                <span class="badge badge-{{ $institution->status ? 'success' : 'danger' }}">
                                    {{ $institution->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="py-4 text-center text-slate-600">
                                <div class="flex justify-evenly items-center">
                                    <button class="cursor-pointer edit-btn" data-id="{{ $institution->id }}" data-name="{{ $institution->name }}" data-email="{{ $institution->email }}"
                                        data-phone-no="{{ $institution->phone_no }}" data-fax-no="{{ $institution->fax_no }}" data-ssm-number="{{ $institution->ssm_no }}"
                                        data-status="{{ $institution->status ? '1' : '0' }}">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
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
            $('#phone_no, #edit-phone_no').mask('000-00000000');

            $('#add-institution-button').click(function (e) {
                e.preventDefault();
                document.getElementById('add-institution-modal').showModal();
            });

            $('.cancel-btn').click(function (e) {
                e.preventDefault();
                closeModal();
            });

            $('.edit-btn').click(function (e) {
                e.preventDefault();
                let data = $(this).data();
                $('#edit-institution-form').attr('action', "{{ route('institutions.update', ['id' => ':id']) }}".replace(':id', data.id));
                $('#edit-institution-modal #edit-name').val(data.name);
                $('#edit-institution-modal #edit-email').val(data.email);
                $('#edit-institution-modal #edit-phone_no').val(data.phoneNo);
                $('#edit-institution-modal #edit-fax_no').val(data.faxNo);
                $('#edit-institution-modal #edit-ssm_no').val(data.ssmNumber);
                $('#edit-institution-modal #edit-status').val(data.status);
                document.getElementById('edit-institution-modal').showModal();
            });

            function closeModal() {
                $('dialog[open]')[0].close();
            }
        });
    </script>
@endsection