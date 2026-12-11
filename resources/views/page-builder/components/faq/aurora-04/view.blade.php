<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="text-center mb-20">
      <h1 class="font-heading tracking-tight text-4xl sm:text-5xl font-semibold text-(--b-heading)">{{ $data['title'] }}</h1>
    </div>
    <div class="max-w-6xl mx-auto">
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['questions'] as $item)
        <div class="w-full md:w-1/2 px-4 mb-3 md:mb-0">
          <div class="cursor-pointer group flex mb-3 items-center justify-between text-left w-full px-6 py-5 bg-(--b-heading)/10 rounded-xl border border-transparent hover:border-(--b-accent) ring-3 ring-transparent hover:ring-(--b-accent) focus:outline-hidden">
            <div class="pr-4">
              <h6 class="font-semibold text-(--b-background)/50">{{ $item['question'] }}</h6>
              <div class="overflow-hidden h-0 duration-500">
                  <p class="mt-2 text-sm text-(--b-background)/70">{{ $item['answer'] }}</p>
              </div>
            </div>
            <div class="shrink-0 flex w-7 h-7 items-center justify-center bg-(--b-heading)/20 rounded-full">
                <span class="inline-block transform">
                    <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M4 6L8 10L12 6" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
          </div>
          <div class="cursor-pointer group flex mb-3 items-center justify-between text-left w-full px-6 py-5 bg-(--b-heading)/10 rounded-xl border border-transparent hover:border-(--b-accent) ring-3 ring-transparent hover:ring-(--b-accent) focus:outline-hidden">
            <div class="pr-4">
              <h6 class="font-semibold text-(--b-background)/50">{{ $item['extra_text'] }}</h6>
              <div class="overflow-hidden h-0 duration-500">
                  <p class="mt-2 text-sm text-(--b-background)/70">{{ $item['extra_text_2'] }}</p>
              </div>
            </div>
            <div class="shrink-0 flex w-7 h-7 items-center justify-center bg-(--b-heading)/20 rounded-full">
                <span class="inline-block transform">
                    <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M4 6L8 10L12 6" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
          </div>
          <div class="cursor-pointer group flex mb-3 items-center justify-between text-left w-full px-6 py-5 bg-(--b-heading)/10 rounded-xl border border-transparent hover:border-(--b-accent) ring-3 ring-transparent hover:ring-(--b-accent) focus:outline-hidden">
            <div class="pr-4">
              <h6 class="font-semibold text-(--b-background)/50">{{ $item['extra_text_3'] }}</h6>
              <div class="overflow-hidden h-0 duration-500">
                  <p class="mt-2 text-sm text-(--b-background)/70">{{ $item['extra_text_4'] }}</p>
              </div>
            </div>
            <div class="shrink-0 flex w-7 h-7 items-center justify-center bg-(--b-heading)/20 rounded-full">
                <span class="inline-block transform">
                    <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M4 6L8 10L12 6" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
          </div>
          <div class="cursor-pointer group flex mb-3 items-center justify-between text-left w-full px-6 py-5 bg-(--b-heading)/10 rounded-xl border border-transparent hover:border-(--b-accent) ring-3 ring-transparent hover:ring-(--b-accent) focus:outline-hidden">
            <div class="pr-4">
              <h6 class="font-semibold text-(--b-background)/50">{{ $item['extra_text_5'] }}</h6>
              <div class="overflow-hidden h-0 duration-500">
                  <p class="mt-2 text-sm text-(--b-background)/70">{{ $item['extra_text_6'] }}</p>
              </div>
            </div>
            <div class="shrink-0 flex w-7 h-7 items-center justify-center bg-(--b-heading)/20 rounded-full">
                <span class="inline-block transform">
                    <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M4 6L8 10L12 6" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
          </div>
          <div class="cursor-pointer group flex mb-3 items-center justify-between text-left w-full px-6 py-5 bg-(--b-heading)/10 rounded-xl border border-transparent hover:border-(--b-accent) ring-3 ring-transparent hover:ring-(--b-accent) focus:outline-hidden">
            <div class="pr-4">
              <h6 class="font-semibold text-(--b-background)/50">{{ $item['extra_text_7'] }}</h6>
              <div class="overflow-hidden h-0 duration-500">
                  <p class="mt-2 text-sm text-(--b-background)/70">{{ $item['extra_text_8'] }}</p>
              </div>
            </div>
            <div class="shrink-0 flex w-7 h-7 items-center justify-center bg-(--b-heading)/20 rounded-full">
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
