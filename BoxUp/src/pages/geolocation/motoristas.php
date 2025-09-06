<?php
require __DIR__ . '/../header.php';
?>

<main class="p-4">
  <h1>Geolocalização: Motoristas</h1>
  <p id="status">Obtendo localização…</p>
  <ul>
    <li>Latitude: <span id="lat">–</span></li>
    <li>Longitude: <span id="lon">–</span></li>
    <li>Precisão: <span id="acc">–</span> metros</li>
  </ul>
</main>

<?php
require __DIR__ . '/../footer.php';
?>
<script src="/js/jquery.min.js"></script>
<script>
  $(function(){
    if (!navigator.geolocation) {
      $('#status').text('Geolocalização não suportada pelo navegador.');
      return;
    }

    navigator.geolocation.getCurrentPosition(
      function(pos) {
        $('#status').text('Localização obtida com sucesso.');
        $('#lat').text(pos.coords.latitude);
        $('#lon').text(pos.coords.longitude);
        $('#acc').text(pos.coords.accuracy);
        // Se quiser enviar ao back-end:
        /*
        $.post('/src/api/controller/EnviarLocalizacaoController.php', {
          tipo: 'motorista',
          lat: pos.coords.latitude,
          lon: pos.coords.longitude
        }).done(function(resp){
          console.log('Backend recebeu:', resp);
        });
        */
      },
      function(err) {
        $('#status').text('Erro ao obter localização: ' + err.message);
      },
      {
        enableHighAccuracy: true,
        timeout: 10000,
        maximumAge: 0
      }
    );
  });
</script>
