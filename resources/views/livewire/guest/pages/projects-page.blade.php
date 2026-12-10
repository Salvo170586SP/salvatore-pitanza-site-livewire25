<div>
    <section class="w-full max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 xl:px-16 py-25">

        <div class="flex flex-col gap-1">
            <h1
                class="font-serif-display text-3xl sm:text-4xl font-bold leading-tight tracking-tight text-[#212121] dark:text-zinc-100">
                I miei
                progetti</h1>
            <p class="font-normal leading-normal">Una selezione dei miei lavori: cosa fanno e quali tecnologie
                utilizzano.
            </p>
        </div>

        <div class="pt-5 hidden sm:block flex flex-wrap gap-2">
            <button wire:click="$set('filter', 'all')"
                class="text-sm border border-zinc-300 {{ $filter === 'all' ? 'bg-black text-white dark:bg-yellow-300 dark:text-black' : 'bg-white dark:bg-zinc-800' }} dark:border-zinc-700 cursor-pointer px-4 py-2 rounded-full font-medium leading-normal">Tutti</button>
            <button wire:click="$set('filter', 'completed')"
                class="text-sm border border-zinc-300  {{ $filter === 'completed' ? 'bg-black text-white dark:bg-yellow-300 dark:text-black' : 'bg-white dark:bg-zinc-800' }} dark:border-zinc-700 cursor-pointer px-4 py-2 rounded-full font-medium leading-normal">Completati</button>
            <button wire:click="$set('filter', 'development')"
                class="text-sm border border-zinc-300  {{ $filter === 'development' ? 'bg-black text-white dark:bg-yellow-300 dark:text-black' : 'bg-white dark:bg-zinc-800' }} dark:border-zinc-700 cursor-pointer px-4 py-2 rounded-full font-medium leading-normal">In
                sviluppo</button>
        </div>

        @if($projects && $projects->count() > 0)
        @php
            $featuredProject = $projects->firstWhere('is_featured', true);
        @endphp

        <div class="mt-10">
            @if($featuredProject)
            <div class="  ">
                <x-card-project-full :item="$featuredProject">
                    <x-slot name="badge">
                        @if($featuredProject->is_available)
                        <div
                            class="text-xs font-medium flex items-center bg-green-50 dark:bg-green-900 text-green-600 dark:text-green-100 px-4 py-2 rounded-lg">
                            Completato
                        </div>
                        @else
                        <div
                            class="text-xs font-medium flex items-center bg-orange-50 dark:bg-orange-900 text-orange-600 dark:text-orange-100 px-4 py-2 rounded-lg">
                            In sviluppo
                        </div>
                        @endif
                    </x-slot>
                </x-card-project-full>
            </div>
            @endif

            <div class="flex flex-wrap justify-start gap-9 {{ $featuredProject ? 'mt-5' : '' }}">
                @foreach($projects->reject(fn ($project) => $project->is_featured) as $project)
                <x-card-project :item="$project">
                    <x-slot name="badge">
                        @if($project->is_available)
                        <div
                            class="text-xs font-medium flex items-center bg-green-50 dark:bg-green-900 text-green-600 dark:text-green-100 px-4 py-2 rounded-lg">
                            Completato
                        </div>
                        @else
                        <div
                            class="text-xs font-medium flex items-center bg-orange-50 dark:bg-orange-900 text-orange-600 dark:text-orange-100 px-4 py-2 rounded-lg">
                            In sviluppo
                        </div>
                        @endif
                    </x-slot>
                </x-card-project>
                @endforeach
            </div>
        </div>
        @else
        <x-isset-placeholder />
        @endif

        <p class="w-full mt-10 text-center">
            Altri lavori e sperimentazioni sono sul mio profilo GitHub.
            <a href="https://github.com/Salvo170586SP" target="_blank"
                class="text-blue-800 hover:text-blue-900 font-semibold dark:text-yellow-300 dark:hover:text-yellow-500">
                Vai a GitHub →
            </a>
        </p>
    </section>
</div>