<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="pb-card border border-(--b-accent)/30 p-8 lg:p-16 relative">
      <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
        <div class="lg:max-w-md xl:max-w-2xl">
        @foreach ($data['testimonials'] as $item)
        <h1 class="pb-quote text-(--b-heading) mb-16 max-w-lg">{{ $item['quote'] }}</h1>
        @endforeach
        <div class="flex items-center justify-between flex-wrap gap-4">
          @if ($elements['items'] && filled($data['items']))
          @foreach ($data['items'] as $item)
          <div>
            <h2 class="pb-heading text-(--b-heading) mb-1">{{ $item['title'] }}</h2>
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
