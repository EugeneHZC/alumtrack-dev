@props(['title', 'id'])

<dialog class="bg-transparent backdrop:bg-black/30 m-auto max-w-none w-full h-full" id="{{ $id }}">
    <div class="bg-white m-auto px-6 pt-6 pb-4 rounded-2xl max-w-[500px]">
        <div class="mb-3">
            <h3 class="text-xl font-bold">{{ $title }}</h3>
        </div>
        <hr class="text-slate-300">
        <div class="py-3 px-1">{{ $slot }}</div>
    </div>
</dialog>