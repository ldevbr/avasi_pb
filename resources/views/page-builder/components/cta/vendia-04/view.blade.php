<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="px-6 md:px-12 lg:px-20 from-(--b-accent) via-(--b-accent) to-(--b-accent)">
      <div class="flex flex-wrap -mx-4 items-center">
        <div class="w-full lg:w-1/2 xl:w-3/5 mb-8 lg:mb-0 px-4">
          <div>
            <h3 class="font-heading text-4xl sm:text-5xl font-bold mb-4 text-(--b-heading)">{{ $data['title'] }}</h3>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="max-w-xl">{{ $data['subtitle'] }}</p>
            @endif
          </div>
        </div>
        <div class="w-full lg:w-1/2 xl:w-2/5 px-4">
          <div class="flex flex-col lg:flex-row flex-wrap lg:items-center lg:justify-end">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block h-14 px-8 py-4 mb-3 lg:mb-0 lg:mr-4 text-center font-bold'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block h-14 px-8 py-4 text-center font-bold border'])
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
