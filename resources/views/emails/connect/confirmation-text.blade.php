{!! $heading !!}

Hello,

@foreach ($intro as $paragraph)
{!! $paragraph !!}

@endforeach
@foreach ($rows as $row)
{!! $row['label'] !!}: {!! $row['value'] !!}
@endforeach

Need help now? This inbox is not monitored for emergencies. If you or someone else is in danger or in crisis, contact your local emergency number or visit Urgent Help for helplines near you: {!! $urgentUrl !!}

To add anything, simply reply to this email — your reply reaches our team with the reference number.
For your privacy, we do not repeat your message in this email.

Warm regards,
The Bahali Connect team

Didn't send this? Someone may have entered your email address by mistake. You can ignore this email, or let us know at {!! $inbox !!}.
