<x-mail::message>
# New enquiry

**From:** {{ $contactMessage->name }} ({{ $contactMessage->email }})
**Received:** {{ $contactMessage->created_at->format('j M Y, g:ia') }}

---

{{ $contactMessage->message }}

---

<x-mail::button :url="url('/admin')">
View in admin
</x-mail::button>

Reply directly to this email to respond to {{ $contactMessage->name }}.
</x-mail::message>
