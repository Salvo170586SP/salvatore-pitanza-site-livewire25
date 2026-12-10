@props([
'item',
])

<div
    class="bg-white rounded-2xl border border-zinc-300 group flex flex-col overflow-hidden hover:shadow-lg dark:bg-zinc-900 dark:border-zinc-800 transition duration-200 ease-out hover:-translate-y-1">

    <div class="h-70 shrink-0 overflow-hidden">
        @if($item->img_url)
        <figure
            class="bg-center relative bg-no-repeat aspect-video bg-cover rounded-xl duration-300 group-hover:scale-110">
            <img class="w-full h-full object-cover object-center" src="{{asset('storage/'. $item->img_url)}}"
                alt="{{$item->img_url}}" />
        </figure>
        @else
        <div class="w-full h-full flex items-center justify-center bg-zinc-200/70 dark:bg-black/30 text-4xl font-bold dark:text-zinc-500">
            IMG
        </div>
        @endif
    </div>

    <div class="p-8 flex flex-1 min-h-0 flex-col border-t dark:border-zinc-700">
        <div class="flex-1 min-h-0 overflow-hidden">
            <div class="flex justify-between mb-5">
                <div>
                    {{ $badge ?? '' }}
                </div>
                <div class="font-medium text-zinc-500 dark:text-zinc-300 text-sm">
                    In evidenza
                </div>
            </div>
            <p class="text-[#212529] text-2xl font-bold leading-normal line-clamp-2 dark:text-zinc-100 capitalize">
                {{$item->title}}</p>
            <p
                class="text-gray-600 text-sm leading-normal line-clamp-3 dark:text-zinc-300 border-s-3 border-zinc-800 ps-2 mt-8 capitalize">
                {{ $description ?? $item->description ?? '' }}
            </p>
            <div class="w-full max-h-16 flex flex-wrap gap-2 my-3 overflow-hidden">
                @forelse($item->skills as $skill)
                <span
                    class="px-3 py-1 bg-zinc-100 text-xs font-semibold text-zinc-800 rounded-lg dark:bg-zinc-700 dark:text-sky-300">
                    {{$skill->name}}
                </span>
                @empty
                -
                @endforelse
            </div>
        </div>

        <div class="w-full flex shrink-0 gap-2 mt-3">
            @if($item->url_git)
            <a href="{{$item->url_git}}" target="_blank"
                class="px-4 py-3 text-sm font-semibold border border-zinc-300 hover:bg-zinc-100 dark:border-none dark:bg-yellow-300 dark:text-black dark:hover:bg-yellow-400  text-zinc-800 rounded-xl">
                Repository
            </a>
            @endif
            @if($item->url_web)
            <a href="{{$item->url_web}}" target="_blank"
                class="px-4 py-3 text-sm font-semibold border dark:border-zinc-600 dark:hover:bg-zinc-700 bg-black hover:bg-zinc-800 dark:bg-transparent text-white rounded-xl">
                Demo live</a>
            @endif
        </div>
    </div>

</div>