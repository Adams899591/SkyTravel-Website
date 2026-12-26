<?php

namespace App\Livewire\User;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layout.user.app')]
#[Title('My Profile | SkyTravel')]
class Profile extends Component
{
    use WithFileUploads;

    // Which popup is open: personal | contact | documents | extras | password | photo
    public ?string $modal = null;
    public ?string $notice = null;
    public bool $showNin = false;

    // Personal
    public string $first_name = '';
    public string $last_name = '';
    public string $date_of_birth = '';
    public string $gender = '';
    public string $nationality = '';

    // Contact
    public string $email = '';
    public string $phone = '';
    public string $address = '';
    public string $city = '';
    public string $country = '';

    // Travel documents
    public string $passport_number = '';
    public string $passport_expiry = '';
    public string $nin = '';

    // Extras
    public string $emergency_contact_name = '';
    public string $emergency_contact_phone = '';
    public bool $email_alerts = true;

    // Password
    public string $current_password = '';
    public string $new_password = '';
    public string $new_password_confirmation = '';

    // Photo
    public $photo;

    #[Computed]
    public function user()
    {
        return auth()->user();
    }

    #[Computed]
    public function stats(): array
    {
        $id = $this->user->id;

        return [
            'wallet'   => (float) $this->user->wallet_balance,
            'bookings' => Booking::where('user_id', $id)->count(),
            'spent'    => (float) Payment::where('status', 'success')
                ->whereHas('booking', fn ($q) => $q->where('user_id', $id))
                ->sum('amount'),
        ];
    }

    #[Computed]
    public function avatarUrl(): ?string
    {
        $avatar = $this->user->avatar;

        if (! $avatar) {
            return null;
        }
        if (str_starts_with($avatar, 'http')) {
            return $avatar;
        }
        if (Storage::disk('public')->exists($avatar)) {
            return asset('storage/' . $avatar);
        }

        return asset($avatar);
    }

    /* ---------------------------------------------------------- open / close */

    public function edit(string $section): void
    {
        $u = $this->user;
        $this->resetValidation();
        $this->resetErrorBag();

        match ($section) {
            'personal' => $this->fill([
                'first_name'    => (string) $u->first_name,
                'last_name'     => (string) $u->last_name,
                'date_of_birth' => $this->dateValue($u->date_of_birth),
                'gender'        => strtolower((string) $u->gender),
                'nationality'   => (string) $u->nationality,
            ]),
            'contact' => $this->fill([
                'email'   => (string) $u->email,
                'phone'   => (string) $u->phone,
                'address' => (string) $u->address,
                'city'    => (string) $u->city,
                'country' => (string) $u->country,
            ]),
            'documents' => $this->fill([
                'passport_number' => (string) $u->passport_number,
                'passport_expiry' => $this->dateValue($u->passport_expiry),
                'nin'             => (string) $u->nin,
            ]),
            'extras' => $this->fill([
                'emergency_contact_name'  => (string) $u->emergency_contact_name,
                'emergency_contact_phone' => (string) $u->emergency_contact_phone,
                'email_alerts'            => (bool) $u->email_alerts,
            ]),
            'password' => $this->reset(['current_password', 'new_password', 'new_password_confirmation']),
            'photo'    => $this->reset('photo'),
            default    => null,
        };

        $this->modal = $section;
    }

    public function close(): void
    {
        $this->modal = null;
        $this->reset(['photo', 'current_password', 'new_password', 'new_password_confirmation']);
        $this->resetValidation();
    }

    /* ----------------------------------------------------------------- saves */

    public function savePersonal(): void
    {
        $data = $this->validate([
            'first_name'    => ['required', 'string', 'max:60'],
            'last_name'     => ['required', 'string', 'max:60'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender'        => ['nullable', Rule::in(['male', 'female'])],
            'nationality'   => ['nullable', 'string', 'max:60'],
        ]);

        $this->user->update($this->blankToNull($data));
        $this->done('Personal details updated.');
    }

    public function saveContact(): void
    {
        $data = $this->validate([
            'email'   => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($this->user->id)],
            'phone'   => ['nullable', 'string', 'max:25', 'regex:/^[0-9+\s()\-]{7,25}$/'],
            'address' => ['nullable', 'string', 'max:200'],
            'city'    => ['nullable', 'string', 'max:80'],
            'country' => ['nullable', 'string', 'max:80'],
        ], [
            'email.unique' => 'This email address is already used by another account.',
            'phone.regex'  => 'Enter a valid phone number, for example +234 801 234 5678.',
        ]);

        $this->user->update($this->blankToNull($data));
        $this->done('Contact details updated.');
    }

