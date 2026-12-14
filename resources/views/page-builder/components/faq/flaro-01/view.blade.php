<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative z-10">
    <div class="md:max-w-4xl mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <p class="pb-eyebrow mb-7 text-(--b-accent) text-center">{{ $data['badge'] }}</p>
      @endif
      <h2 class="pb-title mb-16 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
      <div class="mb-11 flex flex-wrap -m-1">
        @foreach ($data['questions'] as $item)
        <div class="w-full p-1">
          <div>
            <div class="pb-card py-7 px-8 bg-(--b-background)/60 border-2 border-(--b-text)/20 shadow-2xl">
              <div class="flex flex-wrap justify-between -m-2">
                <div class="flex-1 p-2">
                  <h3 class="pb-heading text-(--b-heading)">{{ $item['question'] }}</h3>
                  <div class="duration-500">
                    <p class="mt-4 text-(--b-text)">{{ $item['answer'] }}</p>
                  </div>
                </div>
                <div class="w-auto p-2">
                  <div>
                    <svg class="relative top-1" width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M14.25 6.75L9 12L3.75 6.75" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </div>
                  <div>
                    <svg class="relative top-1" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M4.16732 12.5L10.0007 6.66667L15.834 12.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        @endforeach
        </div>
      <p class="text-(--b-text) text-center font-medium">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <span class="pb-lead">{{ $data['subtitle'] }}</span>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link'])
      </p>
    </div>
  </div>
</div>
