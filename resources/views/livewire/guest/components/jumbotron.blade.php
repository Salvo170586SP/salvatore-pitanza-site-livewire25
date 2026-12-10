<div>
    <div class="relative isolate">

        <section>
            {{-- Sfondo: griglia a linee sottili che sfuma verso i bordi --}}
            <div class="pointer-events-none absolute inset-0 -z-10 
           bg-[linear-gradient(to_right,#e5e7eb_1px,transparent_1px),linear-gradient(to_bottom,#e5e7eb_1px,transparent_1px)]
           dark:bg-[linear-gradient(to_right,#262626_1px,transparent_1px),linear-gradient(to_bottom,#262626_1px,transparent_1px)]
           bg-[length:48px_48px]
           [mask-image:radial-gradient(ellipse_at_center,black_30%,transparent_75%)]"></div>

            <div class="mx-auto max-w-3xl px-6 py-24 text-center sm:py-32">

                <span class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white px-4 py-1.5 text-xs text-gray-700
                     dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-300">
                    <span class="size-2 rounded-full bg-green-500"></span>
                    Disponibile da remoto o in Sicilia
                </span>

                <h1 class="mt-6 text-5xl font-bold tracking-tight text-black sm:text-7xl dark:text-white">
                    Salvatore Pitanza
                </h1>

                <p class="mt-4 text-xl font-medium text-black sm:text-2xl dark:text-white">
                    Full-Stack Developer
                    <span class="text-gray-400 dark:text-neutral-600">·</span>
                    <span class="text-[#1a73e8] dark:text-yellow-400">Laravel e Livewire</span>
                </p>

                <p class="mx-auto mt-5 max-w-xl text-base leading-relaxed text-gray-600 dark:text-neutral-400">
                    Progetto applicazioni web dal gestionale all'interfaccia:
                    soluzioni semplici da usare e da mantenere nel tempo.
                </p>

                <div class="mt-9 flex flex-wrap justify-center gap-3">
                    <button wire:navigate href="{{ url('/projects') }}"
                        class="rounded-xl bg-black px-7 py-3 text-sm font-semibold text-white transition hover:bg-gray-800 cursor-pointer dark:bg-yellow-400 dark:text-black dark:hover:bg-yellow-300">
                        Portfolio →
                    </button>
                    @php
                    $document = \App\Models\Document::where('name_doc', 'Curriculum Vitae')->first();
                    @endphp
                    <a href="{{ asset('storage/'.$document->doc_url)}}" download class="rounded-xl border border-gray-300 bg-white px-7 py-3 text-sm font-semibold text-black transition hover:bg-gray-100
                      dark:border-neutral-700 dark:bg-neutral-900 dark:text-white dark:hover:bg-neutral-800">
                        Scarica il CV
                    </a>
                </div>

                {{-- Chip tecnologie --}}
                <ul class="mt-9 flex flex-wrap justify-center gap-2">
                    @foreach (['Laravel', 'Livewire', 'Alpine.js','API REST', 'Tailwind CSS', 'MySQL', 'WSL'] as $tech)
                    <li class="rounded-md bg-blue-50 px-3 py-1 text-xs font-medium text-blue-900 border border-blue-100 dark:border-yellow-900
                           dark:bg-yellow-400/10 dark:text-yellow-300">
                        {{ $tech }}
                    </li>
                    @endforeach
                </ul>

            </div>
        </section>
    </div>
</div>