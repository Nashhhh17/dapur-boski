@extends('layouts.landing')
@section('content')

<div class="bg-[#F5E9D4] min-h-screen pb-8">
    <!-- Kontak & Maps Section -->
    <div class="w-full max-w-[1200px] mx-auto px-4 pt-24">
        <h2 class="text-3xl font-bold uppercase text-[#332A21] mb-8 text-left">CONTACT</h2>
        <div class="space-y-6 mb-10 text-left">
            <div class="flex items-center gap-4">
                <img src="{{ asset('assets/images/email.png') }}" class="w-6 h-6 object-contain" alt="Email">
                <span class="text-base text-[#332A21]">dapurboski@gmail.com</span>
            </div>
            <div class="flex items-center gap-4">
                <img src="{{ asset('assets/images/phone.png') }}" class="w-6 h-6 object-contain" alt="Phone">
                <span class="text-base text-[#332A21]">(+62) 812-3456-7890</span>
            </div>
            <div class="flex items-center gap-4">
                <img src="{{ asset('assets/images/location.png') }}" class="w-6 h-6 object-contain" alt="Location">
                <span class="text-base text-[#332A21]">JL. Sudimoro 5 No. 21, Mojolangu, Kecamatan Lowokwaru, Kota Malang</span>
            </div>
        </div>

        <h3 class="text-2xl font-bold uppercase text-[#332A21] mb-5 text-left">TITIK MAP</h3>
        <div class="bg-white border-[12px] border-[#4A2D1A] rounded-lg overflow-hidden w-full mx-auto mb-10" style="height: 650px; max-width: 100vw;">
            <div id="map-container" class="w-full h-full"></div>
        </div>
    </div>
</div>
<footer class="bg-[#332A21] py-4 text-center text-white text-sm border-t border-[#493B2A]">
    © 2025, Dapur Boski. All rights reserved.
</footer>

<script>
document.addEventListener("DOMContentLoaded", function() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            let lat = position.coords.latitude;
            let lng = position.coords.longitude;
            let mapsUrl = `https://maps.google.com/maps?q=${lat},${lng}&z=15&output=embed`;
            document.getElementById('map-container').innerHTML = `<iframe src="${mapsUrl}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>`;
        }, function() {
            document.getElementById('map-container').innerHTML = `<iframe src="https://maps.google.com/maps?q=-7.951815,112.613497&z=16&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>`;
        });
    } else {
        document.getElementById('map-container').innerHTML = `<iframe src="https://maps.google.com/maps?q=-7.951815,112.613497&z=16&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>`;
    }
});
</script>
@endsection
