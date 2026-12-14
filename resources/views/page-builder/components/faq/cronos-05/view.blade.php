<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="max-w-4xl mx-auto">
            <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                <ul>
                @foreach ($data['questions'] as $item)
                <li class="mb-6 px-8 bg-(--b-surface)">
                    <div class="py-16 flex justify-between items-center w-full">
                      <h6 class="pb-heading text-(--b-heading)">{{ $item['question'] }}</h6>
                      <span class="transform">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                            <path d="M15.1746 10.1204C15.3843 9.94067 15.6999 9.96495 15.8796 10.1746C16.0593 10.3843 16.0351 10.6999 15.8254 10.8796L12.3254 13.8796C12.1382 14.0401 11.8619 14.0401 11.6746 13.8796L8.17461 10.8796C7.96495 10.6999 7.94067 10.3843 8.12038 10.1746C8.30009 9.96495 8.61574 9.94067 8.8254 10.1204L12 12.8415L15.1746 10.1204Z" fill="currentColor"></path>
                        </svg>
                      </span>
                    </div>
                    <div class="transition-all duration-500">
                        <p class="text-(--b-text) max-w-2xl">{{ $item['answer'] }}</p>
                    </div>
                </li>
                @endforeach
                </ul>
        </div>
    </div>
</div>
