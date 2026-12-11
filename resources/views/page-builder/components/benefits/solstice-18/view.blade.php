<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <h1 class="text-center text-(--b-heading) text-4xl lg:text-5xl font-bold font-heading mb-4">{{ $data['title'] }}</h1>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="text-center text-(--b-accent) mb-28">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 p-4">
        <div class="rounded-full w-12 h-12 flex items-center justify-center bg-(--b-accent) mb-4 ml-4">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
            <path d="M8.25 2V22H7.81C4.17 22 2 19.83 2 16.19V7.81C2 4.17 4.17 2 7.81 2H8.25Z" fill="white"></path>
            <path d="M21.5 7.81V10.75H10.25V2.5H16.19C17.9106 2.5 19.2238 3.01093 20.1064 3.89355C20.9891 4.77618 21.5 6.08944 21.5 7.81Z" fill="white" stroke="white"></path>
            <path d="M22 12.75V16.19C22 19.83 19.83 22 16.19 22H9.75V12.75H22Z" fill="white"></path>
          </svg>
        </div>
        <div class="relative pl-4">
          <h2 class="text-(--b-heading) text-lg font-bold font-heading mb-4">{{ $item['title'] }}</h2>
          <p class="text-(--b-accent)">{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
