<?php

namespace Tests\Feature;

use App\Livewire\ContactForm;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_message_can_be_sent(): void
    {
        Mail::fake();

        Livewire::test(ContactForm::class)
            ->set('name', 'Maria Silva')
            ->set('email', 'maria@example.com')
            ->set('phone', '(11) 99999-0000')
            ->set('subject', 'Informações sobre o sistema')
            ->set('message', 'Gostaria de saber mais sobre a plataforma GHPU.')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('sent', true)
            ->assertSet('name', '')
            ->assertSet('email', '');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Maria Silva',
            'email' => 'maria@example.com',
            'subject' => 'Informações sobre o sistema',
        ]);

        Mail::assertSent(ContactMessageReceived::class, function (ContactMessageReceived $mail) {
            return $mail->hasTo('diretor@ghpu.com.br')
                && $mail->contact->email === 'maria@example.com';
        });
    }

    public function test_required_fields_are_validated(): void
    {
        Livewire::test(ContactForm::class)
            ->call('submit')
            ->assertHasErrors(['name', 'email', 'subject', 'message'])
            ->assertSet('sent', false);

        $this->assertDatabaseCount(ContactMessage::class, 0);
    }

    public function test_invalid_email_is_rejected(): void
    {
        Livewire::test(ContactForm::class)
            ->set('name', 'Maria Silva')
            ->set('email', 'email-invalido')
            ->set('subject', 'Contato')
            ->set('message', 'Mensagem válida para o formulário.')
            ->call('submit')
            ->assertHasErrors(['email'])
            ->assertSet('sent', false);
    }

    public function test_honeypot_blocks_spam_submissions(): void
    {
        Livewire::test(ContactForm::class)
            ->set('name', 'Spam')
            ->set('email', 'spam@example.com')
            ->set('subject', 'Spam')
            ->set('message', 'Mensagem de spam com tamanho suficiente.')
            ->set('website', 'https://spam.example.com')
            ->call('submit')
            ->assertSet('sent', false);

        $this->assertDatabaseCount(ContactMessage::class, 0);
    }
}
