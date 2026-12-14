<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="px-16 rounded-2xl">
      <div class="flex flex-wrap items-center -m-6 pb-16">
        <div class="w-auto lg:w-1/2 p-6">
          <div class="lg:max-w-md">
            <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="pb-lead mb-10 text-(--b-text)">{{ $data['subtitle'] }}</p>
            @endif
            <div class="flex flex-wrap -m-1.5">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <div class="w-full lg:w-auto p-1.5">
                <div class="pb-card group relative font-heading px-6 py-4 w-full lg:w-auto uppercase text-(--b-background) text-xs font-semibold bg-(--b-heading) overflow-hidden">
                  <p class="relative z-10">{{ $data['extra_text'] }}</p>
                </div>
              </div>
              @endif
              <div class="w-full lg:w-auto p-1.5">
                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full lg:w-auto'])
              </div>
            </div>
          </div>
        </div>
        @if ($elements['image'])
        <div class="w-auto lg:w-1/2 p-6">@include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto transform hover:-translate-x-24 transition ease-in-out duration-500 w-full aspect-[4/3] max-h-[40rem]'])</div>
        @endif
      </div>
      <ul class="flex flex-wrap w-full border-t border-(--b-text)/30">
        @foreach ($data['benefits'] as $item)
        <li class="p-3.5 lg:p-7 flex items-center font-heading font-semibold text-lg text-(--b-heading)">
          <p class="pb-heading">{{ $item['title'] }}</p>
        </li>
        @endforeach
        </ul>
    </div>
  </div>
</div>
