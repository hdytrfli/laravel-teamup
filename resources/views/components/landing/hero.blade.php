@props([
    'badge' => config('app.name', 'Laravel'),
    'image' => asset('images/hero.jpg'),
    'title' => config('app.name', 'Laravel'),
    'excerpt' => config('app.name', 'Laravel') . ' is more than just an app it\'s a growing community of players, learners, and sports lovers. We combine expert knowledge with practical advice to make sports more accessible to all.',
])

<main id="hero" class="relative h-screen">
  <img src="{{ $image }}" alt="Hero Image" class="absolute inset-0 object-cover size-full">
  <div class="absolute inset-0 bg-gradient-to-b from-50% from-black/0 to-black/50"></div>
  <div class="container relative grid h-full text-zinc-50">
    <x-landing.navbar />
  </div>

  <div class="absolute w-full bottom-16">
    <div class="container grid items-end gap-10 xl:grid-cols-3 text-zinc-50">
      <div class="flex flex-col items-start gap-4 xl:col-span-2">
        <a href="{{ route('services') }}">
          <x-ui.button variant="glass">
            <span>{{ $badge }}</span>
          </x-ui.button>
        </a>

        <h1 class="text-6xl font-heading xl:text-8xl">
          {{ $title }}
        </h1>
      </div>

      <div class="flex flex-col items-start gap-2">
        <div class="p-2 rounded-full bg-glass">
          <div class="flex items-center">
            <x-ui.avatar name="Adam Smith" />
            <x-ui.avatar name="Brenda Lee" class="-ml-2" />
            <x-ui.avatar name="Charlie Brown" class="-ml-2" />
          </div>
        </div>

        <p class="px-2">
          {{ $excerpt }}
        </p>
      </div>
    </div>
  </div>
</main>
