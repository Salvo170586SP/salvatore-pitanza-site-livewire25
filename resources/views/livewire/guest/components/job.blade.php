<div>
    <section id="trainings" class="w-full py-10 md:py-15 border-b dark:border-zinc-900">
        <h2 class="w-full text-center text-xl sm:text-3xl font-bold leading-tight mb-10">Come lavoro</h2>

        <div class="max-w-7xl  mx-auto flex flex-col sm:flex-row justify-center items-center gap-5 mt-5 px-5 sm:px-0">
            @php
            $trainings = [
            ['title' => 'Analisi', 'description' => 'Capisco il problema e cosa serve davvero prima di scrivere
            codice.'],
            ['title' => 'Progettazione', 'description' => 'Schema dei dati, flussi e interfaccia, condivisi prima di
            partire.'],
            ['title' => 'Sviluppo', 'description' => 'Codice pulito, testato e versionato, con aggiornamenti
            regolari.'],
            ['title' => 'Rilascio', 'description' => 'Deploy sul server e supporto per mantenere tutto in ordine nel
            tempo.'],
            ]
            @endphp

            @foreach($trainings as $key => $value)
            <div
                class="w-full md:min-h-40 flex flex-col hover:shadow-lg transition items-center border border-zinc-300 bg-white rounded-2xl p-7 dark:border-zinc-800 dark:bg-zinc-900 duration-200 ease-out hover:-translate-y-1">
                <div class="w-full">
                    <div
                        class="bg-black text-white rounded-full w-8 h-8 flex justify-center items-center dark:text-yellow-300 font-bold">
                        {{ $key + 1 }}
                    </div>
                </div>
                <div class="w-full my-3">
                    <div class="flex flex-col">
                        <p class="text-lg font-medium mb-2">{{ $value['title'] }}</p>
                        <p class="text-sm font-normal leading-normal">
                            {{ $value['description'] }}
                        </p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
</div>