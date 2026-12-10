<div>
    <section id="skills"
        class="mx-auto flex justify-center space-x-10 py-10 md:py-15 items-start border-y dark:border-zinc-900">
        <div class="h-full flex flex-col items-center justify-center gap-5 px-8">
            <h2 class="text-xl sm:text-3xl font-bold leading-tight mb-8">Tecnologie Principali Usate</h2>
            <div class="grid w-full md:grid-cols-3 lg:grid-cols-5 text-center gap-3 md:gap-3">

                @php
                $skills = [
                ['name' => 'Php', 'url' => './assets/icon/php.svg'],
                ['name' => 'Laravel', 'url' => './assets/icon/laravel-icon.png'],
                ['name' => 'Livewire', 'url' => './assets/icon/livewire.svg'],
                ['name' => 'VueJs', 'url' => './assets/icon/vuejs.svg'],
                ['name' => 'MySql', 'url' => './assets/icon/mysql.svg'],
                ]
                @endphp

                @foreach($skills as $key => $value)
                <div
                    class="flex items-center justify-center rounded-2xl border border-zinc-300 transition bg-white hover:shadow-lg p-5 dark:border-zinc-800 dark:bg-zinc-900 duration-200 ease-out hover:-translate-y-1">
                    <div class="flex flex-col items-center justify-center">
                        <figure class="w-[30px] h-[30px] md:w-[40px] md:h-[40px]">
                            <img src="{{$value['url']}}" alt="Laravel" class="w-full h-full" />
                        </figure>
                        <div class="w-full my-2 font-bold text-center text-sm md:text-md">
                            {{$value['name']}}
                        </div>
                    </div>
                </div>
                @endforeach
                
            </div>

            <div class="flex flex-col justify-center items-center space-y-5">
                <p class="font-normal leading-normal">
                    Applicazioni gestionali performanti con Laravel, interfacce dinamiche con Livewire o Vue.js e uno
                    stile curato con Tailwind CSS.
                </p>
                <button wire:navigate href="/skills"
                    class="inline-flex items-center capitalize my-5 px-5 py-2 font-medium border border-zinc-300 bg-white hover:shadow-lg dark:hover:bg-zinc-800 transition rounded-2xl cursor-pointer dark:border-zinc-800 dark:bg-zinc-900">
                    Tutte le mie skills
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                        stroke="currentColor" class="size-4 ms-2 text-gray-800 dark:text-zinc-100">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
            </div>
        </div>
    </section>
</div>