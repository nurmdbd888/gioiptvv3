<!DOCTYPE html>
<html>
<body style="margin:0;padding:0;background:#080c18;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#080c18;padding:32px 12px;">
<tr><td align="center">
    <table width="560" cellpadding="0" cellspacing="0" style="max-width:560px;width:100%;">
        <tr><td style="padding:0 0 20px 4px;color:#ffffff;font-size:20px;font-weight:800;letter-spacing:-0.3px;">{{ $siteName }}</td></tr>
        <tr><td style="background:#0d1624;border:1px solid #16304f;border-radius:16px;padding:32px;color:#c0d8f0;font-size:15px;line-height:1.6;">
            @yield('body')
        </td></tr>
        <tr><td style="padding:20px 4px 0 4px;color:#3a5070;font-size:12px;">You are receiving this email because you have an account with {{ $siteName }}.</td></tr>
    </table>
</td></tr>
</table>
</body>
</html>
