<div>
    <x-page-banner badge="Get in Touch" title="Contact" highlight="Us"
                   text="Have a question, need help with your booking, or want to learn more about our services? We're here to help you 24/7." />

    <section class="relative px-4 pb-6 pt-2 sm:px-6">
        <div class="mx-auto grid max-w-7xl gap-6 lg:grid-cols-[minmax(0,.9fr)_minmax(0,1.5fr)] xl:grid-cols-[minmax(0,.9fr)_minmax(0,1.5fr)_minmax(0,1.1fr)]">

            <x-contact.info />
 
            <div id="message-form" class="scroll-mt-24 self-start rounded-3xl border border-[#2f7bff]/40 bg-[linear-gradient(160deg,rgba(16,58,140,.45),rgba(6,26,78,.8))] shadow-[0_0_30px_rgba(30,91,255,.12)] backdrop-blur p-5 sm:p-6">
                <div class="flex items-center gap-4">
                    <span class="grid size-14 shrink-0 place-items-center rounded-xl bg-[linear-gradient(135deg,#1e5bff,#1e90ff)] shadow-[0_0_18px_rgba(30,91,255,.5)]">
                        <x-contact.icon name="send" class="size-6" />
                    </span>
                    <div>
                        <h2 class="text-2xl font-extrabold">Send Us a <span class="text-[#35b8ff]">Message</span></h2>
                        <p class="text-sm text-slate-300">Fill in the form below and we'll get back to you as soon as possible.</p>
                    </div>
                </div>

                @if ($sent)
                    <div class="mt-8 rounded-2xl border border-emerald-400/40 bg-emerald-500/10 p-8 text-center">
                        <span class="mx-auto grid size-14 place-items-center rounded-full bg-emerald-500">
                            <x-contact.icon name="check" class="size-7" />
                        </span>
                        <p class="mt-4 text-xl font-bold">Message sent!</p>
                        <p class="mt-1 text-sm text-slate-200">Thank you for contacting us. We sent a confirmation to your email and will reply within 24 hours.</p>
                        <button type="button" wire:click="$set('sent', false)"
                                class="mt-5 rounded-full border border-white/30 px-6 py-2 text-sm font-semibold transition hover:bg-white/10">
                            Send another message
                        </button>
                    </div>
                @else
                    <form wire:submit="send" novalidate class="mt-6 space-y-4">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="name" class="mb-1.5 block text-sm font-semibold">Full Name <span class="text-red-400">*</span></label>
                                <div class="relative">
                                    <x-contact.icon name="user" class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-slate-300" />
                                    <input id="name" type="text" wire:model="name" placeholder="Enter your full name" autocomplete="name" class="w-full rounded-xl border border-[#2f7bff]/40 bg-[#071a4d]/70 py-3 pl-11 pr-4 text-sm text-white placeholder:text-slate-400 focus:border-[#35b8ff] focus:outline-none focus:ring-2 focus:ring-[#35b8ff]/30">
                                </div>
                                @error('name') <p class="mt-1 text-xs text-red-300">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="email" class="mb-1.5 block text-sm font-semibold">Email Address <span class="text-red-400">*</span></label>
                                <div class="relative">
                                    <x-contact.icon name="mail" class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-slate-300" />
                                    <input id="email" type="email" wire:model="email" placeholder="Enter your email address" autocomplete="email" class="w-full rounded-xl border border-[#2f7bff]/40 bg-[#071a4d]/70 py-3 pl-11 pr-4 text-sm text-white placeholder:text-slate-400 focus:border-[#35b8ff] focus:outline-none focus:ring-2 focus:ring-[#35b8ff]/30">
                                </div>
                                @error('email') <p class="mt-1 text-xs text-red-300">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="mb-1.5 block text-sm font-semibold">Subject <span class="text-red-400">*</span></label>
                            <div class="relative">
                                <x-contact.icon name="layers" class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-slate-300" />
                                <x-contact.icon name="chevron-down" class="pointer-events-none absolute right-4 top-1/2 size-4 -translate-y-1/2 text-slate-300" />
                                <select id="subject" wire:model="subject" class="w-full rounded-xl border border-[#2f7bff]/40 bg-[#071a4d]/70 py-3 pl-11 pr-4 text-sm text-white placeholder:text-slate-400 focus:border-[#35b8ff] focus:outline-none focus:ring-2 focus:ring-[#35b8ff]/30 appearance-none">
                                    <option value="" class="bg-[#071a4d]">Select a subject</option>
                                    @foreach (\App\Livewire\Contact::SUBJECTS as $option)
                                        <option value="{{ $option }}" class="bg-[#071a4d]">{{ $option }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('subject') <p class="mt-1 text-xs text-red-300">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="body" class="mb-1.5 block text-sm font-semibold">Message <span class="text-red-400">*</span></label>
                            <div class="relative">
                                <x-contact.icon name="chat" class="pointer-events-none absolute left-4 top-4 size-4 text-slate-300" />
                                <textarea id="body" rows="5" wire:model="body" placeholder="Type your message here..." class="w-full rounded-xl border border-[#2f7bff]/40 bg-[#071a4d]/70 py-3 pl-11 pr-4 text-sm text-white placeholder:text-slate-400 focus:border-[#35b8ff] focus:outline-none focus:ring-2 focus:ring-[#35b8ff]/30 resize-y"></textarea>
                            </div>
                            @error('body') <p class="mt-1 text-xs text-red-300">{{ $message }}</p> @enderror
                        </div>

                        @if ($error)
                            <p class="rounded-xl border border-red-400/40 bg-red-500/10 px-4 py-3 text-sm text-red-200">{{ $error }}</p>
                        @endif

                        <button type="submit" wire:loading.attr="disabled" wire:target="send"
                                class="flex w-full items-center justify-center gap-2 rounded-full bg-[linear-gradient(90deg,#1e5bff,#1e90ff)] py-3.5 font-semibold shadow-[0_0_25px_rgba(30,91,255,.45)] transition hover:brightness-110 disabled:opacity-70">
                            <span wire:loading.remove wire:target="send" class="flex items-center gap-2">
                                <x-contact.icon name="send" class="size-5" /> Send Message
                            </span>
                            <span wire:loading.flex wire:target="send" class="items-center gap-2">
                                <svg class="size-5 animate-spin" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25" />
                                    <path d="M12 2a10 10 0 0 1 10 10" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
                                </svg>
                                Sending...
                            </span>
                        </button>
                    </form>
                @endif
            </div>

            <x-contact.faq class="lg:col-span-2 xl:col-span-1" />
        </div>
    </section>

    <x-contact.cta />
</div>
