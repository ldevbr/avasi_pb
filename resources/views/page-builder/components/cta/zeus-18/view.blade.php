<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="relative container mx-auto">
      <div class="relative p-6 lg:p-16 bg-(--b-accent)/10 rounded-xl">
        @if ($elements['image'])
        <div class="hidden lg:block absolute bottom-0 right-0">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full h-full ml-auto', 'placeholderClass' => 'w-full h-full ml-auto'])
        </div>
        @endif
        <div class="relative flex flex-wrap items-center -mx-4">
          <div class="relative w-full lg:w-1/2 px-4">
            <ul class="flex flex-wrap mb-6 lg:mb-10">
              @if ($elements['link'])
              <li class="w-1/2 md:w-auto">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary inline-block px-8 py-4 text-sm font-semibold shadow-sm'])</li>
              @endif
              @if ($elements['link_2'])
              <li class="w-1/2 md:w-auto">@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'inline-block px-8 py-4 text-sm font-semibold text-(--b-text) rounded-sm'])</li>
              @endif
              @if ($elements['link_3'])
              <li class="w-1/2 md:w-auto">@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'inline-block px-8 py-4 text-sm font-semibold text-(--b-text) rounded-sm'])</li>
              @endif
              @if ($elements['link_4'])
              <li class="w-1/2 md:w-auto">@include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'inline-block px-8 py-4 text-sm font-semibold text-(--b-text) rounded-sm'])</li>
              @endif
            </ul>
            <div class="max-w-md">
              <h2 class="mb-4 lg:mb-10 text-4xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <p class="mb-6 lg:mb-10 text-(--b-text) leading-loose">{{ $data['extra_text'] }}</p>
              @endif
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-12 py-4 mb-10 lg:mb-0 text-sm font-medium leading-normal'])
            </div>
          </div>
          @if ($elements['image_2'])
          <div class="relative w-full lg:w-1/2 px-4">
            @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'rounded-xl w-full', 'placeholderClass' => 'rounded-xl w-full aspect-[4/3]'])
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
