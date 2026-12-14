<div class="overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
        <div class="max-w-3xl mx-auto">
        @foreach ($data['questions'] as $item)
        <div class="flex w-full pt-4 pb-6 px-4 mb-4 text-left rounded-sm">
            <div class="shrink-0">
              <div class="flex items-center justify-center w-8 h-8 text-xs font-medium rounded-xs">{{ $loop->iteration }}</div>
            </div>
            <div class="px-6 pt-1 mr-auto">
              <h3 class="pb-heading text-(--b-heading)">{{ $item['question'] }}</h3>
              <div class="duration-500">
                  <p class="mt-4">{{ $item['answer'] }}</p>
              </div>
            </div>
            <div class="shrink-0 pt-2">
                <span class="inline-block transform">
                    <svg width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 1L7.99997 8L0.999968 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
          </div>
        @endforeach
          </div>
  </div>
</div>
