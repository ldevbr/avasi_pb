<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-3xl mx-auto mb-24 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-xs text-(--b-accent) font-semibold">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-8 text-4xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -mx-3 -mb-20">
      @foreach ($data['questions'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 px-3 mb-20">
        <div class="relative pt-12 px-6 pb-6 border rounded-2xl">
          <span class="absolute top-0 left-0 ml-8 -mt-8 flex justify-center items-center w-16 h-16 rounded-full bg-(--b-accent)">
            <svg width="18" height="21" viewbox="0 0 18 21" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M8.98451 19.606C8.98451 19.606 16.6565 17.283 16.6565 10.879C16.6565 4.474 16.9345 3.974 16.3195 3.358C15.7035 2.742 9.99051 0.75 8.98451 0.75C7.97851 0.75 2.26551 2.742 1.65051 3.358C1.03451 3.974 1.31251 4.474 1.31251 10.879C1.31251 17.283 8.98451 19.606 8.98451 19.606Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M6.38593 9.87463L8.27793 11.7696L12.1759 7.86963" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
          <h3 class="mb-6 text-2xl font-semibold font-heading text-(--b-heading)">{{ $item['question'] }}</h3>
          <p class="text-(--b-text) leading-loose">{{ $item['answer'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
