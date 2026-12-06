{{-- resources/views/emails/connect/confirmation.blade.php --}}
{{-- Bahali Connect — confirmation to the visitor after Contact / Report a concern (App\Mail\ConnectMessageConfirmation). --}}
@extends('emails.layouts.bahali')

@section('preheader', $preheader)

@section('content')
    {{-- Eyebrow + heading --}}
    <p
        style="margin:0 0 8px; font-size:12px; font-weight:600; letter-spacing:1.6px; text-transform:uppercase; color:#0E7C7B;">
        {{ $eyebrow }}</p>
    <h1 class="heading"
        style="margin:0 0 22px; font-family:Fraunces, 'Playfair Display', Georgia, serif; font-size:28px; font-weight:600; line-height:1.25; color:#16302F;">
        {{ $heading }}</h1>

    <p style="margin:0 0 16px; color:#16302F;">Hello,</p>

    @foreach ($intro as $paragraph)
        <p style="margin:0 0 16px;">{{ $paragraph }}</p>
    @endforeach

    {{-- Reference · topic · date --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
        style="margin:6px 0 22px; background:#FBF8F2; border:1px solid #EFEAE0; border-radius:12px;">
        @foreach ($rows as $row)
            <tr>
                <td
                    style="padding:{{ $loop->first ? '14px' : '4px' }} 18px {{ $loop->last ? '14px' : '4px' }}; font-size:14px; color:#5B6B6E;">
                    {{ $row['label'] }}</td>
                <td align="right"
                    style="padding:{{ $loop->first ? '14px' : '4px' }} 18px {{ $loop->last ? '14px' : '4px' }}; font-size:14px; font-weight:600; color:#16302F;">
                    {{ $row['value'] }}</td>
            </tr>
        @endforeach
    </table>

    {{-- Not an emergency service --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 24px;">
        <tr>
            <td
                style="background:#FDF5E4; border:1px solid #F3D9A4; border-left:4px solid #E8B84B; border-radius:10px; padding:13px 16px; font-size:14px; line-height:1.55; color:#7A5410;">
                <strong>Need help now?</strong> This inbox is not monitored for emergencies. If you or someone else
                is in danger or in crisis, contact your local emergency number or visit
                <a href="{{ $urgentUrl }}" target="_blank" style="color:#7A5410; font-weight:600;">Urgent Help</a>
                for helplines near you.
            </td>
        </tr>
    </table>

    <p style="margin:0 0 14px; font-size:14px; color:#5B6B6E;">
        To add anything, simply reply to this email — your reply reaches our team with the reference number.
    </p>
    <p style="margin:0 0 14px; font-size:14px; color:#5B6B6E;">
        For your privacy, we do not repeat your message in this email.
    </p>

    <p style="margin:22px 0 0; color:#16302F;">Warm regards,<br>The Bahali Connect team</p>

    <p
        style="margin:26px 0 0; padding-top:18px; border-top:1px solid #EFEAE0; font-size:12px; line-height:1.6; color:#8A9795;">
        Didn't send this? Someone may have entered your email address by mistake. You can ignore this email,
        or let us know at <a href="mailto:{{ $inbox }}" style="color:#0E7C7B;">{{ $inbox }}</a>.
    </p>
@endsection

@section('footer')
    <p style="margin:0;">You're receiving this because this email address was entered on a Bahali Connect form.</p>
@endsection
