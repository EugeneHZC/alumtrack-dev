@props(['title', 'id'])

<dialog class="bg-transparent backdrop:bg-black/30 m-auto max-w-none w-full h-full 
    group opacity-0 open:opacity-100 starting:open:opacity-0 transition duration-300
    backdrop:opacity-0 open:backdrop:opacity-100 starting:open:backdrop:opacity-0 
    backdrop:transition backdrop:duration-300 transition-discrete" id="{{ $id }}">
    <div class="bg-white m-auto px-6 pt-6 pb-4 rounded-2xl max-w-[500px]
        transition duration-300 -translate-y-4 group-open:translate-y-0 starting:group-open:-translate-y-4">
        <div class="mb-3">
            <h3 class="text-xl font-bold">{{ $title }}</h3>
        </div>
        <hr class="text-slate-300">
        <div class="py-3 px-1">{{ $slot }}</div>
    </div>
</dialog>

<script>
    $(document).ready(function () {
        $(document).on('click', 'dialog', function (e) {
            if (e.target === this) {
                this.close();
            }
        });
    });
</script>