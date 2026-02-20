<section class="py-40 flex items-center bg-transparent rounded-3xl">
  <div class="container grid xl:grid-cols-4">
    <div class="hidden xl:block"></div>
    <div class="xl:col-span-3 flex flex-col gap-6 items-start">
      <h3 class="font-heading text-4xl font-medium">
        At {{ config('app.name', 'Laravel') }}, we blend passion for sports with smart digital guidance Our mission is to help everyone beginners
        and
        enthusiasts alike explore, learn, and grow in the world of sports. With curated tips, expert-led articles, and
        hands-on tutorial videos.
      </h3>

      <p class="text-zinc-500">
        we&apos;re here to support your journey from the first play to your best performance. Together, we&apos;re
        building
        a more active, confident, and connected sporting community.
      </p>

      <a href="{{ route('register') }}">
        <x-ui.button variant="accent">
          <span>Join the Community</span>
          <i data-lucide="arrow-up-right"></i>
        </x-ui.button>
      </a>
    </div>
  </div>
</section>
