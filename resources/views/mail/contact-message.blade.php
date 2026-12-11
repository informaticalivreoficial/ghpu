<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Novo atendimento pelo site</title>
</head>
<body style="margin: 0; padding: 24px; background-color: #f1f5f9; font-family: Arial, Helvetica, sans-serif; color: #334155;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 12px; overflow: hidden;">
        <tr>
            <td style="padding: 28px 32px; background-color: #1d4ed8; color: #ffffff;">
                <p style="margin: 0; font-size: 12px; letter-spacing: 1.5px; text-transform: uppercase;">GHPU</p>
                <h1 style="margin: 8px 0 0; font-size: 22px; line-height: 1.3;">Novo atendimento pelo site</h1>
            </td>
        </tr>
        <tr>
            <td style="padding: 32px;">
                <p style="margin: 0 0 8px; font-size: 12px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; color: #64748b;">Nome</p>
                <p style="margin: 0 0 20px; font-size: 16px;">{{ $contact->name }}</p>

                <p style="margin: 0 0 8px; font-size: 12px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; color: #64748b;">E-mail</p>
                <p style="margin: 0 0 20px; font-size: 16px;">
                    <a href="mailto:{{ $contact->email }}" style="color: #1d4ed8; text-decoration: none;">{{ $contact->email }}</a>
                </p>

                @if ($contact->phone)
                    <p style="margin: 0 0 8px; font-size: 12px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; color: #64748b;">Telefone / WhatsApp</p>
                    <p style="margin: 0 0 20px; font-size: 16px;">{{ $contact->phone }}</p>
                @endif

                <p style="margin: 0 0 8px; font-size: 12px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; color: #64748b;">Assunto</p>
                <p style="margin: 0 0 20px; font-size: 16px;">{{ $contact->subject }}</p>

                <p style="margin: 0 0 8px; font-size: 12px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; color: #64748b;">Mensagem</p>
                <div style="margin: 0; padding: 16px; background-color: #f8fafc; border-left: 3px solid #1d4ed8; border-radius: 6px; font-size: 16px; line-height: 1.6;">
                    {!! nl2br(e($contact->message)) !!}
                </div>

                <p style="margin: 28px 0 0; font-size: 13px; color: #64748b;">
                    Recebido em {{ $contact->created_at?->format('d/m/Y \à\s H:i') ?? now()->format('d/m/Y H:i') }}
                    @if ($contact->ip)
                        · IP {{ $contact->ip }}
                    @endif
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
