@extends('layouts.layout')

@section('title', 'Lecturers')

@section('content')
    <div>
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
                    <select name="institution" id="add-institution" class="form-control">
                        <option value="" disabled selected>Select an institution</option>
                        @foreach ($institutions as $institution)
                            <option value="{{ $institution->id }}">{{ $institution->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Name</label>
                    <input type="text" class="form-control" name="name" id="name" placeholder="Name">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Email</label>
                    <input type="email" class="form-control" name="email" id="email" placeholder="Email">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Phone Number</label>
                    <input type="tel" class="form-control phone-mask" name="phone_no" id="phone_no" placeholder="Phone Number">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">IC Number</label>
                    <input type="text" class="form-control ic-mask" name="ic_no" id="ic_no" placeholder="IC Number">
                </div>

                <hr class="text-slate-300 my-5">

                <div class="flex justify-end gap-2">
                    <button class="btn btn-secondary w-fit cancel-btn" type="button">Cancel</button>
                    <button class="btn btn-primary w-fit" type="submit">Save</button>
                </div>
            </form>
        </x-form-modal>

        <x-form-modal id="edit-lecturer-modal" title="Edit Lecturer">
            <form action="" method="post" class="lecturer-form" id="edit-lecturer-form">
                @csrf
                @method('PUT')
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Institution</label>
                    <select name="institution" id="edit-institution" class="form-control" required>
                        <option value="" disabled>Select an institution</option>
                        @foreach ($institutions as $institution)
                            <option value="{{ $institution->id }}">{{ $institution->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Name</label>
                    <input type="text" class="form-control" name="name" id="name" placeholder="Name">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Email</label>
                    <input type="email" class="form-control" name="email" id="email" placeholder="Email">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Phone Number</label>
                    <input type="tel" class="form-control phone-mask" name="phone_no" id="phone_no" placeholder="Phone Number">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">IC Number</label>
                    <input type="text" class="form-control ic-mask" name="ic_no" id="ic_no" placeholder="IC Number">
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

        <select name="institution" id="institution" class="form-control mb-3 bg-white">
            <option value="" disabled selected>Select an institution</option>
            @foreach ($institutions as $institution)
                <option value="{{ $institution->id }}">{{ $institution->name }}</option>
            @endforeach
        </select>

        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <table class="border-collapse w-full">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-500 tracking-wide text-left">
                        <th class="pb-3">Name</th>
                        <th class="pb-3">Email</th>
                        <th class="pb-3">Phone No.</th>
                        <th class="pb-3 text-center">IC No.</th>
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
            $('.phone-mask').mask('000-00000000');
            $('.ic-mask').mask('000000-00-0000');

            $('#add-lecturer-button').click(function (e) {
                e.preventDefault();
                $('dialog input[type!="hidden"]').val('');
                document.getElementById('add-lecturer-modal').showModal();
            });

            $('.cancel-btn').click(function (e) {
                e.preventDefault();
                closeModal();
            });

            $(document).on('click', '.edit-btn', function (e) {
                e.preventDefault();
                let data = $(this).data();
                let url = "{{ route('lecturers.update', ['id' => ':id']) }}".replace(':id', data.id);
                $('#edit-lecturer-form').attr('action', url);
                $('#edit-institution').val($('#institution').val());
                $('#edit-lecturer-modal #name').val(data.name);
                $('#edit-lecturer-modal #email').val(data.email);
                $('#edit-lecturer-modal #phone_no').val(data.phoneNo);
                $('#edit-lecturer-modal #ic_no').val(data.icNo);
                document.getElementById('edit-lecturer-modal').showModal();
            });

            $(document).on('click', '.delete-btn', function (e) {
                e.preventDefault();
                let url = "{{ route('lecturers.remove', ['id' => ':id', 'institutionId' => ':institution_id']) }}"
                    .replace(':id', $(this).data().id)
                    .replace(':institution_id', $(this).data().institutionId);
                $('#delete-lecturer-form').attr('action', url);
                document.getElementById('delete-lecturer-modal').showModal();
            });

            $('#institution').change(function (e) {
                e.preventDefault();

                $.ajax({
                    method: "GET",
                    url: "{{ route('lecturers.getLecturersByInstitutionId', ['id' => ':id']) }}".replace(':id', $('#institution').val()),
                    success: function (data) {
                        $('#lecturers-table-list').empty();
                        $('#lecturers-table-list').append(data.html);
                    },
                    error: function (error) {
                        console.error(error);
                    }
                });
            })

            function closeModal() {
                $('dialog[open]')[0].close();
            }
        });
    </script>
@endsection