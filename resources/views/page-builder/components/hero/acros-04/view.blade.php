<div class="overflow-x-clip">
  <div class="relative bg-cover bg-no-repeat bg-center">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    @if ($elements['images'] && filled($data['images']))
    @foreach ($data['images'] as $item)
    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'hidden xl:block absolute top-0 right-0 h-full w-1/2 object-cover', 'placeholderClass' => 'hidden xl:block absolute top-0 right-0 h-full w-1/2 object-cover'])
    @endforeach
    @endif
    <div class="relative container px-4 mx-auto">
      <div class="w-full xl:w-1/2 px-4 pt-20 pb-14">
        <div class="max-w-md xl:max-w-lg mx-auto xl:mx-0">
          @if ($elements['badge'] && filled($data['badge']))
          <div class="text-sm mb-2 font-semibold text-(--b-heading) uppercase">{{ $data['badge'] }}</div>
          @endif
          <h1 class="font-heading text-4xl xl:text-5xl text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-lg leading-8 text-(--b-heading) mb-10">{{ $data['subtitle'] }}</p>
          @endif
          <div class="sm:flex items-center mb-18">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full sm:w-auto py-4 px-6 mb-4 sm:mb-0 sm:mr-4 text-center font-heading font-medium text-base border'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block w-full sm:w-auto py-4 px-6 text-center font-heading font-medium text-base border'])
            @endif
          </div>
          @if ($elements['logos'] && filled($data['logos']))
          <div class="flex flex-wrap items-center">
            @foreach ($data['logos'] as $item)
            <div class="w-full sm:w-auto mb-6 sm:mb-0 sm:mr-10">
              @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block mx-auto opacity-30', 'placeholderClass' => 'block mx-auto opacity-30 h-8 w-28'])
            </div>
            @endforeach
            </div>
          @endif
        </div>
      </div>
    </div>
    </div>
</div>
