<!doctype html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
         <title>Login | Barata Employee E-Survey System</title>
         <link rel="shortcut icon" href="{{ secure_asset('/images/logo.png') }}" />
         <link rel="stylesheet" href="{{ secure_asset('/css/core/libs.min.css') }}" />
         <link rel="stylesheet" href="{{ secure_asset('/css/hope-ui.min.css?v=1.1.0') }}" />
         <link rel="stylesheet" href="{{ secure_asset('/css/custom.min.css?v=1.1.0') }}" />
         <link rel="stylesheet" href="{{ secure_asset('/css/rtl.min.css') }}"/>
  </head>
   <body class=" " data-bs-spy="scroll" data-bs-target="#elements-section" data-bs-offset="0" tabindex="0">
      <div id="loading">
         <div class="loader simple-loader"></div>
      </div>
   <div class="wrapper">
      <section class="login-content">
         <div class="row m-0 align-items-center bg-white vh-100">            
            <div class="col-md-6">
               <div class="row justify-content-center">
                  <div class="col-md-9">
                     <div class="card card-transparent shadow-none d-flex justify-content-center mb-0 auth-card">
                        <div class="card-body">
                           <a href="" class="navbar-brand d-flex align-items-center mb-3">
                              <img src="{{ secure_asset('/images/barata.png') }}" class="img-fluid gradient-main justify-content-center" alt="images">
                           </a><br>
                           <h2 class="mb-2 text-center">Barata Employee E-Survey System</h2>
                           <p class="text-center">Login as admin to continue</p>
                           <form method="POST" action="{{ route('login') }}">
                           @csrf
                              <div class="row">
                                 <div class="col-lg-12" >
                                    <div class="form-group">
                                       <label for="email" class="form-label" value="{{ __('Email') }}">Email</label>
                                       <input id="email" aria-describedby="email" placeholder=" " class="form-control" type="email" name="email" :value="old('email')" required autofocus>
                                    </div>
                                 </div>
                                 <div class="col-lg-12">
                                    <div class="form-group">
                                       <label for="password" class="form-label" value="{{ __('Password') }}">Password</label>
                                       <input id="password" aria-describedby="password" placeholder=" " class="form-control" type="password" name="password" required autocomplete="current-password">
                                    </div>
                                 </div>
                              </div><br>
                              <div class="d-flex justify-content-center">
                                 <button type="login" class="btn btn-primary">{{ __('Login') }}</button>
                              </div>
                           </form>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="col-md-6 d-md-block d-none bg-primary p-0 mt-n1 vh-100 overflow-hidden">
               <img src="{{ secure_asset('/images/auth/bg01.png') }}" class="img-fluid gradient-main animated-scaleX" alt="images">
            </div>
         </div>
      </section>
   </div>
         <script src="{{ secure_asset('/js/core/libs.min.js') }}"></script>
         <script src="{{ secure_asset('/js/core/external.min.js') }}"></script>
         <script src="{{ secure_asset('/js/charts/widgetcharts.js') }}"></script>
         <script src="{{ secure_asset('/js/charts/vectore-chart.js') }}"></script>
         <script src="{{ secure_asset('/js/charts/dashboard.js') }}" defer></script>
         <script src="{{ secure_asset('/js/plugins/fslightbox.js') }}"></script>
         <script src="{{ secure_asset('/js/plugins/setting.js') }}"></script>
         <script src="{{ secure_asset('/js/plugins/form-wizard.js') }}"></script>
         <script src="{{ secure_asset('/js/hope-ui.js') }}" defer></script>
  </body>
</html>
         