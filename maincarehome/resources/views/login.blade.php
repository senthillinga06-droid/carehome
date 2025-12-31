<!DOCTYPE html>
<html lang="zxx" class="js">

<head>
    <base href="../../../">
    <meta charset="utf-8">
    <meta name="author" content="Speedmart">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="A powerful and conceptual apps base dashboard template that especially build for developers and programmers.">
    <!-- Fav Icon  -->
    <link rel="shortcut icon" href="./images/favicon.png">
    <!-- Page Title  -->
    <title>Login </title>
    <!-- StyleSheets  -->
    <link rel="stylesheet" href="{{asset('css/dashlite.css?ver=3.2.3')}}">
    <link id="skin-default" rel="stylesheet" href="{{asset('css/theme.css?ver=3.2.3')}}">
</head>

<body class="nk-body bg-white npc-default pg-auth">
<div class="nk-app-root">
        <!-- main @s -->
        <div class="nk-main ">
            <!-- wrap @s -->
            <div class="nk-wrap nk-wrap-nosidebar">
                <!-- content @s -->
                <div class="nk-content ">
                    <div class="nk-block nk-block-middle nk-auth-body  wide-xs">
                        <div class="d-flex overflow-hidden justify-content-around flex-wrap">
                        <img src="{{ asset('logo.jpg') }}" alt="logo" class="img-fluid mx-2 w-75">
                        <img src="{{ asset('images/ssl3.jpg') }}" alt="logo" class="img-fluid mx-2 w-75">
                        <img src="{{ asset('images/orchid-logo.png') }}" alt="logo" class="img-fluid mx-2 w-75">
                        </div>
                        <div class="card">
                            <div class="card-inner card-inner-lg">
                                <div class="nk-block-head">
                                    <div class="nk-block-head-content">
                                        <h4 class="nk-block-title text-center">Sign-In</h4>
                                       
                                    </div>
                                </div>
                                <form action="{{route('auth.login')}}" method="POST">
                                @csrf
                                    @if(session()->has('error'))
                                        <div class="alert alert-danger">{{session()->get('error')}}</div>
                                    @endif
                                    <input type="hidden" name="to" value="{{$to}}"/>
                                    <div class="form-group">
                                        <div class="form-label-group">
                                            <label class="form-label" for="default-01">Email or Username</label>
                                        </div>
                                        
                                        <div class="form-control-wrap">
                                            <input type="text" class="form-control form-control-lg" id="default-01" placeholder="Enter your email address or username" name="email">
                                        </div>
                                        @error('email')
                                            <span>{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <div class="form-label-group">
                                            <label class="form-label" for="password">Password</label>
                                            {{-- <a class="link link-primary link-sm" href="html/pages/auths/auth-reset-v2.html">Forgot Code?</a> --}}
                                        </div>
                                        <div class="form-control-wrap">
                                            <a href="#" class="form-icon form-icon-right passcode-switch lg" data-target="password">
                                                <em class="passcode-icon icon-show icon ni ni-eye"></em>
                                                <em class="passcode-icon icon-hide icon ni ni-eye-off"></em>
                                            </a>
                                            <input name="password" type="password" class="form-control form-control-lg" id="password" placeholder="Enter your passcode">
                                        </div>
                                        @error('password')
                                            <span>{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <button class="btn btn-lg btn-primary btn-block">Sign in</button>
                                    </div>
                                </form>                                
                            </div>
                        </div>
                    </div>
                    <div class="nk-footer nk-auth-footer-full">
                        <div class="container wide-lg">
                            <div class="row g-3">
                          
                                <div class="col-lg-12">
                                    <div class="nk-block-content text-center text-lg-left">
                                        <p class="text-center text-soft">&copy; {{$year}} Lotus Care. All Rights Reserved.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- wrap @e -->
            </div>
            <!-- content @e -->
        </div>
        <!-- main @e -->
    </div>
    <!-- app-root @e -->
    <!-- JavaScript -->
    <script src="{{asset('js/bundle.js?ver=3.2.3')}}"></script>
    <script src="{{asset('js/scripts.js?ver=3.2.3')}}"></script>


</html>