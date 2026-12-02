<!-- Modal -->
<div class="modal fade" id="modalUpdateCardPos" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Ubicacion usuario</h4>
      </div>
      <div class="modal-body">
        <div id="map" style="height: 500px"></div>
        <div class="row">
          <input type="hidden" id="latInputCard" value="">
          <input type="hidden" id="lngInputCard" value="">
          <div class="col col-md-6">Latitud: <span id="cardLat"></span>  </div>
          <div class="col col-md-6">Longitud: <span id="cardLng"></span> </div>
        </div>
        <div class="row">
          <div class="col col-md-6" id="wrapUpdateCardPos">
            <button type="button" id="btnUpdateCardPos" style="margin-top: 8px;" class="mt-1 btn btn-info disabled"> ACTUALIZAR POSICION </button>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
