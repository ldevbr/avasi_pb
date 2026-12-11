<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4 -mb-6">
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-6">
        @if ($elements['image'])
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full h-64 lg:h-72 object-cover', 'placeholderClass' => 'w-full h-64 lg:h-72 object-cover'])
        @endif
        <div class="py-16 px-10 text-center bg-(--b-background)">
          <h3 class="mb-4 text-lg text-(--b-accent) font-bold uppercase font-heading">{{ $data['title'] }}</h3>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-base text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-6">
        @if ($elements['image_2'])
        @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'w-full h-64 lg:h-72 object-cover', 'placeholderClass' => 'w-full h-64 lg:h-72 object-cover'])
        @endif
        <div class="py-16 px-10 text-center bg-(--b-background)">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h3 class="mb-4 text-lg text-(--b-accent) font-bold uppercase font-heading">{{ $data['extra_text'] }}</h3>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <p class="text-base text-(--b-text)">{{ $data['extra_text_2'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-6">
        @if ($elements['image_3'])
        @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'w-full h-64 lg:h-72 object-cover', 'placeholderClass' => 'w-full h-64 lg:h-72 object-cover'])
        @endif
        <div class="py-16 px-10 text-center bg-(--b-background)">
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <h3 class="mb-4 text-lg text-(--b-accent) font-bold uppercase font-heading">{{ $data['extra_text_3'] }}</h3>
          @endif
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <p class="text-base text-(--b-text)">{{ $data['extra_text_4'] }}</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
