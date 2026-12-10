<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>{{ $replySubject }}</title>
        <style type="text/css">
            @media only screen and (max-width: 620px) {
                .email-container {
                    width: 100% !important;
                }
            }
        </style>
    </head>
    <body bgcolor="#f4f7f9">
        <table cellpadding="0" cellspacing="0" border="0" width="100%" bgcolor="#f4f7f9" style="background-color:#f4f7f9;border-collapse:collapse;">
            <tr>
                <td align="center" style="padding:24px 16px;">
                    <table class="email-container" cellpadding="0" cellspacing="0" border="0" width="600" align="center" bgcolor="#ffffff" style="background-color:#ffffff;border:1px solid #d4e1e8;border-collapse:collapse;">
                        <tr>
                            <td bgcolor="#113a4c" style="background-color:#113a4c;padding:18px 28px;">
                                <table cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse;">
                                    @php
                                        $emailSettings = $siteSettings ?? \App\Models\SiteSetting::current();
                                        $emailLogoPath = $emailSettings->logoFilesystemPath();
                                    @endphp
                                    <tr>
                                        @if (isset($message) && file_exists($emailLogoPath))
                                            <td width="38" height="38" align="center" valign="middle" bgcolor="#ffffff" style="background-color:#ffffff;padding:2px;">
                                                <img
                                                    src="{{ $message->embed($emailLogoPath) }}"
                                                    alt="{{ $emailSettings->site_name }}"
                                                    width="34"
                                                    height="34"
                                                    border="0"
                                                    style="width:34px;height:34px;border:0;outline:none;text-decoration:none;"
                                                />
                                            </td>
                                            <td width="12" style="font-size:0;line-height:0;">&nbsp;</td>
                                        @endif
                                        <td valign="middle" style="font-family:Arial,Helvetica,sans-serif;color:#ffffff;">
                                            <strong style="font-size:16px;line-height:20px;font-weight:bold;color:#ffffff;">{{ $emailSettings->site_name }}</strong>
                                            <br />
                                            <span style="font-family:'Courier New',Courier,monospace;font-size:10px;line-height:14px;color:#bad5e1;">{{ strtoupper($emailSettings->tagline) }}</span>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:28px 28px 20px 28px;font-family:Arial,Helvetica,sans-serif;font-size:14px;line-height:22px;mso-line-height-rule:exactly;color:#0b2531;">
                                {!! $replyBody !!}
                            </td>
                        </tr>
                        @if ($senderName)
                            <tr>
                                <td style="padding:0 28px 24px 28px;font-family:Arial,Helvetica,sans-serif;font-size:13px;line-height:20px;mso-line-height-rule:exactly;color:#506975;">
                                    &mdash; <strong style="font-weight:bold;color:#0b2531;">{{ $senderName }}</strong>, Loftide Team
                                </td>
                            </tr>
                        @endif
                        <tr>
                            <td style="padding:0 28px 24px 28px;">
                                <table cellpadding="0" cellspacing="0" border="0" width="100%" bgcolor="#f4f7f9" style="background-color:#f4f7f9;border-collapse:collapse;">
                                    <tr>
                                        <td width="4" bgcolor="#113a4c" style="background-color:#113a4c;font-size:0;line-height:0;">&nbsp;</td>
                                        <td style="padding:12px 16px;font-family:Arial,Helvetica,sans-serif;font-size:12px;line-height:19px;mso-line-height-rule:exactly;color:#506975;">
                                            <span style="font-family:'Courier New',Courier,monospace;font-size:11px;line-height:16px;color:#506975;">
                                                Original inquiry from {{ $inquiry->name }}{{ $inquiry->company ? ' (' . $inquiry->company . ')' : '' }}
                                            </span>
                                            <br /><br />
                                            {!! nl2br(e($inquiry->message)) !!}
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td style="border-top:1px solid #d4e1e8;padding:14px 28px;font-family:'Courier New',Courier,monospace;font-size:11px;line-height:16px;mso-line-height-rule:exactly;color:#506975;">
                                loftide.com &middot; Replies to this email reach the Loftide engineering team.
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </body>
</html>
