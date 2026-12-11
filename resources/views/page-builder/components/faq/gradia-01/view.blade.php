<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <h2 class="mb-14 font-heading font-semibold text-center text-6xl sm:text-7xl text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="max-w-2xl mx-auto bg-gradient-cyan p-0.5">
      <div class="flex flex-wrap">
        @foreach ($data['questions'] as $item)
        <div class="w-full">
          <span>
            <div class="pb-0.5 bg-gradient-cyan">
              <div class="py-3.5 px-5 bg-(--b-background)">
                <div class="flex flex-wrap justify-between -m-2">
                  <div class="flex-1 p-2">
                    <p class="font-heading font-semibold text-lg text-(--b-heading)">{{ $item['question'] }}</p>
                    <div class="visibility-item overflow-hidden h-0 duration-500">
                      <p class="mt-5 text-base text-(--b-heading)">{{ $item['answer'] }}</p>
                    </div>
                  </div>
                  <div class="w-auto p-2">
                    <div class="pt-1">
                      <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10.5 3.75L15.75 9M15.75 9L10.5 14.25M15.75 9L2.25 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                    </div>
                    <div class="hidden p-1">
                      <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.75 7.5L9 2.25M9 2.25L14.25 7.5M9 2.25V15.75" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </span>
        </div>
        @endforeach
        <div class="w-full">
          <span>
            <div class="py-3.5 px-5 bg-(--b-background)">
              <div class="flex flex-wrap justify-between -m-2">
                <div class="flex-1 p-2">
                  @if ($elements['subtitle'] && filled($data['subtitle']))
                  <p class="font-heading font-semibold text-lg text-(--b-heading)">{{ $data['subtitle'] }}</p>
                  @endif
                  @if ($elements['extra_text'] && filled($data['extra_text']))
                  <div class="visibility-item overflow-hidden h-0 duration-500">
                    <p class="mt-5 text-base text-(--b-heading)">{{ $data['extra_text'] }}</p>
                  </div>
                  @endif
                </div>
                <div class="w-auto p-2">
                  <div class="pt-1">
                    <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M10.5 3.75L15.75 9M15.75 9L10.5 14.25M15.75 9L2.25 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </div>
                  <div class="hidden p-1">
                    <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M3.75 7.5L9 2.25M9 2.25L14.25 7.5M9 2.25V15.75" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </div>
                </div>
              </div>
            </div>
          </span>
        </div>
      </div>
    </div>
  </div>
</div>
