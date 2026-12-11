<div class="relative overflow-x-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    <div class="flex flex-wrap">
      <div class="w-full lg:w-2/5">
        <div class="max-w-sm">
          <h2 class="mb-12 text-5xl text-(--b-heading) font-bold font-heading">{{ $data['title'] }}</h2>
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn mb-12 lg:mb-0 inline-block font-bold font-heading py-4 px-8 uppercase'])
        </div>
      </div>
      @if ($elements['images'] && filled($data['images']))
      <div class="w-full lg:w-3/5 bg-(--b-accent)/30">
        <div class="flex relative">
          @foreach ($data['images'] as $item)
          @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-1/2 lg:w-80 h-96 object-cover', 'placeholderClass' => 'w-1/2 lg:w-80 h-96 object-cover'])
          @endforeach
          </div>
      </div>
      @endif
    </div>
  </div>
</div>
