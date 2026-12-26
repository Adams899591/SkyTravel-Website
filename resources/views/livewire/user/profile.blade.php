@php
    use Illuminate\Support\Carbon;

    $user = $this->user;
    $stats = $this->stats;
    $avatar = $this->avatarUrl;
    $initials = strtoupper(substr($user->first_name, 0, 1) . substr($user->last_name, 0, 1));
    $premium = $user->membership_tier === 'premium';
    $fmt = fn ($d) => $d ? Carbon::parse($d)->format('M j, Y') : null;
    $isNigeria = fn ($v) => str_contains(strtolower((string) $v), 'nigeria');
    $nin = $user->nin;
@endphp

<div>
    <x-user.banner />

    <div class="relative z-10 space-y-5 px-4 pb-10 pt-[44vw] sm:px-6 landscape:md:pt-6">
        <div>
            <h1 class="text-4xl font-extrabold tracking-tight text-white! sm:text-5xl">My Profile</h1>
            <p class="mt-2 text-slate-200">Manage your personal information and account settings</p>

            <div class="mt-6 flex flex-wrap gap-3">
                <span class="inline-flex items-center gap-2 rounded-full border border-[#35b8ff] bg-[linear-gradient(90deg,#1e5bff,#1e90ff)] px-5 py-2.5 text-sm font-semibold shadow-[0_0_20px_rgba(30,91,255,.5)]">
                    <x-user.profile.icon name="shield" class="size-4" /> Your information is encrypted and secure
                </span>
                @if ($user->email_verified_at)
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/20 px-5 py-2.5 text-sm font-semibold">
                        <x-user.profile.icon name="check" class="size-4" /> Email verified
                    </span>
                @endif
            </div>
        </div>

        {{-- ------------------------------------------------ header + summary --}}
        <div class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_26rem]">

            <section class="relative overflow-hidden rounded-3xl border border-[#2f7bff]/40 bg-[linear-gradient(120deg,rgba(14,52,135,.75),rgba(6,26,78,.85))] p-5 shadow-[0_0_30px_rgba(30,91,255,.12)] backdrop-blur sm:p-6">

                <div class="relative z-10 flex flex-wrap items-center gap-5 sm:gap-7">
                    <div class="flex flex-col items-center gap-3">
                        <div class="relative">
                            @if ($avatar)
                                <img src="{{ $avatar }}" alt="{{ $user->first_name }}"
                                     class="size-28 rounded-full border-4 border-[#35b8ff]/80 object-cover shadow-[0_0_25px_rgba(53,184,255,.45)] sm:size-36">
                            @else
                                <span class="grid size-28 place-items-center rounded-full border-4 border-[#35b8ff]/80 bg-[#0a2a73] text-4xl font-bold shadow-[0_0_25px_rgba(53,184,255,.45)] sm:size-36">{{ $initials }}</span>
                            @endif
                            <button type="button" wire:click="edit('photo')" aria-label="Change photo"
                                    class="absolute bottom-1 right-1 grid size-9 place-items-center rounded-full border-2 border-[#0a2a73] bg-[#1e5bff] transition hover:brightness-110">
                                <x-user.profile.icon name="camera" class="size-4" />
                            </button>
                        </div>
                        <button type="button" wire:click="edit('photo')"
                                class="inline-flex items-center gap-2 rounded-full border border-[#35b8ff]/60 bg-[#0a2a73]/60 px-4 py-1.5 text-sm font-semibold transition hover:bg-[#1e5bff]/40">
                            <x-user.profile.icon name="camera" class="size-4" /> Change Photo
                        </button>
                    </div>

                    <div class="min-w-0">
                        <h2 class="flex items-center gap-2 text-3xl font-extrabold sm:text-4xl">
                            <span class="break-words">{{ $user->first_name }} {{ $user->last_name }}</span>
                            @if ($user->email_verified_at)
                                <x-user.profile.icon name="verified" class="size-6 shrink-0 text-[#1e90ff]" />
                            @endif
                        </h2>

                        <div class="mt-3 flex flex-wrap items-center gap-x-6 gap-y-3">
                            @if ($premium)
                                <span class="inline-flex items-center gap-2 rounded-full bg-[linear-gradient(90deg,#f5b52a,#ffd35e)] px-4 py-1.5 text-sm font-bold text-[#3b2a00]">
                                    <x-user.profile.icon name="crown" class="size-4" /> Premium Member
                                </span>
                            @else
                                <span class="inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/10 px-4 py-1.5 text-sm font-bold">
                                    Standard Member
                                </span>
                            @endif

                            <div class="flex items-center gap-3 sm:border-l sm:border-white/25 sm:pl-6">
                                <x-user.profile.icon name="calendar" class="size-7 text-slate-100" />
                                <div class="text-sm leading-tight">
                                    <p class="text-slate-200">Member Since</p>
                                    <p class="font-bold">{{ $user->created_at->format('M Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <img src="{{ asset('images/user/profile-plane.webp') }}" alt=""
                      class="pointer-events-none relative z-0 -mb-3 -mr-4 ml-auto mt-4 w-60 max-w-full select-none sm:w-64 md:absolute md:bottom-3 md:right-4 md:m-0 md:w-56 lg:w-64 xl:w-72">
            </section>

            <x-user.profile.card title="Account Summary" icon="chart">
                <div class="grid grid-cols-3 divide-x divide-white/15 pt-2 text-center">
                    <div class="px-1">
                        <x-user.profile.icon name="wallet" class="mx-auto size-7 text-[#8fc2ff]" />
                        <p class="mt-2 text-xl font-extrabold sm:text-2xl">${{ number_format($stats['wallet'], 0) }}</p>
                        <p class="text-xs text-slate-200 sm:text-sm">Wallet Balance</p>
                    </div>
                    <div class="px-1">
                        <x-user.profile.icon name="calendar" class="mx-auto size-7 text-[#8fc2ff]" />
                        <p class="mt-2 text-xl font-extrabold sm:text-2xl">{{ $stats['bookings'] }}</p>
                        <p class="text-xs text-slate-200 sm:text-sm">Total Bookings</p>
                    </div>
                    <div class="px-1">
                        <x-user.profile.icon name="card" class="mx-auto size-7 text-[#8fc2ff]" />
                        <p class="mt-2 text-xl font-extrabold sm:text-2xl">${{ number_format($stats['spent'], 0) }}</p>
                        <p class="text-xs text-slate-200 sm:text-sm">Total Spent</p>
                    </div>
                </div>
            </x-user.profile.card>
        </div>

        {{-- ------------------------------------------------ personal + contact --}}
        <div class="grid gap-5 lg:grid-cols-2">
            <x-user.profile.card title="Personal Details" icon="user" edit="personal">
                <x-user.profile.row label="First Name" :value="$user->first_name" />
                <x-user.profile.row label="Last Name" :value="$user->last_name" />
                <x-user.profile.row label="Date of Birth" :value="$fmt($user->date_of_birth)" />
                <x-user.profile.row label="Gender" :value="$user->gender ? ucfirst(strtolower($user->gender)) : null" />
                <x-user.profile.row label="Nationality" :value="$user->nationality">
                    @if ($isNigeria($user->nationality)) <x-user.profile.flag-ng /> @endif
                </x-user.profile.row>
            </x-user.profile.card> 

            <x-user.profile.card title="Contact Details" icon="phone" edit="contact">
                <x-user.profile.row label="Email Address" icon="mail" :value="$user->email" />
                <x-user.profile.row label="Phone Number" icon="phone" :value="$user->phone" />
                <x-user.profile.row label="Address" icon="pin" :value="$user->address" />
                <x-user.profile.row label="City" :value="$user->city" class="" />
                <x-user.profile.row label="Country" :value="$user->country">
                    @if ($isNigeria($user->country)) <x-user.profile.flag-ng /> @endif
                </x-user.profile.row>
            </x-user.profile.card>
        </div>

        {{-- ------------------------------------------------ documents, security, extras --}}
        <div class="grid gap-5 lg:grid-cols-2 xl:grid-cols-3">
            <x-user.profile.card title="Travel Documents" icon="passport" edit="documents">
                <x-user.profile.row label="Passport Number" :value="$user->passport_number" />
                <x-user.profile.row label="Passport Expiry" :value="$fmt($user->passport_expiry)" />
                <x-user.profile.row label="NIN">
                    @if ($nin)
                        <span class="tracking-wide">{{ $showNin ? $nin : str_repeat('*', max(strlen($nin) - 4, 0)) . substr($nin, -4) }}</span>
                        <button type="button" wire:click="$toggle('showNin')" class="ml-auto text-slate-300 transition hover:text-white"
                                aria-label="{{ $showNin ? 'Hide NIN' : 'Show NIN' }}">
                            <x-user.profile.icon :name="$showNin ? 'eye' : 'eye-off'" class="size-5" />
                        </button>
                    @else
                        <span class="font-normal text-slate-400">Not set</span>
                    @endif
                </x-user.profile.row>
            </x-user.profile.card>

            <x-user.profile.card title="Security" icon="shield">
                <p class="text-sm text-slate-200">Keep your account secure with a strong password.</p>
                <button type="button" wire:click="edit('password')"
                        class="mt-4 flex w-full items-center justify-center gap-2 rounded-full bg-[linear-gradient(90deg,#1e5bff,#1e90ff)] py-3 text-sm font-semibold shadow-[0_0_20px_rgba(30,91,255,.45)] transition hover:brightness-110">
                    <x-user.profile.icon name="lock" class="size-4" /> Change Password <x-user.profile.icon name="arrow-right" class="size-4" />
                </button>
            </x-user.profile.card>

            <x-user.profile.card title="Extras" icon="star" edit="extras" class="lg:col-span-2 xl:col-span-1">
                <x-user.profile.row label="Emergency Contact"
                    :value="collect([$user->emergency_contact_name, $user->emergency_contact_phone])->filter()->implode(', ')" />
                <x-user.profile.row label="Notification Settings">
                    <button type="button" wire:click="toggleAlerts" role="switch" aria-checked="{{ $user->email_alerts ? 'true' : 'false' }}"
                            aria-label="Email alerts"
                            class="relative h-7 w-12 shrink-0 rounded-full transition {{ $user->email_alerts ? 'bg-[#1e90ff]' : 'bg-white/20' }}">
                        <span class="absolute top-0.5 size-6 rounded-full bg-white shadow transition-all {{ $user->email_alerts ? 'left-[1.4rem]' : 'left-0.5' }}"></span>
                    </button>
                    <span class="font-normal">Email Alerts</span>
                </x-user.profile.row>
            </x-user.profile.card>
        </div>

        <form method="POST" action="{{ route('logout') }}"> 
            @csrf 
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-full bg-[#f1203a] px-7 py-3 text-sm font-bold shadow-[0_0_20px_rgba(241,32,58,.4)] transition hover:brightness-110">
                <x-user.profile.icon name="logout" class="size-5" /> Log Out
            </button>
        </form>
    </div>

    {{-- ------------------------------------------------ popups (kept outside the content wrappers) --}}
    @if ($modal === 'personal')
        <x-user.profile.modal title="Personal Details" icon="user" submit="savePersonal">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-user.profile.field label="First Name" name="first_name" required />
                <x-user.profile.field label="Last Name" name="last_name" required />
            </div>
            <x-user.profile.field label="Date of Birth" name="date_of_birth" type="date" />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-user.profile.field label="Gender" name="gender" type="select">
                    <option value="">Select gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </x-user.profile.field>
                <x-user.profile.field label="Nationality" name="nationality" placeholder="e.g. Nigerian" />
            </div>
        </x-user.profile.modal>
    @endif

    @if ($modal === 'contact')
        <x-user.profile.modal title="Contact Details" icon="phone" submit="saveContact">
            <x-user.profile.field label="Email Address" name="email" type="email" required
                                  hint="This is also the email you use to log in." />
            <x-user.profile.field label="Phone Number" name="phone" type="tel" placeholder="+234 801 234 5678" />
            <x-user.profile.field label="Address" name="address" placeholder="Street and area" />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-user.profile.field label="City" name="city" />
                <x-user.profile.field label="Country" name="country" />
            </div>
        </x-user.profile.modal>
    @endif

    @if ($modal === 'documents')
        <x-user.profile.modal title="Travel Documents" icon="passport" submit="saveDocuments">
            <x-user.profile.field label="Passport Number" name="passport_number" placeholder="A12345678"
                                  hint="Only needed for international flights." />
            <x-user.profile.field label="Passport Expiry Date" name="passport_expiry" type="date" />
            <x-user.profile.field label="NIN" name="nin" placeholder="11-digit number" inputmode="numeric" maxlength="11"
                                  hint="Your National Identification Number is stored encrypted." />
        </x-user.profile.modal>
    @endif

    @if ($modal === 'extras')
        <x-user.profile.modal title="Extras" icon="star" submit="saveExtras">
            <x-user.profile.field label="Emergency Contact Name" name="emergency_contact_name" placeholder="e.g. Jane Doe" />
            <x-user.profile.field label="Emergency Contact Phone" name="emergency_contact_phone" type="tel" placeholder="+234 701 234 5678" />
            <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-[#2f7bff]/40 bg-[#071a4d]/70 px-4 py-3 text-sm">
                <input type="checkbox" wire:model="email_alerts" class="size-5 rounded accent-[#1e90ff]">
                <span>Send me email alerts about my flights</span>
            </label>
        </x-user.profile.modal>
    @endif

    @if ($modal === 'password')
        <x-user.profile.modal title="Change Password" icon="lock" submit="savePassword" save-label="Change Password">
            <x-user.profile.field label="Current Password" name="current_password" type="password" required autocomplete="current-password" />
            <x-user.profile.field label="New Password" name="new_password" type="password" required autocomplete="new-password"
                                  hint="At least 8 characters, with letters and numbers." />
            <x-user.profile.field label="Confirm New Password" name="new_password_confirmation" type="password" required autocomplete="new-password" />
        </x-user.profile.modal>
    @endif

    @if ($modal === 'photo')
        <x-user.profile.modal title="Change Photo" icon="camera" submit="savePhoto" save-label="Save Photo">
            <div class="flex flex-col items-center gap-4">
                @if ($photo && method_exists($photo, 'temporaryUrl'))
                    <img src="{{ $photo->temporaryUrl() }}" alt="Preview" class="size-36 rounded-full border-4 border-[#35b8ff]/80 object-cover">
                @elseif ($avatar)
                    <img src="{{ $avatar }}" alt="Current photo" class="size-36 rounded-full border-4 border-[#35b8ff]/80 object-cover">
                @else
                    <span class="grid size-36 place-items-center rounded-full border-4 border-[#35b8ff]/80 bg-[#0a2a73] text-4xl font-bold">{{ $initials }}</span>
                @endif

                <label for="f-photo" class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-[#35b8ff]/60 bg-[#0a2a73]/60 px-5 py-2.5 text-sm font-semibold transition hover:bg-[#1e5bff]/40">
                    <x-user.profile.icon name="upload" class="size-4" /> Choose a photo
                </label>
                <input id="f-photo" type="file" wire:model="photo" accept="image/png,image/jpeg,image/webp" class="sr-only">

                <p wire:loading wire:target="photo" class="text-xs text-slate-300">Uploading...</p>
                <p class="text-xs text-slate-400">JPG, PNG or WebP. Maximum 2 MB.</p>
                @error('photo') <p class="text-center text-xs text-red-300">{{ $message }}</p> @enderror

                @if ($user->avatar && ! $photo)
                    <button type="button" wire:click="removePhoto" class="inline-flex items-center gap-2 text-sm text-red-300 transition hover:text-red-200">
                        <x-user.profile.icon name="trash" class="size-4" /> Remove current photo
                    </button>
                @endif
            </div>
        </x-user.profile.modal>
    @endif

    {{-- ------------------------------------------------ saved message --}}
    @if ($notice)
        <div x-data x-init="setTimeout(() => $wire.$set('notice', null, false), 3500)"
             class="fixed inset-x-4 bottom-5 z-[110] mx-auto flex max-w-sm items-center gap-3 rounded-2xl border border-emerald-400/50 bg-[#06223f]/95 px-4 py-3 text-sm font-semibold shadow-[0_0_30px_rgba(16,185,129,.3)] backdrop-blur sm:left-auto sm:right-5 sm:mx-0">
            <span class="grid size-7 shrink-0 place-items-center rounded-full bg-emerald-500">
                <x-user.profile.icon name="check" class="size-4" />
            </span>
            {{ $notice }}
        </div>
    @endif
</div>