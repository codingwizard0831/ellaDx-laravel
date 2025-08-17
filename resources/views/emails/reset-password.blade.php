<x-emails.email-layout :title="'Reset your password'">
    <p>You are receiving this email because we received a password reset request for your account.</p>
    <x-mail::button :url="$url">
      Reset your password
    </x-mail::button>
    <p>This password reset link will expire in 60 minutes.</p>
    <p>If you did not request a password reset, no further action is required.</p>
    <p>If you're having trouble clicking the "Reset Password" button, copy and paste the URL below into your web
      browser: </p>
    <a href="{{$url}}">{{urldecode($url)}}</a>
</x-emails.email-layout>
