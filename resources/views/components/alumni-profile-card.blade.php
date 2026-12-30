@props(['alumnus'])

<div class="p-4 rounded-2xl bg-white flex flex-col">
    <div class="flex flex-col flex-1 justify-between">
        <div>
            <div class="flex items-center gap-4">
                <img src="{{ $alumnus->profile_image ? asset('profile_images/' . $alumnus->profile_image) : asset('assets/default-user-profile-image.svg') }}" alt="Graduate Profile Picture"
                    class="w-11 h-11 rounded-full object-cover">
                <div>
                    <h4 class="text-lg font-semibold">{{ $alumnus->name }}</h4>
                    @if($alumnus->employments->isNotEmpty())
                        <p class="text-indigo-500 text-sm"><i class="fa-solid fa-briefcase"></i> {{ $alumnus->employments->first()->job_title }} at {{ $alumnus->employments->first()->company_name }}</p>
                    @else
                        <p class="text-indigo-500 text-sm"><i class="fa-solid fa-briefcase"></i> Unemployed</p>
                    @endif
                </div>
            </div>

            <div class="mt-4 text-sm text-slate-700">
                <p>{{ $alumnus->about }}</p>
            </div>
        </div>

        <div>
            <hr class="text-slate-200 my-3">

            <div class="flex justify-between items-center">
                @if($alumnus->employments->isNotEmpty())
                    <p class="text-slate-500 text-sm"><i class="fa-solid fa-location-dot"></i> {{ $alumnus->employments->first()->address }}</p>
                @else
                    <p class="text-slate-500 text-sm"><i class="fa-solid fa-location-dot"></i> Location unavailable</p>
                @endif
                <button class="btn btn-primary w-fit">Connect</button>
            </div>
        </div>
    </div>
</div>