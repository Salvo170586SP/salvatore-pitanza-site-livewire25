@props([
'training',
])

<div
    class="w-full md:min-h-40 flex flex-col hover:shadow-lg transition items-center border border-zinc-300 bg-white rounded-2xl p-5 dark:border-zinc-800 dark:bg-zinc-900 duration-200 ease-out hover:-translate-y-1">
    <div class="w-full">
        <div
            class="w-10 h-10 flex justify-center items-center text-blue-700 dark:text-yellow-300 bg-blue-50 dark:bg-yellow-900/30 rounded-lg font-bold p-3">
            {{ mb_substr($training->title ?? 'n/d', 0, 1) }}
        </div>
    </div>
    <div class="w-full my-3">
        <div class="flex flex-col">
            <p class="text-lg font-medium mb-2">{{$training->title ?? 'n/d'}}</p>
            <p class="text-sm font-normal leading-normal">
                {{$training->description ?? 'n/d'}}
            </p>
        </div>
    </div>
</div>