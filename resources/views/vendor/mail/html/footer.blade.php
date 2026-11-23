@php($settings = app(\App\Support\SystemSettingsReader::class))
<tr>
<td>
<table class="footer" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td class="content-cell" align="center">
@if (filled($settings->emailFooter()))
{{ $settings->emailFooter() }}<br>
@endif
@if (filled($settings->supportEmail()) || filled($settings->supportPhone()))
{{ __('mail.support') }}:
@if (filled($settings->supportEmail()))<a href="mailto:{{ $settings->supportEmail() }}">{{ $settings->supportEmail() }}</a>@endif
@if (filled($settings->supportEmail()) && filled($settings->supportPhone())) · @endif
@if (filled($settings->supportPhone())){{ $settings->supportPhone() }}@endif
<br>
@endif
© {{ date('Y') }} {{ $settings->siteName() }}
</td>
</tr>
</table>
</td>
</tr>
