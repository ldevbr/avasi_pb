<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="pb-card mb-8 p-8 bg-(--b-background) border border-(--b-text)/20">
      <div class="flex flex-wrap lg:items-center -m-8">
        <div class="w-full md:w-1/2 p-8">
          <div class="md:max-w-lg mx-auto">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="pb-eyebrow inline-block mb-3 text-(--b-accent)">{{ $data['badge'] }}</span>
            @endif
            <h1 class="pb-display mb-4 text-(--b-heading)">{{ $data['title'] }}</h1>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="pb-lead mb-6 text-(--b-text)">{{ $data['subtitle'] }}</p>
            @endif
            <div class="flex flex-wrap -m-2">
              <div class="w-full md:w-auto p-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full'])</div>
              @if ($elements['secondary_button'])
              <div class="w-full md:w-auto p-2">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full'])</div>
              @endif
            </div>
          </div>
        </div>
        @if ($elements['image'])
        <div class="w-full md:w-1/2 p-8">
          <div class="pb-card mx-auto md:mr-0 bg-(--b-heading) overflow-hidden text-(--b-background)">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto w-full aspect-[4/3] max-h-[40rem]'])
          </div>
        </div>
        @endif
      </div>
    </div>
    @if ($elements['logos'] && filled($data['logos']))
    <div class="pb-card px-8 py-11 bg-(--b-background) border border-(--b-text)/20">
      <div class="flex flex-wrap justify-center sm:justify-around -m-2">
        @foreach ($data['logos'] as $item)
        <div class="w-full sm:w-auto p-2">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-10 w-32'])
        </div>
        @endforeach
        </div>
    </div>
    @endif
  </div>
</div>
