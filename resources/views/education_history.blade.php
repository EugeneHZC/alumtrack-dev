@extends('layouts.layout')

@section('title', 'Education History')

@section('content')
    <div>
        <!-- Add Modal -->
        <x-form-modal id="add-education-modal" title="Add Education Record">
            <form action="" method="post">
                @csrf
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Institution Name</label>
                    <input type="text" class="form-control" name="name" id="name" placeholder="Institution Name">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Degree</label>
                    <input type="text" class="form-control" name="degree" id="degree" placeholder="Degree">
                </div>
                <div class="form-row">
                    <div class="input-group">
                        <label class="font-semibold text-slate-500">Start Year</label>
                        <input type="number" class="form-control" name="start_year" id="start_year" placeholder="Start Year">
                    </div>
                    <div class="input-group">
                        <label class="font-semibold text-slate-500">End Year</label>
                        <input type="number" class="form-control" name="end_year" id="end_year" placeholder="End Year">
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
        <x-form-modal id="edit-education-modal" title="Edit Education">
            <form action="" method="post">
                @csrf
                @method('PUT')
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Institution Name</label>
                    <input type="text" class="form-control" name="name" id="name" placeholder="Institution Name">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Degree</label>
                    <input type="text" class="form-control" name="degree" id="degree" placeholder="Degree">
                </div>
                <div class="form-row">
                    <div class="input-group">
                        <label class="font-semibold text-slate-500">Start Year</label>
                        <input type="number" class="form-control" name="start_year" id="start_year" placeholder="Start Year">
                    </div>
                    <div class="input-group">
                        <label class="font-semibold text-slate-500">End Year</label>
                        <input type="number" class="form-control" name="end_year" id="end_year" placeholder="End Year">
                    </div>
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
                        <th class="pb-3">Institution</th>
                        <th class="pb-3">Degree</th>
                        <th class="pb-3">Major</th>
                        <th class="pb-3 text-center">Graduation Year</th>
                        <th class="pb-3 text-center">GPA</th>
                        <th class="pb-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <tr>
                        <td class="py-4 font-semibold" id="name">Universiti Teknikal Malaysia Melaka (UTeM)</td>
                        <td class="py-4" id="degree">Diploma</td>
                        <td class="py-4" id="major">Computer Science</td>
                        <td class="py-4 text-center" id="end_year">2027</td>
                        <td class="py-4 text-center" id="cgpa">3.95</td>
                        <td class="py-4 text-center text-slate-600">
                            <div class="flex justify-evenly items-center">
                                <button class="cursor-pointer edit-btn" data-name="Universiti Teknikal Malaysia Melaka (UTeM)" data-degree="Diploma" data-major="Computer Science" data-start-year="2022"
                                    data-end-year="2027" data-cgpa="3.95"><i class="fa-solid fa-pen-to-square"></i></button>
                                <button class="cursor-pointer delete-btn"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="py-4 font-semibold" id="name">Universiti Teknikal Malaysia Melaka (UTeM)</td>
                        <td class="py-4" id="degree">Diploma</td>
                        <td class="py-4" id="major">Computer Science</td>
                        <td class="py-4 text-center" id="end_year">2027</td>
                        <td class="py-4 text-center" id="cgpa">3.95</td>
                        <td class="py-4 text-center text-slate-600">
                            <div class="flex justify-evenly items-center">
                                <button class="cursor-pointer edit-btn" data-name="Universiti Teknikal Malaysia Melaka (UTeM)" data-degree="Diploma" data-major="Computer Science" data-start-year="2022"
                                    data-end-year="2027" data-cgpa="3.95"><i class="fa-solid fa-pen-to-square"></i></button>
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

            function closeModal() {
                $('dialog[open]')[0].close();
            }
        });
    </script>
@endsection