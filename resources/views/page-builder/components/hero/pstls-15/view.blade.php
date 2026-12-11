<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative z-10">
    <div class="flex flex-wrap -mx-4 mb-20 items-center">
      <div class="w-full lg:w-1/2 xl:w-2/3 px-4 mb-8 lg:mb-0">
        <h1 class="text-5xl lg:text-6xl font-heading mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block w-full md:w-auto text-center px-8 py-3 font-bold'])
      </div>
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <div class="w-full lg:w-1/2 xl:w-1/3 px-4">
        <p class="leading-8 max-w-sm">{{ $data['extra_text'] }}</p>
      </div>
      @endif
    </div>
    <div>
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-full mb-10', 'placeholderClass' => 'block w-full mb-10 aspect-[4/3]'])
      @endif
      @if ($elements['items'] && filled($data['items']))
      <div class="flex justify-center">
        @foreach ($data['items'] as $item)
        <h5 class="text-xl font-heading text-(--b-heading)">{{ $item['text'] }}</h5>
        @endforeach
        @if ($elements['image_2'])
        @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'mx-5 w-full', 'placeholderClass' => 'mx-5 w-full aspect-[4/3]'])
        @endif
        </div>
      @endif
    </div>
  </div>
</div>
