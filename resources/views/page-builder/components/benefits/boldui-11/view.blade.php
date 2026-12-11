<div class="overflow-hidden overflow-x-clip">
  <div class="relative container mx-auto px-4">
    <div class="relative flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 px-4 mb-10 lg:mb-0">
        <div class="max-w-xs mx-auto md:px-8 text-center">
          <h3 class="mb-6 text-2xl text-(--b-heading) font-heading">{{ $data['title'] }}</h3>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-10 text-lg text-(--b-text) text-justify">{{ $data['subtitle'] }}</p>
          @endif
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full h-80 rounded-b-full', 'placeholderClass' => 'w-full h-80 rounded-b-full'])
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/3 px-4 mb-10 lg:mb-0">
        <div class="max-w-xs mx-auto md:px-8 text-center">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h3 class="mb-6 text-2xl text-(--b-heading) font-heading">{{ $data['extra_text'] }}</h3>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <p class="mb-10 text-lg text-(--b-text) text-justify">{{ $data['extra_text_2'] }}</p>
          @endif
          @if ($elements['image_2'])
          @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'w-full h-80 rounded-b-full', 'placeholderClass' => 'w-full h-80 rounded-b-full'])
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/3 px-4">
        <div class="max-w-xs mx-auto md:px-8 text-center">
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <h3 class="mb-6 text-2xl text-(--b-heading) font-heading">{{ $data['extra_text_3'] }}</h3>
          @endif
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <p class="mb-10 text-lg text-(--b-text) text-justify">{{ $data['extra_text_4'] }}</p>
          @endif
          @if ($elements['image_3'])
          @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'w-full h-80 rounded-b-full', 'placeholderClass' => 'w-full h-80 rounded-b-full'])
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
