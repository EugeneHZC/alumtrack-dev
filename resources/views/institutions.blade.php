@extends('layouts.layout')

@section('title', 'Institutions')

@section('content')
<div>
    <!-- Add Modal -->
    <x-form-modal id="add-institution-modal" title="Add Institution Record">
        <form action="" method="post">
            @csrf
            <div class="input-group">
                <label class="font-semibold text-slate-500">Institution Name</label>
                <input type="text" class="form-control" name="name" id="name" placeholder="Institution Name">
            </div>
            <div class="input-group">
                <label class="font-semibold text-slate-500">Email</label>
                <input type="email" class="form-control" name="email" id="email" placeholder="Email">
            </div>
            <div class="input-group">
                <label class="font-semibold text-slate-500">Phone Number</label>
                <input type="text" class="form-control" name="phone_no" id="phone_no" placeholder="Phone Number">
            </div>
            <div class="input-group">
                <label class="font-semibold text-slate-500">Fax Number</label>
                <input type="text" class="form-control" name="fax_no" id="fax_no" placeholder="Fax Number">
            </div>
            <div class="input-group">
                <label class="font-semibold text-slate-500">SSM Number</label>
                <input type="text" class="form-control" name="ssm_no" id="ssm_no" placeholder="SSM Number">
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
        <form action="" method="post">
            @csrf
            @method('PUT')
            <div class="input-group">
                <label class="font-semibold text-slate-500">Institution Name</label>
                <input type="text" class="form-control" name="name" id="name" placeholder="Institution Name">
            </div>
            <div class="input-group">
                <label class="font-semibold text-slate-500">Email</label>
                <input type="email" class="form-control" name="email" id="email" placeholder="Email">
            </div>
            <div class="input-group">
                <label class="font-semibold text-slate-500">Phone Number</label>
                <input type="text" class="form-control" name="phone_no" id="phone_no" placeholder="Phone Number">
            </div>
            <div class="input-group">
                <label class="font-semibold text-slate-500">Fax Number</label>
                <input type="text" class="form-control" name="fax_no" id="fax_no" placeholder="Fax Number">
            </div>
            <div class="input-group">
                <label class="font-semibold text-slate-500">SSM Number</label>
                <input type="text" class="form-control" name="ssm_no" id="ssm_no" placeholder="SSM Number">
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
        <form action="" method="post">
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
            <h2 class="text-xl font-bold">Institutional History</h2>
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
                    <th class="pb-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <tr>
                    <td class="py-4 font-semibold" id="institution-name">Universiti Teknikal Malaysia Melaka (UTeM)</td>
                    <td class="py-4" id="email">utem@utem.edu.my</td>
                    <td class="py-4" id="phone_no">012-34567898</td>
                    <td class="py-4 text-center" id="fax_no">01237328947239</td>
                    <td class="py-4 text-center" id="ssm_number">asdih903482</td>
                    <td class="py-4 text-center text-slate-600">
                        <div class="flex justify-evenly items-center">
                            <button class="cursor-pointer edit-btn" data-name="Universiti Teknikal Malaysia Melaka (UTeM)" data-email="utem@utem.edu.my" data-phone-no="012-34567898" data-fax-no="01237328947239" data-ssm-number="asdih903482"><i class="fa-solid fa-pen-to-square"></i></button>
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
        $('#add-institution-button').click(function(e) {
            e.preventDefault();
            $('dialog input').val('');
            document.getElementById('add-institution-modal').showModal();
        });

        $('.cancel-btn').click(function(e) {
            e.preventDefault();
            closeModal();
        });

        $('.edit-btn').click(function(e) {
            e.preventDefault();
            let data = $(this).data();
            $('#edit-institution-modal #name').val(data.name);
            $('#edit-institution-modal #email').val(data.email);
            $('#edit-institution-modal #phone_no').val(data.phoneNo);
            $('#edit-institution-modal #fax_no').val(data.faxNo);
            $('#edit-institution-modal #ssm_no').val(data.ssmNumber);
            document.getElementById('edit-institution-modal').showModal();
        });

        $('.delete-btn').click(function(e) {
            e.preventDefault();
            document.getElementById('delete-institution-modal').showModal();
        });

        function closeModal() {
            $('dialog[open]')[0].close();
        }
    });
</script>
@endsection