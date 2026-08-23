<div {{ $attributes->merge(['class' => 'row wrapper border-bottom white-bg page-heading']) }}>
    <div class="col-lg-10">
        <h2>{{ $pagetitle }}</h2>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ url('/dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item active">
                <strong>{{ $pagetitle }}</strong>
            </li>
        </ol>
    </div>
</div>