@component('mail::message')
# New Message

You get new message

Name {{$name}}

Email {{$sender_email}}

Message
{{$message}}



Thanks,<br>
{{ config('app.name') }}
@endcomponent