<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="relative max-w-xl mx-auto mb-16 pb-16 text-center border-b border-(--b-text)/20">
      <h2 class="pb-title mb-8 md:mb-14 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex justify-center items-center mb-8">
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <span class="mr-6 text-(--b-heading)">{{ $data['extra_text'] }}</span>
      @endif
      <div class="flex p-2 border border-(--b-text)/20 rounded-full">
        <span class="inline-block w-10 h-8 bg-(--b-heading) rounded-full text-(--b-background)"></span>
        <span class="inline-block w-10 h-8 rounded-full"></span>
      </div>
      @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
      <span class="ml-6 text-(--b-heading)">{{ $data['extra_text_2'] }}</span>
      @endif
    </div>
    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
    <p class="mb-24 text-center text-(--b-heading)">{{ $data['extra_text_3'] }}</p>
    @endif
    <div class="pb-container">
      <div class="flex flex-wrap -m-4">
        @foreach ($data['plans'] as $item)
        <div class="w-full lg:w-1/2 p-4">
          <div class="pb-card pt-16 pb-20 px-14 bg-(--b-surface)">
            <div class="flex mb-14">
              @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mr-6 h-20 w-full'])
              <div>
                <h3 class="pb-heading mb-3 text-(--b-heading)">{{ $item['name'] }}</h3>
                <p class="pb-price text-(--b-heading)">{{ $item['price'] }}</p>
              </div>
            </div>
            <ul class="text-center mb-12 text-(--b-heading) pb-12 border-b border-(--b-text)/20">
              @foreach ($pb->lines($item['features']) as $line)
              <li class="pb-card py-4 text-lg bg-(--b-surface)">{{ $line }}</li>
              @endforeach
              <li class="pb-card py-4 flex items-center justify-center text-lg bg-(--b-surface)">
                <svg class="mr-2" width="20" height="16" viewbox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M6.81671 15.0416L0 8.22485L0.90027 7.32458L6.81671 13.241L19.0997 0.958008L20 1.85828L6.81671 15.0416Z" fill="white"></path>
                </svg>
                <span>{{ $item['text'] }}</span>
              </li>
            </ul>
            <div class="text-center">
              <p class="mb-10 lg:px-20 text-(--b-heading)">{{ $item['extra_text'] }}</p>
              @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary'])
            </div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
