<div>
    @if ($sent)
        <div class="flex h-full flex-col items-center justify-center rounded-2xl border border-brand-100 bg-brand-50 px-6 py-14 text-center">
            <span class="flex h-14 w-14 items-center justify-center rounded-full bg-brand-600 text-white">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
            </span>
            <h3 class="mt-5 text-lg font-semibold text-slate-900">Mensagem enviada</h3>
            <p class="mt-2 max-w-sm text-sm leading-6 text-slate-600">
                Recebemos seu contato. Nossa equipe responderá pelo e-mail informado em breve.
            </p>
            <button type="button" wire:click="newMessage" class="btn-primary mt-7">
                Enviar outra mensagem
            </button>
        </div>
    @else
        <form wire:submit="submit" class="space-y-5">
            {{-- Honeypot anti-spam --}}
            <div class="hidden" aria-hidden="true">
                <label for="website">Website</label>
                <input id="website" type="text" tabindex="-1" autocomplete="off" wire:model="website">
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="field-label">Nome <span class="text-brand-600">*</span></label>
                    <input id="name" type="text" wire:model="name" class="field-input" autocomplete="name" placeholder="Seu nome completo">
                    @error('name') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="field-label">E-mail <span class="text-brand-600">*</span></label>
                    <input id="email" type="email" wire:model="email" class="field-input" autocomplete="email" placeholder="voce@empresa.com.br">
                    @error('email') <p class="field-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="phone" class="field-label">Telefone / WhatsApp</label>
                    <input id="phone" type="text" wire:model="phone" class="field-input" autocomplete="tel" placeholder="(00) 00000-0000">
                    @error('phone') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="subject" class="field-label">Assunto <span class="text-brand-600">*</span></label>
                    <input id="subject" type="text" wire:model="subject" class="field-input" placeholder="Como podemos ajudar?">
                    @error('subject') <p class="field-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="message" class="field-label">Mensagem <span class="text-brand-600">*</span></label>
                <textarea id="message" wire:model="message" rows="5" class="field-input resize-none" placeholder="Conte um pouco sobre a sua necessidade..."></textarea>
                @error('message') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-4 pt-1 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs leading-5 text-slate-500">
                    Ao enviar, você concorda em ser contatado sobre este assunto.
                </p>
                <button type="submit" class="btn-primary w-full sm:w-auto" wire:loading.attr="disabled">
                    <span wire:loading.remove>Enviar mensagem</span>
                    <span wire:loading>Enviando...</span>
                </button>
            </div>
        </form>
    @endif
</div>
