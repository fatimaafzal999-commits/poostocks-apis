@include('mail.partials.head')

<table align="center" border="0" cellpadding="0" cellspacing="0" width="100%"
    style="max-width: 600px; background-color: #ffffff; margin: 0 auto;">

    @include('mail.partials.header')

    <tr>
        <td colspan="2">
            <center>
                <img src="https://poostock.theteksol.com/emails/event-icon.png" alt="Reset Icon">
            </center>
            <h3 style="color: #ED6C02;text-align:center;padding-top:10px;">On this day: 10 November</h3>

            <h2 style="text-align: center;">[Event/Update Details]</h2>
            <p style="text-align: center">[Provide any necessary information, such as time, date, or relevant details about the event or update.]</p>
            <center style="padding:30px 0 40px;">
                <a href="#"
                    style="background-color: #FFB359; border-radius:30px; padding:20px; height:30px; margin-top:30px; min-width:100px; text-align:center; text-decoration:none; color:#000; font-weight:bold;">Visit page</a>
            </center>
            <hr>

        </td>
    </tr>
    <tr>
        <td colspan="2">
            <p>If you have any questions or need further assistance, feel free to <a style="text-decoration:none; color:#000;font-weight:bold;" href="mailto:help@poostocks.com">help@poostocks.com</a>.</p>
        </td>
    </tr>

    @include('mail.partials.footer')
</table>
</body>

</html>
