<script>
const map = new google.maps.Map(document.getElementById("map"), {
  center: { lat: 10.15, lng: 122.86 },
  zoom: 10,
  styles: [
    {
      featureType: "poi.business", // only businesses
      elementType: "all",
      stylers: [{ visibility: "off" }]
    }
  ]
});


</script>