{{-- resources/views/emails/connect-message.blade.php --}}
{{ $item->kind === 'report' ? 'A concern was reported on Bahali Connect.' : 'A new message was sent through the Bahali Connect contact form.' }}

@if ($item->kind === 'report')
Type of concern: {{ $item->category }}
Provider or page: {{ $item->profile ?: '—' }}
Reply requested: {{ $item->wants_reply ? 'Yes' : 'No' }}
@else
Topic: {{ $item->topic }}
@endif
Name: {{ $item->name ?: '—' }}
Email: {{ $item->email ?: '— (anonymous)' }}
Received: {{ $item->created_at?->format('F j, Y g:i a') }}

Message:
{{ $item->message }}

---
Reference #{{ $item->id }}. Do not forward the full concern to a reported provider; share only the substance and never the reporter's identity (Privacy Policy).
