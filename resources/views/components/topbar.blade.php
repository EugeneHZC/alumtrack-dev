<div class="sticky top-0 left-0 border-b border-b-indigo-700 w-full px-8 py-4 bg-white flex justify-between items-center z-20">
    <div class="flex gap-3 items-center">
        <button class="btn btn-secondary w-fit md:hidden" id="sidebar-toggle"><i class="fa-solid fa-bars"></i></button>
        <h1 class="text-xl font-bold">@yield('title')</h1>
    </div>

    <a href="{{ route('profile', ['id' => auth()->id()]) }}" class="rounded-full flex items-center bg-indigo-500 border-3 border-indigo-500">
        <img src="{{ auth()->user()->profile_image ? asset('profile_images/' . auth()->user()->profile_image) : asset('assets/default-user-profile-image.svg') }}" alt="Profile Image"
            class="rounded-full w-[35px] h-[35px] object-cover">
        <p class="mx-3 text-white font-semibold">{{ auth()->user()->name }}</p>
    </a>
</div>