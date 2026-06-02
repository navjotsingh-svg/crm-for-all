@component('mail::message')
# Welcome to {{ config('app.name') }}

Hello **{{ $user->name }}**,

Your {{ $roleLabel }} account has been created @if($companyName) for **{{ $companyName }}** @endif.

@component('mail::panel')
**Login URL:** [{{ $loginUrl }}]({{ $loginUrl }})

**Email:** {{ $user->email }}

**Password:** {{ $plainPassword }}
@endcomponent

Please sign in and change your password after your first login.

@component('mail::button', ['url' => $loginUrl])
Sign in
@endcomponent

If you did not expect this email, contact your administrator.

Thanks,<br>
{{ config('app.name') }}
@endcomponent
