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
         <style>
         .btnx {
            display: inline-block;
            font-weight: 400;
            line-height: 1.5;
            color: #575757;
            text-align: center;
            vertical-align: middle;
            cursor: pointer;
            -webkit-user-select: none;
               -moz-user-select: none;
               -ms-user-select: none;
                     user-select: none;
            background-color: transparent;
            border: 1px solid transparent;
            padding: 0.5rem 1.5rem;
            font-size: 1rem;
            -webkit-border-radius: 0.25rem;
                     border-radius: 0.25rem;
            -webkit-transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out;
            transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out;
            -o-transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
            transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
            transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out; 
            background-color: #312783;
         }
         .btn-1:hover {
            background-color: #005d9a;
         } 
            input[type=email] {
            border: 1px solid #878787;
            -webkit-transition: 0.5s;
            transition: 0.5s;
            outline: none;
            }
            input[type=email]:focus {
               border: 1px solid #005d9a;
            }
            input[type=password] {
            border: 1px solid #878787;
            -webkit-transition: 0.5s;
            transition: 0.5s;
            outline: none;
            }
            input[type=password]:focus {
               border: 1px solid #005d9a;
            }
         </style>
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
                        <div class="card-body " >
                           <div class="d-flex justify-content-center">
                              <img src="{{ asset('/images/barata.png') }}" width="300px" alt="images">
                           </div><br>
                           <h4 class="mb-2 text-center" style="font-family: arial;">Barata Employee <b>E-Survey</b> System</h4>
                           <p class="text-center" style="color:#575757; font-family: arial;">Masuk sebagai Admin</p>
                           <form method="POST" action="{{ route('login') }}">
                           @csrf
                              <div class="row">
                                 <div class="col-lg-12" >
                                    <div class="form-group">
                                       <label for="email" class="form-label" value="{{ __('Email') }}" style="color:#575757; font-family: arial;">Email <span class="text-danger"></span></label>
                                       <input style="color:#575757; font-family: arial;" id="email" aria-describedby="email" placeholder=" " class="form-control" type="email" name="email" :value="old('email')" required autofocus>
                                    </div>
                                 </div>
                                 <div class="col-lg-12">
                                    <div class="form-group">
                                       <label for="password" class="form-label" value="{{ __('Password') }}" style="color:#575757; font-family: arial;">Password
                                       <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16" onclick="myFunction()" data-bs-toggle="tooltip" data-bs-placement="right" title="Lihat Password">
                                          <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/>
                                          <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/>
                                       </svg>
                                       <span class="text-danger"></span></label>
                                       <input style="color:#575757; font-family: arial;" id="password" aria-describedby="password" placeholder=" " class="form-control" type="password" name="password" required autocomplete="current-password">
                                    </div>
                                 </div>
                              </div><br>
                              <div class="d-flex justify-content-center">
                                 <button type="login" class="btnx btn-1" style="color:white; font-family: arial;" id="masuk">
                                    <span class="btn-inner">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-box-arrow-in-right" viewBox="0 0 16 16">
                                       <path fill-rule="evenodd" d="M6 3.5a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-2a.5.5 0 0 0-1 0v2A1.5 1.5 0 0 0 6.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2h-8A1.5 1.5 0 0 0 5 3.5v2a.5.5 0 0 0 1 0v-2z"/>
                                       <path fill-rule="evenodd" d="M11.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H1.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z"/>
                                    </svg>
                                    </span>
                                 {{ __('Masuk') }}</button>
                              </div>
                           </form>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="col-md-6 d-md-block d-none bg-primary p-0 mt-n1 vh-100 overflow-hidden">
               <img src="{{ asset('/images/auth/bg01.png') }}" class="img-fluid gradient-main" alt="images">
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
         <script>
            function myFunction() {
            var x = document.getElementById("password");
            if (x.type === "password") {
                  x.type = "text";
            } else {
                  x.type = "password";
            }
            } 
            $('#masuk').click(function(){
            });
         </script>
  </body>
</html>
         