@extends('layouts.layout')

@section('title', 'Profile')

@section('content')
    <div>
        @if (session('success'))
            <div class="bg-green-100 text-green-700 rounded-2xl px-4 py-3 mb-5">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-700 rounded-2xl px-4 py-3 mb-5">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
        <x-form-modal id="edit-profile-modal" title="Edit Profile">
            <form action="{{ route('profile.update') }}" method="post" id="edit-profile-form">
                @csrf
                @method('PUT')
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Name</label>
                    <input type="text" class="form-control" name="name" id="name" placeholder="Name" value="{{ old('name', $profile->name) }}">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Email</label>
                    <input type="text" class="form-control" name="email" id="email" placeholder="Email" value="{{ old('email', $profile->email) }}">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Phone Number</label>
                    <input type="tel" class="form-control" name="phone_no" id="phone_no" placeholder="Phone Number" value="{{ old('phone_no', $profile->phone_no) }}">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">IC Number</label>
                    <input type="text" class="form-control" name="ic_no" id="ic_no" placeholder="IC Number" value="{{ old('ic_no', $profile->ic_no) }}">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">Headline</label>
                    <input type="text" class="form-control" name="headline" id="headline" placeholder="Headline" value="{{ old('headline', $profile->headline) }}">
                </div>
                <div class="input-group">
                    <label class="font-semibold text-slate-500">About</label>
                    <textarea name="about" id="about" class="form-control" rows="5" placeholder="About">{{ old('about', $profile->about) }}</textarea>
                </div>

                <hr class="text-slate-300 my-5">

                <div class="flex justify-end gap-2">
                    <button class="btn btn-secondary w-fit cancel-btn" type="button">Cancel</button>
                    <button class="btn btn-primary w-fit" type="submit">Save</button>
                </div>
            </form>
        </x-form-modal>

        <div class="card pt-0 px-0 flex flex-col gap-2 items-start">
            @if ($profile->cover_image)
                <img src="{{ asset('cover_images/' . $profile->cover_image) }}" alt="Cover Image" class="object-cover w-full h-[200px] rounded-t-2xl bg-gradient-to-r from-indigo-600 to-indigo-700">
            @else
                <div class="w-full h-[200px] rounded-t-2xl bg-gradient-to-r from-indigo-600 to-indigo-700"></div>
            @endif

            <div class="flex flex-col md:flex-row md:justify-between gap-6 w-full px-12 items-center">
                <div class="flex flex-col items-center md:flex-row md:gap-5">
                    <img src="{{ $profile->profile_image ? asset('profile_images/' . $profile->profile_image) : asset('profile_images/sample-profile-pic.jpg') }}" alt="Profile Image"
                        class="object-cover rounded-full w-[90px] h-[90px] border border-white border-6 relative top-[-30px]">
                    <div>
                        <h2 class="text-3xl font-bold">{{ $profile->name }}</h2>
                        <p class="text-md text-slate-500 font-semibold mt-2">{{ $profile->headline }}</p>
                    </div>
                </div>

                @if ($profile->id == auth()->id())
                    <div>
                        <button class="btn btn-primary" id="edit-profile-btn"><i class="fa-solid fa-pen-to-square"></i> &nbsp; Edit Profile</button>
                    </div>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-5">
            <div class="card col-span-2 flex flex-col items-start justify-start">
                <h3 class="text-2xl font-bold">About</h3>

                <hr class="w-full border-slate-300 my-3">

                <p class="text-slate-700">{{ $profile->about }}</p>
            </div>

            <div class="card flex flex-col items-start">
                <h3 class="text-2xl font-bold col-span-3">Contact Details</h3>

                <hr class="w-full border-slate-300 mt-3 mb-5 col-span-3">

                <div class="grid grid-cols-3 w-full">
                    <p class="text-slate-500 font-semibold col-span-1">Email</p>
                    <p class="text-black col-span-2">{{ $profile->email }}</p>
                </div>

                <hr class="w-full border-slate-300 my-3 col-span-3">

                <div class="grid grid-cols-3 w-full">
                    <p class="text-slate-500 font-semibold col-span-1 ">Phone No.</p>
                    <p class="text-black col-span-2">{{ $profile->phone_no }}</p>
                </div>

                <hr class="w-full border-slate-300 my-3 col-span-3">

                @if (auth()->id() == $profile->id)
                    <div class="grid grid-cols-3 w-full">
                        <p class="text-slate-500 font-semibold col-span-1">IC No.</p>
                        <p class="text-black col-span-2">{{ $profile->ic_no }}</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-6 mt-5 overflow-x-auto">
            <h3 class="text-xl font-bold mb-5">Education</h3>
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
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($profile->education as $education)
                                    <tr>
                                        <td class="py-4 font-semibold">{{ $education->programme->name }}</td>
                                        <td class="py-4 font-semibold">{{ $education->degree }}</td>
                                        <td class="py-4">{{ $education->programme->faculty->institution->name }}</td>
                                        <td class="py-4">{{ $education->programme->faculty->name }}</td>
                                        <td class="py-4 text-center">
                                            {{ $education->start_month ? date('M', mktime(0, 0, 0, $education->start_month, 1)) . ' ' : '' }}{{ $education->start_year }} -
                                            {{ $education->end_month ? date('M', mktime(0, 0, 0, $education->end_month, 1)) . ' ' : '' }}{{ $education->end_year }}
                                        </td>
                                        <td class="py-4 text-center">{{ $education->cgpa }}</td>
                                        <td class="py-4 text-center">
                                            <span class="badge badge-{{ match ($education->verification_status) {
                            'Verified' => 'success',
                            'Pending' => 'primary',
                            default => 'danger'
                        } }}">{{ $education->verification_status }}</span>
                                        </td>
                                    </tr>
                    @empty
                        <tr>
                            <td class="py-4 text-center text-slate-500" colspan="7">No education records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-6 mt-5 overflow-x-auto">
            <h3 class="text-xl font-bold mb-5">Employment</h3>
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
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($profile->employments as $employment)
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
                                {{ date('M', mktime(0, 0, 0, $employment->start_month, 1)) }}
                                {{ $employment->start_year }} -
                                {{ $employment->end_month ? date('M', mktime(0, 0, 0, $employment->end_month, 1)) : 'Current' }}
                                {{ $employment->end_year ?? '' }}
                            </td>
                            <td class="py-4 text-center">{{ $employment->employment_type }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="py-4 text-center text-slate-500" colspan="7">No employment records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function () {
            $('#phone_no').mask('000-00000000');
            $('#ic_no').mask('000000-00-0000');

            $('#edit-profile-btn').on('click', function () {
                document.getElementById('edit-profile-modal').showModal();
            });

            $('.cancel-btn').on('click', function () {
                document.getElementById('edit-profile-modal').close();
            })
        });
    </script>
@endsection