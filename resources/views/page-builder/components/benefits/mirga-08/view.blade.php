<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="pb-container mb-16 md:mb-32 text-center">
      <h1 class="pb-title relative mb-16 text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -m-3 mb-16">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/2 xl:w-1/3 p-3">
        <div class="pb-card px-10 py-14 h-full bg-(--b-background)">
          <div class="flex flex-col justify-between h-full">
            <div class="w-full mb-8">
              <h4 class="pb-heading mb-8 text-(--b-heading)">{{ $item['title'] }}</h4>
              <p class="mb-6 text-(--b-text)">{{ $item['text'] }}</p>
              <p class="text-(--b-text)">{{ $item['extra_text'] }}</p>
            </div>
            <div class="w-full">
              @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary mb-10'])
              @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mx-auto w-full aspect-[4/3] max-h-[40rem]'])
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
    <div class="flex flex-wrap justify-center">
      <div class="w-auto">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])</div>
    </div>
  </div>
</div>
