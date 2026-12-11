<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative z-10 container mx-auto px-4">
    <h2 class="mb-16 font-heading font-semibold text-6xl sm:text-7xl text-(--b-heading)">{{ $data['title'] }}</h2>
    @foreach ($data['questions'] as $item)
    <div class="py-9 border-t border-(--b-text)/10">
      <div class="flex flex-wrap -m-6">
        <div class="w-full md:w-1/2 p-6">
          <h3 class="font-heading font-medium text-xl text-(--b-heading)">{{ $item['question'] }}</h3>
        </div>
        <div class="w-full md:w-1/2 p-6">
          <div class="md:max-w-xl">
            <p class="text-base text-(--b-heading)">{{ $item['answer'] }}</p>
          </div>
        </div>
      </div>
    </div>
    @endforeach
    </div>
</div>
