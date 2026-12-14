<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative z-10">
    <h2 class="pb-title mb-16 text-(--b-heading)">{{ $data['title'] }}</h2>
    @foreach ($data['questions'] as $item)
    <div class="py-9 border-t border-(--b-text)/10">
      <div class="flex flex-wrap -m-6">
        <div class="w-full md:w-1/2 p-6">
          <h3 class="pb-heading text-(--b-heading)">{{ $item['question'] }}</h3>
        </div>
        <div class="w-full md:w-1/2 p-6">
          <div class="md:max-w-xl">
            <p class="text-(--b-heading)">{{ $item['answer'] }}</p>
          </div>
        </div>
      </div>
    </div>
    @endforeach
    </div>
</div>
