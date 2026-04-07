@include('mail.partials.head')

<table align="center" border="0" cellpadding="0" cellspacing="0" width="100%"
    style="max-width: 600px; background-color: #ffffff; margin: 0 auto;">

    @include('mail.partials.header')

    <tr>
        <td colspan="2">
            <img src="https://poostock.theteksol.com/emails/image.jpg" alt="Social Icon">
            <h3 style="color: #ED6C02;text-align:center;padding-top:10px;">Welcome to PooStocks!</h3>
            <h2 style="text-align: center;">Welcome to PooStocks - Your Gateway to Financial Insights</h2>
            <p style="text-align: center">Welcome to PooStocks, your go-to app for insightful financial information
                and investment
                management. We're excited to have you on board, and we want to ensure you make the most of
                your experience with us.</p>
            <center style="padding:30px 0 40px;">
                <a href="#"
                    style="background-color: #FFB359; border-radius:30px; padding:20px; height:30px; margin-top:30px; min-width:100px; text-align:center; text-decoration:none; color:#000; font-weight:bold;">Check
                    it out</a>
            </center>
            <hr>

        </td>
    </tr>
    <tr>
        <td colspan="2">
            <h3 style="color: #000">Here's a quick overview of what PooStocks has to offer:</h3>
        </td>
    </tr>
    <tr>
        <td style="padding-top:0 !important;width:50%;">
            <img src="https://poostock.theteksol.com/emails/image.jpg" alt="Social Icon">
            <h3 style="color: #ED6C02; padding-top:5px;">A bespoke experience</h3>
            <h2>Comprehensive Tracking</h2>
            <p>Utilize our robust portfolio management tools to keep a close eye on your investments. Track
                performance, analyze trends, and make informed decisions with ease.</p>
        </td>

        <td style="padding-top:0 !important;width:50%;">
            <img src="https://poostock.theteksol.com/emails/image.jpg" alt="Social Icon">
            <h3 style="color: #ED6C02; padding-top:5px;">What’s new</h3>
            <h2>Community Engagement</h2>
            <p>Connect with like-minded investors in our community forums. Share insights, ask questions, and stay
                informed about market developments through collaborative discussions.</p>
        </td>
    </tr>
    <tr>
        <td colspan="2">
            <hr>
        </td>
    </tr>
    <tr>
        <td colspan="2">
            <h2>
                Thank you for choosing PooStocks.
            </h2>
            <p>We look forward to being a valuable partner in your financial journey.</p>
        </td>
    </tr>

    @include('mail.partials.footer')
</table>
</body>

</html>
