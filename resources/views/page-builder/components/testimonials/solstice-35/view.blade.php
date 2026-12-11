<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="border border-(--b-accent)/30 rounded-3xl p-8 lg:p-16 relative">
      <div class="lg:max-w-md xl:max-w-2xl">
        <h1 class="text-(--b-heading) text-3xl lg:text-4xl font-semibold mb-16 max-w-lg">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <h1 class="hidden text-(--b-heading) text-3xl lg:text-4xl font-semibold mb-16 max-w-lg">{{ $data['subtitle'] }}</h1>
        @endif
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <h1 class="hidden text-(--b-heading) text-3xl lg:text-4xl font-semibold mb-16 max-w-lg">{{ $data['extra_text'] }}</h1>
        @endif
        <div class="flex items-center justify-between flex-wrap gap-4">
          @if ($elements['items'] && filled($data['items']))
          @foreach ($data['items'] as $item)
          <div>
            <h2 class="text-(--b-heading) text-lg font-semibold mb-1">{{ $item['title'] }}</h2>
            <p class="text-(--b-accent)">{{ $item['text'] }}</p>
          </div>
          @endforeach
          @endif
          <div class="flex items-center gap-3">
            <span class="text-(--b-accent) hover:text-(--b-heading) transition duration-200">
              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewbox="0 0 10 10" fill="none"><circle cx="5" cy="5" r="5" fill="currentColor"></circle></svg>
            </span>
            <span class="text-(--b-heading)">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="7.5" fill="currentColor" stroke="currentColor"></circle><circle cx="8" cy="8" r="5" fill="currentColor"></circle></svg>
            </span>
            <span class="text-(--b-accent) hover:text-(--b-heading) transition duration-200">
              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewbox="0 0 10 10" fill="none"><circle cx="5" cy="5" r="5" fill="currentColor"></circle></svg>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
