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

        <!-- HeroSection -->
        {{-- <div
            class="relative z-10 backdrop-blur-xs flex min-h-screen w-full flex-col items-center sm:gap-16 px-5 pt-30 sm:pt-24 lg:pt-40">
            <section id="jum-right" class="flex flex-col gap-10 mb-10">
                <div class="flex flex-col gap-1 items-center">
                    <h1 class="text-4xl font-black leading-tight tracking-[-0.033em] sm:text-5xl md:text-6xl max-w-2xl">
                        Salvatore Pitanza
                    </h1>
                    <h2
                        class="text-lg font-medium leading-tight dark:text-yellow-300 tracking-[-0.033em] sm:text-sm md:text-xl max-w-2xl">
                        Full-Stack Developer · Laravel & Livewire
                    </h2>
                </div>
                <p class="leading-normal text-sm px-4 sm:px-10 sm:text-lg font-normal max-w-2xl text-center">
                    Sviluppatore Full-Stack con 3 anni di esperienza. Progetto applicazioni web
                    con Laravel e Livewire, dal gestionale all'interfaccia.
                    <br>
                    <br>
                    Disponibile a collaborazioni e inserimento in azienda, da remoto o in Sicilia.
                </p>
                <div class="flex-wrap gap-3 flex justify-center">
                    <button wire:navigate href="/projects"
                        class="flex min-w-[184px] max-w-[480px] border border-zinc-300 dark:border-zinc-700 dark:bg-yellow-300 dark:text-black dark:hover:bg-yellow-400 cursor-pointer items-center justify-center hover:shadow-lg transition rounded-2xl h-12 px-5 bg-black text-white text-base font-bold leading-normal tracking-[0.015em] hover:bg-zinc-800">
                        <span class="truncate">Portfolio</span>
                    </button>
                    <button wire:navigate href="/skills"
                        class="bg-white text-gray-800 flex min-w-[184px] max-w-[480px] dark:bg-zinc-800 dark:hover:bg-zinc-700 dark:text-yellow-300 hover:shadow-lg transition cursor-pointer items-center justify-center rounded-2xl h-12 px-5 border border-zinc-300 dark:border-zinc-700 text-base font-bold leading-normal tracking-[0.015em]">
                        <span class="truncate">Il mio CV</span>
                    </button>
                </div>
            </section>

            <section id="about" class=" flex-1 pb-5 sm:pb-0 max-w-7xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div
                        class="flex flex-1 gap-4 rounded-2xl border border-zinc-300 p-6 flex-col bg-white hover:shadow-lg transition dark:border-zinc-700 dark:bg-zinc-800">
                        <div class="text-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-12 dark:text-yellow-300">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0M12 12.75h.008v.008H12v-.008Z" />
                            </svg>
                        </div>
                        <div class="flex flex-col gap-2">
                            <h2 class="text-lg font-bold leading-tight">Cosa posso fare per te</h2>
                            <p class="text-sm font-normal leading-normal">
                                Realizzo gestionali e siti web su misura, dalla gestione di dati e utenti ai pannelli di
                                controllo:
                                soluzioni pronte all’uso fin dal primo giorno.
                            </p>
                        </div>
                    </div>
                    <div
                        class="flex flex-1 gap-4 rounded-2xl border border-zinc-300 p-6 flex-col bg-white hover:shadow-lg transition dark:border-zinc-700 dark:bg-zinc-800">
                        <div class="text-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-12 dark:text-yellow-300">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                        </div>
                        <div class="flex flex-col gap-2">
                            <h2 class="text-lg font-bold leading-tight">Profilo Personale</h2>
                            <p class="text-sm font-normal leading-normal">
                                Lavoro con metodo e curo i dettagli. Mi piace capire a fondo un problema prima di
                                scrivere codice e costruire soluzioni semplici da mantenere nel tempo.
                            </p>
                        </div>
                    </div>
                    <div
                        class="flex flex-1 gap-4 rounded-2xl border border-zinc-300 p-6 flex-col bg-white hover:shadow-lg transition dark:border-zinc-700 dark:bg-zinc-800">
                        <div class="text-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-12 dark:text-yellow-300">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9.75 3.104v5.714a2.25 2.25 0 0 1-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 0 1 4.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0 1 12 15a9.065 9.065 0 0 0-6.23-.693L5 14.5m14.8.8 1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0 1 12 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5" />
                            </svg>
                        </div>
                        <div class="flex flex-col gap-2">
                            <h2 class="text-lg font-bold leading-tight">Le mie Competenze</h2>
                            <p class="text-sm font-normal leading-normal">
                                Sviluppo con Laravel, Livewire, Tailwind CSS, Alpine.js e MySQL, dal database
                                all’interfaccia.
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        </div> --}}

    </div>
</div>