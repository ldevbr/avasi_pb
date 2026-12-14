<div class="overflow-x-clip">
  <div class="pb-container mb-20">
    <div class="max-w-sm mx-auto md:max-w-none mb-24 md:mb-40">
      <div class="inline-flex px-5 py-2 items-center mb-10 bg-(--b-accent)/10 rounded-full">
        <span class="block w-2 h-2 mr-2 rounded-full bg-(--b-accent)"></span>
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow">{{ $data['badge'] }}</span>
        @endif
      </div>
      <div class="flex flex-wrap items-center justify-between -mx-4">
        <div class="w-full md:w-1/2 px-4 mb-12 md:mb-0">
          <h1 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h1>
        </div>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="w-full md:w-1/2 px-4 md:text-right">
          <div class="pb-card group relative inline-block h-16 w-full sm:w-40 bg-(--b-heading) text-(--b-background)">
            <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
              <div class="pb-card flex h-full w-full items-center justify-center bg-(--b-background) border-2 border-(--b-text)/20">
                <span class="pb-lead uppercase">{{ $data['subtitle'] }}</span>
              </div>
            </div>
          </div>
        </div>
        @endif
      </div>
    </div>
    <div class="flex flex-wrap -mx-4 mb-20 lg:mb-36">
      @foreach ($data['questions'] as $item)
      <div class="w-full lg:w-1/3 px-4 mb-12 lg:mb-0">
        <div class="max-w-sm mx-auto lg:mx-0">
          <h4 class="pb-heading mb-8 text-(--b-heading)">{{ $item['question'] }}</h4>
          <p>{{ $item['answer'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
    <div class="pb-container relative p-3 rounded-2xl">
      <div class="pb-card relative bg-(--b-background)">
        <div class="flex flex-wrap items-center justify-between py-8 px-8 md:px-14">
          <div class="w-full md:w-2/3 mb-12 md:mb-0">
            <div class="flex flex-wrap md:flex-nowrap">
              @if ($elements['image'])
              <div class="shrink-0 w-full md:w-auto mb-4 md:mr-10">
                @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-18 h-18'])
              </div>
              @endif
              <div class="w-full md:w-auto">
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <h5 class="text-(--b-heading)">{{ $data['extra_text'] }}</h5>
                @endif
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <p>{{ $data['extra_text_2'] }}</p>
                @endif
              </div>
            </div>
          </div>
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <div class="w-full md:w-1/3 md:text-right">
            <div class="pb-card group relative inline-block h-16 w-full sm:w-40 bg-(--b-heading) text-(--b-background)">
              <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
                <div class="pb-card flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20">
                  <span class="uppercase">{{ $data['extra_text_3'] }}</span>
                </div>
              </div>
            </div>
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
