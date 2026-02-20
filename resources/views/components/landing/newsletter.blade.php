<section class="relative p-4 text-white bg-pattern rounded-3xl">
  <div class="grid items-end gap-6 xl:grid-cols-4">

    <div class="overflow-hidden aspect-square rounded-2xl">
      <img src="{{ asset('images/person.jpg') }}" alt="Newsletter" class="object-cover size-full">
    </div>

    <div class="absolute top-0 right-0 m-8">
      <a href="{{ route('dashboard') }}">
        <x-ui.button variant="secondary">
          <span>Dashboard</span>
          <i data-lucide="arrow-up-right"></i>
        </x-ui.button>
      </a>
    </div>

    <div class="flex flex-col items-start gap-4 p-8 xl:col-span-3">
      <h1 class="text-6xl font-heading">
        Get the Latest Updates, Special Offers,
        and Exclusive Event Invitations!
      </h1>

      <div class="relative w-full max-w-md">
        <input type="email" class="w-full px-6 py-3 text-sm rounded-full bg-glass placeholder:text-zinc-50"
          placeholder="Enter your email" />
        <button type="submit"
          class="absolute flex items-center justify-center transform -translate-y-1/2 rounded-full size-10 bg-primary-500 right-1 top-1/2">
          <i data-lucide="send-horizontal"></i>
        </button>
        </input>
      </div>
    </div>
  </div>
</section>
