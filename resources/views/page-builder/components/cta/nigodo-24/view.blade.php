<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="pb-card px-6 md:p-20 border-3 border-(--b-accent) shadow-md">
      <div class="flex flex-wrap -mx-4 items-center">
        <div class="w-full lg:w-3/5 px-4 mb-8 lg:mb-0">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow text-(--b-accent) mb-4">{{ $data['badge'] }}</span>
          @endif
          <h1 class="pb-title mt-4 mb-4 text-(--b-heading)">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead">{{ $data['subtitle'] }}</p>
          @endif
        </div>
        <div class="w-full lg:w-2/5 px-4">
          <div class="flex flex-wrap items-center lg:justify-end">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full 2xl:w-auto mb-4 2xl:mb-0 2xl:mr-4 shadow-sm'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full 2xl:w-auto shadow-sm'])
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
