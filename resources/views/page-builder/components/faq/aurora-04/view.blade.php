<div class="relative overflow-x-clip">
  <div class="pb-container">
    <div class="text-center mb-20">
      <h1 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h1>
    </div>
    <div class="pb-container">
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['questions'] as $item)
        <div class="w-full md:w-1/2 px-4 mb-3 md:mb-0">
          <div class="pb-card cursor-pointer group flex mb-3 items-center justify-between text-left w-full px-6 py-5 bg-(--b-heading)/10 border border-transparent hover:border-(--b-accent) ring-3 ring-transparent hover:ring-(--b-accent) focus:outline-hidden overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
            <div class="pr-4 snap-start">
              <h6 class="pb-heading text-(--b-heading)">{{ $item['question'] }}</h6>
              <div class="duration-500">
                  <p class="text-sm mt-2 text-(--b-heading)/70">{{ $item['answer'] }}</p>
              </div>
            </div>
            <div class="shrink-0 flex w-7 h-7 items-center justify-center bg-(--b-heading)/20 rounded-full snap-start">
                <span class="inline-block transform">
                    <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M4 6L8 10L12 6" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
          </div>
          <div class="pb-card cursor-pointer group flex mb-3 items-center justify-between text-left w-full px-6 py-5 bg-(--b-heading)/10 border border-transparent hover:border-(--b-accent) ring-3 ring-transparent hover:ring-(--b-accent) focus:outline-hidden overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
            <div class="pr-4 snap-start">
              <h6 class="text-(--b-heading)">{{ $item['extra_text'] }}</h6>
              <div class="duration-500">
                  <p class="text-sm mt-2 text-(--b-heading)/70">{{ $item['extra_text_2'] }}</p>
              </div>
            </div>
            <div class="shrink-0 flex w-7 h-7 items-center justify-center bg-(--b-heading)/20 rounded-full snap-start">
                <span class="inline-block transform">
                    <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M4 6L8 10L12 6" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
          </div>
          <div class="pb-card cursor-pointer group flex mb-3 items-center justify-between text-left w-full px-6 py-5 bg-(--b-heading)/10 border border-transparent hover:border-(--b-accent) ring-3 ring-transparent hover:ring-(--b-accent) focus:outline-hidden overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
            <div class="pr-4 snap-start">
              <h6 class="text-(--b-heading)">{{ $item['extra_text_3'] }}</h6>
              <div class="duration-500">
                  <p class="text-sm mt-2 text-(--b-heading)/70">{{ $item['extra_text_4'] }}</p>
              </div>
            </div>
            <div class="shrink-0 flex w-7 h-7 items-center justify-center bg-(--b-heading)/20 rounded-full snap-start">
                <span class="inline-block transform">
                    <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M4 6L8 10L12 6" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
          </div>
          <div class="pb-card cursor-pointer group flex mb-3 items-center justify-between text-left w-full px-6 py-5 bg-(--b-heading)/10 border border-transparent hover:border-(--b-accent) ring-3 ring-transparent hover:ring-(--b-accent) focus:outline-hidden overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
            <div class="pr-4 snap-start">
              <h6 class="text-(--b-heading)">{{ $item['extra_text_5'] }}</h6>
              <div class="duration-500">
                  <p class="text-sm mt-2 text-(--b-heading)/70">{{ $item['extra_text_6'] }}</p>
              </div>
            </div>
            <div class="shrink-0 flex w-7 h-7 items-center justify-center bg-(--b-heading)/20 rounded-full snap-start">
                <span class="inline-block transform">
                    <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M4 6L8 10L12 6" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
          </div>
          <div class="pb-card cursor-pointer group flex mb-3 items-center justify-between text-left w-full px-6 py-5 bg-(--b-heading)/10 border border-transparent hover:border-(--b-accent) ring-3 ring-transparent hover:ring-(--b-accent) focus:outline-hidden overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
            <div class="pr-4 snap-start">
              <h6 class="text-(--b-heading)">{{ $item['extra_text_7'] }}</h6>
              <div class="duration-500">
                  <p class="text-sm mt-2 text-(--b-heading)/70">{{ $item['extra_text_8'] }}</p>
              </div>
            </div>
            <div class="shrink-0 flex w-7 h-7 items-center justify-center bg-(--b-heading)/20 rounded-full snap-start">
                <span class="inline-block transform">
                    <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M4 6L8 10L12 6" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
