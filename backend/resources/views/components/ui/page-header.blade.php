<div class="ui-page-header">
    <div>
        <h2>{{ $title }}</h2>
        @isset($description)
            <p>{{ $description }}</p>
        @endisset
    </div>
    @isset($action)
        <div>{{ $action }}</div>
    @endisset
</div>