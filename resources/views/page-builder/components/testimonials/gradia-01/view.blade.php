<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-5 max-w-2xl mx-auto text-center text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead mb-16 max-w-md mx-auto text-center text-(--b-text)">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap -m-5">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:w-1/3 p-5">
        <div class="h-full p-0.5 transform hover:-translate-y-3 transition ease-out duration-1000">
          <div class="pb-card h-full px-7 py-8 bg-(--b-background)">@include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'mb-8 size-12'])
            <p class="pb-quote mb-8 text-(--b-heading)">{{ $item['quote'] }}</p>
            <h3 class="pb-heading mb-1.5 text-(--b-heading)">{{ $item['name'] }}</h3>
            <p class="text-sm text-(--b-text)">{{ $item['role'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
