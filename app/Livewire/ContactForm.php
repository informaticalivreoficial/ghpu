<?php

namespace App\Livewire;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class ContactForm extends Component
{
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $subject = '';
    public string $message = '';

    /**
     * Campo honeypot: deve permanecer vazio.
     */
    public string $website = '';

    public bool $sent = false;

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:20'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required' => 'Informe seu nome.',
            'name.min' => 'O nome deve ter pelo menos 3 caracteres.',
            'email.required' => 'Informe seu e-mail.',
            'email.email' => 'Informe um e-mail válido.',
            'subject.required' => 'Informe o assunto.',
            'message.required' => 'Escreva sua mensagem.',
            'message.min' => 'A mensagem deve ter pelo menos 10 caracteres.',
        ];
    }

    public function submit(): void
    {
        if ($this->website !== '') {
            return;
        }

        $this->validate();

        $contact = ContactMessage::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone ?: null,
            'subject' => $this->subject,
            'message' => $this->message,
            'ip' => request()->ip(),
        ]);

        try {
            Mail::to(config('mail.contact_recipient'))
                ->send(new ContactMessageReceived($contact));
        } catch (\Throwable $exception) {
            report($exception);
        }

        $this->reset('name', 'email', 'phone', 'subject', 'message');
        $this->sent = true;
    }

    public function newMessage(): void
    {
        $this->sent = false;
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
