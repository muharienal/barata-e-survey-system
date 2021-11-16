<!doctype html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
         <title>Masuk | Barata Employee E-Survey System</title>
         <link rel="shortcut icon" href="{{ asset('/images/logo.png') }}" />
         <link rel="stylesheet" href="{{ asset('/css/core/libs.min.css') }}" />
         <link rel="stylesheet" href="{{ asset('/css/hope-ui.min.css?v=1.1.0') }}" />
         <link rel="stylesheet" href="{{ asset('/css/custom.min.css?v=1.1.0') }}" />
         <link rel="stylesheet" href="{{ asset('/css/rtl.min.css') }}"/>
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
                              <img src="{{ asset('/images/barata.png') }}" class="img-fluid gradient-main justify-content-center" alt="images">
                           </a><br>
                           <h4 class="mb-2 text-center">Barata Employee <b>E-Survey</b> System</h4>
                           <p class="text-center">Masuk sebagai Admin</p>
                           <form method="POST" action="{{ route('login') }}">
                           @csrf
                              <div class="row">
                                 <div class="col-lg-12" >
                                    <div class="form-group">
                                       <label for="email" class="form-label" value="{{ __('Email') }}">Email <span class="text-danger"></span></label>
                                       <input id="email" aria-describedby="email" placeholder=" " class="form-control" type="email" name="email" :value="old('email')" required autofocus>
                                    </div>
                                 </div>
                                 <div class="col-lg-12">
                                    <div class="form-group">
                                       <label for="password" class="form-label" value="{{ __('Password') }}">Password <span class="text-danger"></span></label>
                                       <input id="password" aria-describedby="password" placeholder=" " class="form-control" type="password" name="password" required autocomplete="current-password">
                                    </div>
                                 </div>
                              </div><br>
                              <div class="d-flex justify-content-center">
                                 <button type="login" class="btn btn-primary">{{ __('Masuk') }}</button>
                              </div>
                           </form>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="col-md-6 d-md-block d-none bg-primary p-0 mt-n1 vh-100 overflow-hidden">
               <img src="{{ asset('/images/auth/bg01.png') }}" class="img-fluid gradient-main animated-scaleX" alt="images">
            </div>
         </div>
      </section>
   </div>
         <script src="{{ asset('/js/core/libs.min.js') }}"></script>
         <script src="{{ asset('/js/core/external.min.js') }}"></script>
         <script src="{{ asset('/js/charts/widgetcharts.js') }}"></script>
         <script src="{{ asset('/js/charts/vectore-chart.js') }}"></script>
         <script src="{{ asset('/js/charts/dashboard.js') }}" defer></script>
         <script src="{{ asset('/js/plugins/fslightbox.js') }}"></script>
         <script src="{{ asset('/js/plugins/setting.js') }}"></script>
         <script src="{{ asset('/js/plugins/form-wizard.js') }}"></script>
         <script src="{{ asset('/js/hope-ui.js') }}" defer></script>
  </body>
</html>
         