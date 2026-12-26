<?php

namespace App\Livewire;

use App\Mail\ContactMessageConfirmation;
use App\Mail\ContactMessageReceived;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layout.app')]
#[Title('Contact Us | SkyTravel')]
class Contact extends Component
{
    public const SUBJECTS = [
        'Booking help',
        'Payment issue',
        'Cancellation or refund',
        'E-ticket question',
        'General question',
        'Feedback',
    ];

    public string $name = '';
    public string $email = '';
    public string $subject = '';
    public string $body = '';
    public bool $sent = false;
    public ?string $error = null;

    public function mount(): void
    {
        if (auth()->check()) {
            $this->name = trim(auth()->user()->first_name . ' ' . auth()->user()->last_name);
            $this->email = auth()->user()->email;
        }
    }

    protected function rules(): array
    {
        return [
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email', 'max:150'],
            'subject' => ['required', Rule::in(self::SUBJECTS)],
            'body'    => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    protected function messages(): array
    {
        return [
            'subject.required' => 'Please choose a subject.',
            'subject.in'       => 'Please choose a subject from the list.',
            'body.required'    => 'Please type your message.',
            'body.min'         => 'Your message is too short. Please add a few more words.',
        ];
    }

    public function send(): void
    {
        $this->error = null;
        $data = $this->validate();

        $key = 'contact:' . request()->ip();

        if (RateLimiter::tooManyAttempts($key, 3)) {
            $this->error = 'You have sent several messages already. Please try again in a few minutes.';
            return;
        }

        RateLimiter::hit($key, 600);
 
        try {
            Mail::to(config('mail.contact_receiver'))
                ->send(new ContactMessageReceived($data['name'], $data['email'], $data['subject'], $data['body']));

            Mail::to($data['email'])
                ->send(new ContactMessageConfirmation($data['name'], $data['email'], $data['subject'], $data['body']));
        } catch (\Throwable $e) {
            report($e);
            $this->error = 'We could not send your message right now. Please try again, or email us at support@skytravel.com.';
            return;
        }

        $this->reset(['subject', 'body']);
        $this->sent = true;
    }

    public function render()
    {
        return view('livewire.contact');
    }
}
