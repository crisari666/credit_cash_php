<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Ubicacion usuario</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-xs-6">Latitud: <span id="userLat">--</span> </div>
          <div class="col-xs-6">Longitud: <span id="userLng">--</span> </div>
        </div>
        <div id="map" style="height: 500px"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="button" id="btnSetMapModal" data-dismiss="modal" class="btn btn-primary disabled">
          Guardar ubicacion
          <i class="fa fa-map"></i>
        </button>
      </div>
    </div>
  </div>
</div>
