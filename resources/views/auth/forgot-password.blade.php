<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Forgot Password</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        <style>
            body { font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif; background: linear-gradient(135deg, #0f172a 0%, #111827 45%, #020617 100%); margin: 0; }
            .container { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1.5rem; }
            .card { width: 100%; max-width: 420px; background: #ffffff; border-radius: 1rem; padding: 2rem; box-shadow: 0 20px 60px rgba(0,0,0,0.08); }
            .card h1 { margin: 0 0 0.75rem; font-size: 1.75rem; }
            .copy { margin: 0 0 1.25rem; color: #6b7280; line-height: 1.55; }
            .field { display: flex; flex-direction: column; gap: 0.5rem; margin-bottom: 1rem; }
            .field label { font-weight: 600; font-size: 0.95rem; }
            .field input { width: 100%; border: 1px solid #d1d5db; border-radius: 0.75rem; padding: 0.85rem 1rem; font-size: 1rem; }
            .button { width: 100%; border: none; border-radius: 0.75rem; padding: 0.95rem 1rem; background: #1f2937; color: white; font-size: 1rem; font-weight: 600; cursor: pointer; }
            .button:hover { background: #111827; }
            .message { margin-bottom: 1rem; padding: 0.85rem 1rem; border-radius: 0.75rem; }
            .success { background: #ecfdf5; color: #065f46; }
            .error { background: #fef2f2; color: #b91c1c; }
            .link { display: inline-block; margin-top: 1rem; color: #1f2937; font-weight: 700; text-decoration: none; }
            .link:hover { text-decoration: underline; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="card">
                <h1>Reset your password</h1>
                <p class="copy">Enter your Gmail or account email address. We will send a verification code, then you can choose a new password on the next screen.</p>

                @if (session('status'))
                    <div class="message success">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="message error">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="field">
                        <label for="email">Email address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="name@gmail.com" autocomplete="email" required autofocus>
                    </div>

                    <button type="submit" class="button">Send verification code</button>
                </form>

                <a href="{{ route('login') }}" class="link">Back to login</a>
            </div>
        </div>
    </body>
</html>
