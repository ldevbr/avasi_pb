<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
    @endif
    <h1 class="pb-title mt-3 mb-3 text-(--b-heading)">{{ $data['title'] }}</h1>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead mb-16">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap -mx-2 -mb-8">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-8">
        <div class="pb-card h-full max-w-md mx-auto py-10 px-6 md:px-10 bg-(--b-background) border-3 border-(--b-accent) shadow-md">
          <div class="h-full flex flex-col">
            <h3 class="pb-quote mb-auto text-(--b-heading)">{{ $item['quote'] }}</h3>
            <h4 class="pb-heading mt-10 text-(--b-heading)">{{ $item['name'] }}</h4>
            <span class="text-(--b-text)">{{ $item['role'] }}</span>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
