 <!-- Core JS -->
 <!-- build:js assets/vendor/js/core.js -->
 {{-- <script src="{{ asset('sneat') }}/assets/vendor/libs/jquery/jquery.js"></script> --}}
 <script src="{{ asset('sneat') }}/assets/vendor/libs/popper/popper.js"></script>
 <script src="{{ asset('sneat') }}/assets/vendor/js/bootstrap.js"></script>
 <script src="{{ asset('sneat') }}/assets/vendor/main/main.js"></script>
 <script src="{{ asset('sneat') }}/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

 <script src="{{ asset('sneat') }}/assets/vendor/js/menu.js"></script>
 <!-- endbuild -->

 <!-- Main JS -->
 <script src="{{ asset('sneat') }}/assets/js/main.js"></script>


 <script>
     feather.replace();
 </script>


 <!-- Jquery Bootstrap-->
 <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"
     integrity="sha384-7+zCNj/IqJ95wo16oMtfsKbZ9ccEh31eOz1HGyDuCQ6wgnyJNSYdrPa03rtR1zdB" crossorigin="anonymous">
 </script>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"
     integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous">
 </script>

 @stack('scripts')
