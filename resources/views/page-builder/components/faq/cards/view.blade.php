<div class="pb-container">
    @include('page-builder.partials.heading')
    <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($data['questions'] as $question)
            <div class="pb-card bg-(--b-surface) p-6">
                <div class="mb-4 flex size-9 items-center justify-center rounded-full bg-(--b-accent)/10 font-semibold text-(--b-accent)">?</div>
                <h3 class="pb-heading">{{ $question['question'] }}</h3>
                <p class="mt-3 leading-relaxed whitespace-pre-line">{{ $question['answer'] }}</p>
            </div>
        @endforeach
    </div>
</div>
