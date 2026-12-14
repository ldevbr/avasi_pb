<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    @if ($elements['images'] && filled($data['images']))
    @foreach ($data['images'] as $item)
    @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'hidden md:block absolute top-0 right-0 w-32 mt-24 xl:mt-0 -mr-8 lg:-mr-24 xl:-mr-0 z-10 h-full aspect-[4/3] max-h-[40rem]'])
    @endforeach
    @endif
    <div class="relative text-center mb-14">
      <h2 class="pb-title text-(--b-heading) mb-8">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="relative max-w-2xl xl:max-w-4xl mx-auto">
      @foreach ($data['questions'] as $item)
      <div class="pb-card group block w-full p-8 mb-6 text-left bg-(--b-heading)/10">
        <div class="flex items-start justify-between">
          <div class="pr-4">
            <h4 class="pb-heading text-(--b-heading) group-hover:text-(--b-accent)">{{ $item['question'] }}</h4>
            <div class="duration-500">
              <p class="max-w-xl mt-5 text-(--b-heading)/70">{{ $item['answer'] }}</p>
            </div>
          </div>
          <div>
            <span>
              <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M15.8333 9.16663H4.16668C3.94566 9.16663 3.7337 9.25442 3.57742 9.4107C3.42114 9.56698 3.33334 9.77895 3.33334 9.99996C3.33334 10.221 3.42114 10.4329 3.57742 10.5892C3.7337 10.7455 3.94566 10.8333 4.16668 10.8333H15.8333C16.0544 10.8333 16.2663 10.7455 16.4226 10.5892C16.5789 10.4329 16.6667 10.221 16.6667 9.99996C16.6667 9.77895 16.5789 9.56698 16.4226 9.4107C16.2663 9.25442 16.0544 9.16663 15.8333 9.16663Z" fill="currentColor"></path>
              </svg>
            </span>
            <span>
              <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M15.8333 9.16665H10.8333V4.16665C10.8333 3.94563 10.7455 3.73367 10.5893 3.57739C10.433 3.42111 10.221 3.33331 10 3.33331C9.779 3.33331 9.56703 3.42111 9.41075 3.57739C9.25447 3.73367 9.16668 3.94563 9.16668 4.16665V9.16665H4.16668C3.94566 9.16665 3.7337 9.25444 3.57742 9.41072C3.42114 9.567 3.33334 9.77897 3.33334 9.99998C3.33334 10.221 3.42114 10.433 3.57742 10.5892C3.7337 10.7455 3.94566 10.8333 4.16668 10.8333H9.16668V15.8333C9.16668 16.0543 9.25447 16.2663 9.41075 16.4226C9.56703 16.5788 9.779 16.6666 10 16.6666C10.221 16.6666 10.433 16.5788 10.5893 16.4226C10.7455 16.2663 10.8333 16.0543 10.8333 15.8333V10.8333H15.8333C16.0544 10.8333 16.2663 10.7455 16.4226 10.5892C16.5789 10.433 16.6667 10.221 16.6667 9.99998C16.6667 9.77897 16.5789 9.567 16.4226 9.41072C16.2663 9.25444 16.0544 9.16665 15.8333 9.16665Z" fill="white"></path>
              </svg>
            </span>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
