<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto — {{ config('app.name', 'Meu App') }}</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6f8; margin: 0;">

<div style="max-width: 600px; margin: 50px auto; padding: 30px; background-color: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">

    <h2 style="text-align: center; color: #333;">Envie-nos uma mensagem</h2>
    <p style="text-align: center; color: #666; margin-bottom: 30px;">Preencha o formulário abaixo e entraremos em contacto.</p>

    @if ($errors->any())
        <!-- Mensagens de erro do Laravel -->
        <div style="background-color: #f8d7da; border: 1px solid #f5c2c7; color: #721c24; padding: 10px 15px; border-radius: 6px; margin-bottom: 20px;">
            <strong>Erros:</strong>
            <ul style="margin: 5px 0 0 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Formulário -->
    <form action="{{ route('contact.store') }}" method="POST">
        @csrf

        <!-- Campo: Nome -->
        <div style="margin-bottom: 15px;">
            <label for="name" style="display: block; font-weight: bold; 
                margin-bottom: 5px; color: #333;">Nome</label>
            <input type="text" id="name" name="name" class="form-control"
                   placeholder="Seu nome completo" value="{{ old('name') }}"
                   required minlength="2" maxlength="100">
            @error('name')
                <span style="color: #dc3545; font-size: 0.85em; 
                    display: block; margin-top: 4px;">{{ $message }}</span>
            @enderror
        </div>

        <!-- Campo: Mensagem -->
        <div style="margin-bottom: 20px;">
            <label for="message" style="display: block; font-weight: bold; 
                margin-bottom: 5px; color: #333;">Mensagem</label>
            <textarea id="message" name="message" class="form-control" rows="4"
                      placeholder="Escreva sua mensagem aqui..."
                      required minlength="10" maxlength="2000"
                      >{{ old('message') }}</textarea>
            @error('message')
                <span style="color: #dc3545; font-size: 0.85em; display: block; 
                    margin-top: 4px;">{{ $message }}</span>
            @enderror
        </div>

        <!-- Botão de envio -->
        <button type="submit" style="width: 100%; padding: 12px 20px; 
            background-color: #0d6efd; color: white; border: none; 
            border-radius: 6px; font-size: 16px; cursor: pointer;">
            Enviar mensagem 📨
        </button>

    </form>

</div>

<!-- Script simples de validação -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form');

    form.addEventListener('submit', function (event) {
        // Validação manual do e-mail (se houver) — neste caso não temos,
        // mas deixamos o padrão de validação HTML5 ativo.

        // Se todos os campos estiverem válidos, o formulário é submetido.
        // Caso contrário, o evento 'submit' foi prevenido acima no próprio HTML com `required`.
    });
});
</script>

</body>
</html>
