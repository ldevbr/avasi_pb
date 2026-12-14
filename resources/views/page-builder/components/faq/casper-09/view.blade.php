<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    @if ($elements['images'] && filled($data['images']))
    @foreach ($data['images'] as $item)
    @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'hidden md:block absolute top-0 right-0 w-32 mt-24 xl:mt-0 -mr-8 xl:-mr-24 z-10 h-full aspect-[4/3] max-h-[40rem]'])
    @endforeach
    @endif
    <div class="relative text-center mb-20">
      <h2 class="pb-title text-(--b-heading) mb-8">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="relative max-w-sm mx-auto md:max-w-none">
      <div class="flex flex-wrap -mx-4 -mb-8">
        @foreach ($data['questions'] as $item)
        <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-8">
          <div class="relative p-9 rounded-3xl overflow-hidden">
            <div class="relative">
              <h4 class="pb-heading text-(--b-heading) mb-4">{{ $item['question'] }}</h4>
              <p class="text-(--b-heading) mb-4">{{ $item['answer'] }}</p>
              @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary group bg-transparent'])
            </div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
