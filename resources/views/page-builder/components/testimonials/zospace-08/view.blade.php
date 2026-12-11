<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-10">
      <div class="w-full lg:w-1/2 px-10 pb-16 lg:border-b lg:border-r border-(--b-text)/20">
        <div class="flex flex-wrap">
          @if ($elements['image'])
          <div class="w-full lg:w-1/3 mb-8 lg:mb-0">
            <div class="relative w-28 h-28 mr-10">
              @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full h-full rounded-full object-cover object-top', 'placeholderClass' => 'w-full h-full rounded-full object-cover object-top'])
            </div>
          </div>
          @endif
          <div class="w-full lg:w-2/3">
            <h3 class="mb-4 text-2xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h3>
            @foreach ($data['testimonials'] as $item)
            <p class="mb-8 text-lg">{{ $item['quote'] }}</p>
            @endforeach
            @if ($elements['images'] && filled($data['images']))
            <div class="flex mb-4">
              @foreach ($data['images'] as $item)
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mr-1 w-full', 'placeholderClass' => 'mr-1 w-full aspect-[4/3]'])
              @endforeach
              </div>
            @endif
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <h4 class="mb-1 text-3xl font-bold text-(--b-heading)">{{ $data['subtitle'] }}</h4>
            @endif
            </div>
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-10 pb-16 lg:border-b lg:border-(--b-text)/20">
        <div class="flex flex-wrap">
          @if ($elements['image_2'])
          <div class="w-full lg:w-1/3 mb-8 lg:mb-0">
            <div class="relative w-28 h-28 mr-10">
              @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'w-full h-full rounded-full object-cover object-top', 'placeholderClass' => 'w-full h-full rounded-full object-cover object-top'])
            </div>
          </div>
          @endif
          <div class="w-full lg:w-2/3">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h3 class="mb-4 text-2xl font-bold font-heading text-(--b-heading)">{{ $data['extra_text'] }}</h3>
            @endif
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <p class="mb-8 text-lg">{{ $item['text'] }}</p>
            @endforeach
            @endif
            @if ($elements['images_2'] && filled($data['images_2']))
            <div class="flex mb-4">
              @foreach ($data['images_2'] as $item)
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mr-1 w-full', 'placeholderClass' => 'mr-1 w-full aspect-[4/3]'])
              @endforeach
              </div>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <h4 class="mb-1 text-3xl font-bold text-(--b-heading)">{{ $data['extra_text_2'] }}</h4>
            @endif
            </div>
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-10 lg:pt-16 lg:border-r lg:border-(--b-text)/20">
        <div class="flex flex-wrap">
          @if ($elements['image_3'])
          <div class="w-full lg:w-1/3 mb-8 lg:mb-0">
            <div class="relative w-28 h-28 mr-10">
              @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'w-full h-full rounded-full object-cover object-top', 'placeholderClass' => 'w-full h-full rounded-full object-cover object-top'])
            </div>
          </div>
          @endif
          <div class="w-full lg:w-2/3">
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <h3 class="mb-4 text-2xl font-bold font-heading text-(--b-heading)">{{ $data['extra_text_3'] }}</h3>
            @endif
            @if ($elements['items_2'] && filled($data['items_2']))
            @foreach ($data['items_2'] as $item)
            <p class="mb-8 text-lg">{{ $item['text'] }}</p>
            @endforeach
            @endif
            @if ($elements['images_3'] && filled($data['images_3']))
            <div class="flex mb-4">
              @foreach ($data['images_3'] as $item)
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mr-1 w-full', 'placeholderClass' => 'mr-1 w-full aspect-[4/3]'])
              @endforeach
              </div>
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <h4 class="mb-1 text-3xl font-bold text-(--b-heading)">{{ $data['extra_text_4'] }}</h4>
            @endif
            </div>
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-10 pt-16">
        <div class="flex flex-wrap">
          @if ($elements['image_4'])
          <div class="w-full lg:w-1/3 mb-8 lg:mb-0">
            <div class="relative w-28 h-28 mr-10">
              @include('page-builder.partials.image', ['image' => $data['image_4'], 'class' => 'w-full h-full rounded-full object-cover object-top', 'placeholderClass' => 'w-full h-full rounded-full object-cover object-top'])
            </div>
          </div>
          @endif
          <div class="w-full lg:w-2/3">
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <h3 class="mb-4 text-2xl font-bold font-heading text-(--b-heading)">{{ $data['extra_text_5'] }}</h3>
            @endif
            @if ($elements['items_3'] && filled($data['items_3']))
            @foreach ($data['items_3'] as $item)
            <p class="mb-8 text-lg">{{ $item['text'] }}</p>
            @endforeach
            @endif
            @if ($elements['images_4'] && filled($data['images_4']))
            <div class="flex mb-4">
              @foreach ($data['images_4'] as $item)
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mr-1 w-full', 'placeholderClass' => 'mr-1 w-full aspect-[4/3]'])
              @endforeach
              </div>
            @endif
            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
            <h4 class="mb-1 text-3xl font-bold text-(--b-heading)">{{ $data['extra_text_6'] }}</h4>
            @endif
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
