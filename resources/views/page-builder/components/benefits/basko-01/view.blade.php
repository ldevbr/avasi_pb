<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -m-8">
      <div class="w-full md:w-1/3 p-8">
        <div class="max-w-xs mx-auto text-center">
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto mb-9 w-full', 'placeholderClass' => 'mx-auto mb-9 w-full aspect-[4/3]'])
          @endif
          <h3 class="mb-4 text-xl font-semibold tracking-tight text-(--b-heading)">{{ $data['title'] }}</h3>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-8 tracking-tight">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'font-semibold text-(--b-accent) hover:text-(--b-accent) tracking-tight transition duration-200'])
        </div>
      </div>
      <div class="w-full md:w-1/3 p-8">
        <div class="max-w-xs mx-auto text-center">
          @if ($elements['image_2'])
          @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'mx-auto mb-9 w-full', 'placeholderClass' => 'mx-auto mb-9 w-full aspect-[4/3]'])
          @endif
          @if ($elements['note'] && filled($data['note']))
          <h3 class="mb-4 text-xl font-semibold tracking-tight text-(--b-heading)">{{ $data['note'] }}</h3>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="mb-8 tracking-tight">{{ $data['extra_text'] }}</p>
          @endif
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'font-semibold text-(--b-accent) hover:text-(--b-accent) tracking-tight transition duration-200'])
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/3 p-8">
        <div class="max-w-xs mx-auto text-center">
          @if ($elements['image_3'])
          @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'mx-auto mb-9 w-full', 'placeholderClass' => 'mx-auto mb-9 w-full aspect-[4/3]'])
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <h3 class="mb-4 text-xl font-semibold tracking-tight text-(--b-heading)">{{ $data['extra_text_2'] }}</h3>
          @endif
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <p class="mb-8 tracking-tight">{{ $data['extra_text_3'] }}</p>
          @endif
          @if ($elements['link'])
          @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'font-semibold text-(--b-accent) hover:text-(--b-accent) tracking-tight transition duration-200'])
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
