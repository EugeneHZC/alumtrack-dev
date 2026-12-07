@extends('layouts.layout')

@section('title', 'Lecturers')

@section('content')
<div>
    <x-form-modal id="add-lecturer-modal" title="Add Lecturer Record">
        <form action="" method="post" class="lecturer-form">
            @csrf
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
        <form action="" method="post" class="lecturer-form">
            @csrf
            @method('PUT')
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
        <form action="" method="post">
            @csrf
            @method('DELETE')
            <p>Are you sure you want to delete this lecturer record?</p>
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
            <tbody class="divide-y divide-slate-100 text-sm">
                <tr>
                    <td class="py-4 font-semibold">Dr. Example Lecturer</td>
                    <td class="py-4">lecturer@example.com</td>
                    <td class="py-4">+601234567890</td>
                    <td class="py-4 text-center">000000-00-0000</td>
                    <td class="py-4 text-center text-slate-600">
                        <div class="flex justify-evenly items-center">
                            <button class="cursor-pointer edit-btn" data-name="Dr. Example Lecturer" data-email="lecturer@example.com" data-phone-no="+601234567890" data-ic-no="000000-00-0000"><i class="fa-solid fa-pen-to-square"></i></button>
                            <button class="cursor-pointer delete-btn"><i class="fa-solid fa-trash"></i></button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('script')
<script>
    $(document).ready(function() {
        $('.phone-mask').mask('+6000-00000000');
        $('.ic-mask').mask('000000-00-0000');

        $('#add-lecturer-button').click(function(e) {
            e.preventDefault();
            $('#add-lecturer-modal .lecturer-form input[type="text"], #add-lecturer-modal .lecturer-form input[type="email"], #add-lecturer-modal .lecturer-form input[type="tel"]').val('');
            document.getElementById('add-lecturer-modal').showModal();
        });

        $('.cancel-btn').click(function(e) {
            e.preventDefault();
            closeModal();
        });

        $('.edit-btn').click(function(e) {
            e.preventDefault();
            let data = $(this).data();
            $('#edit-lecturer-modal #name').val(data.name);
            $('#edit-lecturer-modal #email').val(data.email);
            $('#edit-lecturer-modal #phone_no').val(data.phoneNo);
            $('#edit-lecturer-modal #ic_no').val(data.icNo);
            document.getElementById('edit-lecturer-modal').showModal();
        });

        $('.delete-btn').click(function(e) {
            e.preventDefault();
            document.getElementById('delete-lecturer-modal').showModal();
        });

        function closeModal() {
            $('dialog[open]')[0].close();
        }
    });
</script>
@endsection