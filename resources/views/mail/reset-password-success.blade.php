@component('mail::message')

Dear {{ $user->name }},<br><br>

This email is to confirm that your password has been successfully chnaged. If you did not make this request, please contact our customer support team immediately at {{ env('MAIL_REPLY_TO') }} so that we can investigate.<br>
<br>
<br>
If you did reset your password, you can now log in to your account using your new password.

<br>
<br>
Thanks,<br>
{{ env('APP_NAME')}}
@endcomponent
