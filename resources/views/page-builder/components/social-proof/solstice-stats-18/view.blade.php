<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="border-t border-b border-(--b-accent)">
      <div class="max-w-2xl mx-auto bg-(--b-heading)/50 rounded-3xl py-16 px-4">
        @if ($elements['badge'] && filled($data['badge']))
        <h2 class="text-(--b-heading) text-2xl font-bold font-heading text-center mb-6">{{ $data['badge'] }}</h2>
        @endif
        <h1 class="text-(--b-accent) text-center text-5xl lg:text-7xl font-bold font-heading mb-6">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-(--b-heading) font-semibold text-center">{{ $data['subtitle'] }}</p>
        @endif
      </div>
    </div>
  </div>
</div>
