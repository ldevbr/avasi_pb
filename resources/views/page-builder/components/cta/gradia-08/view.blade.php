<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -m-6">
      <div class="w-full md:w-1/2 p-6">
        <div class="md:max-w-xl">
          <h2 class="mb-6 font-heading font-bold text-8xl sm:text-9xl md:text-9xl text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-8 text-base text-(--b-heading)">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary mb-8 font-heading py-4 px-6 block w-full md:w-auto text-lg font-bold'])
          @if ($elements['note'] && filled($data['note']))
          <div class="flex flex-wrap -m-1.5">
            <p class="p-1.5 text-(--b-heading)">{{ $data['note'] }}</p>
          </div>
          @endif
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-6 pb-0">@include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto w-full', 'placeholderClass' => 'mx-auto w-full aspect-[4/3]'])</div>
      @endif
    </div>
  </div>
</div>
