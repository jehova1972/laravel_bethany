{{-- resources/views/partials/scripts.blade.php --}}
<!-- Vendor JS Files -->
<script src="{{ asset('bethany/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('bethany/vendor/aos/aos.js') }}"></script>
<script src="{{ asset('bethany/vendor/glightbox/js/glightbox.min.js') }}"></script>
<script src="{{ asset('bethany/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
<script src="{{ asset('bethany/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
<script src="{{ asset('bethany/vendor/purecounter/purecounter_vanilla.js') }}"></script>
<script src="{{ asset('bethany/vendor/swiper/swiper-bundle.min.js') }}"></script>

<!-- Main JS File -->
<script src="{{ asset('bethany/js/main.js') }}"></script>

@stack('scripts')
