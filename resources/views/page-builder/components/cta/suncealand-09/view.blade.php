<div class="relative overflow-hidden overflow-x-clip">
  <div class="py-24 xl:py-52 relative">
    <div class="container px-4 mx-auto relative">
      <div class="max-w-3xl mx-auto text-center">
        <h2 class="font-heading text-6xl sm:text-7xl sm:text-9xl 2xl:text-9xl font-semibold mb-22 text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <span class="group relative inline-block h-16 w-full sm:w-48 bg-(--b-heading) rounded-sm text-(--b-background)">
          <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
            <div class="flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20 rounded-sm">
              <span class="text-base font-semibold uppercase">{{ $data['subtitle'] }}</span>
            </div>
          </div>
        </span>
        @endif
      </div>
    </div>
  </div>
  <div class="px-4 sm:px-20 pt-12">
    <div class="flex flex-wrap">
      <div class="w-full sm:w-1/2 lg:w-auto lg:mr-8 2xl:mr-40 mb-4 text-center sm:text-left">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'inline-block text-sm font-medium uppercase'])</div>
      @if ($elements['secondary_button'])
      <div class="w-full sm:w-1/2 lg:w-auto lg:mr-auto mb-4 text-center sm:text-left">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'inline-block text-sm font-medium uppercase'])</div>
      @endif
      @if ($elements['link'])
      <div class="w-full sm:w-1/2 lg:w-auto lg:mr-8 2xl:mr-40 mb-4 text-center sm:text-left">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block text-sm font-medium uppercase'])</div>
      @endif
      @if ($elements['link_2'])
      <div class="w-full sm:w-1/2 lg:w-auto mb-4 text-center sm:text-left">@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'inline-block text-sm font-medium uppercase'])</div>
      @endif
    </div>
  </div>
</div>
