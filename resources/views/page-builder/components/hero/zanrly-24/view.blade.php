<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="mb-8 p-8 bg-(--b-background) border border-(--b-text)/20 rounded-3xl">
      <div class="flex flex-wrap lg:items-center -m-8">
        <div class="w-full md:w-1/2 p-8">
          <div class="md:max-w-lg mx-auto">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="inline-block mb-3 text-sm text-(--b-accent) font-bold uppercase tracking-widest">{{ $data['badge'] }}</span>
            @endif
            <h1 class="font-heading mb-4 text-5xl text-(--b-heading) font-black tracking-tight">{{ $data['title'] }}</h1>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="mb-6 text-xl text-(--b-text) font-bold">{{ $data['subtitle'] }}</p>
            @endif
            <div class="flex flex-wrap -m-2">
              <div class="w-full md:w-auto p-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn block w-full px-4 py-2.5 text-sm text-center font-bold'])</div>
              @if ($elements['secondary_button'])
              <div class="w-full md:w-auto p-2">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary block w-full px-4 py-2.5 text-sm text-center font-bold'])</div>
              @endif
            </div>
          </div>
        </div>
        @if ($elements['image'])
        <div class="w-full md:w-1/2 p-8">
          <div class="mx-auto md:mr-0 bg-(--b-heading) overflow-hidden rounded-3xl text-(--b-background)">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto w-full', 'placeholderClass' => 'mx-auto w-full aspect-[4/3]'])
          </div>
        </div>
        @endif
      </div>
    </div>
    @if ($elements['logos'] && filled($data['logos']))
    <div class="px-8 py-11 bg-(--b-background) border border-(--b-text)/20 rounded-3xl">
      <div class="flex flex-wrap justify-center sm:justify-around -m-2">
        @foreach ($data['logos'] as $item)
        <div class="w-full sm:w-auto p-2">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'mx-auto', 'placeholderClass' => 'mx-auto h-8 w-28'])
        </div>
        @endforeach
        </div>
    </div>
    @endif
  </div>
</div>
