<!DOCTYPE html>
<html lang="en">


@include('frontend/partials/head')
<body>
  <div class="container-fluid bgburger">
    @include('frontend/partials/nav')
   


    @yield('content2')
 

    @include('frontend/partials/script')
</body>

</html>