@extends('layouts.layout')

@section('title', 'Alumni Directory')

@section('content')
<div>
    <div class="bg-white p-6 grid grid-cols-2 gap-4 items-center rounded-2xl mb-5">
        <div>
            <h2 class="text-xl font-bold">Alumni Directory</h2>
            <p class="text-slate-500">Explore graduates, filter by industry, graduation year, or location.</p>
        </div>
        <input type="text" class="form-control" id="search" placeholder="Search alumni...">
    </div>
    <div class="grid sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @for ($i = 0; $i < 6; $i++)
            <div class="p-4 rounded-2xl bg-white">
            <div class="flex items-center gap-4">
                <img src="{{ asset('profile_pictures/sample-profile-pic.jpg') }}" alt="Graduate Profile Picture" class="w-11 h-11 rounded-full object-cover">
                <div>
                    <h4 class="text-lg font-semibold">Alex Turner</h4>
                    <p class="text-indigo-500 text-sm"><i class="fa-solid fa-briefcase"></i> Senior Product Manager</p>
                </div>
            </div>

            <div class="mt-4 text-sm text-slate-700">
                <p>Passionate about AI-driven product strategy and mentoring junior graduates in tech.</p>
            </div>

            <hr class="text-slate-200 my-3">

            <div class="flex justify-between items-center">
                <p class="text-slate-500 text-sm"><i class="fa-solid fa-location-dot"></i> New York, NY</p>
                <button class="btn btn-primary w-fit">Connect</button>
            </div>
    </div>
    @endfor
</div>
</div>
@endsection

@section('script')
<script>
    $(document).ready(function() {
        $('#start_year, #end_year').mask('0000');

        $('#add-education-button').click(function(e) {
            e.preventDefault();
            $('dialog input').val('');
            document.getElementById('add-education-modal').showModal();
        });

        $('.cancel-btn').click(function(e) {
            e.preventDefault();
            closeModal();
        });

        $('.edit-btn').click(function(e) {
            e.preventDefault();
            let data = $(this).data();
            $('#edit-education-modal #name').val(data.name);
            $('#edit-education-modal #degree').val(data.degree);
            $('#edit-education-modal #start_year').val(data.startYear);
            $('#edit-education-modal #end_year').val(data.endYear);
            document.getElementById('edit-education-modal').showModal();
        });

        $('.delete-btn').click(function(e) {
            e.preventDefault();
            document.getElementById('delete-education-modal').showModal();
        });

        function closeModal() {
            $('dialog[open]')[0].close();
        }
    });
</script>
@endsection