<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="max-w-5xl mx-auto">
            <h2 class="mb-20 font-heading text-4xl md:text-5xl font-bold text-(--b-heading) text-center">{{ $data['title'] }}</h2>
            @foreach ($data['questions'] as $item)
            <div class="mb-6 h-full p-px cursor-pointer overflow-hidden rounded-3xl">
                <div class="relative h-full">
                    <div class="block relative z-10 py-10 px-12 rounded-3xl">
                        <div class="flex flex-wrap items-center justify-between -m-2">
                            <div class="flex-1 p-2">
                                <h3 class="font-heading text-3xl font-bold text-(--b-heading)">{{ $item['question'] }}</h3>
                            </div>
                            <div class="w-auto p-2">
                                <div class="flex items-center justify-center w-12 h-12 text-(--b-button-text) bg-(--b-accent) rounded-full">
                                    <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M14.25 6.75H9.25V1.75C9.25 1.41848 9.1183 1.10054 8.88388 0.866117C8.64946 0.631696 8.33152 0.5 8 0.5C7.66848 0.5 7.35054 0.631696 7.11612 0.866117C6.8817 1.10054 6.75 1.41848 6.75 1.75V6.75H1.75C1.41848 6.75 1.10054 6.8817 0.866117 7.11612C0.631696 7.35054 0.5 7.66848 0.5 8C0.5 8.33152 0.631696 8.64946 0.866117 8.88388C1.10054 9.1183 1.41848 9.25 1.75 9.25H6.75V14.25C6.75 14.5815 6.8817 14.8995 7.11612 15.1339C7.35054 15.3683 7.66848 15.5 8 15.5C8.33152 15.5 8.64946 15.3683 8.88388 15.1339C9.1183 14.8995 9.25 14.5815 9.25 14.25V9.25H14.25C14.5815 9.25 14.8995 9.1183 15.1339 8.88388C15.3683 8.64946 15.5 8.33152 15.5 8C15.5 7.66848 15.3683 7.35054 15.1339 7.11612C14.8995 6.8817 14.5815 6.75 14.25 6.75Z" fill="white"></path>
                                    </svg>
                                    <svg class="hidden" xmlns="http://www.w3.org/2000/svg" width="16" height="4" viewbox="0 0 16 4" fill="none">
                                        <path d="M14.25 0.75H1.75C1.05964 0.75 0.5 1.30964 0.5 2C0.5 2.69036 1.05964 3.25 1.75 3.25H14.25C14.9404 3.25 15.5 2.69036 15.5 2C15.5 1.30964 14.9404 0.75 14.25 0.75Z" fill="white"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class="overflow-hidden h-0 duration-500">
                            <p class="mt-7 text-lg font-medium text-(--b-text) leading-normal">{{ $item['answer'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            </div>
    </div>
</div>