    public function saveDocuments(): void
    {
        $this->passport_number = strtoupper(trim($this->passport_number));
        $this->nin = preg_replace('/\s+/', '', $this->nin);

        $data = $this->validate([
            'passport_number' => ['nullable', 'regex:/^[A-Z0-9]{6,9}$/'],
            'passport_expiry' => ['nullable', 'date', 'after:today'],
            'nin'             => ['nullable', 'digits:11'],
        ], [
            'passport_number.regex' => 'A passport number has 6 to 9 letters and numbers, for example A12345678.',
            'passport_expiry.after' => 'This passport has already expired. Enter a future expiry date.',
            'nin.digits'            => 'Your NIN must be exactly 11 digits.',
        ]);

        $this->user->update($this->blankToNull($data));
        $this->done('Travel documents updated.');
    }

    public function saveExtras(): void
    {
        $data = $this->validate([
            'emergency_contact_name'  => ['nullable', 'string', 'max:100'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:25', 'regex:/^[0-9+\s()\-]{7,25}$/'],
            'email_alerts'            => ['boolean'],
        ], [
            'emergency_contact_phone.regex' => 'Enter a valid phone number, for example +234 701 234 5678.',
        ]);

        $this->user->update($this->blankToNull($data));
        $this->done('Extras updated.');
    }

    public function toggleAlerts(): void
    {
        $this->user->update(['email_alerts' => ! $this->user->email_alerts]);
        $this->notice = $this->user->email_alerts ? 'Email alerts turned on.' : 'Email alerts turned off.';
    }

    public function savePassword(): void
    {
        $this->validate([
            'current_password' => ['required', 'current_password'],
            'new_password'     => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'current_password.current_password' => 'Your current password is not correct.',
            'new_password.confirmed'            => 'The new passwords do not match.',
        ]);

        $this->user->update(['password' => Hash::make($this->new_password)]);
        $this->done('Password changed successfully.');
    }

    public function savePhoto(): void
    {
        $this->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'photo.required' => 'Choose a photo first.',
            'photo.image'    => 'The file must be an image.',
            'photo.mimes'    => 'Use a JPG, PNG or WebP photo.',
            'photo.max'      => 'The photo is too large. Maximum size is 2 MB.',
        ]);

        $this->deleteOldAvatar();
        $path = $this->photo->store('avatars', 'public');

        $this->user->update(['avatar' => $path]);
        unset($this->avatarUrl);
        $this->done('Profile photo updated.');
    }

    public function removePhoto(): void
    {
        $this->deleteOldAvatar();
        $this->user->update(['avatar' => null]);
        unset($this->avatarUrl);
        $this->done('Profile photo removed.');
    }

    /* --------------------------------------------------------------- helpers */

    private function deleteOldAvatar(): void
    {
        $old = $this->user->avatar;

        // Only delete photos users uploaded (stored in storage/app/public/avatars)
        if ($old && str_starts_with($old, 'avatars/') && Storage::disk('public')->exists($old)) {
            Storage::disk('public')->delete($old);
        }
    }

    private function blankToNull(array $data): array
    {
        return array_map(fn ($v) => $v === '' ? null : $v, $data);
    }

    private function dateValue($value): string
    {
        return $value ? Carbon::parse($value)->format('Y-m-d') : '';
    }

    private function done(string $message): void
    {
        $this->modal = null;
        $this->notice = $message;
        $this->reset(['photo', 'current_password', 'new_password', 'new_password_confirmation']);
    }

    public function render()
    {
        return view('livewire.user.profile');
    }
}
