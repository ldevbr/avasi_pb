<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="text-lg font-extrabold text-(--b-accent)">{{ $data['badge'] }}</span>
    @endif
    <h1 class="text-3xl md:text-4xl font-extrabold font-heading mt-3 mb-3 text-(--b-heading)">{{ $data['title'] }}</h1>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="text-xl font-extrabold leading-8 mb-16">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap -mx-2 -mb-8">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-8">
        <div class="h-full max-w-md mx-auto py-10 px-6 md:px-10 bg-(--b-background) border-3 border-(--b-accent) rounded-2xl shadow-md">
          <div class="h-full flex flex-col">
            <h3 class="text-xl md:text-2xl font-extrabold leading-8 mb-auto text-(--b-heading)">{{ $item['quote'] }}</h3>
            <h4 class="md:text-xl font-extrabold mt-10 text-(--b-heading)">{{ $item['name'] }}</h4>
            <span class="text-(--b-text) font-bold">{{ $item['role'] }}</span>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
