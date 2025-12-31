<!DOCTYPE html>
<html lang="zxx" class="js">

<head>
    
    <meta charset="utf-8">
    <meta name="author" content="WEBBuilders">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="A Servay from Lotus Care">
    <!-- Fav Icon  -->
    <link rel="shortcut icon" href="{{asset('images/favicon.png')}}">
    <!-- Page Title  -->
    <title>
     @isset($title)
        {{ $title }}
    @else
        @yield('title')
    @endisset
    </title>
    
    <!-- StyleSheets  -->
    @livewireStyles()
    <link rel="stylesheet" href="{{asset('css/dashlite.css?ver=3.2.3')}}">
    <link id="skin-default" rel="stylesheet" href="{{asset('css/theme.css?ver=3.2.3')}}">
    <style>
    .c-table , tr,td,th{
        border:collapse !importent;
        border:2px solid black !importent;
    }
    </style>
   {{--  <script src="{{asset('js/tailwind.js')}}" async></script> --}}
</head>

<body class="nk-body bg-lighter npc-general has-sidebar ">
    <div class="nk-app-root">
        <!-- main @s -->
        <div class="nk-main ">
            @include('partials.aside')
            <!-- sidebar @e -->
            <!-- wrap @s -->
            <div class="nk-wrap ">
                @include('partials.header')
                <!-- content @s -->
                @section('content')

                @show
                <!-- content @e -->
                @include('partials.footer')
            </div>
            <!-- wrap @e -->
        </div>
        <!-- main @e -->
    </div>
    <!-- app-root @e -->
    @include('partials.models')
    <!-- JavaScript -->
    @livewireScripts()
    <script src="{{asset('js/bundle.js')}}"></script>
    <script src="{{asset('js/scripts.js')}}"></script>
    <script src="{{asset('js/charts/chart-ecommerce.js')}}"></script>
</body>

</html>