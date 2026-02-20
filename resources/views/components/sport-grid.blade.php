@props([
    'sports' => [],
])

@php
  use Illuminate\Support\Str;
@endphp

<section class="flex items-center min-h-screen py-20 bg-white rounded-3xl">
  <div class="container grid gap-12">
    <div class="flex items-center justify-between">
      <h2 class="text-4xl font-medium font-heading">Master the Basics</h2>
      <a href={{ route('services') }} class="text-sm font-medium">
        <x-ui.button>
          <span>Explore</span>
          <i data-lucide="arrow-up-right"></i>
        </x-ui.button>
      </a>
    </div>

    <div class="grid gap-2 lg:grid-cols-2 xl:grid-cols-4" id="sports">
      @forelse ($sports as $sport)
        <div
          class="h-96 rounded-3xl overflow-hidden relative group {{ $loop->iteration === 2 || $loop->iteration === 4 ? 'xl:col-span-2' : '' }}">
          <img src="{{ $sport->image }}" alt="{{ $sport->title ?? $sport->name }}"
            class="absolute inset-0 object-cover w-full h-full">
          <div class="absolute inset-0 bg-gradient-to-b from-50% from-black/0 to-black/50"> </div>

          <span class="absolute top-0 left-0 px-6 py-2 m-4 font-medium border rounded-full bg-glass text-zinc-50">
            {{ $sport->title ?? $sport->name }}
          </span>

          <div class="absolute bottom-0 p-6">
            <div
              class="flex flex-col items-start gap-4 transition duration-500 border-transparent group-hover:p-6 group-hover:bg-glass rounded-2xl text-zinc-50">
              <span class="text-xl font-medium font-heading">{{ Str::limit($sport->description ?? '', 100) }}</span>
              <a href="{{ route('articles.show', $sport->id) }}" class="hidden group-hover:block">
                <x-ui.button variant="secondary">
                  <span>Read more</span>
                  <i data-lucide="arrow-up-right"></i>
                </x-ui.button>
              </a>
            </div>
          </div>
        </div>
      @empty
        <div class="py-10 text-center col-span-full">
          <p class="text-gray-500">No sports available at the moment.</p>
        </div>
      @endforelse
    </div>

    <div class="flex items-center justify-end">
      <p class="max-w-3xl text-zinc-500 text-end">
        Ready to dive into a new sport but don't know where to start? In this article, we break down the
        fundamentals, making it easy for beginners to step onto the field, court, or track with confidence
      </p>
    </div>
  </div>
</section>
