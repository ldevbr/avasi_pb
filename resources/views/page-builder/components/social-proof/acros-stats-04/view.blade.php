<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full sm:w-1/2 lg:w-1/4 px-4 mb-12 lg:mb-0">
        @if ($elements['image'])
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block mb-8 w-full', 'placeholderClass' => 'block mb-8 w-full aspect-[4/3]'])
        @endif
        <h4 class="font-heading text-2xl mb-2 text-(--b-heading)">{{ $data['title'] }}</h4>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <span class="text-sm">{{ $data['subtitle'] }}</span>
        @endif
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/4 px-4 mb-12 lg:mb-0">
        @if ($elements['image_2'])
        @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'block mb-8 w-full', 'placeholderClass' => 'block mb-8 w-full aspect-[4/3]'])
        @endif
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <h4 class="font-heading text-2xl mb-2 text-(--b-heading)">{{ $data['extra_text'] }}</h4>
        @endif
        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
        <span class="text-sm">{{ $data['extra_text_2'] }}</span>
        @endif
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/4 px-4 mb-12 sm:mb-0">
        @if ($elements['image_3'])
        @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'block mb-8 w-full', 'placeholderClass' => 'block mb-8 w-full aspect-[4/3]'])
        @endif
        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
        <h4 class="font-heading text-2xl mb-2 text-(--b-heading)">{{ $data['extra_text_3'] }}</h4>
        @endif
        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
        <span class="text-sm">{{ $data['extra_text_4'] }}</span>
        @endif
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/4 px-4">
        @if ($elements['image_4'])
        @include('page-builder.partials.image', ['image' => $data['image_4'], 'class' => 'block mb-8 w-full', 'placeholderClass' => 'block mb-8 w-full aspect-[4/3]'])
        @endif
        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
        <h4 class="font-heading text-2xl mb-2 text-(--b-heading)">{{ $data['extra_text_5'] }}</h4>
        @endif
        @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
        <span class="text-sm">{{ $data['extra_text_6'] }}</span>
        @endif
      </div>
    </div>
  </div>
</div>
