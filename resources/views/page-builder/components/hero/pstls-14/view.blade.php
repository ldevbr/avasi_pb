<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative flex">
    <div class="mx-auto w-full xl:w-11/12">
      <div class="pb-container relative">
        <div class="flex flex-wrap lg:justify-between">
          <div class="relative hidden lg:flex items-center top-0 left-0 -ml-24 pr-32 w-full lg:w-auto">
            <div class="absolute flex">
              @if ($elements['link'])
              @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link mr-14'])
              @endif
              @if ($elements['link_2'])
              @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link mr-14'])
              @endif
              @if ($elements['link_3'])
              @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-link'])
              @endif
            </div>
          </div>
          <div class="w-full lg:w-5/12 mb-6">
            <div class="flex flex-col items-center">
              @if ($elements['image'])
              <div class="mb-9">@include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])</div>
              @endif
              <ul class="flex justify-center items-center">
                <li class="mr-3">
                <li class="mr-3">
                <li class="mr-3">
                <li>
              </ul>
            </div>
          </div>
          <div class="w-full lg:w-5/12 flex items-center">
            <div class="overflow-hidden">
            <h1 class="pb-display mb-12 text-(--b-heading)">{{ $data['title'] }}</h1>
                @if ($elements['items'] && filled($data['items']))
                <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['items'] as $item)
                <div class="shrink-0 w-full p-3 snap-start">
                    <div class="max-w-lg mx-auto">
                      <h1 class="pb-heading mb-6 text-(--b-heading)">{{ $item['title'] }}</h1>
                      <p class="md:max-w-md xl:max-w-sm mb-6 text-(--b-heading)">{{ $item['text'] }}</p>
                      <div class="ml-auto">@include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary w-full md:w-auto'])</div>
                    </div>
                </div>
                @endforeach
                </div>
                @endif
        </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
