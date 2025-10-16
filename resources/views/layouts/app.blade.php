<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @yield('title')

    @include('layouts.partials.style')
</head>
<body>
    <div class="page">
        <div class="sticky-top">
            @include('layouts.partials.header-top')
            @include('layouts.partials.header-bottom')
        </div>
        <div class="page-wrapper">
            @include('layouts.partials.page-header')
            <div class="page-body">
                <div class="container-xl">
                    @yield('content')
                </div>
            </div>
            @include('layouts.partials.footer')
        </div>
    </div>

    @include('layouts.partials.script')
</body>
</html>