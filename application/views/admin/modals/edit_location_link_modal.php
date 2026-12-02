<!-- Modal editar link ubicacion -->
<div class="modal fade" id="modalEditLocationLink" tabindex="-1" role="dialog" aria-labelledby="modalEditLocationLinkLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="modalEditLocationLinkLabel">Link de ubicacion</h4>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label class="control-label bold" for="edit_location_link">Link ubicacion</label>
          <input type="url" id="edit_location_link" class="form-control" placeholder="https://maps.google.com/..." autocomplete="off">
          <span class="help-block">Pega el link de WhatsApp o Google Maps</span>
        </div>
        <div id="editLocationAlert" class="alert" style="display:none;" role="alert"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
        <button type="button" id="btnSaveLocationLink" class="btn btn-primary">
          Guardar link <i class="fa fa-check" aria-hidden="true"></i>
        </button>
      </div>
    </div>
  </div>
</div>
