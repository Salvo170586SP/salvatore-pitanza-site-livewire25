<div>
    <div x-data="{
        isOpen: false,
        isDark: localStorage.getItem('guest.theme') === 'dark',
        toggleTheme() {
            this.isDark = !this.isDark;
            document.documentElement.classList.toggle('dark', this.isDark);
            localStorage.setItem('guest.theme', this.isDark ? 'dark' : 'light');
        }
    }">

        <!-- TopNavBar -->
        <header
            class="backdrop-blur-sm mx-auto bg-white/80 dark:bg-zinc-900/80 px-4 fixed top-0 left-0 right-0 w-full h-[60px] z-50 flex items-center justify-between whitespace-nowrap border-b border-solid border-border-light dark:border-zinc-800 sm:px-6 py-4">
            <div class="w-full flex items-center justify-between">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024"
                        class="size-15 fill-none stroke-black dark:stroke-yellow-300!" stroke-width="58"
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
                <div class="w-full flex justify-center">
                    <nav class="hidden lg:flex items-center justify-end gap-3">
                        <button wire:navigate href="/"
                            class="text-sm font-medium leading-normal cursor-pointer px-3 py-1 rounded-xl @if(request()->is('/')) text-white {{-- dark:text-yellow-200 --}} dark:text-black dark:bg-white bg-black {{-- dark:bg-yellow-900/50 --}} @else {{-- dark:text-yellow-300 --}} dark:hover:bg-zinc-800 hover:bg-zinc-100 @endif">
                            Home
                        </button>
                        <button wire:navigate href="/about-me"
                            class="text-sm font-medium leading-normal cursor-pointer px-3 py-1 rounded-xl  @if(request()->is('about-me')) text-white {{-- dark:text-yellow-200 --}} dark:text-black dark:bg-white bg-black {{-- dark:bg-yellow-900/50 --}} @else {{-- dark:text-yellow-300 --}} dark:hover:bg-zinc-800 hover:bg-zinc-100 @endif">
                            Chi sono
                        </button>
                        <button wire:navigate href="/skills"
                            class="text-sm font-medium leading-normal cursor-pointer px-3 py-1 rounded-xl  @if(request()->is('skills')) text-white {{-- dark:text-yellow-200 --}} dark:text-black dark:bg-white bg-black {{-- dark:bg-yellow-900/50 --}} @else {{-- dark:text-yellow-300 --}} dark:hover:bg-zinc-800 hover:bg-zinc-100 @endif">
                            CV
                        </button>
                        <button wire:navigate href="/projects"
                            class="text-sm font-medium leading-normal cursor-pointer px-3 py-1 rounded-xl  @if(request()->is('projects')) text-white {{-- dark:text-yellow-200 --}} dark:text-black dark:bg-white bg-black {{-- dark:bg-yellow-900/50 --}} @else {{-- dark:text-yellow-300 --}} dark:hover:bg-zinc-800 hover:bg-zinc-100 @endif">
                            Progetti
                        </button>
                        <button wire:navigate href="/drawings"
                            class="text-sm font-medium leading-normal cursor-pointer px-3 py-1 rounded-xl  @if(request()->is('drawings')) text-white {{-- dark:text-yellow-200 --}} dark:text-black dark:bg-white bg-black {{-- dark:bg-yellow-900/50 --}} @else {{-- dark:text-yellow-300 --}} dark:hover:bg-zinc-800 hover:bg-zinc-100 @endif">
                            Oltre il codice
                        </button>
                        <button type="button" @click="toggleTheme()" :aria-pressed="isDark"
                            :aria-label="isDark ? 'Attiva modalità chiara' : 'Attiva modalità scura'"
                            class="text-sm font-medium leading-normal cursor-pointer {{-- dark:text-yellow-300 --}}"
                            title="Cambia tema">
                            <svg x-show="!isDark" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="2.5" stroke="currentColor" class="size-5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-2.636-1.591 1.591M5.25 12H3m2.636-4.773L4.045 5.636M16.5 12a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z" />
                            </svg>
                            <svg x-show="isDark" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="2.5" stroke="currentColor" class="size-5" aria-hidden="true" x-cloak>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21.752 15.002A9.718 9.718 0 0 1 18 15.75 9.75 9.75 0 0 1 8.25 6c0-1.326.264-2.59.742-3.742A9.752 9.752 0 1 0 21.752 15.002Z" />
                            </svg>
                        </button>
                    </nav>
                </div>

                <a href="#footer"
                    class="hidden uppercase text-sm lg:flex items-center justify-center border border-zinc-400 text-black hover:bg-black hover:text-white dark:text-white dark:border-zinc-700 dark:hover:bg-yellow-300 dark:hover:text-black cursor-pointer transition rounded-xl px-6 py-2 font-bold leading-normal tracking-[0.015em]">
                    Contattami
                </a>

                <div class="flex items-center gap-5 lg:hidden">
                    <button type="button" @click="toggleTheme()" :aria-pressed="isDark"
                        :aria-label="isDark ? 'Attiva modalità chiara' : 'Attiva modalità scura'"
                        class="text-sm font-medium leading-normal cursor-pointer dark:text-yellow-300"
                        title="Cambia tema">
                        <svg x-show="!isDark" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="2.5" stroke="currentColor" class="size-5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-2.636-1.591 1.591M5.25 12H3m2.636-4.773L4.045 5.636M16.5 12a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z" />
                        </svg>
                        <svg x-show="isDark" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="2.5" stroke="currentColor" class="size-5" aria-hidden="true" x-cloak>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21.752 15.002A9.718 9.718 0 0 1 18 15.75 9.75 9.75 0 0 1 8.25 6c0-1.326.264-2.59.742-3.742A9.752 9.752 0 1 0 21.752 15.002Z" />
                        </svg>
                    </button>
                    <button @click="isOpen =! isOpen" class="block cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                </div>

            </div>
        </header>

        <!-- MobileNavBar -->
        <div class="lg:hidden" x-show="isOpen" x-cloak @click.outside="isOpen = false">
            <div
                class="w-full fixed left-0 right-0 top-15 border-b z-100 bg-white shadow-lg dark:border-zinc-800 dark:bg-zinc-900">
                <nav class="flex flex-col justify-center items-center w-full p-2 space-y-2">
                    <button wire:navigate href="/"
                        class="w-full py-4 text-sm font-medium leading-normal cursor-pointer rounded-xl @if(request()->is('/')) text-black dark:text-yellow-200 bg-zinc-100 dark:bg-yellow-900/20 @else hover:bg-zinc-100 dark:hover:bg-zinc-800 dark:text-yellow-300 @endif">
                        Home
                    </button>
                    <button wire:navigate href="/about-me"
                        class="w-full py-4 text-sm font-medium leading-normal cursor-pointer rounded-xl @if(request()->is('about-me')) text-black dark:text-yellow-200 bg-zinc-100 dark:bg-yellow-900/20 @else hover:bg-zinc-100 dark:hover:bg-zinc-800 dark:text-yellow-300 @endif">
                        Chi sono
                    </button>
                    <button wire:navigate href="/skills"
                        class="w-full py-4 text-sm font-medium leading-normal cursor-pointer rounded-xl @if(request()->is('skills')) text-black dark:text-yellow-200 bg-zinc-100 dark:bg-yellow-900/20 @else hover:bg-zinc-100 dark:hover:bg-zinc-800 dark:text-yellow-300 @endif">
                        CV
                    </button>
                    <button wire:navigate href="/projects"
                        class="w-full py-4 text-sm font-medium leading-normal cursor-pointer rounded-xl @if(request()->is('projects')) text-black dark:text-yellow-200 bg-zinc-100 dark:bg-yellow-900/20 @else hover:bg-zinc-100 dark:hover:bg-zinc-800 dark:text-yellow-300 @endif">
                        Progetti
                    </button>
                    <button wire:navigate href="/drawings"
                        class="w-full py-4 text-sm font-medium leading-normal cursor-pointer rounded-xl @if(request()->is('drawings')) text-black dark:text-yellow-200 bg-zinc-100 dark:bg-yellow-900/20 @else hover:bg-zinc-100 dark:hover:bg-zinc-800 dark:text-yellow-300 @endif">
                        Oltre il codice
                    </button>
                    <a href="#footer" @click="isOpen = false"
                        class="w-full flex items-center justify-center text-sm text-white border border-zinc-500 uppercase bg-black hover:text-zinc-100 dark:text-yellow-300 dark:border-yellow-900/80 dark:bg-zinc-900 dark:hover:bg-yellow-400 dark:hover:text-black cursor-pointer transition rounded-xl py-4 font-bold leading-normal tracking-[0.015em]">
                        Contattami
                    </a>
                </nav>
            </div>
        </div>
    </div>
</div>