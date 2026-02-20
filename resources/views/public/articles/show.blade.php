@php
  use Illuminate\Support\Str;
@endphp

<x-landing-layout>
  <x-landing.hero :image="$sport->image">
    <x-slot name="badge">
      {{ $sport->name }}
    </x-slot>
    <x-slot name="title">
      {{ $sport->description }}
    </x-slot>
  </x-landing.hero>

  <section class="container grid gap-12 py-20">
    <header class="space-y-2">
      <h2 class="text-4xl font-medium font-heading">Articles about {{ $sport->name }}</h2>
      <p class="max-w-3xl text-zinc-500">
        Explore detailed articles and guides about {{ $sport->name }} to enhance your knowledge and skills.
      </p>
    </header>

    @if ($sport->contents)
      <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
        @foreach ($sport->contents as $content)
          <div class="p-6 space-y-4 overflow-hidden bg-white border rounded-xl">
            <h3 class="text-lg font-medium font-heading">{{ $content->title }}</h3>
            <p class="text-zinc-500 line-clamp-3">{{ Str::limit($content->body, 100) }}</p>
            <div class="text-sm text-primary-600">
              <span>{{ $content->updated_at->format('M d, Y') }}</span>
            </div>
          </div>
        @endforeach
      </div>
    @else
      <div class="py-12 text-center">
        <h3 class="text-xl font-medium text-muted">No articles available yet</h3>
        <p class="mt-2 text-muted">Check back later for detailed articles about {{ $sport->name }}</p>
      </div>
    @endif
  </section>
</x-landing-layout>
