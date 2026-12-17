@props(['url'])
<tr>
<td class="header" style="background-color: #1A1A1D; padding: 24px 0 20px; text-align: center;">
<a href="{{ $url }}" style="display: inline-block; text-decoration: none;">
<img src="cid:logo@virrate" class="logo" alt="" height="64" style="display: block; margin: 0 auto; height: 64px; width: auto; max-height: 64px; border: 0;">
<span style="display: block; padding-top: 8px; font-family: Arial, Helvetica, sans-serif; font-size: 18px; font-weight: bold; letter-spacing: 3px; color: #fdf7f2;">{{ \App\Support\BrandedMail::brand() }}</span>
</a>
</td>
</tr>
