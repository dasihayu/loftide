{{ trim(strip_tags(preg_replace('/<(br|\/p|\/div|\/li|\/h[1-6]|\/blockquote)[^>]*>/i', "\n", $replyBody) ?? $replyBody)) }}

@if ($senderName)
-- {{ $senderName }}, Loftide Team
@endif

---
Original inquiry from {{ $inquiry->name }}{{ $inquiry->company ? ' (' . $inquiry->company . ')' : '' }}:
{{ $inquiry->message }}

---
loftide.com
