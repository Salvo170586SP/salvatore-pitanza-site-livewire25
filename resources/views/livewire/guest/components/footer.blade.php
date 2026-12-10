<div>
    <!-- Footer -->
    <footer id="footer"
        class="flex flex-col gap-8 p-5 text-center border-t dark:border-zinc-900 text-white bg-black dark:bg-black border-zinc-300">

        @if(request()->is('drawings'))
        <div class="flex flex-col items-center justify-center gap-4 border-b border-zinc-900 py-8 text-center">
            <h3 class="text-2xl font-bold text-white  dark:text-zinc-100">Vuoi realizzare o regalare un ritratto?</h3>
            <p class="max-w-lg text-white dark:text-zinc-300 font-normal leading-normal">Guarda il mio profilo Instagram
                dedicato.</p>
            <a class="hover:bg-zinc-200 bg-zinc-900 hover:bg-zinc-800 border border-zinc-800 font-semibold text-whit transition flex items-center gap-2 rounded-xl px-4 py-2"
                href="https://www.instagram.com/creative_store.pitanza/" target="_blank">
                <svg viewBox="0 0 24 24" fill="none" class="size-6" xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path
                            d="M16.65 7.2H16.66M8 20H16C18.2091 20 20 18.2091 20 16V8C20 5.79086 18.2091 4 16 4H8C5.79086 4 4 5.79086 4 8V16C4 18.2091 5.79086 20 8 20ZM15.75 12C15.75 14.0711 14.0711 15.75 12 15.75C9.92893 15.75 8.25 14.0711 8.25 12C8.25 9.92893 9.92893 8.25 12 8.25C14.0711 8.25 15.75 9.92893 15.75 12Z"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        </path>
                    </g>
                </svg>
                Contattami
            </a>
        </div>
        @else
        <div class="flex flex-col items-center justify-center gap-2 border-b border-zinc-900 py-8 text-center">
            <h3 class="text-3xl font-bold text-white dark:text-zinc-100">Hai un progetto o una posizione aperta?</h3>

            <div x-data="{ copied: false }" class="mt-1 flex items-start text-white dark:text-zinc-300 space-x-2">

                <div class="font-medium text-white text-lg sm:text-2xl flex flex-col sm:flex-row items-center gap-2">
                    Scrivimi a: pitanza.salvatore.86@gmail.com
                    <button type="button"
                        class="cursor-pointer bg-zinc-900 hover:bg-zinc-800 transition border border-zinc-800 rounded-full text-white text-sm px-3 py-1"
                        x-on:click="navigator.clipboard.writeText('pitanza.salvatore.86@gmail.com'); copied = true; setTimeout(() => copied = false, 5000)">
                        <span x-show="!copied" title="Copia indirizzo email">
                            Copia
                        </span>
                        <span x-show="copied" title="Copiato" x-cloak>Copiato</span>
                    </button>
                </div>

            </div>

            <div class="flex gap-2 mt-5">
                <a class="hover:bg-zinc-200 bg-zinc-900 hover:bg-zinc-800 border border-zinc-800 font-semibold text-whit transition flex items-center gap-2 rounded-xl px-4 py-2"
                    href="https://www.linkedin.com/in/salvatore-pitanza-dev/" target="_blank" rel="noopener noreferrer">
                    <svg aria-hidden="true" class="size-6" fill="currentColor" viewbox="0 0 24 24">
                        <path
                            d="M20.5 2h-17A1.5 1.5 0 002 3.5v17A1.5 1.5 0 003.5 22h17a1.5 1.5 0 001.5-1.5v-17A1.5 1.5 0 0020.5 2zM8 19H5v-9h3zM6.5 8.25A1.75 1.75 0 118.25 6.5 1.75 1.75 0 016.5 8.25zM19 19h-3v-4.75c0-1.4-1.2-2.5-2.5-2.5S11 12.85 12 14.25V19h-3v-9h2.9v1.3a3.11 3.11 0 012.6-1.4c2.5 0 4.5 2 4.5 4.6V19z">
                        </path>
                    </svg>
                    LinkedIn
                </a>
                <a class="hover:bg-zinc-200 bg-zinc-900 hover:bg-zinc-800 border border-zinc-800 font-semibold text-whit transition flex items-center gap-2 rounded-xl px-4 py-2"
                    href="https://github.com/Salvo170586SP" target="_blank">
                    <svg aria-hidden="true" class="size-6" fill="currentColor" viewbox="0 0 24 24">
                        <path clip-rule="evenodd"
                            d="M12 2C6.477 2 2 6.477 2 12c0 4.418 2.865 8.165 6.837 9.489.5.092.682-.217.682-.482 0-.237-.009-.868-.014-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.031-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.203 2.398.1 2.651.64.7 1.03 1.595 1.03 2.688 0 3.848-2.338 4.695-4.566 4.942.359.308.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.001 10.001 0 0022 12c0-5.523-4.477-10-10-10z"
                            fill-rule="evenodd"></path>
                    </svg>
                    GitHub
                </a>
            </div>
        </div>
        @endif

        <div class="container mx-auto flex justify-between flex-col items-center md:flex-row gap-8">
            <div class="flex flex-col items-center sm:items-start font-medium space-y-2">
                <p class="text-sm flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                    </svg>
                    Palermo, Italia
                </p>
                <p class="text-sm flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                    </svg>
                    pitanza.salvatore.86@gmail.com
                </p>
            </div>

            <div class="flex flex-col sm:flex-row flex-wrap gap-3 justify-center">
                <button wire:navigate
                    class="text-sm font-medium leading-normal hover:text-zinc-300 dark:hover:text-yellow-300 transition-colors duration-300 cursor-pointer"
                    href="/">Home</button> <span class="hidden sm:block">·</span>
                <button wire:navigate
                    class="text-sm font-medium leading-normal hover:text-zinc-300 dark:hover:text-yellow-300 transition-colors duration-300 cursor-pointer"
                    href="/about-me">Chi sono</button> <span class="hidden sm:block">·</span>
                <button wire:navigate
                    class="text-sm font-medium leading-normal hover:text-zinc-300 dark:hover:text-yellow-300 transition-colors duration-300 cursor-pointer"
                    href="/skills">CV</button> <span class="hidden sm:block">·</span>
                <button wire:navigate
                    class="text-sm font-medium leading-normal hover:text-zinc-300 dark:hover:text-yellow-300 transition-colors duration-300 cursor-pointer"
                    href="/projects">Progetti</button> <span class="hidden sm:block">·</span>
                <button wire:navigate
                    class="text-sm font-medium leading-normal hover:text-zinc-300 dark:hover:text-yellow-300 transition-colors duration-300 cursor-pointer"
                    href="/drawings">Oltre il codice</button>
            </div>

            <div class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024"
                    class="size-15 fill-none stroke-black stroke-white dark:stroke-yellow-300!" stroke-width="58"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M353 369 L213 514 L353 659" />
                    <path d="M568 305 L433 722" />
                    <path d="M671 369 L811 514 L671 659" />
                </svg>
                <div class="-space-y-2 sm:-space-y-1">
                    <p class="font-medium text-sm sm:text-base">Salvatore Pitanza</p>
                    <span class="font-light text-xs">Full-Stack Web Developer</span>
                </div>
            </div>
        </div>

        <div class="container mx-auto flex flex-col sm:flex-row justify-between">
            <div class="flex justify-center items-center gap-6">
                <a class="hover:text-gray-300 transition-colors dark:text-zinc-100 dark:hover:text-yellow-300"
                    href="https://www.linkedin.com/in/salvatore-pitanza-dev/" target="_blank">
                    <svg aria-hidden="true" class="size-6" fill="currentColor" viewbox="0 0 24 24">
                        <path
                            d="M20.5 2h-17A1.5 1.5 0 002 3.5v17A1.5 1.5 0 003.5 22h17a1.5 1.5 0 001.5-1.5v-17A1.5 1.5 0 0020.5 2zM8 19H5v-9h3zM6.5 8.25A1.75 1.75 0 118.25 6.5 1.75 1.75 0 016.5 8.25zM19 19h-3v-4.75c0-1.4-1.2-2.5-2.5-2.5S11 12.85 12 14.25V19h-3v-9h2.9v1.3a3.11 3.11 0 012.6-1.4c2.5 0 4.5 2 4.5 4.6V19z">
                        </path>
                    </svg>
                </a>
                <a class="hover:text-gray-300 transition-colors dark:text-zinc-100 dark:hover:text-yellow-300"
                    href="https://github.com/Salvo170586SP" target="_blank">
                    <svg aria-hidden="true" class="size-6" fill="currentColor" viewbox="0 0 24 24">
                        <path clip-rule="evenodd"
                            d="M12 2C6.477 2 2 6.477 2 12c0 4.418 2.865 8.165 6.837 9.489.5.092.682-.217.682-.482 0-.237-.009-.868-.014-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.031-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.203 2.398.1 2.651.64.7 1.03 1.595 1.03 2.688 0 3.848-2.338 4.695-4.566 4.942.359.308.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.001 10.001 0 0022 12c0-5.523-4.477-10-10-10z"
                            fill-rule="evenodd"></path>
                    </svg>
                </a>
                <a class="hover:text-gray-300 transition-colors dark:text-zinc-100 dark:hover:text-yellow-300"
                    href="https://www.instagram.com/creative_store.pitanza/" target="_blank">
                    <svg viewBox="0 -0.5 25 25" fill="none" class="size-8" xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" c stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M15.5 5H9.5C7.29086 5 5.5 6.79086 5.5 9V15C5.5 17.2091 7.29086 19 9.5 19H15.5C17.7091 19 19.5 17.2091 19.5 15V9C19.5 6.79086 17.7091 5 15.5 5Z"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            </path>
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M12.5 15C10.8431 15 9.5 13.6569 9.5 12C9.5 10.3431 10.8431 9 12.5 9C14.1569 9 15.5 10.3431 15.5 12C15.5 12.7956 15.1839 13.5587 14.6213 14.1213C14.0587 14.6839 13.2956 15 12.5 15Z"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            </path>
                            <rect x="15.5" y="9" width="2" height="2" rx="1" transform="rotate(-90 15.5 9)"
                                fill="currentColor">
                            </rect>
                            <rect x="16" y="8.5" width="1" height="1" rx="0.5" transform="rotate(-90 16 8.5)"
                                stroke="currentColor" stroke-linecap="round"></rect>
                        </g>
                    </svg>
                </a>
            </div>

            <p class="text-xs sm:text-sm font-normal leading-normal py-5 text-center">&copy; {{ date('Y') }} Salvatore Pitanza · Realizzato con Laravel e Livewire · UX progettata con il supporto di Claude</p>
        </div>

    </footer>
</div>