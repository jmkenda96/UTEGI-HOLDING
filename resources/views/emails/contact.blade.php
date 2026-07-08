<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin: 0; padding: 0; background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td align="center" style="padding: 20px 0;">
                <table border="0" cellpadding="0" cellspacing="0" width="550" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #e1e1e1;">

                    <tr>
                        <td align="center" style="padding: 30px; border-bottom: 3px solid #f5951b; background-color: #fff;">
                            <img src="{{ $message->embed(public_path('assets/images/logo.png')) }}" alt="Utegi Logo" width="150">
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 40px 30px;">
                            <h2 style="margin: 0 0 20px; color: #091c3d; font-size: 20px; text-transform: uppercase; letter-spacing: 1px;">New Website Message</h2>

                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style="padding-bottom: 25px;">
                                        <div style="font-size: 13px; color: #888; text-transform: uppercase; margin-bottom: 5px;">Subject</div>
                                        <div style="font-size: 16px; color: #333; font-weight: bold;">{{ $data['subject'] }}</div>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding: 20px; background-color: #fcfcfc; border-radius: 5px; border-left: 4px solid #f5951b;">
                                        <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                            <tr>
                                                <td style="padding-bottom: 10px;">
                                                    <span style="color: #091c3d; font-weight: bold;">From:</span>
                                                    <span style="color: #555;">{{ $data['name'] }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <span style="color: #091c3d; font-weight: bold;">Email:</span>
                                                    <a href="mailto:{{ $data['email'] }}" style="color: #f5951b; text-decoration: none;">{{ $data['email'] }}</a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding-top: 30px;">
                                        <div style="font-size: 13px; color: #888; text-transform: uppercase; margin-bottom: 10px;">Message Body</div>
                                        <div style="font-size: 15px; color: #444; line-height: 1.6; background-color: #fff; border: 1px solid #eee; padding: 20px; border-radius: 5px;">
                                            {!! nl2br(e($data['message'])) !!}
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding: 0 30px 40px;">
                            <a href="mailto:{{ $data['email'] }}" style="background-color: #091c3d; color: #ffffff; padding: 15px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">Reply Directly to Client</a>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding: 20px; background-color: #f4f4f4; color: #999; font-size: 12px;">
                            Sent from the Utegi Holdings Contact Form<br>
                            &copy; {{ date('Y') }} Dar es Salaam, Tanzania.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
