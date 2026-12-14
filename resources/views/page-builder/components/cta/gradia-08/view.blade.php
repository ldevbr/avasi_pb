<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-6">
      <div class="w-full md:w-1/2 p-6">
        <div class="md:max-w-xl">
          <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead mb-8 text-(--b-heading)">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary mb-8 w-full md:w-auto'])
          @if ($elements['note'] && filled($data['note']))
          <div class="flex flex-wrap -m-1.5">
            <p class="p-1.5 text-(--b-heading)">{{ $data['note'] }}</p>
          </div>
          @endif
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-6 pb-0">@include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto w-full aspect-[4/3] max-h-[40rem]'])</div>
      @endif
    </div>
  </div>
</div>
