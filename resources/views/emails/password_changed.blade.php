<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
    <p>{{ __('emails.password_changed_greeting', ['name' => $user->name]) }}</p>

    <p>{{ __('emails.password_changed_line1') }}</p>

    <p>{{ __('emails.password_changed_if_not') }}</p>

    <hr>
    <p>{{ config('app.name') }}</p>
</body>
</html>