<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Partner Inquiry</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td style="padding: 20px 0 30px 0;">
                <table align="center" border="0" cellpadding="0" cellspacing="0" width="600" style="border-collapse: collapse; border: 1px solid #cccccc; background-color: #ffffff;">
                    <tr>
                        <td align="center" bgcolor="#091c3d" style="padding: 40px 0 30px 0;">
                            <img src="{{ $message->embed(public_path('assets/images/logo.png')) }}" alt="Utegi Logo" width="150">
                            <h2 style="color: #f5951b; font-size: 24px; margin-top: 20px;">Strategic Partnership Inquiry</h2>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 40px 30px 40px 30px;">
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style="color: #333333; font-size: 16px; line-height: 24px;">
                                        <p style="margin: 0;">Hello Team,</p>
                                        <p>A new partnership inquiry has been submitted via the website. Here are the details:</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 20px 0 30px 0;">
                                        <table border="0" cellpadding="10" cellspacing="0" width="100%" style="border: 1px solid #eeeeee;">
                                            <tr bgcolor="#f9f9f9">
                                                <td width="30%" style="font-weight: bold; color: #091c3d;">Full Name:</td>
                                                <td width="70%">{{ $data['name'] }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: bold; color: #091c3d;">Email Address:</td>
                                                <td><a href="mailto:{{ $data['email'] }}" style="color: #f5951b; text-decoration: none;">{{ $data['email'] }}</a></td>
                                            </tr>
                                            <tr bgcolor="#f9f9f9">
                                                <td style="font-weight: bold; color: #091c3d;">Inquiry Type:</td>
                                                <td style="text-transform: capitalize;">{{ str_replace('_', ' ', $data['type']) }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: bold; color: #091c3d; vertical-align: top;">Message:</td>
                                                <td style="line-height: 1.5;">{{ $data['message'] }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="color: #777777; font-size: 14px; font-style: italic;">
                                        This email was sent automatically from the Utegi Holdings Partnership Portal.
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td bgcolor="#f5951b" style="padding: 20px 30px 20px 30px;">
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style="color: #091c3d; font-size: 14px; text-align: center; font-weight: bold;">
                                        &copy; {{ date('Y') }} Utegi Holdings Company Limited. All Rights Reserved.
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
