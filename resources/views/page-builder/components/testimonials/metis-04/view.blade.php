<div class="bg-no-repeat overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-lg mx-auto mb-12 text-center">
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto w-full aspect-[4/3] max-h-[40rem]'])
      @endif
      <h2 class="pb-title my-2 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -mx-3 mb-6">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 px-3 mb-6">
        <div class="pb-card p-8 bg-(--b-background) shadow-sm">
          <div class="flex items-center mb-4">
            @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'h-16 w-16 rounded-full'])
            <div class="pl-4">
              <p class="pb-heading">{{ $item['name'] }}</p>
              <p class="text-(--b-accent)">{{ $item['role'] }}</p>
            </div>
          </div>
          <p class="pb-quote text-(--b-text)">{{ $item['quote'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
    <div class="text-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])</div>
  </div>
</div>
