@props([
    'pageSubtitle',
    'pageTitle'
])


<div class="page-content">
    <div class="search-box p-4 rounded mb-3 bg box-shadow" 
    style="background-image: url({{ asset('assets/images/breadcrumb-bg.jpeg') }}); background-size: cover; background-position: center;">

    <nav class="page-breadcrumb mb-2 d-flex align-items-center justify-content-between m-0">
        <ol class="breadcrumb mb-0" style="font-size: 1.5rem; font-weight: bolder;"> <!-- Menggunakan fs-4 untuk font lebih besar -->
            
            <li class="breadcrumb-item">
                <a href="{{ url('admin/dashboard') }}" style="color: white">Dashboard</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page" style="color: white">{{ $pageTitle }}</li>
        </ol>
    </nav>
    <h4 style="color: white; font-weight: bold">{{$pageSubtitle}}</h4>
</div>