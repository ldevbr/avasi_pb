<div class="relative overflow-hidden overflow-x-clip">
  <div>
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap xl:items-center -mx-4">
        <div class="w-full md:w-1/2 px-4 mb-16 md:mb-0">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="inline-block py-px px-2 mb-4 text-xs leading-5 text-(--b-button-text) bg-(--b-accent) uppercase rounded-full">{{ $data['badge'] }}</span>
          @endif
          <h1 class="mb-6 text-3xl md:text-5xl lg:text-6xl leading-tight font-bold tracking-tight text-(--b-heading)">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-8 text-lg md:text-xl text-(--b-text) font-medium">{{ $data['subtitle'] }}</p>
          @endif
          <div class="flex flex-wrap">
            <div class="w-full md:w-auto py-1 md:py-0 md:mr-4">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-5 px-7 w-full text-base md:text-lg leading-4 font-medium text-center border shadow-xs'])</div>
            @if ($elements['secondary_button'])
            <div class="w-full md:w-auto py-1 md:py-0">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block py-5 px-7 w-full text-base md:text-lg leading-4 font-medium text-center border shadow-xs'])</div>
            @endif
          </div>
        </div>
        @if ($elements['image'])
        <div class="w-full md:w-1/2 px-4">
          <div class="relative mx-auto md:mr-0">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'relative rounded-4xl w-full', 'placeholderClass' => 'relative rounded-4xl w-full aspect-[4/3]'])
          </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
