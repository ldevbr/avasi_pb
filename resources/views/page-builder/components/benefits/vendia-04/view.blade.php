<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
        <div class="max-w-sm mx-auto text-center">
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block mx-auto w-full', 'placeholderClass' => 'block mx-auto w-full aspect-[4/3]'])
          @endif
          <h4 class="text-2xl font-bold text-(--b-heading) mt-8 mb-4">{{ $data['title'] }}</h4>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
        <div class="max-w-sm mx-auto text-center">
          @if ($elements['image_2'])
          @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'block mx-auto w-full', 'placeholderClass' => 'block mx-auto w-full aspect-[4/3]'])
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h4 class="text-2xl font-bold text-(--b-heading) mt-8 mb-4">{{ $data['extra_text'] }}</h4>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <p class="text-(--b-text)">{{ $data['extra_text_2'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/3 px-4">
        <div class="max-w-sm mx-auto text-center">
          @if ($elements['image_3'])
          @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'block mx-auto w-full', 'placeholderClass' => 'block mx-auto w-full aspect-[4/3]'])
          @endif
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <h4 class="text-2xl font-bold text-(--b-heading) mt-8 mb-4">{{ $data['extra_text_3'] }}</h4>
          @endif
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <p class="text-(--b-text)">{{ $data['extra_text_4'] }}</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
