@props([
'item',
])

<div
    class="w-full sm:w-90 h-80 bg-white rounded-2xl border border-zinc-300 group overflow-hidden transition hover:shadow-lg group relative dark:bg-zinc-900 dark:border-zinc-800">

    @if($item->img_url)
    <figure class="w-full h-full relative rounded-xl duration-300 group-hover:scale-110">
        <img class="w-full h-full object-cover object-center" src="{{asset('storage/'. $item->img_url)}}"
            alt="{{$item->img_url}}" />
    </figure>
    @else
    <div class="w-full h-full flex justify-center items-center bg-zinc-50 text-zinc-400 font-bold text-4xl dark:bg-zinc-900">
        IMG
    </div>
    @endif

    <div
        class="backdrop-blur-lg bg-zinc-800/40 flex flex-col items-center justify-center gap-5 text-white p-5 opacity-0  group-hover:opacity-[1] absolute top-0 left-0 right-0 bottom-0 duration-300">

        <div class="flex justify-center items-center">
            <p class="text-base font-bold leading-normal">{{$item->title}}</p>
            {{ $badge ?? '' }}
        </div>

        <div class="flex justify-center">
            @if($item->url_instagram)
            <a href="{{$item->url_instagram}}" target="_blank"
                class="px-4 py-3 text-sm font-semibold bg-black text-white hover:bg-zinc-800 dark:bg-yellow-300 dark:hover:bg-yellow-400 dark:text-black dark:hover:text-black dark:border-none rounded-xl">
                Dettagli
            </a>
            @endif
        </div>
    </div>
</div>