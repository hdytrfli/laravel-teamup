<x-landing-layout>
  <x-landing.hero image="{{ asset('images/contact.jpg') }}">
    <x-slot name="title">
      Your Feedback Fuels Us   Let&apos;s Make {{ config('app.name', 'Laravel') }} Even Better, Together
    </x-slot>
    <x-slot name="excerpt">
      Got a question, suggestion, or just want to say hi? Drop us a message! We&apos;d love to hear from you and help
      you get
      the most out of {{ config('app.name', 'Laravel') }}.
    </x-slot>
  </x-landing.hero>

  <x-landing.location />

  <x-landing.statistic />
</x-landing-layout>
