@component('mail::message')
# {{ $data['subject'] }}

{{ $data['message'] }}

----

**Namn: ** {{ $data['name'] }}

**Email: ** {{ $data['email'] }}

@endcomponent
