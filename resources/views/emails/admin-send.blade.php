<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subjectLine }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f8fafc; color: #0f172a; font-family: Arial, Helvetica, sans-serif;">
    <div style="display: none; max-height: 0; overflow: hidden; opacity: 0; mso-hide: all;">
        {{ $subjectLine }} &nbsp; &#8203; &nbsp; &#8203; &nbsp; &#8203;
    </div>

    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f8fafc; padding: 32px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;">
                    <tr>
                        <td align="center" style="padding: 24px; border-top: 5px solid #f97316;">
                            <img
                                src="{{ asset('logo.png') }}"
                                alt="Mindwave"
                                width="160"
                                style="display: block; width: 160px; max-width: 100%; height: auto; border: 0; margin: 0 auto;"
                            >
                            <p style="margin: 12px 0 0; color: #64748b; font-size: 13px; line-height: 1.5;">
                                Student community &amp; learning platform
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 28px 32px 32px;">
                            <p style="margin: 0 0 8px; color: #f97316; font-size: 12px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase;">
                                A message from Mindwave
                            </p>
                            <h1 style="margin: 0 0 20px; color: #1e3a8a; font-size: 24px; font-weight: 700; line-height: 1.35;">
                                {{ $subjectLine }}
                            </h1>
                            <div style="border-left: 3px solid #f97316; padding-left: 18px; color: #334155; font-size: 15px; line-height: 1.75; overflow-wrap: anywhere;">
                                {!! nl2br(e($bodyMessage)) !!}
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 18px 32px; border-top: 1px solid #e2e8f0; background-color: #f8fafc; color: #64748b; font-size: 12px; line-height: 1.6;">
                            &copy; {{ date('Y') }} Mindwave. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
