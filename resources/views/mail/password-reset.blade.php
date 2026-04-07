@include('mail.partials.head')

<table align="center" border="0" cellpadding="0" cellspacing="0" width="100%"
    style="max-width: 600px; background-color: #ffffff; margin: 0 auto;">

    @include('mail.partials.header')

    <tr>
        <td colspan="2">
            <center>
                <img src="https://poostock.theteksol.com/emails/reset-icon.png" alt="Reset Icon">
            </center>
            <h2 style="text-align: center;">Reset Your PooStocks Password</h2>
            <p style="text-align: center">We received a request to reset your PooStocks password. If you initiated this
                request, please use the following link to set a new password:</p>
            <center style="padding:30px 0 40px;">
                <a href="{{ url('password-reset/'.($token ?? '')) }}?email={{ $user->email ?? '' }}"
                    style="background-color: #FFB359; border-radius:30px; padding:20px; height:30px; margin-top:30px; min-width:100px; text-align:center; text-decoration:none; color:#000; font-weight:bold;">Set
                    a new password</a>
            </center>
            <hr>

        </td>
    </tr>
    <tr>
        <td colspan="2">
            <p>If you didn't request a password reset, please ignore this email. Your account security is important to
                us, and no changes will be made to your password.</p>
            <p>For security reasons, this reset link will expire in 10 minutes, so be sure to complete the process promptly. If you experience any issues or did not request this reset, please contact our support team at <a style="text-decoration:none; color:#000;font-weight:bold;" href="mailto:help@poostocks.com">help@poostocks.com</a>.</p>
        </td>
    </tr>

    @include('mail.partials.footer')
</table>
</body>

</html>
