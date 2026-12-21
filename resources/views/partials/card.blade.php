<article class="card" data-tag="{{ $project['tag'] }}">
        <h3><a href="{{ route('projects.show', $slug) }}">{{ $project['title'] }}</a></h3>
    <p>{{ $project['summary'] }}</p>
</article>