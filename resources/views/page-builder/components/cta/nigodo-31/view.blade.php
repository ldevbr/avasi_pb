<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="flex flex-wrap -mx-4 items-center">
      <div class="w-full lg:w-1/2 px-4 mb-20 lg:mb-0">
        <h1 class="pb-title max-w-lg xl:max-w-none mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['items'] && filled($data['items']))
        <div class="mb-8">
          @foreach ($data['items'] as $item)
          <div class="flex mb-4 items-center">
            <span>{{ $item['text'] }}</span>
          </div>
          @endforeach
          </div>
        @endif
        <div class="flex flex-wrap items-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full md:w-auto mb-4 md:mb-0 md:mr-4 shadow-sm'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full md:w-auto shadow-sm'])
          @endif
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block mx-auto w-full h-156 border-3 border-(--b-accent) shadow-lg pb-media'])
      </div>
      @endif
    </div>
  </div>
</div>
