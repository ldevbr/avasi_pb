<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/2 px-4">
        <div class="max-w-md lg:max-w-xl py-8 mx-auto">
          @if ($elements['badge'] && filled($data['badge']))
          <div class="text-sm mb-2 font-semibold text-(--b-heading) uppercase">{{ $data['badge'] }}</div>
          @endif
          <h1 class="font-heading text-3xl sm:text-4xl mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="max-w-md text-lg leading-8 mb-12">{{ $data['subtitle'] }}</p>
          @endif
          <div class="sm:flex items-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full sm:w-auto py-4 px-6 mb-4 sm:mb-0 sm:mr-4 text-center font-heading font-medium text-base border'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block w-full sm:w-auto py-4 px-6 text-center font-heading font-medium text-base border'])
            @endif
          </div>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block mx-auto w-full', 'placeholderClass' => 'block mx-auto w-full aspect-[4/3]'])
      </div>
      @endif
    </div>
  </div>
</div>
