<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    <div class="px-6 md:p-20 border-3 border-(--b-accent) shadow-md rounded-2xl">
      <div class="flex flex-wrap -mx-4 items-center">
        <div class="w-full lg:w-3/5 px-4 mb-8 lg:mb-0">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="text-lg font-extrabold text-(--b-accent) mb-4">{{ $data['badge'] }}</span>
          @endif
          <h1 class="text-3xl md:text-4xl font-extrabold font-heading mt-4 mb-4 text-(--b-heading)">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-xl font-extrabold leading-8">{{ $data['subtitle'] }}</p>
          @endif
        </div>
        <div class="w-full lg:w-2/5 px-4">
          <div class="flex flex-wrap items-center lg:justify-end">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full 2xl:w-auto py-4 px-6 mb-4 2xl:mb-0 2xl:mr-4 text-center leading-6 text-lg font-extrabold border-3 shadow-sm'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block w-full 2xl:w-auto py-4 px-6 text-center leading-6 text-lg font-extrabold border-3 shadow-sm'])
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
