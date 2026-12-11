<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 px-4 mb-12 lg:mb-0">
        <div class="h-full max-w-md mx-auto py-12 px-8 bg-(--b-background) border-3 border-(--b-accent) shadow-md rounded-2xl text-center">
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block mx-auto mb-4 w-full', 'placeholderClass' => 'block mx-auto mb-4 w-full aspect-[4/3]'])
          @endif
          <h4 class="text-2xl font-extrabold mb-6 text-(--b-heading)">{{ $data['title'] }}</h4>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-lg font-extrabold leading-7">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/3 px-4 mb-12 lg:mb-0">
        <div class="h-full max-w-md mx-auto py-12 px-8 bg-(--b-background) border-3 border-(--b-accent) shadow-md rounded-2xl text-center">
          @if ($elements['image_2'])
          @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'block mx-auto mb-4 w-full', 'placeholderClass' => 'block mx-auto mb-4 w-full aspect-[4/3]'])
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h4 class="text-2xl font-extrabold mb-6 text-(--b-heading)">{{ $data['extra_text'] }}</h4>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <p class="text-lg font-extrabold leading-7">{{ $data['extra_text_2'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/3 px-4">
        <div class="h-full max-w-md mx-auto py-12 px-8 bg-(--b-background) border-3 border-(--b-accent) shadow-md rounded-2xl text-center">
          @if ($elements['image_3'])
          @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'block mx-auto mb-4 w-full', 'placeholderClass' => 'block mx-auto mb-4 w-full aspect-[4/3]'])
          @endif
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <h4 class="text-2xl font-extrabold mb-6 text-(--b-heading)">{{ $data['extra_text_3'] }}</h4>
          @endif
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <p class="text-lg font-extrabold leading-7">{{ $data['extra_text_4'] }}</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
