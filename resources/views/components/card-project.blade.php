@props([
'item',
])

<div
    class="w-full h-[30rem] sm:w-full md:w-90 bg-white rounded-2xl border border-zinc-300 group flex flex-col overflow-hidden transition hover:shadow-lg dark:bg-zinc-900 dark:border-zinc-800">
    
    <div class="h-50 shrink-0 flex flex-col gap-4 overflow-hidden">
        @if($item->img_url)
        <figure
            class="bg-center relative bg-no-repeat aspect-video bg-cover rounded-xl duration-300 group-hover:scale-110">
            <img class="w-full h-full object-cover object-center" src="{{asset('storage/'. $item->img_url)}}"
                alt="{{$item->img_url}}" />
        </figure>
        @else
        <div class="w-full aspect-video flex justify-center items-center bg-sky-50 text-sky-400 font-bold text-4xl dark:bg-zinc-700">
            IMG
        </div>
        @endif
    </div>

    <div class="p-3 flex flex-1 min-h-0 flex-col border-t dark:border-zinc-700">
        <div class="flex-1 min-h-0 overflow-hidden">
            <div class="flex justify-between items-center mt-2 mb-3">
                <p class="text-[#212529] text-base font-bold leading-normal line-clamp-2 dark:text-zinc-100">{{$item->title}}</p>
                {{ $badge ?? '' }}
            </div>
            <p class="text-gray-600 text-sm leading-normal line-clamp-3 dark:text-zinc-300">
                {{ $description ?? $item->description ?? '' }}
            </p>
            <div class="w-full max-h-16 flex flex-wrap gap-2 mt-3 overflow-hidden">
                @forelse($item->skills as $skill)
                <span class="px-3 py-1 bg-blue-50 text-xs font-semibold text-blue-800 rounded-full dark:bg-zinc-700 dark:text-sky-300">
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