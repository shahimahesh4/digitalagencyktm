<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Submission received</title></head>
<body style="margin:0;background:#f3f7fc;font-family:Arial,sans-serif;color:#0f1137">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="padding:32px 16px;background:#f3f7fc">
<tr><td align="center">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:620px;overflow:hidden;border-radius:18px;background:#fff;box-shadow:0 16px 45px rgba(15,17,55,.09)">
<tr><td style="height:6px;background:linear-gradient(90deg,#0568ea,#08b5f7,#d2e761)"></td></tr>
<tr><td style="padding:30px 32px;text-align:center">
@if($logoUrl)<img src="{{ $logoUrl }}" alt="{{ $siteName }}" style="max-width:260px;max-height:76px">@else<h2 style="margin:0;color:#0f1137">{{ $siteName }}</h2>@endif
<div style="width:58px;height:58px;margin:26px auto 18px;border-radius:50%;background:#eaf4ff;color:#0568ea;font-size:32px;line-height:58px">✓</div>
<h1 style="margin:0;font-size:27px;line-height:1.25;color:#0f1137">Thank you, {{ $name }}.</h1>
<p style="margin:14px 0 0;color:#52617a;font-size:16px;line-height:1.7">We received your {{ $submissionType }} and our team will review it shortly.</p>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:24px;border-radius:12px;background:#eef6ff;text-align:left"><tr><td style="padding:18px 20px"><strong style="display:block;margin-bottom:6px;color:#075bd1;font-size:13px;text-transform:uppercase;letter-spacing:.08em">Submission summary</strong><span style="color:#334155;font-size:15px;line-height:1.6">{{ $summary }}</span></td></tr></table>
<p style="margin:24px 0 0;color:#52617a;font-size:14px;line-height:1.7">You can reply directly to this email if you need to add more information.</p>
</td></tr>
<tr><td style="padding:22px 32px;background:#0f1137;color:#aebbd2;font-size:13px;line-height:1.7;text-align:center"><strong style="color:#fff">{{ $siteName }}</strong><br>@if($contactEmail)<a href="mailto:{{ $contactEmail }}" style="color:#72b7ff;text-decoration:none">{{ $contactEmail }}</a>@endif @if($contactPhone)<span>&nbsp; · &nbsp;{{ $contactPhone }}</span>@endif @if($contactAddress)<br>{{ $contactAddress }}@endif</td></tr>
</table>
</td></tr>
</table>
</body>
</html>
