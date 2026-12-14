<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="px-6 md:px-12 lg:px-20 from-(--b-accent) via-(--b-accent) to-(--b-accent)">
      <div class="flex flex-wrap -mx-4 items-center">
        <div class="w-full lg:w-1/2 xl:w-3/5 mb-8 lg:mb-0 px-4">
          <div>
            <h3 class="pb-title mb-4 text-(--b-heading)">{{ $data['title'] }}</h3>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="pb-lead max-w-xl">{{ $data['subtitle'] }}</p>
            @endif
          </div>
        </div>
        <div class="w-full lg:w-1/2 xl:w-2/5 px-4">
          <div class="flex flex-col lg:flex-row flex-wrap lg:items-center lg:justify-end">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary mb-3 lg:mb-0 lg:mr-4'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary'])
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
