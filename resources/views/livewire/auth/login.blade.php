@php
    $field = 'h-14 lg:h-[clamp(2.75rem,7vh,3.5rem)] w-full rounded-[22px] border border-[#3a7bff]/60 bg-[#06194a]/60 pl-14 text-white placeholder-white/70 outline-none transition focus:border-[#35b8ff] focus:ring-2 focus:ring-[#35b8ff]/30';

    $tiles = [
        ['icon' => 'plane',   'text' => 'Book Flights Worldwide'],
        ['icon' => 'shield',  'text' => 'Secure & Trusted'],
        ['icon' => 'headset', 'text' => '24/7 Support'],
    ];
@endphp

<div class="relative min-h-screen overflow-hidden bg-[#05153d]">

    {{-- DESKTOP / LANDSCAPE: full background --}}
    <img src="{{ asset('images/login/login-bg-desktop.webp') }}" alt=""
     class="absolute left-0 top-0 hidden h-full w-auto max-w-none [-webkit-mask-image:linear-gradient(90deg,#000_88%,transparent_100%)] [mask-image:linear-gradient(90deg,#000_88%,transparent_100%)] landscape:lg:block">
    <div class="absolute inset-0 hidden bg-[linear-gradient(180deg,rgba(5,21,61,.5)_0%,transparent_18%)] landscape:lg:block"></div>
    <div class="absolute inset-0 hidden bg-[radial-gradient(ellipse_at_26%_58%,rgba(5,21,61,.55),transparent_55%)] landscape:lg:block"></div>

    {{-- DESKTOP / LANDSCAPE: Welcome Back text --}}
        <div class="absolute left-0 top-[41%] hidden w-[min(50%,91vh)] flex-col items-center px-8 text-center landscape:lg:flex">
        <h1 class="text-6xl font-extrabold tracking-tight [text-shadow:0_2px_16px_rgba(5,21,61,.8)] xl:text-7xl">
            Welcome <span class="text-[#35b8ff]">Back!</span>
        </h1>
        <p class="mt-3 text-xl text-white [text-shadow:0_1px_10px_rgba(5,21,61,.8)]">Sign in to continue your journey with SkyTravel</p>

        <div class="mt-8 flex gap-5">
            @foreach ($tiles as $tile)
                <div class="flex w-32 flex-col items-center gap-2 rounded-2xl border border-white/10 bg-white/[0.07] px-3 py-4 backdrop-blur-md">
                    <x-icon :name="$tile['icon']" class="size-9 text-white" />
                    <span class="text-sm font-semibold leading-tight">{{ $tile['text'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- PHONES AND PORTRAIT TABLETS: image with heading --}}
    <div class="relative aspect-[1204/1317] w-full landscape:lg:hidden">
        <img src="{{ asset('images/login/login-bg-mobile.webp') }}" alt="" class="h-full w-full object-cover">
        <div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(5,21,61,.55)_0%,transparent_20%)]"></div>
        <div class="absolute inset-0 bg-[linear-gradient(0deg,#05153d_0%,transparent_14%)]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_50%_46%,rgba(5,21,61,.5),transparent_55%)]"></div>
        <div class="absolute inset-x-0 top-[41%] px-5 text-center">
            <h1 class="text-4xl font-extrabold tracking-tight [text-shadow:0_2px_14px_rgba(5,21,61,.8)] sm:text-6xl">
                Welcome <span class="text-[#35b8ff]">Back!</span>
            </h1>
            <p class="mt-1 text-sm text-white [text-shadow:0_1px_8px_rgba(5,21,61,.8)] sm:mt-3 sm:text-xl">Sign in to continue your journey with SkyTravel</p>
        </div>
    </div>

    {{-- LOGIN CARD --}}
    <div class="relative px-5 pb-14 pt-2 landscape:lg:ml-auto landscape:lg:flex landscape:lg:min-h-screen landscape:lg:w-1/2 landscape:lg:items-center landscape:lg:justify-center landscape:lg:px-10 landscape:lg:pb-8 landscape:lg:pt-24">

        <form wire:submit="login" novalidate
              class="mx-auto w-full max-w-[560px] rounded-[2rem] border border-[#2f7bff]/60 bg-[linear-gradient(160deg,rgba(20,80,200,.45),rgba(5,21,61,.85))] p-6 shadow-[0_0_60px_rgba(30,91,255,.35)] backdrop-blur-xl sm:p-10 lg:p-[clamp(1.25rem,5vh,2.5rem)] xl:max-w-[620px]">

            <div class="mx-auto grid size-20 place-items-center rounded-full border-2 border-[#1e5bff] bg-[#05153d] shadow-[0_0_25px_rgba(30,91,255,.6)] lg:size-[clamp(3.5rem,10vh,5rem)]">
                <img src="{{ asset('images/logo.png') }}" alt="SkyTravel" class="h-8 w-auto lg:h-[clamp(1.5rem,4vh,2rem)]">
            </div>

            <h2 class="mt-4 text-center text-3xl font-extrabold sm:text-4xl lg:mt-[clamp(.5rem,2vh,1rem)] lg:text-[clamp(1.5rem,4.5vh,2.25rem)]">
                Login to <span class="text-[#1e90ff]">SkyTravel</span>
            </h2>
            <p class="mt-2 text-center text-white/80 lg:text-[clamp(.875rem,2.2vh,1rem)]">Enter your details to access your account</p>

            <div class="mt-7 space-y-4 lg:mt-[clamp(1rem,3.5vh,1.75rem)] lg:space-y-[clamp(.625rem,2vh,1rem)]">
                {{-- Email --}}
                <div>
                    <div class="relative">
                        <x-icon name="mail" class="pointer-events-none absolute left-5 top-1/2 size-6 -translate-y-1/2 text-white/90" />
                        <input type="email" wire:model="email" autocomplete="email" placeholder="Email Address"
                               class="{{ $field }} pr-5">
                    </div>
                    @error('email') <p class="mt-1.5 px-2 text-sm text-red-300">{{ $message }}</p> @enderror
                </div>

                {{-- Password --}}
                <div x-data="{ show: false }">
                    <div class="relative">
                        <x-icon name="lock" class="pointer-events-none absolute left-5 top-1/2 size-6 -translate-y-1/2 text-white/90" />
                        <input :type="show ? 'text' : 'password'" wire:model="password" autocomplete="current-password"
                               placeholder="Password" class="{{ $field }} pr-14">
                        <button type="button" @click="show = !show" aria-label="Show or hide password"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-white/80 transition hover:text-white">
                            <x-icon name="eye" x-show="!show" class="size-6" />
                            <x-icon name="eye-off" x-show="show" x-cloak class="size-6" />
                        </button>
                    </div>
                    @error('password') <p class="mt-1.5 px-2 text-sm text-red-300">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-4 flex items-center justify-between gap-3 text-sm sm:text-base lg:mt-[clamp(.5rem,2vh,1rem)]">
                <label class="flex cursor-pointer items-center gap-2.5">
                    <input type="checkbox" wire:model="remember" class="size-5 cursor-pointer rounded-md accent-[#1e90ff]">
                    Remember Me
                </label>
                <a href="/auth/forgot-password" wire:navigate class="font-semibold text-[#35b8ff] hover:underline">Forgot Password?</a>
            </div>

            <button type="submit" wire:loading.attr="disabled" wire:target="login"
                    class="mt-6 flex h-14 w-full items-center justify-center rounded-full bg-[linear-gradient(90deg,#0a7bff,#00c6ff)] text-lg font-semibold shadow-[0_8px_30px_rgba(10,123,255,.5)] transition hover:brightness-110 disabled:opacity-60 lg:mt-[clamp(.875rem,3vh,1.5rem)] lg:h-[clamp(2.75rem,7vh,3.5rem)]">
                <span wire:loading.remove wire:target="login" class="flex items-center gap-2">
                    Sign In <x-icon name="arrow-right" class="size-5" />
                </span>
                <span wire:loading wire:target="login">Signing in...</span>
            </button>

            <p class="mt-6 text-center text-white/85 lg:mt-[clamp(.875rem,3vh,1.5rem)]">
                New to SkyTravel?
                <a href="/auth/register" wire:navigate class="font-semibold text-[#35b8ff] underline">Create an Account</a>
            </p>
        </form>
    </div>
</div>